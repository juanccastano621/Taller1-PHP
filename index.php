<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\Controller1;

$controller = new Controller1();
$datos_arreglos = $controller->obtenerDatosArreglos();
$resultados_formulario = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $resultados_formulario = $controller->procesarFormulario($_POST);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Taller PHP Avanzado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h1 class="mb-4 text-center text-primary">Solucion Taller PHP Avanzado</h1>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-success text-white">1. Datos de Estudiantes</div>
                    <div class="card-body">
                        <p><strong>Carrera con promedio mas bajo:</strong> <?php echo $datos_arreglos['carrera_baja']; ?></p>
                        <p><strong>Estudiantes sobre el promedio:</strong> <?php echo implode(", ", $datos_arreglos['estudiantes_destacados']); ?></p>
                        <ul>
                            <?php foreach($datos_arreglos['promedios'] as $carrera => $prom): ?>
                                <li><?php echo $carrera; ?>: <?php echo round($prom, 2); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-info text-white">2. Datos de Envios</div>
                    <div class="card-body">
                        <p><strong>Costo total entregados:</strong> $<?php echo number_format($datos_arreglos['costo_envios']); ?></p>
                        <p><strong>Ciudad con mas peso:</strong> <?php echo $datos_arreglos['ciudad_peso']; ?></p>
                        <p><strong>Mejor transportista:</strong> <?php echo $datos_arreglos['mejor_transportista']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-warning">5. Operaciones Matematicas y Librerias</div>
            <div class="card-body">
                
                <?php if(isset($resultados_formulario['salario_neto'])): ?>
                    <div class="alert alert-success">El salario neto es: $<?php echo number_format($resultados_formulario['salario_neto']); ?></div>
                <?php endif; ?>

                <?php if(isset($resultados_formulario['interes_compuesto'])): ?>
                    <div class="alert alert-success">El monto final con interes es: $<?php echo number_format($resultados_formulario['interes_compuesto']); ?></div>
                <?php endif; ?>

                <?php if(isset($resultados_formulario['mensaje_pdf'])): ?>
                    <div class="alert alert-info"><?php echo $resultados_formulario['mensaje_pdf']; ?></div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-6">
                        <form method="POST" action="">
                            <label class="form-label">Calcular Salario Neto (Colombia)</label>
                            <input type="number" name="salario_bruto" class="form-control mb-2" placeholder="Salario Bruto" required>
                            <button type="submit" name="calcular_salario" class="btn btn-secondary w-100">Calcular Salario</button>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <form method="POST" action="">
                            <label class="form-label">Calcular Interes Compuesto</label>
                            <input type="number" name="capital" class="form-control mb-2" placeholder="Capital Inicial" required>
                            <input type="number" name="tasa" class="form-control mb-2" placeholder="Tasa de interes (%)" required>
                            <input type="number" name="plazo" class="form-control mb-2" placeholder="Plazo (meses/anos)" required>
                            <button type="submit" name="calcular_interes" class="btn btn-secondary w-100">Calcular Interes</button>
                        </form>
                    </div>
                </div>
                
                <hr>
                
                <form method="POST" action="" class="text-center">
                    <button type="submit" name="generar_pdf" class="btn btn-danger">Generar PDF de Prueba (Libreria Externa)</button>
                </form>

            </div>
        </div>
    </div>
</body>
</html>