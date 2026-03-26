<?php

class User{
    private $name;
    private $email;

    public function __construct(string $name = null, string $email = null ){
        $this-> name = $name;
        $this->email = $email;
    }

    public function getName() :? string {
        return $this-> $name;
    }

    public function setName(string $name = null) : void {
        $this-> name = $name;
    }
}

$user = new User("Lav", "lav@gmail.com");
$user->setName();

var_dump($user);
echo"Olá, {$user-> getName()}";