<?php

namespace sourse\Models\Math;

class Bhaskara
{

private $a;
private $b;
private $c;
private $discriminant;
private $root1;
private$root2;

public function __construct(float $a = null, float $b = null, float $c = null)
{

    $this->a = $a;
    $this->b = $b;
    $this->c = $c;

}

public function getA() :? float 
{
    return $this->a;
}

public function setA(float $a = null)
{
        $this->a = $a;
}

public function getB() :? float 
{
    return $this->b;
}

public function setB(float $b = null)
{
    $this->b = $b;
}

public function getC() :? float 
{
    return $this->c;
}

public function setC(float $c = null)
{
    $this->c = $c;
}


public function calculate(){

    // calculo discriminante: Δ = b² − 4ac

    $Bsquared = pow($b, 2);
    $remaining = 4*($a*$c);
    $discriminant = $Bsquared - $remaining;

    if($discriminant < 0 )
    {
        $root1 = null;
        $root2 = null;

    } else if($discriminant == 0)
    {

        // calculo de bhaskara padrão: (−b + √Δ) / 2a

        $squareRoot = sqrt($discriminant);
        $division = 2* $a;
        $result = (-$b + $squareRoot)/$division;

        $root1 = $result;
        $root2 = $result;

    } else if( $discriminant > 0)
    {

        // calculo de bhaskara:
        // (−b - √Δ) / 2a - negativo
        // (−b + √Δ) / 2a - positivo

        $squareRoot = sqrt($discriminant);
        $division = 2* $a;

        $root1 = (-$b - $squareRoot)/$division;// raiz negativa
        $root2 = (-$b + $squareRoot)/$division;// raiz positiva
    }

}

public function show() : void 
{
    echo" Fórmula de Báskara (Bhaskara's Formula)
    Coeficiente a (Coefficient a): {$this->a}
    Coeficiente b (Coefficient b): {$this->b}
    Coeficiente c (Coefficient c): {$this->c}
    Discriminante (Discriminant) Δ: {$this->discriminant}
    Raiz 1 (Root 1) x₁: {$this->root1}   
    Raiz 2 (Root 2) x₂: {$this->root2}";

}

}