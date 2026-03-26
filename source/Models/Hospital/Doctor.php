<?php

namespace source\Models\Hospital;
use source\Models\User;

class Doctor extends User{

    private $crm;
    private $specialty;

    public function __construct (int $id = null, string $name = null, string $email = null, string $password = null, string $photo = null, string $crm = null, string $specialty = null)
    {

        parent::__construct($id, $name, $email, $password, $photo);
        $this->crm = $crm;
        $this->specialty = $specialty;
    
    }

    public function getCrm() :? string
    {
        return $this->crm;
    }

    public function setCrm(string $crm = null)
    {
        $this->Crm = $crm;
    }

    public function getSpecialty() :? string 
    {
        return $this->specialty;
    }

    public function setSpecialty(string $specialty = null)
    {
        $this->specialty = $specialty;
    }


    public function show() : void 
    {
        echo "<br>Médico: # {$this->id} - Nome: {$this->name}
              Email: {$this->email}
              CRM: {$this->crm}
              Especialidade: {$this->specialty}";
    }


}