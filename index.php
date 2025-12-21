<?php 

use core\Router;

include "shutdown.php";
include "autoload.php";


$route = $_GET["route"];

$router = new Router($route);
$router->exec();

?>