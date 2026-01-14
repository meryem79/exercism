<?php

class HighSchoolSweetheart
{
    public function firstLetter(string $name): string
    {
        //throw new \BadFunctionCallException("Implement the function");
        $name = trim($name," ");
        return substr($name,0,1);
    }
    
    public function initial(string $name): string
    {
        //throw new \BadFunctionCallException("Implement the function");
        $name = substr($name,0,1);
        $string = strtoupper($name);
        return $string.".";
    }

    public function initials(string $name): string
    {
        //throw new \BadFunctionCallException("Implement the function");
        $arr=explode(" ",$name);
        $first_initial = substr($arr[0],0,1);
        $first_initial = strtoupper($first_initial).".";
        $second_initial = substr($arr[1],0,1);
        $second_initial = strtoupper($second_initial).".";
        return $first_initial." ".$second_initial;
    }
    
    public function pair(string $sweetheart_a, string $sweetheart_b): string
    {
        //throw new \BadFunctionCallException("Implement the function");
        $arr1=explode(" ",$sweetheart_a);
        $first_initial1 = substr($arr1[0],0,1);
        $first_initial1 = strtoupper($first_initial1).".";
        $second_initial1 = substr($arr1[1],0,1);
        $second_initial1 = strtoupper($second_initial1).".";
        $arr2=explode(" ",$sweetheart_b);
        $first_initial2 = substr($arr2[0],0,1);
        $first_initial2 = strtoupper($first_initial2).".";
        $second_initial2 = substr($arr2[1],0,1);
        $second_initial2 = strtoupper($second_initial2).".";
        $A=$first_initial1;
        $B=$second_initial1;
        $C=$first_initial2;
        $D=$second_initial2;
        $expected = <<< expected_heart
                 ******       ******
               **      **   **      **
             **         ** **         **
            **            *            **
            **                         **
            **     $A $B  +  $C $D     **
             **                       **
               **                   **
                 **               **
                   **           **
                     **       **
                       **   **
                         ***
                          *
            expected_heart;
        return $expected;
    }
}
