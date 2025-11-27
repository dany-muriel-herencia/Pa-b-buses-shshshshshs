<?php
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    // 1. Verificar Admin (Hardcoded)
    if ($usuario === 'admin' && $password === 'admin123') {
        $_SESSION['usuario'] = 'admin';
        $_SESSION['nombre'] = 'Administrador General';
        $_SESSION['rol'] = 'Administrador';
        header('Location: panel_admin.php');
        exit;
    }

    // 2. Verificar Clientes (Archivo CSV)
    // El archivo está en SistemaVentaPasajes/data, y este script en SistemaVentaPasajes/web/pages
    $archivo_usuarios = '../../data/usuarios.csv';
    
    if (file_exists($archivo_usuarios)) {
        if (($handle = fopen($archivo_usuarios, "r")) !== FALSE) {
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                // Estructura CSV: nombre, email, password, rol, nivel, puntos, fecha
                // $data[1] = email, $data[2] = password
                if (isset($data[1]) && isset($data[2])) {
                    if ($data[1] === $usuario && $data[2] === $password) {
                        $_SESSION['usuario'] = $data[1]; // email
                        $_SESSION['nombre'] = $data[0];  // nombre
                        $_SESSION['rol'] = $data[3] ?? 'Cliente';
                        $_SESSION['nivel'] = $data[4] ?? 'Bronce';
                        
                        fclose($handle);
                        header('Location: panel_cliente.php');
                        exit;
                    }
                }
            }
            fclose($handle);
        }
    }

    $error = "Usuario o contraseña incorrectos.";
}
?>
<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-lg border-0 glass-card">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary">Bienvenido</h2>
                        <p class="text-muted">Ingresa a tu cuenta</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger py-2"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Email o Usuario</label>
                            <input type="text" name="usuario" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-3">Ingresar</button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <small>¿No tienes cuenta? <a href="registro.php" class="fw-bold">Regístrate aquí</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
