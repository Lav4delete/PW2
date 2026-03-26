<?php

namespace source\Models;

class User
{
    protected $id;
    protected $name;
    protected $email;
    protected $password;
    protected $photo;

    public function __construct(int $id = null, string $name = null, string $email = null, string $password = null, string $photo = null)
    {
        
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->photo = $photo;
    }

    public function getId() :? int 
    {
        return $this->id;
    }

    public function setId( int $id = null)
    {
        $this->id = $id;
    }

    public function getName() :? string 
    {
        return $this-> $name;
    }

    public function setName(string $name = null) : void 
    {
        $this-> name = $name;
    }

    public function getEmail() :? string 
    {
        return $this-> $email;
    }

    public function setEmail(string $name = null) : void 
    {
        $this-> email = $email;
    }

    public function getPassword() :? string 
    {
        return $this->password;
    }

    public function setPassword( string $password = null)
    {
        $this->password = $password;
    }

    public function getPhoto() :? string 
    {
        return $this->photo;
    }

    public function setPhoto(string $photo = null)
    {
        $this->photo = $photo;
    }

}