<?php

namespace Routes;

use App\controllers\TestController;


class Routes
{
    public array $routes = [
        'GET' => [
            "/test" => [
                "class" => TestController::class,
                "action" => "testHello",
                "middleware" => null
            ]
        ],
        'POST' => []
    ];


    private string $url;


    function __construct()
    {
        $this->url = $_SERVER["REQUEST_URI"];
    }


    function processRequest()
    {
        switch ($_SERVER['REQUEST_METHOD']) {
            case "GET":
                $this->processGetRequest();
                break;
            case "POST":
                //        processPostRequest();
                break;
        }
    }


  function processGetRequest()
{
    $routes = $this->routes['GET'];
    
    if (array_key_exists($this->url, $routes)) {
        
        $handler = $routes[$this->url];
        $controllerClass = $handler['class'];
        $action = $handler['action'];
        
       
        if (!isset($controllerClass) || $controllerClass === null) {
            http_response_code(404);
            echo "404 - Controller não encontrado";
            return;
        }
        
        
        if (!isset($action) || $action === null) {
            http_response_code(404);
            echo "404 - Action não encontrada";
            return;
        }
        
        
        $middleware = $handler['middleware'];
        if (isset($middleware) && $middleware !== null) {
            call_user_func($middleware);
        }
        
        
        $controller = new $controllerClass();
        call_user_func([$controller, $action]);
    } else {
        http_response_code(404);
        echo "404 - Rota não encontrada";
    }
}

}
