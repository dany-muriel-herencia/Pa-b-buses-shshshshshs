<?php
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario'])) {
    header('Location: login_empleado.php');
    exit;
}

$nombre = $_SESSION['nombre'];
$rol = $_SESSION['rol'];

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login_empleado.php');
    exit;
}
?>
<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body text-center">
                    <div class="display-4 mb-3">👤</div>
                    <h5><?php echo htmlspecialchars($nombre); ?></h5>
                    <span class="badge bg-primary"><?php echo htmlspecialchars($rol); ?></span>
                    <hr>
                    <a href="?logout=true" class="btn btn-danger btn-sm w-100">Cerrar Sesión</a>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <h2 class="mb-4">Panel de Control - <?php echo htmlspecialchars($rol); ?></h2>

            <?php if ($rol == 'Administrador'): ?>
                <!-- Panel Administrador -->
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 text-center p-4">
                            <h1 class="text-primary">👥</h1>
                            <h5>Gestionar Empleados</h5>
                            <button class="btn btn-outline-primary mt-2">Acceder</button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 text-center p-4">
                            <h1 class="text-success">🚌</h1>
                            <h5>Gestionar Buses</h5>
                            <button class="btn btn-outline-success mt-2">Acceder</button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 text-center p-4">
                            <h1 class="text-warning">🗺️</h1>
                            <h5>Gestionar Rutas</h5>
                            <button class="btn btn-outline-warning mt-2">Acceder</button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 text-center p-4">
                            <h1 class="text-info">📊</h1>
                            <h5>Reportes</h5>
                            <button class="btn btn-outline-info mt-2">Ver Reportes</button>
                        </div>
                    </div>
                </div>

            <?php elseif ($rol == 'Cajero'): ?>
                <!-- Panel Cajero -->
                <div class="card shadow-sm border-0 p-4 mb-3">
                    <h4>Vender Pasaje</h4>
                    <form class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">DNI Cliente</label>
                            <input type="text" class="form-control" placeholder="12345678" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ID Viaje</label>
                            <select class="form-select">
                                <option>V01 - Lima → Arequipa (08:00)</option>
                                <option>V02 - Lima → Arequipa (14:00)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Asiento</label>
                            <input type="number" class="form-control" min="1" max="40" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">💳 Procesar Venta</button>
                        </div>
                    </form>
                </div>

                <div class="card shadow-sm border-0 p-4">
                    <h4>Viajes del Día</h4>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Ruta</th>
                                <th>Hora</th>
                                <th>Disponibles</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>V01</td>
                                <td>Lima → Arequipa</td>
                                <td>08:00</td>
                                <td>15/40</td>
                                <td><span class="badge bg-success">Activo</span></td>
                            </tr>
                            <tr>
                                <td>V02</td>
                                <td>Lima → Arequipa</td>
                                <td>14:00</td>
                                <td>8/40</td>
                                <td><span class="badge bg-success">Activo</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($rol == 'Conductor'): ?>
                <!-- Panel Conductor -->
                <div class="card shadow-sm border-0 p-4 mb-3">
                    <h4>Mis Viajes Asignados</h4>
                    <div class="list-group">
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5>V01 - Lima → Arequipa</h5>
                                    <p class="mb-0 text-muted">Fecha: 25/12/2025 | Hora: 08:00 | Bus: ABC-123</p>
                                </div>
                                <button class="btn btn-success">Iniciar Viaje</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 p-4">
                    <h4>Reportar Incidencia</h4>
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Tipo de Incidencia</label>
                            <select class="form-select">
                                <option>Retraso</option>
                                <option>Falla Mecánica</option>
                                <option>Otro</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning">Enviar Reporte</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
