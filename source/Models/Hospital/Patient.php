<?php

namespace source\Models\Hospital;

use source\Models\User;

class Patient extends User{

    private $birthDate;
    private $medicalRecord;

    public function __construct( int $id = null, string $name=null, string $email=null, string $birthDate = null, string $medicalRecord = null)
    {
        parent:: __construct($id, $name, $email);
        $this->birthDate = $birthDate;
        $this->medicalRecord = $medicalRecord;

    }

    public function getBirthDate() :? string{

        return $this->BirthDate;

    }

    public function setBirthDate(string $birthDate = null){

        $this->birthDate = $birthDate;

    }

    public function getMedicalRecord() :? string {

        return $this->medicalRecord;

    }

    public function setMedicalRecord(string $medicalRecord = null){

        $this->medicalRecord = $medicalRecord;

    } 

    public function show() : void {

        echo"<br> Paciente: # {$this->id} - Nome: {$this->name}
              Email: {$this->email}
              Data de Nascimento: {$this->birthDate}
              Prontuário: {$this->medicalRecord}
        ";
    }


}