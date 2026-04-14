<?php

class Auth
{
    public static function check()
    {
        return isset($_SESSION['user_id']);
    }

    public static function role()
    {
        return $_SESSION['user_role'] ?? null;
    }

    public static function user()
    {
        return $_SESSION['user_name'] ?? null;
    }

    public static function isAdmin()
    {
        return self::role() === 'admin';
    }
}