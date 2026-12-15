<?php
    class Router{
        private array $routes;
        public function __construct(array $routes){
            $this->routes = $routes;
        }
        public function dispatch(): void{
            $method = $_SERVER['REQUEST_METHOD'];
            $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            if(isset($this->routes[$method][$path])){
                [$UserController, $action] = $this->routes[$method][$path];
                $controller = new $UserController();
                $controller->$action();
            }
            else {
                http_response_code(404);
                echo "Page not found";
            }
        }
    }
?>