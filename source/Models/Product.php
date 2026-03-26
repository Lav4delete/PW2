<?php

namespace source\Models;

class Product
{
    private $id;
    private $name;
    private $price;

    private $disc;

    public function __construct(int $id = null, string $name = null, float $price = null ){
        $this->id = $id;
        $this->name = $name;
        $this->price =  $price;
    }


    public function getId() :? int {
        return $this->$id;
    }

    public function setId(int $id = null) : void 
    {
        $this->id = $id;
    }


    public function getName() :? string {
        return $this->$name;
    }

    public function setName(string $name = null) : void {
        $this->name = $name;
    }


    public function getPrice() :? float {
        return $this->$price;
    }

    public function setPrice(float $price = null) : void 
    {
        $this->price = $price;
    }




    public function discount(float $percent) : void { 
    // a função está recependo o valor que a pessoa quer o percentual, como ela não quer nada de reterno ela é "void"

        $discount = $this->price * ($percent/100);
        // conta do valor percentual, pega o valor e multiplica pelo percentual 

        $total = $this->price - $discount;
        // pegou o valor original e diminuiu pelo valor de desconto

        $this->price = $total;

     
        
    }

    public function show() : void {

        $formatPrice = number_format($this->price, 2, ",", "."); 

        echo "Produto: {$this->name} - Preço: R$ {$formatPrice} <br>";

    }

}