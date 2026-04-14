<?php
require_once ROOT_PATH . "/app/core/Auth.php";
require_once ROOT_PATH . "/app/models/Product.php";
require_once ROOT_PATH . "/app/models/Order.php";
require_once ROOT_PATH . "/app/models/User.php";

class AdminController extends \Controller
{

    public function __construct()
    {
        if (!\Auth::check() || !\Auth::isAdmin()) {
            header("Location: /ecommerce_app/public/login");
            exit();
        }
    }

    public function dashboard()
    {
        $productModel = new \Product();
        $orderModel   = new \Order();
        $userModel    = new \User();

        $allProducts = $productModel->getAll();
        $allOrders   = $orderModel->getAll();
        $allUsers    = $userModel->getAll();

        // --- Products stats ---
        $totalProducts   = count($allProducts);
        $activeProducts  = count(array_filter($allProducts, fn($p) => ($p['status'] ?? 'active') === 'active'));
        $lowStockProducts = count(array_filter($allProducts, fn($p) => (int)($p['stock'] ?? 0) <= 5));

        // --- Orders stats ---
        $totalOrders     = count($allOrders);
        $totalRevenue    = array_sum(array_column($allOrders, 'total_amount'));
        $pendingOrders   = count(array_filter($allOrders, fn($o) => strtolower((string)($o['status'] ?? '')) === 'pending'));
        $processingOrders = count(array_filter($allOrders, fn($o) => strtolower((string)($o['status'] ?? '')) === 'processing'));
        $shippedOrders   = count(array_filter($allOrders, fn($o) => strtolower((string)($o['status'] ?? '')) === 'shipped'));
        $deliveredOrders = count(array_filter($allOrders, fn($o) => strtolower((string)($o['status'] ?? '')) === 'delivered'));

        // --- Users stats ---
        $totalUsers = count($allUsers);

        // --- Recent orders (last 5) ---
        $recentOrders = array_slice($allOrders, 0, 5);

        // --- Recent products (last 5) ---
        $recentProducts = array_slice($allProducts, 0, 5);

        $this->view("admin/dashboard", [
            'totalProducts'    => $totalProducts,
            'activeProducts'   => $activeProducts,
            'lowStockProducts' => $lowStockProducts,
            'totalOrders'      => $totalOrders,
            'totalRevenue'     => $totalRevenue,
            'pendingOrders'    => $pendingOrders,
            'processingOrders' => $processingOrders,
            'shippedOrders'    => $shippedOrders,
            'deliveredOrders'  => $deliveredOrders,
            'totalUsers'       => $totalUsers,
            'recentOrders'     => $recentOrders,
            'recentProducts'   => $recentProducts,
        ]);
    }
}