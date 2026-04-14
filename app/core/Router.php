<?php

class Router
{
    private $routes = [];

    public function get($uri, $action)
    {
        $this->routes['GET'][$uri] = $action;
    }

    public function post($uri, $action)
    {
        $this->routes['POST'][$uri] = $action;
    }

    public function dispatch()
    {
        $url = $_GET['url'] ?? '/';
        $url = '/' . trim($url, '/');

        $method = $_SERVER['REQUEST_METHOD'];

        if (isset($this->routes[$method][$url])) {

            $action = $this->routes[$method][$url];

            list($controllerName, $methodName) = explode('@', $action);

            require_once ROOT_PATH . "/app/controllers/$controllerName.php";

            $controller = new $controllerName();

            $controller->$methodName();

        } else {
            echo "404 Page Not Found";
        }
    }
}