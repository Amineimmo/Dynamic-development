<?php

require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Models/UserModel.php';
require_once __DIR__ . '/../app/Controllers/UserController.php';
require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../config/config.php';

session_start();

$routes = require __DIR__ . '/../config/routes.php';
$router = new Router($routes);
$router->dispatch();