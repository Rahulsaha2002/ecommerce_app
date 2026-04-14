<?php

require_once ROOT_PATH . '/app/models/Order.php';
require_once ROOT_PATH . '/app/models/User.php';
require_once ROOT_PATH . '/app/models/Product.php';
require_once ROOT_PATH . '/app/core/Auth.php';

class UserController extends Controller
{
    private $orderModel;
    private $userModel;
    private $productModel;

    public function __construct()
    {
        if (!Auth::check()) {
            header('Location: /ecommerce_app/public/login');
            exit();
        }

        $this->orderModel = new Order();
        $this->userModel = new User();
        $this->productModel = new Product();
    }

    private function getWishlistIds()
    {
        $wishlist = $_SESSION['wishlist'] ?? [];

        if (!is_array($wishlist)) {
            return [];
        }

        $ids = [];
        foreach ($wishlist as $key => $item) {
            $productId = 0;

            if (is_array($item)) {
                $productId = (int)($item['product_id'] ?? 0);
                if ($productId <= 0 && is_numeric($key)) {
                    $productId = (int)$key;
                }
            } elseif (is_numeric($item)) {
                $productId = (int)$item;
            } elseif (is_numeric($key)) {
                $productId = (int)$key;
            }

            if ($productId > 0) {
                $ids[$productId] = $productId;
            }
        }

        return array_values($ids);
    }

    private function getWishlistItems()
    {
        $items = [];

        foreach ($this->getWishlistIds() as $productId) {
            $product = $this->productModel->find($productId);
            if ($product) {
                $product['_wishlist_added_at'] = $_SESSION['wishlist'][$productId]['added_at'] ?? null;
                $items[] = $product;
                continue;
            }

            if (isset($_SESSION['wishlist'][$productId])) {
                unset($_SESSION['wishlist'][$productId]);
            }
        }

        return $items;
    }

    private function getCartItems()
    {
        $cart = $_SESSION['cart'] ?? [];

        return is_array($cart) ? $cart : [];
    }

    private function saveCartItems($cart)
    {
        $_SESSION['cart'] = $cart;
    }

    private function addProductToCart($productId, $quantity = 1)
    {
        $product = $this->productModel->find((int)$productId);
        if (!$product) {
            return ['ok' => false, 'message' => 'Product not found.'];
        }

        if (($product['status'] ?? 'active') !== 'active') {
            return ['ok' => false, 'message' => 'This product is not available for order.'];
        }

        $availableStock = max(0, (int)($product['stock'] ?? 0));
        if ($availableStock <= 0) {
            return ['ok' => false, 'message' => 'This product is out of stock.'];
        }

        $cart = $this->getCartItems();
        $quantity = max(1, (int)$quantity);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = min($availableStock, (int)$cart[$productId]['quantity'] + $quantity);
        } else {
            $cart[$productId] = [
                'product_id' => (int)$productId,
                'product_name' => $product['product_name'],
                'price' => (float)$product['price'],
                'quantity' => min($availableStock, $quantity),
                'image' => $product['image'] ?? ''
            ];
        }

        $this->saveCartItems($cart);

