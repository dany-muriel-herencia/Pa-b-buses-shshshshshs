<?php
// Página para ver los datos guardados en los archivos CSV
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Datos Guardados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <h1 class="mb-4">📊 Datos Guardados en CSV</h1>

        <!-- Usuarios -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">👥 Usuarios Registrados</h4>
            </div>
            <div class="card-body">
                <p><strong>Archivo:</strong> <code>../data/usuarios.csv</code></p>
                <?php
                $archivo_usuarios = '../data/usuarios.csv';
                if (file_exists($archivo_usuarios)) {
                    echo '<div class="table-responsive">';
                    echo '<table class="table table-striped table-bordered">';
                    echo '<thead class="table-dark">';
                    echo '<tr><th>Nombre</th><th>Email</th><th>Password</th><th>Rol</th><th>Nivel</th><th>Puntos</th><th>Fecha Registro</th></tr>';
                    echo '</thead><tbody>';
                    
                    if (($handle = fopen($archivo_usuarios, "r")) !== FALSE) {
                        $primera_linea = true;
                        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                            // Saltar la primera línea si es encabezado
                            if ($primera_linea && $data[0] == 'nombre') {
                                $primera_linea = false;
                                continue;
                            }
                            echo '<tr>';
                            foreach ($data as $cell) {
                                echo '<td>' . htmlspecialchars($cell) . '</td>';
                            }
                            echo '</tr>';
                        }
                        fclose($handle);
                    }
                    echo '</tbody></table></div>';
                } else {
                    echo '<div class="alert alert-warning">El archivo usuarios.csv no existe todavía.</div>';
                }
                ?>
            </div>
        </div>

        <!-- Empleados -->
        <div class="card mb-4">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">👔 Empleados Registrados</h4>
            </div>
            <div class="card-body">
                <p><strong>Archivo:</strong> <code>../data/empleados.csv</code></p>
                <?php
                $archivo_empleados = '../data/empleados.csv';
                if (file_exists($archivo_empleados)) {
                    echo '<div class="table-responsive">';
                    echo '<table class="table table-striped table-bordered">';
                    echo '<thead class="table-dark">';
                    echo '<tr><th>Usuario</th><th>Password</th><th>Nombre</th><th>Rol</th><th>Fecha Registro</th><th>Estado</th></tr>';
                    echo '</thead><tbody>';
                    
                    if (($handle = fopen($archivo_empleados, "r")) !== FALSE) {
                        $primera_linea = true;
                        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                            // Saltar la primera línea si es encabezado
                            if ($primera_linea && $data[0] == 'usuario') {
                                $primera_linea = false;
                                continue;
                            }
                            echo '<tr>';
                            foreach ($data as $cell) {
                                echo '<td>' . htmlspecialchars($cell) . '</td>';
                            }
                            echo '</tr>';
                        }
                        fclose($handle);
                    }
                    echo '</tbody></table></div>';
                } else {
                    echo '<div class="alert alert-warning">El archivo empleados.csv no existe todavía.</div>';
                }
                ?>
            </div>
        </div>

        <!-- Boletos -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">🎫 Boletos Comprados</h4>
            </div>
            <div class="card-body">
                <p><strong>Archivo:</strong> <code>../data/boletos.csv</code></p>
                <?php
                $archivo_boletos = '../data/boletos.csv';
                if (file_exists($archivo_boletos)) {
                    echo '<div class="table-responsive">';
                    echo '<table class="table table-striped table-bordered">';
                    echo '<thead class="table-dark">';
                    echo '<tr><th>Código</th><th>Viaje ID</th><th>Asiento</th><th>Pasajero</th><th>DNI</th><th>Email</th><th>Precio</th><th>Fecha Compra</th><th>Estado</th></tr>';
                    echo '</thead><tbody>';
                    
                    if (($handle = fopen($archivo_boletos, "r")) !== FALSE) {
                        $primera_linea = true;
                        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                            // Saltar la primera línea si es encabezado
                            if ($primera_linea && $data[0] == 'codigo') {
                                $primera_linea = false;
                                continue;
                            }
                            if (count($data) > 1) { // Solo mostrar si hay datos
                                echo '<tr>';
                                foreach ($data as $cell) {
                                    echo '<td>' . htmlspecialchars($cell) . '</td>';
                                }
                                echo '</tr>';
                            }
                        }
                        fclose($handle);
                    }
                    echo '</tbody></table></div>';
                } else {
                    echo '<div class="alert alert-warning">El archivo boletos.csv no existe todavía.</div>';
                }
                ?>
            </div>
        </div>

        <!-- Viajes -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">🚌 Viajes Disponibles</h4>
            </div>
            <div class="card-body">
                <p><strong>Archivo:</strong> <code>../data/viajes.csv</code></p>
                <?php
                $archivo_viajes = '../data/viajes.csv';
                if (file_exists($archivo_viajes)) {
                    echo '<div class="table-responsive">';
                    echo '<table class="table table-striped table-bordered">';
                    echo '<thead class="table-dark">';
                    echo '<tr><th>ID</th><th>Origen</th><th>Destino</th><th>Fecha</th><th>Hora</th><th>Precio</th><th>Bus</th><th>Asientos Disp.</th><th>Asientos Total</th></tr>';
                    echo '</thead><tbody>';
                    
                    if (($handle = fopen($archivo_viajes, "r")) !== FALSE) {
                        $primera_linea = true;
                        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                            // Saltar la primera línea si es encabezado
                            if ($primera_linea && $data[0] == 'id') {
                                $primera_linea = false;
                                continue;
                            }
                            echo '<tr>';
                            foreach ($data as $cell) {
                                echo '<td>' . htmlspecialchars($cell) . '</td>';
                            }
                            echo '</tr>';
                        }
                        fclose($handle);
                    }
                    echo '</tbody></table></div>';
                } else {
                    echo '<div class="alert alert-warning">El archivo viajes.csv no existe todavía.</div>';
                }
                ?>
            </div>
        </div>

        <div class="text-center">
            <a href="index.php" class="btn btn-primary">🏠 Volver al Inicio</a>
            <a href="test_registro.php" class="btn btn-secondary">🧪 Ir a Prueba de Registro</a>
        </div>
    </div>
</body>
</html>
