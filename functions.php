<?php

    function dd(mixed $value){
        echo "<pre>";

        var_dump($value);

        echo "</pre>";


        die();
    }

    function urls(string $uri){
        return $_SERVER["REQUEST_URI"] === $uri;
    }

?>