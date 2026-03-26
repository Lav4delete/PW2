<?php

require __DIR__ . "/../../source/autoload.php";

use source\Models\Employee;

$funcionario = new Employee(1, "Julia", 1600);


echo "<h1>Antes de receber o valor percentual de reajuste</h1> ";
$funcionario->show();

echo "<br><h1>Depois de receber o valor percentual de reajuste</h1>";
$funcionario->raise(50);
$funcionario->show();
