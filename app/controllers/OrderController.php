<?php

require_once ROOT_PATH . '/app/models/Order.php';
require_once ROOT_PATH . '/app/core/Auth.php';

class OrderController extends Controller
{
    private $orderModel;

    public function __construct()
    {
        if (!Auth::check()) {
            header('Location: /ecommerce_app/public/login');
            exit();
        }

        $this->orderModel = new Order();
    }

    private function getCart()
    {
        return $_SESSION['cart'] ?? [];
    }

    private function cartTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += ((float)$item['price']) * ((int)$item['quantity']);
        }
        return $total;
    }

    public function checkout()
    {
        $cart = $this->getCart();
        if (empty($cart)) {
            Session::setFlash('error', 'Your cart is empty.');
            header('Location: /ecommerce_app/public/cart');
            exit();
        }

        $prefill = [
            'customer_name' => Auth::user() ?? '',
            'email' => '',
            'phone' => '',
            'shipping_address' => ''
        ];

        $this->view('user/checkout', [
            'cart' => $cart,
            'total' => $this->cartTotal($cart),
            'prefill' => $prefill,
            'title' => 'Checkout'
        ]);
    }

    public function place()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /ecommerce_app/public/checkout');
            exit();
        }

        $cart = $this->getCart();
        if (empty($cart)) {
            Session::setFlash('error', 'Your cart is empty.');
            header('Location: /ecommerce_app/public/cart');
            exit();
        }

        $customerName = trim((string)($_POST['customer_name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $shippingAddress = trim((string)($_POST['shipping_address'] ?? ''));

        if ($customerName === '' || $email === '' || $phone === '' || $shippingAddress === '') {
            Session::setFlash('error', 'Please fill all checkout fields.');
            header('Location: /ecommerce_app/public/checkout');
            exit();
        }

        $items = [];
        foreach ($cart as $row) {
            $items[] = [
                'product_id' => (int)$row['product_id'],
                'quantity' => (int)$row['quantity'],
                'price' => (float)$row['price']
            ];
        }

        $orderId = $this->orderModel->createOrder([
            'user_id' => Auth::check() ? (int)$_SESSION['user_id'] : null,
            'customer_name' => $customerName,
            'email' => $email,
            'phone' => $phone,
            'shipping_address' => $shippingAddress,
            'total_amount' => $this->cartTotal($cart),
            'status' => 'pending'
        ], $items);

        if (!$orderId) {
            Session::setFlash('error', 'Unable to place order. Please try again.');
            header('Location: /ecommerce_app/public/checkout');
            exit();
        }

        unset($_SESSION['cart']);

        header('Location: /ecommerce_app/public/order/success?id=' . $orderId);
        exit();
    }

    public function success()
    {
        $orderId = (int)($_GET['id'] ?? 0);
        if ($orderId <= 0) {
            header('Location: /ecommerce_app/public/');
            exit();
        }

        $order = $this->orderModel->getById($orderId);
        if (!$order) {
            header('Location: /ecommerce_app/public/');
            exit();
        }

        if (Auth::check() && !Auth::isAdmin()) {
            $uid = (int)($_SESSION['user_id'] ?? 0);
            if ((int)($order['user_id'] ?? 0) !== 0 && (int)$order['user_id'] !== $uid) {
                header('Location: /ecommerce_app/public/user/orders');
                exit();
            }
        }

        $items = $this->orderModel->getItemsByOrderId($orderId);

        $this->view('user/order_success', [
            'order' => $order,
            'items' => $items,
            'title' => 'Order Success'
        ]);
    }

    public function index()
    {
        if (!Auth::check()) {
            header('Location: /ecommerce_app/public/login');
            exit();
        }

        $orders = $this->orderModel->getByUserId((int)$_SESSION['user_id']);
        $this->view('user/orders/list', [
            'orders' => $orders,
            'title' => 'My Orders'
        ]);
    }
}
