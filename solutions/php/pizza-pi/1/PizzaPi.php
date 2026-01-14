<?php

class PizzaPi
{
    public function calculateDoughRequirement($pizzas,$persons)
    {
        //throw new \BadFunctionCallException("Implement the function");
        $grams = $pizzas * (($persons *20) +200 );
        return $grams;
    }

    public function calculateSauceRequirement($pizzas,$sauce)
    {
        //throw new \BadFunctionCallException("Implement the function");
        $can_sauce = $pizzas * 125/$sauce;
        return $can_sauce;
    }

    public function calculateCheeseCubeCoverage($cheese_dimension,$thickness,$diameter)
    {
        //throw new \BadFunctionCallException("Implement the function");
        $pizzas=floor(($cheese_dimension**3)/($thickness * pi() *$diameter));
        return $pizzas;
    }

    public function calculateLeftOverSlices($pizzas, $friends)
    {
        //throw new \BadFunctionCallException("Implement the function");
        $slices =$pizzas *8;
        if($slices % $friends ==0)
            return 0;
        else{
            return $slices % $friends;
        }
    }
}