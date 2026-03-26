<?php

require __DIR__ . "/../../source/autoload.php";
//require __DIR__ . "/../../source/Models/Product.php";
//require __DIR__ . "/../../source/Models/User.php";

use source\Models\Product; // chamando a classe 
use source\Models\User;

//$user = new user();
$product1 = new Product(1, "Hamburguer", 100);
$product2 = new Product(2, "Bolo", 100);

$product1 -> show();

$product2 -> discount(10);
$product2 -> show();