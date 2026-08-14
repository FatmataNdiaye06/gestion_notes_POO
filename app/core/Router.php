<?php

class Router{
    public array $routes;
    public string $url;

    public function __construct(){
        $this->routes = [
            '/'=>[
                'controller'=>'NotesController',
                'action'=>'dashboardNotes'
            ],
            '/search'=>[
                'controller'=>'NotesController',
                'action'=>'dashboardNotes'
            ],
            '/login'=>[
                'controller'=>'AuthController',
                'action'=>'login'
            ],
            '/logout'=>[
                'controller'=>'AuthController',
                'action'=>'logout'
            ]
        ];
    }

    public function parseUrl():string{
        $uri = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
        $this->url=$uri;
        return $this->url;
    }

    public function verifierUri(string $uri):array{
        return $this->routes[$uri] ?? [];      
    }

    public function fileExist(string $controller){
        if(file_exists(PATHBASE."/app/controllers/".$controller.".php")){
        require_once(PATHBASE."/app/controllers/".$controller.".php");

        }
    }
    public function fonctionExist(string $action){
         if(function_exists($action)){
            $action();
        }
    }
        
}

$uri= new Router();
$urlSaisie = $uri->parseUrl(); 
$routeTrouvee = $uri->verifierUri($urlSaisie); 

if(empty($routeTrouvee)){
    $routeTrouvee="/";
}

$controller=$routeTrouvee['controller'];
$action=$routeTrouvee['action'];


$uri->fileExist($controller);
$uri->fileExist($file);