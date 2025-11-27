<?php
// Página de diagnóstico para verificar permisos y escritura de archivos
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnóstico del Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <h1 class="mb-4">🔍 Diagnóstico del Sistema de Archivos CSV</h1>

        <?php
        // Rutas de los archivos
        $archivos = [
            'usuarios.csv' => '../data/usuarios.csv',
            'empleados.csv' => '../data/empleados.csv',
            'viajes.csv' => '../data/viajes.csv',
            'boletos.csv' => '../data/boletos.csv'
        ];

        $directorio_data = '../data';
        ?>

        <!-- Verificar directorio -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">📁 Verificación del Directorio</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Ruta del directorio:</th>
                        <td><code><?php echo realpath($directorio_data); ?></code></td>
                    </tr>
                    <tr>
                        <th>¿Existe?</th>
                        <td>
                            <?php if (file_exists($directorio_data)): ?>
                                <span class="badge bg-success">✅ SÍ</span>
                            <?php else: ?>
                                <span class="badge bg-danger">❌ NO</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>¿Es escribible?</th>
                        <td>
                            <?php if (is_writable($directorio_data)): ?>
                                <span class="badge bg-success">✅ SÍ</span>
                            <?php else: ?>
                                <span class="badge bg-danger">❌ NO - Necesita permisos de escritura</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Verificar archivos -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">📄 Estado de los Archivos CSV</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Archivo</th>
                            <th>Ruta Completa</th>
                            <th>Existe</th>
                            <th>Escribible</th>
                            <th>Tamaño</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($archivos as $nombre => $ruta): ?>
                        <tr>
                            <td><strong><?php echo $nombre; ?></strong></td>
                            <td><code><?php echo realpath($ruta) ?: $ruta; ?></code></td>
                            <td>
                                <?php if (file_exists($ruta)): ?>
                                    <span class="badge bg-success">✅</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">❌</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (file_exists($ruta) && is_writable($ruta)): ?>
                                    <span class="badge bg-success">✅</span>
                                <?php elseif (file_exists($ruta)): ?>
                                    <span class="badge bg-danger">❌</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php 
                                if (file_exists($ruta)) {
                                    echo filesize($ruta) . ' bytes';
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Prueba de escritura -->
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">✍️ Prueba de Escritura</h4>
            </div>
            <div class="card-body">
                <?php
                $archivo_prueba = '../data/test_escritura.txt';
                $contenido_prueba = "Prueba de escritura - " . date('Y-m-d H:i:s');
                
                try {
                    // Intentar escribir
                    $resultado = file_put_contents($archivo_prueba, $contenido_prueba);
                    
                    if ($resultado !== false) {
                        echo '<div class="alert alert-success">';
                        echo '✅ <strong>Escritura exitosa!</strong><br>';
                        echo 'Se escribieron ' . $resultado . ' bytes en: <code>' . realpath($archivo_prueba) . '</code>';
                        echo '</div>';
                        
                        // Leer de vuelta
                        $contenido_leido = file_get_contents($archivo_prueba);
                        echo '<div class="alert alert-info">';
                        echo '<strong>Contenido leído:</strong> ' . htmlspecialchars($contenido_leido);
                        echo '</div>';
                        
                        // Limpiar
                        unlink($archivo_prueba);
                    } else {
                        echo '<div class="alert alert-danger">';
                        echo '❌ <strong>Error al escribir</strong>';
                        echo '</div>';
                    }
                } catch (Exception $e) {
                    echo '<div class="alert alert-danger">';
                    echo '❌ <strong>Error:</strong> ' . $e->getMessage();
                    echo '</div>';
                }
                ?>
            </div>
        </div>

        <!-- Prueba de registro de usuario -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">🧪 Prueba de Registro de Usuario</h4>
            </div>
            <div class="card-body">
                <?php
                if (isset($_POST['test_registro'])) {
                    $archivo_usuarios = '../data/usuarios.csv';
                    $test_usuario = [
                        'Usuario Prueba ' . time(),
                        'test' . time() . '@test.com',
                        'password123',
                        'Cliente',
                        'Bronce',
                        0,
                        date('Y-m-d')
                    ];
                    
                    echo '<div class="alert alert-info">';
                    echo '<strong>Intentando escribir:</strong><br>';
                    echo 'Archivo: <code>' . realpath($archivo_usuarios) . '</code><br>';
                    echo 'Datos: ' . implode(', ', $test_usuario);
                    echo '</div>';
                    
                    $fp = fopen($archivo_usuarios, 'a');
                    if ($fp) {
                        $resultado = fputcsv($fp, $test_usuario);
                        fclose($fp);
                        
                        if ($resultado !== false) {
                            echo '<div class="alert alert-success">';
                            echo '✅ <strong>¡Usuario de prueba guardado exitosamente!</strong><br>';
                            echo 'Verifica el archivo: <a href="test_ver_datos.php" class="btn btn-sm btn-primary">Ver Datos</a>';
                            echo '</div>';
                        } else {
                            echo '<div class="alert alert-danger">❌ fputcsv() falló</div>';
                        }
                    } else {
                        echo '<div class="alert alert-danger">';
                        echo '❌ <strong>No se pudo abrir el archivo para escritura</strong><br>';
                        echo 'Error: ' . error_get_last()['message'];
                        echo '</div>';
                    }
                }
                ?>
                
                <form method="POST">
                    <button type="submit" name="test_registro" class="btn btn-success">
                        🧪 Ejecutar Prueba de Registro
                    </button>
                </form>
            </div>
        </div>

        <!-- Información PHP -->
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                <h4 class="mb-0">ℹ️ Información del Sistema</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Usuario de PHP:</th>
                        <td><?php echo get_current_user(); ?></td>
                    </tr>
                    <tr>
                        <th>Directorio actual:</th>
                        <td><code><?php echo getcwd(); ?></code></td>
                    </tr>
                    <tr>
                        <th>Sistema Operativo:</th>
                        <td><?php echo PHP_OS; ?></td>
                    </tr>
                    <tr>
                        <th>Versión de PHP:</th>
                        <td><?php echo PHP_VERSION; ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="text-center">
            <a href="index.php" class="btn btn-primary">🏠 Volver al Inicio</a>
            <a href="test_ver_datos.php" class="btn btn-info">📊 Ver Datos Guardados</a>
        </div>
    </div>
</body>
</html>
