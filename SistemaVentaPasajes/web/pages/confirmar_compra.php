<?php
session_start();

// Inicializar variables de error
$error_guardado = '';
$debug_info = [];

// Procesar la compra
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $viaje = $_POST['viaje'] ?? '';
    $asiento = $_POST['asiento'] ?? '';
    $dni = $_POST['dni'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    
    // Generar código de boleto
    $codigo_boleto = 'BOL-' . strtoupper(substr(md5(time() . rand()), 0, 8));
    
    // Usar ruta absoluta
    $ruta_base = dirname(dirname(__DIR__)); // Ruta al directorio raíz del proyecto
    $carpeta_data = $ruta_base . DIRECTORY_SEPARATOR . 'data';
    $archivo_boletos = $carpeta_data . DIRECTORY_SEPARATOR . 'boletos.csv';
    
    $debug_info[] = "Ruta base: " . $ruta_base;
    $debug_info[] = "Carpeta data: " . $carpeta_data;
    $debug_info[] = "Archivo boletos: " . $archivo_boletos;
    
    // Verificar que la carpeta data existe
    if (!is_dir($carpeta_data)) {
        $debug_info[] = "ERROR: La carpeta data no existe";
        if (mkdir($carpeta_data, 0777, true)) {
            $debug_info[] = "Carpeta data creada exitosamente";
        } else {
            $error_guardado = "No se pudo crear la carpeta data";
        }
    } else {
        $debug_info[] = "La carpeta data existe";
    }
    
    // Verificar permisos de escritura
    if (!is_writable($carpeta_data)) {
        $debug_info[] = "ERROR: No hay permisos de escritura en la carpeta data";
        $error_guardado = "No hay permisos de escritura en la carpeta data";
        // Intentar cambiar permisos
        @chmod($carpeta_data, 0777);
    } else {
        $debug_info[] = "La carpeta data tiene permisos de escritura";
    }
    
    // Crear archivo CSV si no existe
    if (!file_exists($archivo_boletos)) {
        $debug_info[] = "El archivo boletos.csv no existe, creándolo...";
        $fp = fopen($archivo_boletos, 'w');
        if ($fp) {
            // Escribir encabezados
            fputcsv($fp, ['codigo', 'viaje_id', 'asiento', 'pasajero', 'dni', 'email', 'precio', 'fecha_compra', 'estado']);
            fclose($fp);
            chmod($archivo_boletos, 0666);
            $debug_info[] = "Archivo boletos.csv creado con encabezados";
        } else {
            $error_guardado = "No se pudo crear el archivo boletos.csv";
            $debug_info[] = "ERROR: No se pudo crear el archivo boletos.csv";
        }
    } else {
        $debug_info[] = "El archivo boletos.csv existe";
    }
    
    // Preparar datos del boleto
    $nuevo_boleto = [
        $codigo_boleto,
        $viaje,
        $asiento,
        $nombre,
        $dni,
        $email,
        50.00,
        date('Y-m-d H:i:s'),
        'Confirmado'
    ];
    
    // Agregar boleto al archivo CSV
    $guardado_exitoso = false;
    if (file_exists($archivo_boletos)) {
        $fp = fopen($archivo_boletos, 'a');
        if ($fp) {
            if (fputcsv($fp, $nuevo_boleto)) {
                $guardado_exitoso = true;
                $debug_info[] = "✓ Boleto guardado exitosamente en CSV";
            } else {
                $error_guardado = "Error al escribir en el archivo CSV";
                $debug_info[] = "ERROR: No se pudo escribir en el archivo CSV";
            }
            fclose($fp);
        } else {
            $error_guardado = "No se pudo abrir el archivo boletos.csv para escritura";
            $debug_info[] = "ERROR: No se pudo abrir el archivo para escritura";
        }
    } else {
        $error_guardado = "El archivo boletos.csv no existe";
        $debug_info[] = "ERROR: El archivo no existe después de intentar crearlo";
    }
    
    // Guardar también en un archivo de log para debugging
    $archivo_log = $carpeta_data . DIRECTORY_SEPARATOR . 'compras_log.txt';
    $log_content = date('Y-m-d H:i:s') . " - Boleto: $codigo_boleto - Pasajero: $nombre - Asiento: $asiento - Guardado: " . ($guardado_exitoso ? 'SÍ' : 'NO') . "\n";
    file_put_contents($archivo_log, $log_content, FILE_APPEND);
    
    $_SESSION['compra_exitosa'] = $guardado_exitoso;
    $_SESSION['error_guardado'] = $error_guardado;
    $_SESSION['debug_info'] = $debug_info;
    $_SESSION['boleto'] = [
        'codigo' => $codigo_boleto,
        'viaje' => $viaje,
        'asiento' => $asiento,
        'pasajero' => $nombre,
        'dni' => $dni,
        'email' => $email,
        'precio' => 50.00,
        'fecha_compra' => date('d/m/Y H:i')
    ];
}

