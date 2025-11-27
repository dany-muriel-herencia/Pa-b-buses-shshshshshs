<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != 'Cliente') {
    header('Location: login.php');
    exit;
}
?>
<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <h2 class="mb-4">🎫 Mis Viajes</h2>
    
    <div class="alert alert-info">
        Aquí podrás ver el historial de todos tus viajes realizados y futuros.
    </div>

    <!-- Viajes Futuros -->
    <h4 class="mt-4 mb-3 text-primary">Próximos Viajes</h4>
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <div class="display-6">🚌</div>
                    <small class="text-muted">25/12/2025</small>
                </div>
                <div class="col-md-4">
                    <h5>Lima → Arequipa</h5>
                    <p class="mb-0 text-muted">Salida: 08:00 AM | Asiento: 15</p>
                </div>
                <div class="col-md-3">
                    <span class="badge bg-primary">Confirmado</span>
                </div>
                <div class="col-md-3 text-end">
                    <button class="btn btn-outline-primary btn-sm">Ver Boleto</button>
                    <button class="btn btn-outline-danger btn-sm">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Historial -->
    <h4 class="mt-5 mb-3 text-secondary">Historial de Viajes</h4>
    <div class="table-responsive">
        <table class="table table-hover bg-white shadow-sm rounded">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Origen</th>
                    <th>Destino</th>
                    <th>Precio</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>10/11/2025</td>
                    <td>Trujillo</td>
                    <td>Lima</td>
                    <td>S/ 45.00</td>
                    <td><span class="badge bg-secondary">Finalizado</span></td>
                </tr>
                <tr>
                    <td>05/09/2025</td>
                    <td>Lima</td>
                    <td>Ica</td>
                    <td>S/ 30.00</td>
                    <td><span class="badge bg-secondary">Finalizado</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
