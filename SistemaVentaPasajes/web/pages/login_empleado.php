<?php
session_start();

// Procesar login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Leer empleados desde CSV
    $archivo_empleados = '../../data/empleados.csv';
    $encontrado = false;
    
    if (file_exists($archivo_empleados)) {
        if (($handle = fopen($archivo_empleados, "r")) !== FALSE) {
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                // Estructura CSV: usuario, password, nombre, rol, fecha_registro, estado
                // Saltar encabezado
                if ($data[0] == 'usuario') continue;
                
                if (isset($data[0]) && isset($data[1])) {
                    if ($data[0] === $usuario && $data[1] === $password && $data[5] === 'Activo') {
                        $_SESSION['usuario'] = $data[0];
                        $_SESSION['nombre'] = $data[2];
                        $_SESSION['rol'] = $data[3];
                        
                        fclose($handle);
                        
                        // Redirigir según el rol
                        if ($data[3] === 'Administrador') {
                            header('Location: panel_admin.php');
                        } else {
                            header('Location: panel_empleado.php');
                        }
                        exit;
                    }
                }
            }
            fclose($handle);
        }
    }
    
    $error = "Credenciales incorrectas o usuario inactivo";
}
?>
<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="display-4 mb-3">🔐</div>
                        <h2 class="fw-bold">Portal Empleados</h2>
                        <p class="text-muted">Ingrese sus credenciales</p>
                    </div>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger">
                            ❌ <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Usuario</label>
                            <input type="text" class="form-control" name="usuario" required placeholder="Ingrese su usuario">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Contraseña</label>
                            <input type="password" class="form-control" name="password" required placeholder="Ingrese su contraseña">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            Iniciar Sesión
                        </button>
                    </form>

                    <hr>
                    
                    <div class="mt-3">
                        <small class="text-muted">
                            <strong>Usuarios de prueba:</strong><br>
                            • admin / 1234 (Administrador)<br>
                            • cajero / 1234 (Cajero)<br>
                            • chofer / 1234 (Conductor)
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