        return ['ok' => true, 'message' => 'Product added to cart.'];
    }

    private function transferWishlistToCart($productId = null)
    {
        $wishlistIds = $this->getWishlistIds();
        if ($productId !== null) {
            $wishlistIds = array_values(array_filter($wishlistIds, function ($id) use ($productId) {
                return (int)$id === (int)$productId;
            }));
        }

        $transferred = 0;
        $skipped = 0;
        $messages = [];

        foreach ($wishlistIds as $id) {
            $result = $this->addProductToCart($id, 1);
            if ($result['ok']) {
                $this->removeWishlistItem($id);
                $transferred++;
                continue;
            }

            $skipped++;
            $messages[] = $result['message'];
        }

        return [
            'transferred' => $transferred,
            'skipped' => $skipped,
            'messages' => $messages,
        ];
    }

    private function storeWishlistItem($productId)
    {
        if (!isset($_SESSION['wishlist']) || !is_array($_SESSION['wishlist'])) {
            $_SESSION['wishlist'] = [];
        }

        $_SESSION['wishlist'][(int)$productId] = [
            'product_id' => (int)$productId,
            'added_at' => time(),
        ];
    }

    private function removeWishlistItem($productId)
    {
        if (isset($_SESSION['wishlist']) && is_array($_SESSION['wishlist'])) {
            unset($_SESSION['wishlist'][(int)$productId]);
        }
    }

    private function redirectAfterWishlistAction($fallback = '/ecommerce_app/public/user/wishlist')
    {
        $redirect = trim((string)($_POST['redirect'] ?? ''));

        if ($redirect === '' || strpos($redirect, '/') !== 0) {
            $redirect = $fallback;
        }

        header('Location: ' . $redirect);
        exit();
    }

    /**
     * Display user dashboard
     */
    public function dashboard()
    {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        
        $orders = $this->orderModel->getByUserId($userId);
        $userData = $this->userModel->findById($userId);
        $wishlistItems = $this->getWishlistItems();

        $this->view('user/dashboard', [
            'orders' => $orders,
            'userEmail' => $userData['email'] ?? 'Not Available',
            'wishlistItems' => $wishlistItems,
            'wishlistCount' => count($wishlistItems),
            'title' => 'My Dashboard'
        ]);
    }

    /**
     * Display user's orders page
     */
    public function orders()
    {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        $orders = $this->orderModel->getByUserId($userId);

        $this->view('user/orders', [
            'orders' => $orders,
            'title' => 'My Orders'
        ]);
    }

    /**
     * Display user profile (for future implementation)
     */
    public function profile()
    {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        $userData = $this->userModel->findById($userId);

        $this->view('user/profile', [
            'user' => $userData,
            'title' => 'My Profile'
        ]);
    }

    public function wishlist()
    {
        $wishlistItems = $this->getWishlistItems();
        $wishlistTotal = array_sum(array_map(function ($item) {
            return (float)($item['price'] ?? 0);
        }, $wishlistItems));

        $this->view('user/wishlist', [
            'wishlistItems' => $wishlistItems,
            'wishlistCount' => count($wishlistItems),
            'wishlistTotal' => $wishlistTotal,
            'title' => 'My Wishlist'
        ]);
    }

    public function addWishlist()
    {
        $productId = (int)($_POST['product_id'] ?? 0);

        if ($productId <= 0 || !$this->productModel->find($productId)) {
            \Session::setFlash('error', 'Product not found.');
            $this->redirectAfterWishlistAction('/ecommerce_app/public/');
        }

        $this->storeWishlistItem($productId);
        \Session::setFlash('success', 'Added to wishlist.');

        $this->redirectAfterWishlistAction();
    }

    public function removeWishlist()
    {
        $productId = (int)($_POST['product_id'] ?? 0);

        if ($productId > 0) {
            $this->removeWishlistItem($productId);
            \Session::setFlash('success', 'Removed from wishlist.');
        }

        $this->redirectAfterWishlistAction();
    }

    public function moveWishlistToCart()
    {
        $productId = (int)($_POST['product_id'] ?? 0);
        $result = $this->transferWishlistToCart($productId > 0 ? $productId : null);

        if ($result['transferred'] > 0) {
            \Session::setFlash('success', $result['transferred'] . ' wishlist item(s) moved to cart.');
        } else {
            \Session::setFlash('error', $result['messages'][0] ?? 'No wishlist items could be moved to cart.');
        }

        header('Location: /ecommerce_app/public/cart');
        exit();
    }

    public function checkoutWishlist()
    {
        $productId = (int)($_POST['product_id'] ?? 0);
        $result = $this->transferWishlistToCart($productId > 0 ? $productId : null);

        if ($result['transferred'] <= 0) {
            \Session::setFlash('error', $result['messages'][0] ?? 'No wishlist items could be moved to checkout.');
            header('Location: /ecommerce_app/public/user/wishlist');
            exit();
        }

        if (!empty($result['messages'])) {
            \Session::setFlash('success', $result['transferred'] . ' wishlist item(s) moved to cart.');
        }

        header('Location: /ecommerce_app/public/checkout');
        exit();
    }
}
