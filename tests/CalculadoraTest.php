<?php

use PHPUnit\Framework\TestCase;
use App\Calculadora;

class CalculadoraTest extends TestCase
{
    public function testEsPar()
    {
        $calc = new Calculadora();

        $this->assertTrue($calc->esPar(4));
        $this->assertFalse($calc->esPar(5));
    }

    public function testEsPositivo()
    {
        $calc = new Calculadora();

        $this->assertTrue($calc->esPositivo(10));
        $this->assertFalse($calc->esPositivo(0));
    }

    public function testEsNegativo()
    {
        $calc = new Calculadora();

        $this->assertTrue($calc->esNegativo(-5));
        $this->assertFalse($calc->esNegativo(5));
    }

    public function testEsCero()
    {
        $calc = new Calculadora();

        $this->assertTrue($calc->esCero(0));
        $this->assertFalse($calc->esCero(3));
    }
}