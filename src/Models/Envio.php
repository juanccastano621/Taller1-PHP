<?php
namespace App\Models;

class Envio {
    public $lista_envios = [
        ['id' => 1, 'ciudad' => 'Bogota', 'transportista' => 'Juan', 'peso' => 12, 'costo_kilo' => 5000, 'estado' => 'Entregado'],
        ['id' => 2, 'ciudad' => 'Medellin', 'transportista' => 'Pedro', 'peso' => 8, 'costo_kilo' => 4500, 'estado' => 'Entregado'],
        ['id' => 3, 'ciudad' => 'Bogota', 'transportista' => 'Juan', 'peso' => 5, 'costo_kilo' => 5000, 'estado' => 'Cancelado'],
        ['id' => 4, 'ciudad' => 'Cali', 'transportista' => 'Andres', 'peso' => 20, 'costo_kilo' => 4000, 'estado' => 'En ruta'],
        ['id' => 5, 'ciudad' => 'Medellin', 'transportista' => 'Pedro', 'peso' => 15, 'costo_kilo' => 4500, 'estado' => 'Entregado']
    ];

    public function calcularCostoEntregados() {
        $costo_total = 0;

        foreach ($this->lista_envios as $envio) {
            if ($envio['estado'] === 'Entregado') {
                $costo_total += ($envio['peso'] * $envio['costo_kilo']);
            }
        }

        return $costo_total;
    }

    public function ciudadMayorPeso() {
        $peso_por_ciudad = [];

        foreach ($this->lista_envios as $envio) {
            $ciudad = $envio['ciudad'];
            if (!isset($peso_por_ciudad[$ciudad])) {
                $peso_por_ciudad[$ciudad] = 0;
            }
            $peso_por_ciudad[$ciudad] += $envio['peso'];
        }

        $ciudad_maxima = '';
        $peso_maximo = 0;

        foreach ($peso_por_ciudad as $ciudad => $peso) {
            if ($peso > $peso_maximo) {
                $peso_maximo = $peso;
                $ciudad_maxima = $ciudad;
            }
        }

        return $ciudad_maxima;
    }

    public function transportistaMasExitoso() {
        $entregas_transportista = [];

        foreach ($this->lista_envios as $envio) {
            if ($envio['estado'] === 'Entregado') {
                $transportista = $envio['transportista'];
                if (!isset($entregas_transportista[$transportista])) {
                    $entregas_transportista[$transportista] = 0;
                }
                $entregas_transportista[$transportista]++;
            }
        }

        $transportista_maximo = '';
        $entregas_maximas = 0;

        foreach ($entregas_transportista as $transportista => $cantidad) {
            if ($cantidad > $entregas_maximas) {
                $entregas_maximas = $cantidad;
                $transportista_maximo = $transportista;
            }
        }

        return $transportista_maximo;
    }
}