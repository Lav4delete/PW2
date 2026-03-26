<?php


namespace source\Models\Math;

class PythagoreanTheorem
{

    private $cathetusA;
    private $cathetusB;
    private $hypotenuse;

    public function __construct(float $cathetusA = null, float $cathetusB = null , float $hypotenuse = null )
    {

        $this->cathetusA = $cathetusA;
        $this->cathetusB = $cathetusB;
        $this->hypotenuse = $hypotenuse;

    }

    public function getCathetusA() :? float 
    {
        return $this->cathetusA;
    }

    public function setCathetusA(float $cathetusA = null)
    {
        $this->cathetusA = $cathetusA;
    }

    public function getCathetusB() :? float 
    {
        return $this->cathetusB;
    }

    public function setCathetusB(float $cathetusB = null)
    {
        $this->cathetusB = $cathetusB;
    }

    public function calculate(float $cathetusA = null, float $cathetusB = null)
    {
        // formula da hipotenusa: c = √(a² + b²)

        $Asquared = pow($cathetusA, 2);
        $Bsquared = pow($cathetusB, 2);

        $sum = $Asquared + $Bsquared;
        $hypotenuse = sqrt($sum);

    }

    public function show()
    {

        echo "<br><b> Resultado da hipotenusa:</b> √ ( {$this->cathetusA} ² + {$this->cathetusB} ²) = {$this->hypotenuse} <br>";
    }

}