<?php

require_once ROOT_PATH . '/app/models/Product.php';
require_once ROOT_PATH . '/app/core/Auth.php';

class CartController extends Controller
{
    private $productModel;

    public function __construct()
    {
        if (!Auth::check()) {
            header('Location: /ecommerce_app/public/login');
            exit();
        }

        $this->productModel = new Product();
    }

    private function getCart()
    {
        return $_SESSION['cart'] ?? [];
    }

    private function saveCart($cart)
    {
        $_SESSION['cart'] = $cart;
    }

    public function index()
    {
        $cart = $this->getCart();
        $total = 0;

        foreach ($cart as $item) {
            $total += ((float)$item['price']) * ((int)$item['quantity']);
        }

        $this->view('user/cart/index', [
            'cart' => $cart,
            'total' => $total,
            'title' => 'Your Cart'
        ]);
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /ecommerce_app/public/');
            exit();
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));

        $product = $this->productModel->find($productId);
        if (!$product) {
            Session::setFlash('error', 'Product not found.');
            header('Location: /ecommerce_app/public/');
            exit();
        }

        if (($product['status'] ?? 'active') !== 'active') {
            Session::setFlash('error', 'This product is not available for order.');
            header('Location: /ecommerce_app/public/');
            exit();
        }

        $availableStock = max(0, (int)($product['stock'] ?? 0));
        if ($availableStock <= 0) {
            Session::setFlash('error', 'This product is out of stock.');
            header('Location: /ecommerce_app/public/');
            exit();
        }

        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = min($availableStock, $cart[$productId]['quantity'] + $quantity);
        } else {
            $cart[$productId] = [
                'product_id' => $productId,
                'product_name' => $product['product_name'],
                'price' => (float)$product['price'],
                'quantity' => min($availableStock, $quantity),
                'image' => $product['image'] ?? ''
            ];
        }

        $this->saveCart($cart);
        Session::setFlash('success', 'Product added to cart.');

        header('Location: /ecommerce_app/public/cart');
        exit();
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /ecommerce_app/public/cart');
            exit();
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);

        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId]['quantity'] = $quantity;
            }
            $this->saveCart($cart);
        }

        header('Location: /ecommerce_app/public/cart');
        exit();
    }

    public function remove()
    {
        $productId = (int)($_GET['id'] ?? 0);
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            $this->saveCart($cart);
        }

        header('Location: /ecommerce_app/public/cart');
        exit();
    }

    public function clear()
    {
        unset($_SESSION['cart']);
        header('Location: /ecommerce_app/public/cart');
        exit();
    }
}
