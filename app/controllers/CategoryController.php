<?php

require_once ROOT_PATH . "/app/models/Category.php";

class CategoryController extends Controller
{
    private $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        $categories = $this->categoryModel->getAll();

        $this->view("admin/categories/list", [
            "categories" => $categories
        ]);
    }

    public function create()
    {
        $this->view("admin/categories/add");
    }

    public function store()
    {
        // Validate input
        if (empty($_POST['category_name'])) {
            $_SESSION['error'] = "Category name is required";
            header("Location: /ecommerce_app/public/admin/categories/create");
            exit();
        }

        // Check if category already exists
        if ($this->categoryModel->findByName($_POST['category_name'])) {
            $_SESSION['error'] = "Category already exists";
            header("Location: /ecommerce_app/public/admin/categories/create");
            exit();
        }

        try {
            $this->categoryModel->create([
                "category_name" => trim($_POST['category_name'])
            ]);
            $_SESSION['success'] = "Category added successfully";
        } catch (Exception $e) {
            $_SESSION['error'] = "Failed to add category";
        }

        header("Location: /ecommerce_app/public/admin/categories");
        exit();
    }

    public function edit()
    {
        if (empty($_GET['id'])) {
            $_SESSION['error'] = "Category ID is required";
            header("Location: /ecommerce_app/public/admin/categories");
            exit();
        }

        $id = $_GET['id'];
        $category = $this->categoryModel->find($id);

        if (!$category) {
            $_SESSION['error'] = "Category not found";
            header("Location: /ecommerce_app/public/admin/categories");
            exit();
        }

        $this->view("admin/categories/edit", [
            "category" => $category
        ]);
    }

    public function update()
    {
        // Validate input
        if (empty($_POST['category_name']) || empty($_POST['id'])) {
            $_SESSION['error'] = "Category name and ID are required";
            header("Location: /ecommerce_app/public/admin/categories/edit?id=" . $_POST['id']);
            exit();
        }

        // Check if another category with same name exists
        $existingCategory = $this->categoryModel->findByName($_POST['category_name']);
        if ($existingCategory && $existingCategory['id'] != $_POST['id']) {
            $_SESSION['error'] = "Category name already exists";
            header("Location: /ecommerce_app/public/admin/categories/edit?id=" . $_POST['id']);
            exit();
        }

        try {
            $this->categoryModel->update([
                "id" => $_POST['id'],
                "category_name" => trim($_POST['category_name'])
            ]);
            $_SESSION['success'] = "Category updated successfully";
        } catch (Exception $e) {
            $_SESSION['error'] = "Failed to update category";
        }

        header("Location: /ecommerce_app/public/admin/categories");
        exit();
    }

    public function delete()
    {
        if (empty($_GET['id'])) {
            $_SESSION['error'] = "Category ID is required";
            header("Location: /ecommerce_app/public/admin/categories");
            exit();
        }

        $id = $_GET['id'];

        // Check if category exists
        if (!$this->categoryModel->find($id)) {
            $_SESSION['error'] = "Category not found";
            header("Location: /ecommerce_app/public/admin/categories");
            exit();
        }

        try {
            $this->categoryModel->delete($id);
            $_SESSION['success'] = "Category deleted successfully";
        } catch (Exception $e) {
            $_SESSION['error'] = "Failed to delete category";
        }

        header("Location: /ecommerce_app/public/admin/categories");
        exit();
    }
}