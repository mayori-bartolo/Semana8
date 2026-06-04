<?php

namespace App;

class Calculadora
{
    public function esPar($numero)
    {
        return $numero % 2 == 0;
    }

    public function esPositivo($numero)
    {
        return $numero > 0;
    }

    public function esNegativo($numero)
    {
        return $numero < 0;
    }

    public function esCero($numero)
    {
        return $numero == 0;
    }
}