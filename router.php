<?php

function abort(int $status_code = 404)
{
    http_response_code($status_code);
}

function route_(string $uri, array $routes)
{
    if (array_key_exists($uri, $routes)) {
        require $routes[$uri];
    } else {
        abort();
        require "./controllers/index.php";
    }
}


$routes = require("./routes.php");

$uri = parse_url($_SERVER["REQUEST_URI"])['path'];

route_($uri, $routes);
