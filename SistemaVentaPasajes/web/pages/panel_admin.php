<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Administrador') {
    header('Location: login.php');
    exit;
}
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid px-4 my-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Panel de Administración</h1>
            <p class="text-muted">Gestión integral del sistema de transporte</p>
        </div>
        <button class="btn btn-dark">⚙️ Configuración</button>
    </div>

    <!-- KPIs -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white p-3 h-100">
                <h3>🚌 12</h3>
                <p class="mb-0">Buses en Flota</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white p-3 h-100">
                <h3>🛣️ 8</h3>
                <p class="mb-0">Rutas Activas</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark p-3 h-100">
                <h3>🎫 156</h3>
                <p class="mb-0">Pasajes Vendidos Hoy</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white p-3 h-100">
                <h3>⚠️ 2</h3>
                <p class="mb-0">Incidencias Reportadas</p>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Gestión de Flota y Rutas -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">🗺️ Asignación de Rutas y Estado de Flota</h5>
                    <button class="btn btn-sm btn-primary">+ Nueva Asignación</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Unidad (Bus)</th>
                                    <th>Ruta Asignada</th>
                                    <th>Horario</th>
                                    <th>Capacidad</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>ABC-123</strong><br><small class="text-muted">Volvo 9700</small></td>
                                    <td>Lima → Arequipa</td>
                                    <td>08:00 AM</td>
                                    <td>
                                        <div class="progress" style="height: 5px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 85%"></div>
                                        </div>
                                        <small>34/40 Ocupados</small>
                                    </td>
                                    <td><span class="badge bg-success">En Ruta</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-secondary">✏️</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>XYZ-789</strong><br><small class="text-muted">Scania K410</small></td>
                                    <td>Cusco → Lima</td>
                                    <td>10:00 PM</td>
                                    <td>
                                        <div class="progress" style="height: 5px;">
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: 20%"></div>
                                        </div>
                                        <small>8/40 Ocupados</small>
                                    </td>
                                    <td><span class="badge bg-primary">Programado</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-secondary">✏️</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>BUS-001</strong><br><small class="text-muted">Mercedes Benz</small></td>
                                    <td><span class="text-muted">Sin Asignar</span></td>
                                    <td>--:--</td>
                                    <td>--</td>
                                    <td><span class="badge bg-secondary">En Taller</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-success">Asignar Ruta</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Gestión de Reservas -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">📝 Últimas Reservas</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>ID Boleto</th>
                                <th>Cliente</th>
                                <th>Ruta</th>
                                <th>Fecha</th>
                                <th>Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>BOL-1023</td>
                                <td>Maria Lopez</td>
                                <td>Lima - Ica</td>
                                <td>25/11/2025</td>
                                <td>S/ 45.00</td>
                            </tr>
                            <tr>
                                <td>BOL-1024</td>
                                <td>Juan Perez</td>
                                <td>Arequipa - Tacna</td>
                                <td>26/11/2025</td>
                                <td>S/ 30.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Panel Lateral -->
        <div class="col-lg-4">
            <!-- Acciones Rápidas -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">⚡ Acciones Rápidas</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary text-start" data-bs-toggle="modal" data-bs-target="#modalEmpleado">
                            👤 Registrar Nuevo Empleado
                        </button>
                        <button class="btn btn-outline-primary text-start" data-bs-toggle="modal" data-bs-target="#modalBus">
                            🚌 Registrar Nuevo Bus
                        </button>
                        <button class="btn btn-outline-primary text-start" data-bs-toggle="modal" data-bs-target="#modalRuta">
                            🛣️ Crear Nueva Ruta
                        </button>
                        <button class="btn btn-outline-danger text-start" onclick="alert('Funcionalidad de reporte en desarrollo')">
                            ⚠️ Reportar Incidencia Grave
                        </button>
                    </div>
                </div>
            </div>

            <!-- Estado del Sistema -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">🖥️ Estado del Sistema</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Servidor
                            <span class="badge bg-success">Online</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Base de Datos (Archivos)
                            <span class="badge bg-success">Sincronizado</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Versión
                            <span class="text-muted">v2.0.0 (Hnos. Mendoza)</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modales de Gestión -->

<!-- Modal Empleado -->
<div class="modal fade" id="modalEmpleado" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Nuevo Empleado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rol</label>
                        <select class="form-select">
                            <option>Conductor</option>
                            <option>Cajero</option>
                            <option>Administrador</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">DNI</label>
                        <input type="text" class="form-control" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="alert('Empleado registrado exitosamente (Simulación)')">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Bus -->
<div class="modal fade" id="modalBus" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Nuevo Bus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Placa</label>
                        <input type="text" class="form-control" placeholder="ABC-123" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Modelo</label>
                        <input type="text" class="form-control" placeholder="Volvo 9700" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacidad</label>
                        <input type="number" class="form-control" value="40">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="alert('Bus registrado exitosamente (Simulación)')">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ruta -->
<div class="modal fade" id="modalRuta" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Nueva Ruta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Origen</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Destino</label>
                            <input type="text" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Precio Base (S/)</label>
                        <input type="number" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Duración (Horas)</label>
                        <input type="number" class="form-control" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="alert('Ruta creada exitosamente (Simulación)')">Guardar</button>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
