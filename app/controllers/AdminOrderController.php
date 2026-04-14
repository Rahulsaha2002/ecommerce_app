<?php

require_once ROOT_PATH . '/app/models/Order.php';
require_once ROOT_PATH . '/app/models/Product.php';
require_once ROOT_PATH . '/app/core/Auth.php';

class AdminOrderController extends \Controller
{
    private $orderModel;
    private $productModel;

    public function __construct()
    {
        $this->orderModel = new \Order();
        $this->productModel = new \Product();

        if (!\Auth::check() || !\Auth::isAdmin()) {
            header('Location: /ecommerce_app/public/login');
            exit();
        }
    }

    public function index()
    {
        $orders = $this->orderModel->getAll();
        $this->view('admin/orders/list', [
            'orders' => $orders,
            'title' => 'Orders Management'
        ]);
    }

    public function show()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: /ecommerce_app/public/admin/orders');
            exit();
        }

        $order = $this->orderModel->getById($id);
        if (!$order) {
            \Session::setFlash('error', 'Order not found.');
            header('Location: /ecommerce_app/public/admin/orders');
            exit();
        }

        $items = $this->orderModel->getItemsByOrderId($id);

        $this->view('admin/orders/view', [
            'order' => $order,
            'items' => $items,
            'title' => 'Order Details'
        ]);
    }

    public function create()
    {
        $products = $this->productModel->getAll();

        $this->view('admin/orders/create', [
            'products' => $products,
            'title' => 'Create Order'
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /ecommerce_app/public/admin/orders/create');
            exit();
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));
        $customerName = trim((string)($_POST['customer_name'] ?? 'Guest'));
        $email = trim((string)($_POST['email'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $shippingAddress = trim((string)($_POST['shipping_address'] ?? ''));

        if ($productId <= 0) {
            \Session::setFlash('error', 'Please select a product.');
            header('Location: /ecommerce_app/public/admin/orders/create');
            exit();
        }

        $product = $this->productModel->find($productId);
        if (!$product) {
            \Session::setFlash('error', 'Selected product not found.');
            header('Location: /ecommerce_app/public/admin/orders/create');
            exit();
        }

        $stock = max(0, (int)($product['stock'] ?? 0));
        if ($stock < $quantity) {
            \Session::setFlash('error', 'Insufficient stock for selected quantity.');
            header('Location: /ecommerce_app/public/admin/orders/create');
            exit();
        }

        $unitPrice = (float)($product['price'] ?? 0);
        $total = $unitPrice * $quantity;

        $orderId = $this->orderModel->createOrder([
            'user_id' => null,
            'customer_name' => $customerName,
            'email' => $email,
            'phone' => $phone,
            'shipping_address' => $shippingAddress,
            'total_amount' => $total,
            'status' => 'pending'
        ], [[
            'product_id' => $productId,
            'quantity' => $quantity,
            'price' => $unitPrice
        ]]);

        if (!$orderId) {
            \Session::setFlash('error', 'Failed to create order.');
            header('Location: /ecommerce_app/public/admin/orders/create');
            exit();
        }

        \Session::setFlash('success', 'Order created successfully.');
        header('Location: /ecommerce_app/public/admin/orders/view?id=' . $orderId);
        exit();
    }

    public function delete()
    {
        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            \Session::setFlash('error', 'Invalid order id.');
            header('Location: /ecommerce_app/public/admin/orders');
            exit();
        }

        if ($this->orderModel->deleteOrder($id)) {
            \Session::setFlash('success', 'Order deleted successfully.');
        } else {
            \Session::setFlash('error', 'Failed to delete order.');
        }

        header('Location: /ecommerce_app/public/admin/orders');
        exit();
    }

    public function updateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /ecommerce_app/public/admin/orders');
            exit();
        }

        $id = (int)($_POST['order_id'] ?? 0);
        $status = trim((string)($_POST['status'] ?? ''));
        $allowed = ['pending', 'processing', 'shipped', 'delivered'];

        if ($id <= 0 || !in_array($status, $allowed, true)) {
            \Session::setFlash('error', 'Invalid order update request.');
            header('Location: /ecommerce_app/public/admin/orders');
            exit();
        }

        if ($this->orderModel->updateStatus($id, $status)) {
            \Session::setFlash('success', 'Order status updated successfully.');
        } else {
            \Session::setFlash('error', 'Failed to update order status.');
        }

        header('Location: /ecommerce_app/public/admin/orders/view?id=' . $id);
        exit();
    }
}
