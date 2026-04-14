<?php

class Order extends \Model
{
    private $ordersColumnsCache = null;
    private $ordersStatusEnumCache = null;

    private function getOrdersColumns()
    {
        if (is_array($this->ordersColumnsCache)) {
            return $this->ordersColumnsCache;
        }

        $stmt = $this->db->query("DESCRIBE orders");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $columns = [];
        foreach ($rows as $row) {
            $columns[] = $row['Field'];
        }

        $this->ordersColumnsCache = $columns;
        return $columns;
    }

    private function getOrdersStatusEnumValues()
    {
        if (is_array($this->ordersStatusEnumCache)) {
            return $this->ordersStatusEnumCache;
        }

        $stmt = $this->db->query("DESCRIBE orders");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as $row) {
            if (($row['Field'] ?? '') === 'status') {
                $type = (string)($row['Type'] ?? '');
                if (preg_match("/^enum\((.*)\)$/", $type, $matches)) {
                    $values = str_getcsv($matches[1], ',', "'", "\\");
                    $this->ordersStatusEnumCache = array_map('strval', $values);
                    return $this->ordersStatusEnumCache;
                }
            }
        }

        $this->ordersStatusEnumCache = ['pending', 'processing', 'shipped', 'delivered'];
        return $this->ordersStatusEnumCache;
    }

    private function normalizeStatusForSchema($requestedStatus)
    {
        $requested = strtolower(trim((string)$requestedStatus));
        if ($requested === '') {
            $requested = 'pending';
        }

        $allowed = $this->getOrdersStatusEnumValues();
        if (empty($allowed)) {
            return 'pending';
        }

        foreach ($allowed as $value) {
            if (strtolower((string)$value) === $requested) {
                return (string)$value;
            }
        }

        return (string)$allowed[0];
    }

    public function createOrder($orderData, $items)
    {
        try {
            $this->db->beginTransaction();

            $columns = $this->getOrdersColumns();
            $insertColumns = [];
            $insertValues = [];
            $params = [];

            if (in_array('user_id', $columns, true)) {
                $insertColumns[] = 'user_id';
                $insertValues[] = ':user_id';
                $params[':user_id'] = $orderData['user_id'] ?? null;
            }

            if (in_array('customer_name', $columns, true)) {
                $insertColumns[] = 'customer_name';
                $insertValues[] = ':customer_name';
                $params[':customer_name'] = $orderData['customer_name'] ?? 'Guest';
            }

            if (in_array('email', $columns, true)) {
                $insertColumns[] = 'email';
                $insertValues[] = ':email';
                $params[':email'] = $orderData['email'] ?? '';
            }

            if (in_array('phone', $columns, true)) {
                $insertColumns[] = 'phone';
                $insertValues[] = ':phone';
                $params[':phone'] = $orderData['phone'] ?? '';
            }

            if (in_array('shipping_address', $columns, true)) {
                $insertColumns[] = 'shipping_address';
                $insertValues[] = ':shipping_address';
                $params[':shipping_address'] = $orderData['shipping_address'] ?? '';
            }

            if (in_array('total_amount', $columns, true)) {
                $insertColumns[] = 'total_amount';
                $insertValues[] = ':total_amount';
                $params[':total_amount'] = $orderData['total_amount'] ?? 0;
            }

            if (in_array('status', $columns, true)) {
                $insertColumns[] = 'status';
                $insertValues[] = ':status';
                $params[':status'] = $this->normalizeStatusForSchema($orderData['status'] ?? 'pending');
            }

            if (empty($insertColumns)) {
                throw new RuntimeException('No insertable columns found in orders table.');
            }

            $sql = 'INSERT INTO orders (' . implode(', ', $insertColumns) . ') VALUES (' . implode(', ', $insertValues) . ')';
            $orderStmt = $this->db->prepare($sql);
            $orderStmt->execute($params);

            $orderId = (int)$this->db->lastInsertId();

            $itemStmt = $this->db->prepare(
                "INSERT INTO order_items (order_id, product_id, quantity, price)
                 VALUES (:order_id, :product_id, :quantity, :price)"
            );

            $stockStmt = $this->db->prepare(
                "UPDATE products
                 SET stock = stock - :qty
                 WHERE id = :product_id AND stock >= :qty"
            );

            foreach ($items as $item) {
                $itemStmt->execute([
                    ':order_id' => $orderId,
                    ':product_id' => $item['product_id'],
                    ':quantity' => $item['quantity'],
                    ':price' => $item['price']
                ]);

                $stockStmt->execute([
                    ':qty' => $item['quantity'],
                    ':product_id' => $item['product_id']
                ]);

                if ($stockStmt->rowCount() < 1) {
                    throw new RuntimeException('Insufficient stock for product ' . $item['product_id']);
                }
            }

            $this->db->commit();
            return $orderId;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            error_log('Order create failed: ' . $e->getMessage());
            return false;
        }
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getItemsByOrderId($orderId)
    {
        $stmt = $this->db->prepare(
            "SELECT oi.*, p.product_name, p.image
             FROM order_items oi
             LEFT JOIN products p ON p.id = oi.product_id
             WHERE oi.order_id = :order_id"
        );
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByUserId($userId)
    {
        $stmt = $this->db->prepare(
            "SELECT o.*, COUNT(oi.id) AS item_count
             FROM orders o
             LEFT JOIN order_items oi ON oi.order_id = o.id
             WHERE o.user_id = :user_id
             GROUP BY o.id
             ORDER BY o.id DESC"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll()
    {
        $stmt = $this->db->query(
            "SELECT o.*, COUNT(oi.id) AS item_count
             FROM orders o
             LEFT JOIN order_items oi ON oi.order_id = o.id
             GROUP BY o.id
             ORDER BY o.id DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status)
    {
        $normalized = $this->normalizeStatusForSchema($status);
        $stmt = $this->db->prepare("UPDATE orders SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $normalized, ':id' => $id]);
    }

    public function deleteOrder($id)
    {
        $stmt = $this->db->prepare("DELETE FROM orders WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
