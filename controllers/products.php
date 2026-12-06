<?php

require "./models/Product.php";

$heading = "Products";

$p = new Product();

$products = $p->query();

require "./views/products.view.php";
