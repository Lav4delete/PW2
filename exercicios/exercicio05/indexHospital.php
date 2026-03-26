<?php

require __DIR__ . "/../../source/autoload.php";

use source\Models\Hospital\Patient;
use source\Models\Hospital\Doctor;

$patientOne = new Patient(1, "lavinia", "lav@gmail.com", "06/03/2009", "nausea");
$patientTwo = new Patient(2, "gabriela", "gab@gmail.com", "14/03/2009", "enjoo");


$doctorOne = new Doctor(1, "natasha", "nat@gmail.com", "senha", "endereço da foto",  "CRM55454", "psiquiatra");
$doctorTwo = new Doctor(2, "maria", "maria@gmail.com", "senha", "endereço da foto", "CRM58934", "neurologista");
$doctortree = new Doctor(3, "hannah", "hannah@gmail.com", "senha", "endereço da foto", "CRM53453", "pediatra");


echo"<b> Registro dos pacientes: </b><br>";
$patientOne->show();
$patientTwo->show();



echo"<br> <br><b> Registro dos médicos: </b> <br>";
$doctorOne->show();
$doctorTwo->show();
$doctortree->show();