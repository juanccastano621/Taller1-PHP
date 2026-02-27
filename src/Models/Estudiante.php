<?php
namespace App\Models;

class Estudiante {
    public $lista_estudiantes = [
        ['nombre' => 'Carlos', 'calificacion' => 3.5, 'carrera' => 'Sistemas'],
        ['nombre' => 'Maria', 'calificacion' => 4.8, 'carrera' => 'Sistemas'],
        ['nombre' => 'Luis', 'calificacion' => 2.5, 'carrera' => 'Industrial'],
        ['nombre' => 'Ana', 'calificacion' => 4.1, 'carrera' => 'Industrial'],
        ['nombre' => 'Jorge', 'calificacion' => 3.0, 'carrera' => 'Civil'],
        ['nombre' => 'Diana', 'calificacion' => 3.8, 'carrera' => 'Civil']
    ];

    public function calcularPromedioPorCarrera() {
        $suma_calificaciones = [];
        $conteo_estudiantes = [];
        $promedios = [];

        foreach ($this->lista_estudiantes as $estudiante) {
            $carrera = $estudiante['carrera'];
            if (!isset($suma_calificaciones[$carrera])) {
                $suma_calificaciones[$carrera] = 0;
                $conteo_estudiantes[$carrera] = 0;
            }
            $suma_calificaciones[$carrera] += $estudiante['calificacion'];
            $conteo_estudiantes[$carrera]++;
        }

        foreach ($suma_calificaciones as $carrera => $total) {
            $promedios[$carrera] = $total / $conteo_estudiantes[$carrera];
        }

        return $promedios;
    }

    public function obtenerCarreraMasBaja() {
        $promedios = $this->calcularPromedioPorCarrera();
        $carrera_baja = '';
        $promedio_minimo = 5.1; 

        foreach ($promedios as $carrera => $promedio) {
            if ($promedio < $promedio_minimo) {
                $promedio_minimo = $promedio;
                $carrera_baja = $carrera;
            }
        }

        return $carrera_baja;
    }

    public function obtenerEstudiantesSobrePromedio() {
        $promedios = $this->calcularPromedioPorCarrera();
        $destacados = [];

        foreach ($this->lista_estudiantes as $estudiante) {
            $carrera = $estudiante['carrera'];
            $promedio_carrera = $promedios[$carrera];
            
            if ($estudiante['calificacion'] > $promedio_carrera) {
                $destacados[] = $estudiante['nombre'];
            }
        }

        return $destacados;
    }
}