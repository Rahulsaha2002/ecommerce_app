<?php

require_once ROOT_PATH . "/app/models/User.php";

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            $user = $this->userModel->findByEmail($email);

            // User not found
            if (!$user) {

                Session::setFlash("error", "User not found");
                header("Location: /ecommerce_app/public/login");
                exit();
            }

            // Wrong password
            if (!password_verify($password, $user['password'])) {

                Session::setFlash("error", "Invalid password");
                header("Location: /ecommerce_app/public/login");
                exit();
            }

            // Login success
            // Login success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            Session::setFlash("success", "Login successful");

            // Role check
            if ($user['role'] === 'admin') {

                header("Location: /ecommerce_app/public/admin/dashboard");
            } else {

                header("Location: /ecommerce_app/public/");
            }

            exit();
        } else {

            $this->view("auth/login");
        }
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            // Validation
            if (empty($name)) {
                Session::setFlash("error", "Name is required");
                header("Location: /ecommerce_app/public/register");
                exit();
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Session::setFlash("error", "Email must be valid");
                header("Location: /ecommerce_app/public/register");
                exit();
            }

            if (strlen($password) < 6) {
                Session::setFlash("error", "Password must be 6 characters");
                header("Location: /ecommerce_app/public/register");
                exit();
            }

            // Check email exists
            $existingUser = $this->userModel->findByEmail($email);

            if ($existingUser) {
                Session::setFlash("error", "Email already exists");
                header("Location: /ecommerce_app/public/register");
                exit();
            }

            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Save user
            $this->userModel->create([
                'name' => $name,
                'email' => $email,
                'password' => $hashedPassword
            ]);

            Session::setFlash("success", "Registration successful");

            header("Location: /ecommerce_app/public/login");
            exit();
        } else {

            $this->view("auth/register");
        }
    }

    public function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        header("Location: /ecommerce_app/public/");
        exit();
    }
}
