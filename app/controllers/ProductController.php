<?php
require_once ROOT_PATH . "/app/core/Auth.php";
require_once ROOT_PATH . "/app/models/Product.php";
require_once ROOT_PATH . "/app/models/Category.php";

class ProductController extends Controller
{
    private $productModel;
    private $categoryModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    private function requireAdmin()
    {
        if (!Auth::check() || !Auth::isAdmin()) {
            header("Location: /ecommerce_app/public/login");
            exit();
        }
    }

    private function requireLogin()
    {
        if (!Auth::check()) {
            header("Location: /ecommerce_app/public/login");
            exit();
        }
    }

    private function saveUploadedImage($fieldName = 'image')
    {
        if (empty($_FILES[$fieldName]['name']) || ($_FILES[$fieldName]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return '';
        }

        $uploadDir = ROOT_PATH . "/public/uploads";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $originalName = basename($_FILES[$fieldName]['name']);
        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);
        $imageName = time() . "_" . $safeName;

        $saved = move_uploaded_file(
            $_FILES[$fieldName]['tmp_name'],
            $uploadDir . "/" . $imageName
        );

        return $saved ? $imageName : '';
    }

    private function saveUploadedImages($fieldName = 'gallery_images')
    {
        if (empty($_FILES[$fieldName]['name']) || !is_array($_FILES[$fieldName]['name'])) {
            return [];
        }

        $uploadDir = ROOT_PATH . "/public/uploads";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $savedFiles = [];
        foreach ($_FILES[$fieldName]['name'] as $idx => $name) {
            if (empty($name)) {
                continue;
            }

            $error = $_FILES[$fieldName]['error'][$idx] ?? UPLOAD_ERR_NO_FILE;
            $tmpName = $_FILES[$fieldName]['tmp_name'][$idx] ?? '';
            if ($error !== UPLOAD_ERR_OK || $tmpName === '') {
                continue;
            }

            $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($name));
            $newName = time() . '_' . $idx . '_' . $safeName;

            if (move_uploaded_file($tmpName, $uploadDir . '/' . $newName)) {
                $savedFiles[] = $newName;
            }
        }

        return $savedFiles;
    }

    private function slugify($text)
    {
        $slug = strtolower(trim((string)$text));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        return $slug !== '' ? $slug : 'product';
    }

    private function makeUniqueSlug($rawSlug, $name, $excludeId = null)
    {
        $base = $this->slugify($rawSlug !== '' ? $rawSlug : $name);
        $slug = $base;
        $counter = 2;

        while ($this->productModel->slugExists($slug, $excludeId)) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function decodeGallery($json)
    {
        $decoded = json_decode((string)$json, true);
        if (!is_array($decoded)) {
            return [];
        }

        $files = [];
        foreach ($decoded as $file) {
            $name = basename(trim((string)$file));
            if ($name !== '') {
                $files[] = $name;
            }
        }

        return array_values(array_unique($files));
    }

    // Public shop method for homepage
    public function shop()
    {
        $this->requireLogin();
        $products = $this->productModel->getAll();
        $wishlistIds = array_keys(array_filter($_SESSION['wishlist'] ?? [], function ($item) {
            return is_array($item) && (int)($item['product_id'] ?? 0) > 0;
        }));
        $wishlistIds = array_map('intval', $wishlistIds);

        $searchQuery = trim((string)($_GET['q'] ?? ''));
        if ($searchQuery !== '') {
            $products = array_values(array_filter($products, function ($product) use ($searchQuery) {
                $name = (string)($product['product_name'] ?? '');
                $description = (string)($product['description'] ?? '');
                $category = (string)($product['category_name'] ?? '');

                return stripos($name, $searchQuery) !== false
                    || stripos($description, $searchQuery) !== false
                    || stripos($category, $searchQuery) !== false;
            }));
        }

        $this->view("user/home", [
            "products" => $products,
            "searchQuery" => $searchQuery,
            "wishlistIds" => $wishlistIds
        ]);
    }

    public function index()
    {
        $this->requireAdmin();
        $products = $this->productModel->getAll();

        $this->view("admin/products/list", [
            "products" => $products
        ]);
    }

    // Show Add Form
    public function create()
    {
        $this->requireAdmin();
        $categories = $this->categoryModel->getAll();
        
        $this->view("admin/products/add", [
            "categories" => $categories
        ]);
    }

    // Save Product
    public function store()
    {
        $this->requireAdmin();
        $imageName = $this->saveUploadedImage('image');
        $galleryFiles = $this->saveUploadedImages('gallery_images');
        $slug = $this->makeUniqueSlug(trim((string)($_POST['slug'] ?? '')), trim((string)($_POST['name'] ?? '')));
        $status = (($_POST['status'] ?? 'active') === 'draft') ? 'draft' : 'active';
        $stock = max(0, (int)($_POST['stock'] ?? 0));

        $this->productModel->create([
            "product_name" => $_POST['name'],
            "slug" => $slug,
            "price" => $_POST['price'],
            "stock" => $stock,
            "status" => $status,
            "description" => $_POST['description'],
            "image" => $imageName,
            "gallery_images" => json_encode($galleryFiles),
            "category_id" => $_POST['category_id'] ?? null
        ]);

        header("Location: /ecommerce_app/public/admin/products");
        exit();
    }

    public function edit()
    {
        $this->requireAdmin();
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: /ecommerce_app/public/admin/products");
            exit();
        }

        $product = $this->productModel->find($id);
        $categories = $this->categoryModel->getAll();

        $this->view("admin/products/edit", [
            "product" => $product,
            "categories" => $categories
        ]);
    }

    public function update()
    {
        $this->requireAdmin();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            header("Location: /ecommerce_app/public/admin/products");
            exit();
        }

        $existingProduct = $this->productModel->find($id);
        if (!$existingProduct) {
            header("Location: /ecommerce_app/public/admin/products");
            exit();
        }

        $imageName = $existingProduct['image'] ?? '';
        $newImage = $this->saveUploadedImage('image');
        if ($newImage !== '') {
            $imageName = $newImage;
        }

        $existingGallery = $this->decodeGallery($existingProduct['gallery_images'] ?? '');
        $newGallery = $this->saveUploadedImages('gallery_images');
        $galleryFiles = array_values(array_unique(array_merge($existingGallery, $newGallery)));

        $slug = $this->makeUniqueSlug(
            trim((string)($_POST['slug'] ?? '')),
            trim((string)($_POST['name'] ?? '')),
            $id
        );
        $status = (($_POST['status'] ?? 'active') === 'draft') ? 'draft' : 'active';
        $stock = max(0, (int)($_POST['stock'] ?? 0));

        $this->productModel->update([
            "id" => $id,
            "product_name" => $_POST['name'],
            "slug" => $slug,
            "price" => $_POST['price'],
            "stock" => $stock,
            "status" => $status,
            "description" => $_POST['description'],
            "image" => $imageName,
            "gallery_images" => json_encode($galleryFiles),
            "category_id" => $_POST['category_id'] ?? null
        ]);

        header("Location: /ecommerce_app/public/admin/products");
        exit();
    }

    public function delete()
    {
        $this->requireAdmin();
        $id = $_GET['id'] ?? null;

        if ($id) {
            $this->productModel->delete($id);
        }

        header("Location: /ecommerce_app/public/admin/products");
        exit();
    }
}
