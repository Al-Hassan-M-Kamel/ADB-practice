<?php

function dd(mixed $value)
{
    echo "<pre>";

    var_dump($value);

    echo "</pre>";


    die();
}

function urls(string $uri)
{
    return $_SERVER["REQUEST_URI"] === $uri;
}



function submit_order(int $cust_id, int $prod_id, int $quantity): int
{
    $config = require("./config.php");

    $pdo = Database::connection($config, "root2", "rootroot");

    $stat = $pdo->prepare("CALL sp_submitOrder(?, ?, ?, @oid)");

    $stat->execute([$cust_id, $prod_id, $quantity]);
    $stat->closeCursor();

    return (int) $pdo->query("SELECT @oid;")->fetchColumn();
}
