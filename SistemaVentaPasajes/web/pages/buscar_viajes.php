<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <h1 class="text-center mb-4">Buscar Pasajes Disponibles</h1>
    
    <div class="card shadow-lg border-0 p-4 mb-5">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold">Ciudad de Origen</label>
                <select class="form-select" name="origen" required>
                    <option value="">Seleccione...</option>
                    <option value="Lima">Lima</option>
                    <option value="Arequipa">Arequipa</option>
                    <option value="Cusco">Cusco</option>
                    <option value="Trujillo">Trujillo</option>
                    <option value="Piura">Piura</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Ciudad de Destino</label>
                <select class="form-select" name="destino" required>
                    <option value="">Seleccione...</option>
                    <option value="Arequipa">Arequipa</option>
                    <option value="Lima">Lima</option>
                    <option value="Tacna">Tacna</option>
                    <option value="Cusco">Cusco</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Fecha de Viaje</label>
                <input type="date" class="form-control" name="fecha" required>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    🔍 Buscar
                </button>
            </div>
        </form>
    </div>

    <?php
    // Simulación de búsqueda (en producción, esto leería de archivos o BD)
    if (isset($_GET['origen']) && isset($_GET['destino']) && isset($_GET['fecha'])) {
        $origen = htmlspecialchars($_GET['origen']);
        $destino = htmlspecialchars($_GET['destino']);
        $fecha = htmlspecialchars($_GET['fecha']);
        
        // Simulación de viajes disponibles
        $viajes = [
            [
                'id' => 'V01',
                'origen' => 'Lima',
                'destino' => 'Arequipa',
                'fecha' => '25/12/2025',
                'hora' => '08:00',
                'precio' => 50.00,
                'bus' => 'Volvo 9700',
                'asientos_disponibles' => 15
            ],
            [
                'id' => 'V02',
                'origen' => 'Lima',
                'destino' => 'Arequipa',
                'fecha' => '25/12/2025',
                'hora' => '14:00',
                'precio' => 55.00,
                'bus' => 'Mercedes-Benz O500',
                'asientos_disponibles' => 8
            ]
        ];

        echo '<h3 class="mb-4">Resultados de Búsqueda</h3>';
        echo '<p class="text-muted">Mostrando viajes de <strong>' . $origen . '</strong> a <strong>' . $destino . '</strong> para el <strong>' . $fecha . '</strong></p>';
        
        foreach ($viajes as $viaje) {
            if ($viaje['origen'] == $origen && $viaje['destino'] == $destino) {
    ?>
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                                <div class="display-6">🚌</div>
                                <small class="text-muted"><?php echo $viaje['bus']; ?></small>
                            </div>
                            <div class="col-md-3">
                                <h5><?php echo $viaje['origen']; ?> → <?php echo $viaje['destino']; ?></h5>
                                <p class="text-muted mb-0">
                                    📅 <?php echo $viaje['fecha']; ?><br>
                                    🕐 Salida: <?php echo $viaje['hora']; ?>
                                </p>
                            </div>
                            <div class="col-md-2">
                                <span class="badge bg-success">
                                    ✓ <?php echo $viaje['asientos_disponibles']; ?> asientos
                                </span>
                            </div>
                            <div class="col-md-3 text-center">
                                <h3 class="text-primary mb-0">S/ <?php echo number_format($viaje['precio'], 2); ?></h3>
                                <small class="text-muted">Por pasajero</small>
                            </div>
                            <div class="col-md-2">
                                <a href="seleccionar_asiento.php?viaje=<?php echo $viaje['id']; ?>" class="btn btn-primary w-100">
                                    Comprar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
    <?php
            }
        }
        
        echo '<div class="alert alert-info mt-4">';
        echo '<strong>💡 Tip:</strong> Los precios pueden variar según la temporada. Reserve con anticipación para mejores tarifas.';
        echo '</div>';
    }
    ?>
</div>

<?php include '../includes/footer.php'; ?>
