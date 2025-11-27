<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Cliente') {
    header('Location: login.php');
    exit;
}
?>
<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <!-- Header del Perfil -->
    <div class="row align-items-center mb-5">
        <div class="col-md-8">
            <h1 class="fw-bold">Hola, <?php echo htmlspecialchars($_SESSION['nombre']); ?> 👋</h1>
            <p class="text-muted">Bienvenido a tu panel personal.</p>
        </div>
        <div class="col-md-4 text-end">
            <div class="card bg-primary text-white p-3 d-inline-block">
                <h6 class="mb-0">Nivel de Fidelidad</h6>
                <h3 class="mb-0 fw-bold">⭐ <?php echo $_SESSION['nivel'] ?? 'Bronce'; ?></h3>
            </div>
        </div>
    </div>

    <!-- Accesos Rápidos -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm service-card p-4">
                <div class="display-4 text-primary mb-3">🎫</div>
                <h4>Reservar Pasaje</h4>
                <p class="text-muted">Busca y compra pasajes para tu próximo destino.</p>
                <a href="buscar_viajes.php" class="btn btn-outline-primary stretched-link">Ir a Reservar</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm service-card p-4">
                <div class="display-4 text-success mb-3">📦</div>
                <h4>Enviar Encomienda</h4>
                <p class="text-muted">Gestiona tus envíos de paquetes de forma segura.</p>
                <a href="#" class="btn btn-outline-success stretched-link">Nuevo Envío</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm service-card p-4">
                <div class="display-4 text-warning mb-3">🎁</div>
                <h4>Mis Promociones</h4>
                <p class="text-muted">Descuentos exclusivos por ser cliente <?php echo $_SESSION['nivel'] ?? 'Bronce'; ?>.</p>
                <a href="#" class="btn btn-outline-warning stretched-link">Ver Ofertas</a>
            </div>
        </div>
    </div>

    <!-- Historial Reciente -->
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-bold">🕒 Tus Últimos Viajes</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Ruta</th>
                            <th>Asiento</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>20/11/2025</td>
                            <td>Lima → Trujillo</td>
                            <td>12</td>
                            <td><span class="badge bg-success">Completado</span></td>
                            <td><button class="btn btn-sm btn-light">Ver Boleto</button></td>
                        </tr>
                        <tr>
                            <td>15/10/2025</td>
                            <td>Arequipa → Lima</td>
                            <td>05</td>
                            <td><span class="badge bg-success">Completado</span></td>
                            <td><button class="btn btn-sm btn-light">Ver Boleto</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
