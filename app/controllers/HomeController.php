<?php

class HomeController extends Controller
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            die("You are not logged in.");
        }

        echo "Welcome " . $_SESSION['user_name'];
        echo "<br>Role: " . $_SESSION['user_role'];
        echo "<br><a href='/ecommerce_app/public/logout'>Logout</a>";
    }
}