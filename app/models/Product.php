<?php

class Product extends Model
{
    protected $table = "products";
    private $columnsCache = null;

    private function getColumns()
    {
        if (is_array($this->columnsCache)) {
            return $this->columnsCache;
        }

        $stmt = $this->db->query("DESCRIBE products");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $columns = [];
        foreach ($rows as $row) {
            $columns[] = $row['Field'];
        }

        $this->columnsCache = $columns;
        return $columns;
    }

    private function hasColumn($name)
    {
        return in_array($name, $this->getColumns(), true);
    }

    public function create($data)
    {
        $insertMap = [
            'product_name' => $data['product_name'] ?? '',
            'price' => $data['price'] ?? 0,
            'description' => $data['description'] ?? null,
            'image' => $data['image'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'slug' => $data['slug'] ?? null,
            'stock' => $data['stock'] ?? 0,
            'status' => $data['status'] ?? 'active',
            'gallery_images' => $data['gallery_images'] ?? null,
        ];

        $columns = [];
        $values = [];
        $params = [];

        foreach ($insertMap as $column => $value) {
            if ($this->hasColumn($column)) {
                $columns[] = $column;
                $values[] = ':' . $column;
                $params[':' . $column] = $value;
            }
        }

        $query = 'INSERT INTO products (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $values) . ')';
        return $this->query($query, $params);
    }

    // Single product find
    public function find($id)
    {
        $query = "SELECT * FROM products WHERE id = :id";
        $result = $this->query($query, ["id" => $id]);

        return $result[0] ?? null;
    }

    // Update product
    public function update($data)
    {
        $updateMap = [
            'product_name' => $data['product_name'] ?? '',
            'slug' => $data['slug'] ?? null,
            'price' => $data['price'] ?? 0,
            'stock' => $data['stock'] ?? 0,
            'status' => $data['status'] ?? 'active',
            'description' => $data['description'] ?? null,
            'image' => $data['image'] ?? null,
            'gallery_images' => $data['gallery_images'] ?? null,
            'category_id' => $data['category_id'] ?? null,
        ];

        $sets = [];
        $params = [':id' => $data['id'] ?? 0];

        foreach ($updateMap as $column => $value) {
            if ($this->hasColumn($column)) {
                $sets[] = $column . ' = :' . $column;
                $params[':' . $column] = $value;
            }
        }

        $query = 'UPDATE products SET ' . implode(', ', $sets) . ' WHERE id = :id';
        return $this->query($query, $params);
    }

    // Delete product
    public function delete($id)
    {
        $query = "DELETE FROM products WHERE id = :id";
        return $this->query($query, ["id" => $id]);
    }
    public function getAll()
    {
        $stmt = $this->db->query("
        SELECT products.*, categories.category_name 
        FROM products
        LEFT JOIN categories 
        ON products.category_id = categories.id
        ORDER BY products.id DESC
    ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findBySlug($slug)
    {
        if (!$this->hasColumn('slug')) {
            return null;
        }

        $query = "SELECT * FROM products WHERE slug = :slug LIMIT 1";
        $result = $this->query($query, ["slug" => $slug]);

        return $result[0] ?? null;
    }

    public function slugExists($slug, $excludeId = null)
    {
        if (!$this->hasColumn('slug')) {
            return false;
        }

        if ($excludeId !== null) {
            $query = "SELECT COUNT(*) AS total FROM products WHERE slug = :slug AND id != :id";
            $result = $this->query($query, ["slug" => $slug, "id" => $excludeId]);
        } else {
            $query = "SELECT COUNT(*) AS total FROM products WHERE slug = :slug";
            $result = $this->query($query, ["slug" => $slug]);
        }

        return !empty($result) && (int)$result[0]['total'] > 0;
    }
}
