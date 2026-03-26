<?php

require __DIR__ . "/../source/Models/User.php";

use source\Models\User; // chamando a classe 

$user = new User( email: "lala@gmail.com" );

var_dump($user);


