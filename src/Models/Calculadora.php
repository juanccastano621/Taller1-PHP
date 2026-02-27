<?php
namespace App\Models;

class Calculadora {
    
    public function calcularSalarioNeto($salario_bruto) {
        $salud = $salario_bruto * 0.04;
        $pension = $salario_bruto * 0.04;
        $salario_neto = $salario_bruto - $salud - $pension;
        
        return $salario_neto;
    }

    public function calcularInteresCompuesto($capital, $tasa, $plazo) {
        $tasa_decimal = $tasa / 100;
        $monto_final = $capital * pow((1 + $tasa_decimal), $plazo);
        
        return round($monto_final, 2);
    }
}