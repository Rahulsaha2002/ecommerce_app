<?php

require_once ROOT_PATH . '/app/core/Auth.php';
require_once ROOT_PATH . '/app/models/User.php';

class AdminUserController extends \Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new \User();

        if (!\Auth::check() || !\Auth::isAdmin()) {
            header('Location: /ecommerce_app/public/login');
            exit();
        }
    }

    public function index()
    {
        $users = $this->userModel->getAll();

        $this->view('admin/users/list', [
            'users' => $users,
            'title' => 'Users'
        ]);
    }
}
