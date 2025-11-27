<?php
session_start();

// Simular que somos administrador para la prueba
$_SESSION['rol'] = 'Administrador';
$_SESSION['nombre'] = 'Admin Test';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$debug_info = [];
$resultado = '';

// Obtener rutas
$ruta_base = dirname(__DIR__);
$carpeta_data = $ruta_base . DIRECTORY_SEPARATOR . 'data';
$archivo_empleados = $carpeta_data . DIRECTORY_SEPARATOR . 'empleados.csv';

$debug_info[] = "Ruta base: " . $ruta_base;
$debug_info[] = "Carpeta data: " . $carpeta_data;
$debug_info[] = "Archivo empleados: " . $archivo_empleados;

// Verificar estado actual
if (is_dir($carpeta_data)) {
    $debug_info[] = "✅ La carpeta data existe";
    $debug_info[] = "Permisos carpeta: " . substr(sprintf('%o', fileperms($carpeta_data)), -4);
    $debug_info[] = "Es escribible: " . (is_writable($carpeta_data) ? "SÍ" : "NO");
} else {
    $debug_info[] = "❌ La carpeta data NO existe";
}

if (file_exists($archivo_empleados)) {
    $debug_info[] = "✅ El archivo empleados.csv existe";
    $debug_info[] = "Permisos archivo: " . substr(sprintf('%o', fileperms($archivo_empleados)), -4);
    $debug_info[] = "Es escribible: " . (is_writable($archivo_empleados) ? "SÍ" : "NO");
    $debug_info[] = "Tamaño: " . filesize($archivo_empleados) . " bytes";
} else {
    $debug_info[] = "❌ El archivo empleados.csv NO existe";
}

// Procesar formulario de prueba
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['test_guardar'])) {
    $usuario_test = 'test_' . time();
    $nombre_test = 'Empleado Test ' . date('H:i:s');
    
    $debug_info[] = "--- INICIANDO PRUEBA DE GUARDADO ---";
    
    // Crear archivo si no existe
    if (!file_exists($archivo_empleados)) {
        $debug_info[] = "Creando archivo empleados.csv...";
        $fp = fopen($archivo_empleados, 'w');
        if ($fp) {
            fputcsv($fp, ['usuario', 'password', 'nombre', 'rol', 'fecha_registro', 'estado']);
            fclose($fp);
            chmod($archivo_empleados, 0666);
            $debug_info[] = "✅ Archivo creado con encabezados";
        } else {
            $debug_info[] = "❌ ERROR: No se pudo crear el archivo";
            $resultado = "ERROR: No se pudo crear el archivo";
        }
    }
    
    // Intentar guardar
    if (file_exists($archivo_empleados)) {
        $nuevo_empleado = [
            $usuario_test,
            'password123',
            $nombre_test,
            'Cajero',
            date('Y-m-d'),
            'Activo'
        ];
        
        $debug_info[] = "Datos a guardar: " . implode(', ', $nuevo_empleado);
        
        $fp = fopen($archivo_empleados, 'a');
        if ($fp) {
            $debug_info[] = "✅ Archivo abierto para escritura";
            
            if (fputcsv($fp, $nuevo_empleado)) {
                $debug_info[] = "✅ Datos escritos exitosamente";
                $resultado = "✅ ÉXITO: Empleado guardado correctamente";
            } else {
                $debug_info[] = "❌ ERROR: fputcsv() falló";
                $resultado = "❌ ERROR: No se pudo escribir en el archivo";
            }
            fclose($fp);
        } else {
            $debug_info[] = "❌ ERROR: No se pudo abrir el archivo para escritura";
            $resultado = "❌ ERROR: No se pudo abrir el archivo";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Admin - Registro de Empleados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="card shadow">
        <div class="card-header bg-danger text-white">
            <h2 class="mb-0">🔧 Test de Registro de Empleados (Admin)</h2>
        </div>
        <div class="card-body">
            
            <?php if ($resultado): ?>
                <div class="alert <?php echo strpos($resultado, 'ÉXITO') !== false ? 'alert-success' : 'alert-danger'; ?>">
                    <h4><?php echo $resultado; ?></h4>
                </div>
            <?php endif; ?>
            
            <h4>📁 Información del Sistema</h4>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <tr>
                        <th>Descripción</th>
                        <th>Valor</th>
                    </tr>
                    <?php foreach ($debug_info as $info): ?>
                        <tr>
                            <td colspan="2"><?php echo htmlspecialchars($info); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            
            <hr>
            
            <h4>🧪 Prueba de Guardado</h4>
            <form method="POST">
                <button type="submit" name="test_guardar" class="btn btn-primary btn-lg">
                    🚀 Probar Guardar Empleado
                </button>
            </form>
            
            <hr>
            
            <?php if (file_exists($archivo_empleados)): ?>
                <h4>📄 Contenido Actual de empleados.csv</h4>
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <?php
                        $fp = fopen($archivo_empleados, 'r');
                        $primera_linea = true;
                        while (($data = fgetcsv($fp)) !== FALSE) {
                            if ($primera_linea) {
                                echo "<thead class='table-dark'><tr>";
                                foreach ($data as $col) {
                                    echo "<th>" . htmlspecialchars($col) . "</th>";
                                }
                                echo "</tr></thead><tbody>";
                                $primera_linea = false;
                            } else {
                                echo "<tr>";
                                foreach ($data as $col) {
                                    echo "<td>" . htmlspecialchars($col) . "</td>";
                                }
                                echo "</tr>";
                            }
                        }
                        echo "</tbody>";
                        fclose($fp);
                        ?>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    ⚠️ El archivo empleados.csv no existe todavía
                </div>
            <?php endif; ?>
            
            <hr>
            
            <div class="text-center">
                <a href="pages/registro_empleado.php" class="btn btn-success">
                    👥 Ir a Registro de Empleados Real
                </a>
                <a href="test_guardado.php" class="btn btn-info">
                    🔍 Ver Diagnóstico General
                </a>
                <a href="index.php" class="btn btn-secondary">
                    🏠 Volver al Inicio
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
