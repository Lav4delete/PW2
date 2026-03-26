<?php


require __DIR__ . "/../../source/autoload.php";


use source\Models\Math\PythagoreanTheorem;
use sourse\Models\Math\Bhaskara;

$teorema1 = new PythagoreanTheorem(5.0 ,12.0,13.0);
$teorema2 = new PythagoreanTheorem(3.0, 4.0, 5.0);

$teorema1->calculate();
$teorema1->show();

$teorema2->calculate();
$teorema2->show();

$bhaskara = new Bhaskara();


