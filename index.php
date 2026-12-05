<?php

    require "./functions.php";

    require "./router.php";


    $routes = require ("./routes.php");

    $uri = parse_url($_SERVER["REQUEST_URI"])['path'];

    route_($uri, $routes);
    

?>