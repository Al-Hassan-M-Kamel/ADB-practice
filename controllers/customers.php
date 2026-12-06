<?php

require "./models/Customer.php";

$heading = "Customers";

$c = new Customer();

$customers = $c->query();

require "./views/customers.view.php";