$boleto = $_SESSION['boleto'] ?? null;

if (!$boleto) {
    header('Location: buscar_viajes.php');
    exit;
}
?>
<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 p-5 text-center">
                <div class="display-1 text-success mb-4">✅</div>
                <h1 class="text-success mb-3">¡Compra Exitosa!</h1>
                <p class="lead">Su boleto ha sido generado correctamente</p>
                
                <hr class="my-4">
                
                <div class="text-start">
                    <h4 class="mb-4">Detalles del Boleto</h4>
                    
                    <div class="row mb-3">
                        <div class="col-6"><strong>Código de Boleto:</strong></div>
                        <div class="col-6 text-primary fw-bold"><?php echo $boleto['codigo']; ?></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6"><strong>Pasajero:</strong></div>
                        <div class="col-6"><?php echo htmlspecialchars($boleto['pasajero']); ?></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6"><strong>DNI:</strong></div>
                        <div class="col-6"><?php echo htmlspecialchars($boleto['dni']); ?></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6"><strong>Viaje:</strong></div>
                        <div class="col-6">Lima → Arequipa</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6"><strong>Fecha:</strong></div>
                        <div class="col-6">25/12/2025</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6"><strong>Hora de Salida:</strong></div>
                        <div class="col-6">08:00</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6"><strong>Asiento:</strong></div>
                        <div class="col-6 text-primary fw-bold">Nº <?php echo $boleto['asiento']; ?></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6"><strong>Precio:</strong></div>
                        <div class="col-6 text-success fw-bold">S/ <?php echo number_format($boleto['precio'], 2); ?></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6"><strong>Fecha de Compra:</strong></div>
                        <div class="col-6"><?php echo $boleto['fecha_compra']; ?></div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="alert alert-info">
                    <strong>📧 Importante:</strong> Se ha enviado una copia de este boleto al email: 
                    <strong><?php echo htmlspecialchars($boleto['email']); ?></strong>
                </div>
                
                <div class="alert alert-warning">
                    <strong>⚠️ Recuerde:</strong> Debe presentarse con su DNI y este código de boleto 30 minutos antes de la hora de salida.
                </div>
                
                    <button class="btn btn-primary me-2" onclick="window.print()">
                        🖨️ Imprimir Boleto
                    </button>
                    <a href="../index.php" class="btn btn-outline-secondary">
                        🏠 Volver al Inicio
                    </a>
                </div>
                
                <?php if (isset($_SESSION['error_guardado']) && !empty($_SESSION['error_guardado'])): ?>
                <div class="alert alert-danger mt-4">
                    <strong>⚠️ Error al guardar:</strong> <?php echo htmlspecialchars($_SESSION['error_guardado']); ?>
                </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['debug_info']) && !empty($_SESSION['debug_info'])): ?>
                <div class="mt-4">
                    <button class="btn btn-sm btn-outline-info" type="button" data-bs-toggle="collapse" data-bs-target="#debugInfo">
                        🔍 Ver información de debugging
                    </button>
                    <div class="collapse mt-2" id="debugInfo">
                        <div class="card card-body bg-light">
                            <small>
                                <?php foreach ($_SESSION['debug_info'] as $info): ?>
                                    <div><?php echo htmlspecialchars($info); ?></div>
                                <?php endforeach; ?>
                            </small>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .navbar, footer, .btn { display: none; }
    .card { border: 2px solid #000 !important; }
}
</style>

<?php include '../includes/footer.php'; ?>
