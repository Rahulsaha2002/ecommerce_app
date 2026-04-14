<?php
session_start();

define('ROOT_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/core/Model.php';
require_once ROOT_PATH . '/app/core/Router.php';
require_once ROOT_PATH . '/app/core/Session.php';
require_once ROOT_PATH . '/app/core/Auth.php';

$router = new Router();

require_once ROOT_PATH . '/app/routes/web.php';

$router->dispatch();