<?php
session_start();

// Habilitar errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$debug_info = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Usar ruta absoluta
    $ruta_base = dirname(dirname(__DIR__)); // Ruta al directorio raíz del proyecto
    $dir_data = $ruta_base . DIRECTORY_SEPARATOR . 'data';
    $archivo_csv = $dir_data . DIRECTORY_SEPARATOR . 'usuarios.csv';
    
    $debug_info[] = "Ruta base: " . $ruta_base;
    $debug_info[] = "Directorio data: " . $dir_data;
    $debug_info[] = "Archivo CSV: " . $archivo_csv;

    // Crear carpeta data si no existe
    if (!file_exists($dir_data)) {
        if (mkdir($dir_data, 0777, true)) {
            $debug_info[] = "✅ Directorio creado exitosamente";
            chmod($dir_data, 0777); // Asegurar permisos
        } else {
            $error = "Error al crear el directorio de datos.";
            $debug_info[] = "❌ Error al crear directorio";
        }
    } else {
        $debug_info[] = "✅ Directorio ya existe";
        // Verificar permisos
        if (is_writable($dir_data)) {
            $debug_info[] = "✅ Directorio tiene permisos de escritura";
        } else {
            $debug_info[] = "⚠️ Directorio NO tiene permisos de escritura";
            @chmod($dir_data, 0777);
        }
    }

    if (!isset($error)) {
        // Crear archivo con encabezados si no existe
        if (!file_exists($archivo_csv)) {
            $fp = fopen($archivo_csv, 'w');
            if ($fp) {
                fputcsv($fp, ['nombre', 'email', 'password', 'rol', 'nivel', 'puntos', 'fecha_registro']);
                fclose($fp);
                $debug_info[] = "✅ Archivo CSV creado con encabezados";
            } else {
                $error = "No se pudo crear el archivo CSV";
                $debug_info[] = "❌ Error al crear archivo CSV";
            }
        }
        
        // Verificar si el usuario ya existe
        $existe = false;
        if (file_exists($archivo_csv)) {
            $debug_info[] = "✅ Archivo CSV existe";
            if (($handle = fopen($archivo_csv, "r")) !== FALSE) {
                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    // $data[1] es el email
                    if (isset($data[1]) && $data[1] === $email) {
                        $existe = true;
                        break;
                    }
                }
                fclose($handle);
                $debug_info[] = $existe ? "⚠️ Email ya existe" : "✅ Email disponible";
            }
        }

        if ($existe) {
            $error = "El correo ya está registrado.";
        } else {
            // Datos del nuevo usuario
            $nuevo_usuario = [
                $nombre,
                $email,
                $password,
                'Cliente',
                'Bronce',
                0,
                date('Y-m-d')
            ];

            $debug_info[] = "Intentando guardar: " . implode(', ', $nuevo_usuario);

            // Guardar en CSV
            $fp = fopen($archivo_csv, 'a');
            if ($fp) {
                $resultado = fputcsv($fp, $nuevo_usuario);
                fclose($fp);
                
                if ($resultado !== false) {
                    $debug_info[] = "✅ Datos guardados exitosamente (" . $resultado . " bytes)";
                    
                    // Iniciar sesión automáticamente
                    $_SESSION['usuario'] = $email;
                    $_SESSION['nombre'] = $nombre;
                    $_SESSION['rol'] = 'Cliente';
                    $_SESSION['nivel'] = 'Bronce';
                    
                    $exito = "¡Registro exitoso! Redirigiendo...";
                    // Comentar temporalmente la redirección para ver el debug
                    // header('Location: panel_cliente.php');
                    // exit;
                } else {
                    $error = "fputcsv() retornó false";
                    $debug_info[] = "❌ fputcsv() falló";
                }
            } else {
                $error = "Error al abrir el archivo para escritura. Verifique permisos.";
                $debug_info[] = "❌ No se pudo abrir archivo para escritura";
                $debug_info[] = "Ruta absoluta: " . realpath(dirname($archivo_csv));
            }
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">
                    <h2 class="text-center fw-bold mb-4">Crear Cuenta</h2>
                    
                    <?php if (isset($exito)): ?>
                        <div class="alert alert-success">✅ <?php echo $exito; ?></div>
                        <div class="alert alert-info">
                            <a href="panel_cliente.php" class="btn btn-primary">Ir al Panel</a>
                            <a href="../test_ver_datos.php" class="btn btn-secondary">Ver Datos Guardados</a>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger">❌ <?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if (!empty($debug_info)): ?>
                        <div class="alert alert-info">
                            <strong>🔍 Información de Depuración:</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach ($debug_info as $info): ?>
                                    <li><?php echo $info; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 text-white fw-bold">Registrarse</button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <small>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
