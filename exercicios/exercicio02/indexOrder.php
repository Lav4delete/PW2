<?php

require __DIR__ . "/../../source/autoload.php";

use source\Models\Order; // chamando a classe 

$order1 = new Order(1, "Lavinia", 100);

$order1 -> show();
$order1 -> addFee(5);
$order1 -> show();

// primeiro teste

$order2 = new Order(2, "Lara", 500);

$order2 -> show();
$order2 -> addFee(10);
$order2 -> show();

