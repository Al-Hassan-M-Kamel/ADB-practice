<?php

final class Product
{

    private ?PDO $pdo = null;
    public function __construct()
    {

        $config = require("./config.php");

        $this->pdo = Database::connection($config, "root2", "rootroot");
    }

    public function query()
    {
        $stat = $this->pdo->prepare("SELECT * FROM products");

        $stat->execute();


        return $stat->fetchAll();
    }
}
