<?php

namespace source\Models\Company;
use source\Models\Company\Employee;

class Seller extends Employee
{
     private $totalSales;

     public function __construct(float $totalSales = null,int $id = null, string $name = null, string $email = null, string $password = null, string $photo = null,  float $hoursWorked = null, float $hourValue = null, )
     {

       $this->totalSales = $totalSales;
       parent::__construct($id, $name, $email, $hoursWorked, $hourValue);

     }

     public function getTotalSales() :? float
     { 
        return $this->totalSales;
     }

     public function setTotalSales(float $totalSales = null)
     {
     }
}