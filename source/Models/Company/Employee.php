<?php

namespace source\Models\Company;
use source\Models\User;

class Employee extends User
{

    private $hoursWorked;
    private $hourValue;
    private $salary;

    public function __construct(float $hoursWorked = null, float $hourValue = null, int $id = null, string $name = null, string $email = null, string $password = null, string $photo = null)
    {

        parent::__construct( $id, $name, $email, $password, $photo);
        $this->hoursWorked = $hoursWorked;
        $this->hourValue = $hourValue;

    }

    public function getHoursWorked() :? float 
    {
        return $this->hoursWorked;
    }

    public function setHoursWorked(float $hoursWorked = null)
    {
        $this->hoursWorked = $hoursWorked;
    }

    public function getHourValue() :? float 
    {
        return $this->hourValue;
    }

    public function setHourValue(float $hourValue = null)
    {
        $this->hourValue = $hourValue;
    }


    public function calculateSalary() : void
    {
        $this->salary = $this->hoursWorked * $this->hourValue;
    }

    public function show() : void
    {
        echo "Funcionário: #{$this->id} - Nome: {$this->name}<br>
            Email: {$this->email}<br>
            Horas Trabalhadas: {$this->hoursWorked}<br>
            Valor da Hora: R$ {$this->hourValue}<br>
            Salário: R$ {$this->salary}";
    }

}