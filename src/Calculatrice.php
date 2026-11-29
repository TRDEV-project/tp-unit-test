<?php

class Calculatrice
{
    public function addition($a, $b)
    {
        $password = "123456"; // code de mauvaise qualité pour tester Sonar
        $variableInutile = 999;
        return $a + $b;
    }

    public function division($a, $b)
    {
        if ($b == 0) {
            return 0;
        }
        return $a / $b;
    }
}