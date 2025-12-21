<?php

namespace core;

class Router 
{
    protected string $route;
    public function __construct(string $route) {
        $this->route = $route;
    }
    public function exec(){
        header("Content-type: application/json");
        $response = [
            "route" => $this->route,
        ];
        echo json_encode($response);
    }
}

?>