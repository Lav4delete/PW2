<?php


require __DIR__ . "/../../source/autoload.php";

use source\Models\Company\Employee;
use source\Models\Company\Seller;
use source\Models\Company\Manager;

$employee = new Employee(id:1, name:"lavínia", email:"lav@gmail.com", hoursWorked:1000.0, hourValue:50.0 );

$employee->calculateSalary();
$employee->show();