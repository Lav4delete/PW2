<?php

namespace source\Models;

class Employee 
{

    private $id;
    private $name;
    private $salary;

    public function __construct(int $id = null, string $name = null, float $salary = null){
        $this->id = $id;
        $this->name = $name;
        $this->salary = $salary;
    }

    public function getId() :? int{
        
        return $this->id;

    }

    public function setId(int $id = null){
        
        $this->id = $id;

    }

    public function getName() :? string {

        return $this->name;

    }

    public function setName(string $name = null){

        $this->name = $name; 

    }

    public function getSalary() :? float{

        return $this->salary;

    }

    public function setSalary(float $salary = null){

        $this->salary = $salary;

    }


    public function raise(int $percent) : void {

        $add = $this->salary * ($percent/100);
        $value = $this->salary + $add;
        $this->salary = $value; 

    }

    public function show() : void {

        $specific = number_format($this->salary, 2, ",", "."); 
        echo "Funcionário: {$this->id} - Nome: {$this->name} - Salário: R$ {$specific}";


    }



}