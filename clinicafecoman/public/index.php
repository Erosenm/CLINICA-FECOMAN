<?php
//cargar rutas
$routes= require __DIR__.'../routes/web.php';
//metodo path actual
$method= $_SERVER['REQUEST_METHOD'];
$path = parse_url(url: $_SERVER['REQUEST_URI'], component: PHP_URL_PATH);
//buscar coincidencias
foreach($routes as $r) {
    if($r['method'] === $method && $r['path'] === $path) {
        [$controller, $action]= explode( separator: '@', string: $r[$target]);
        require __DIR__.'/..app/controllers' . $controller . '.php';
        $c = new $controller();
        $c ->$action();
        exit;
    }
    }   
//si no hay coincidencias
http_response_code(response_code: 404);
echo "404 not found"
?>