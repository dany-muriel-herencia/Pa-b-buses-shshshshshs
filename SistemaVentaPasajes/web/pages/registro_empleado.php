<?php
session_start();

// Solo el administrador puede registrar empleados
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Administrador') {
    header('Location: login_empleado.php');
    exit;
}

// Habilitar errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$debug_info = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    $nombre = $_POST['nombre'];
    $rol = $_POST['rol'];
    
    // Usar ruta absoluta
    $ruta_base = dirname(dirname(__DIR__)); // Ruta al directorio raíz del proyecto
    $carpeta_data = $ruta_base . DIRECTORY_SEPARATOR . 'data';
    $archivo_empleados = $carpeta_data . DIRECTORY_SEPARATOR . 'empleados.csv';
    
    $debug_info[] = "Ruta base: " . $ruta_base;
    $debug_info[] = "Carpeta data: " . $carpeta_data;
    $debug_info[] = "Archivo empleados: " . $archivo_empleados;
    
    // Verificar que la carpeta data existe
    if (!is_dir($carpeta_data)) {
        $debug_info[] = "ERROR: La carpeta data no existe";
        if (mkdir($carpeta_data, 0777, true)) {
            $debug_info[] = "Carpeta data creada exitosamente";
            chmod($carpeta_data, 0777);
        } else {
            $error = "No se pudo crear la carpeta data";
            $debug_info[] = "❌ Error al crear carpeta data";
        }
    } else {
        $debug_info[] = "✅ La carpeta data existe";
    }
    
    // Verificar permisos de escritura
    if (!is_writable($carpeta_data)) {
        $debug_info[] = "⚠️ No hay permisos de escritura en la carpeta data";
        @chmod($carpeta_data, 0777);
    } else {
        $debug_info[] = "✅ La carpeta data tiene permisos de escritura";
    }
    
    // Crear archivo con encabezados si no existe
    if (!file_exists($archivo_empleados)) {
        $debug_info[] = "El archivo empleados.csv no existe, creándolo...";
        $fp = fopen($archivo_empleados, 'w');
        if ($fp) {
            fputcsv($fp, ['usuario', 'password', 'nombre', 'rol', 'fecha_registro', 'estado']);
            fclose($fp);
            chmod($archivo_empleados, 0666);
            $debug_info[] = "✅ Archivo empleados.csv creado con encabezados";
        } else {
            $error = "No se pudo crear el archivo empleados.csv";
            $debug_info[] = "❌ Error al crear archivo CSV";
        }
    } else {
        $debug_info[] = "✅ Archivo empleados.csv existe";
    }
    
    if (!isset($error)) {
        // Verificar si el usuario ya existe
        $existe = false;
        if (file_exists($archivo_empleados)) {
            if (($handle = fopen($archivo_empleados, "r")) !== FALSE) {
                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    if (isset($data[0]) && $data[0] === $usuario) {
                        $existe = true;
                        break;
                    }
                }
                fclose($handle);
                $debug_info[] = $existe ? "⚠️ Usuario ya existe" : "✅ Usuario disponible";
            }
        }
        
        if ($existe) {
            $error = "El nombre de usuario ya existe.";
        } else {
            // Datos del nuevo empleado
            $nuevo_empleado = [
                $usuario,
                $password,
                $nombre,
                $rol,
                date('Y-m-d'),
                'Activo'
            ];
            
            $debug_info[] = "Intentando guardar empleado: " . $nombre . " (" . $usuario . ")";
            
            // Guardar en CSV
            $guardado_exitoso = false;
            $fp = fopen($archivo_empleados, 'a');
            if ($fp) {
                if (fputcsv($fp, $nuevo_empleado)) {
                    $guardado_exitoso = true;
                    $debug_info[] = "✅ Empleado guardado exitosamente en CSV";
                    $exito = "Empleado registrado exitosamente.";
                } else {
                    $error = "Error al escribir en el archivo CSV";
                    $debug_info[] = "❌ fputcsv() falló";
                }
                fclose($fp);
            } else {
                $error = "Error al abrir el archivo para escritura. Verifique permisos.";
                $debug_info[] = "❌ No se pudo abrir archivo para escritura";
            }
            
            // Guardar en log
            if ($guardado_exitoso) {
                $archivo_log = $carpeta_data . DIRECTORY_SEPARATOR . 'empleados_log.txt';
                $log_content = date('Y-m-d H:i:s') . " - Empleado: $nombre - Usuario: $usuario - Rol: $rol - Guardado: SÍ\n";
                file_put_contents($archivo_log, $log_content, FILE_APPEND);
            }
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">
                    <h2 class="text-center fw-bold mb-4">👥 Registrar Empleado</h2>
                    <p class="text-center text-muted mb-4">Solo administradores pueden registrar empleados</p>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger">❌ <?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($exito)): ?>
                        <div class="alert alert-success">✅ <?php echo $exito; ?></div>
                    <?php endif; ?>
                    
                    <?php if (!empty($debug_info)): ?>
                        <div class="mt-3">
                            <button class="btn btn-sm btn-outline-info" type="button" data-bs-toggle="collapse" data-bs-target="#debugInfo">
                                🔍 Ver información de debugging
                            </button>
                            <div class="collapse mt-2" id="debugInfo">
                                <div class="card card-body bg-light">
                                    <small>
                                        <?php foreach ($debug_info as $info): ?>
                                            <div><?php echo htmlspecialchars($info); ?></div>
                                        <?php endforeach; ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Usuario</label>
                            <input type="text" name="usuario" class="form-control" required>
                            <small class="text-muted">Este será el nombre de usuario para iniciar sesión</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Rol</label>
                            <select name="rol" class="form-select" required>
                                <option value="">Seleccione un rol...</option>
                                <option value="Administrador">Administrador</option>
                                <option value="Cajero">Cajero</option>
                                <option value="Conductor">Conductor</option>
                                <option value="Supervisor">Supervisor</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Registrar Empleado</button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <a href="panel_admin.php" class="btn btn-outline-secondary">← Volver al Panel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
