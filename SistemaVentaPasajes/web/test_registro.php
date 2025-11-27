<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba de Registro - Sistema de Pasajes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">🧪 Prueba de Registro</h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Instrucciones:</strong>
                            <ol class="mb-0">
                                <li>Completa el formulario de registro</li>
                                <li>Haz clic en "Registrarse"</li>
                                <li>Verifica el archivo: <code>C:\xampp\htdocs\Games\SistemaVentaPasajes\data\usuarios.csv</code></li>
                            </ol>
                        </div>

                        <form action="pages/registro.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nombre Completo</label>
                                <input type="text" name="nombre" class="form-control" value="Juan Pérez" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="juan@test.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <input type="password" name="password" class="form-control" value="123456" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Registrarse</button>
                        </form>

                        <hr>

                        <div class="mt-3">
                            <h5>Ver Datos Guardados:</h5>
                            <a href="test_ver_datos.php" class="btn btn-success">📊 Ver Usuarios Registrados</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
