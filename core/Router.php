<?php

namespace core;

class Router 
{
    protected string $route;
    public function __construct(string $route) {
        $this->route = $route;
    }
    public function exec(){
        $parts = explode("/", $this->route);
        
        if($parts[0] == '')
            $parts[0] = 'site';
        if(sizeof($parts) == 1 || $parts[1] == '')
            $parts[1] = 'index';        

        $controllerName = $parts[0];
        $actionName = $parts[1];
        $controllerClass = "controllers\\".ucfirst($controllerName)."Controller";
        $actionMethod = "action".ucfirst($actionName);

        if(
            !class_exists($controllerClass) || 
            !method_exists($controllerClass, $actionMethod)
        ) {
            echo '404 Page not found';
            die;
        }

        $controller = new $controllerClass();
        $controller->$actionMethod();

        
    }
}

?>