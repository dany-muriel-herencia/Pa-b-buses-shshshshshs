<?php include '../includes/header.php'; ?>

<div class="container my-5">
    <h1 class="text-center mb-4">Seleccionar Asiento</h1>
    
    <?php
    $viaje_id = $_GET['viaje'] ?? 'V01';
    ?>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 p-4">
                <h4 class="mb-4">🚌 Distribución del Bus</h4>
                <p class="text-muted">Haga clic en un asiento disponible para seleccionarlo</p>
                
                <div class="bus-layout p-4" style="background: linear-gradient(to bottom, #e5e7eb, #f9fafb); border-radius: 20px;">
                    <!-- Conductor -->
                    <div class="text-center mb-4">
                        <div class="d-inline-block p-3 bg-dark text-white rounded-circle">
                            🚗
                        </div>
                        <small class="d-block mt-2">Conductor</small>
                    </div>

                    <hr>

                    <!-- Grid de asientos -->
                    <div class="row g-2">
                        <?php
                        // Ejemplo: 40 asientos (10 filas x 4 asientos)
                        $asientos_ocupados = [1, 5, 12, 18, 25]; // Simulación
                        
                        for ($i = 1; $i <= 40; $i++) {
                            $ocupado = in_array($i, $asientos_ocupados);
                            $clase_estado = $ocupado ? 'btn-secondary disabled' : 'btn-outline-primary';
                            $icono = $ocupado ? '🔒' : '💺';
                            
                            echo '<div class="col-3 text-center">';
                            echo '<button class="btn ' . $clase_estado . ' w-100 asiento-btn" data-asiento="' . $i . '" ' . ($ocupado ? 'disabled' : '') . '>';
                            echo $icono . ' ' . $i;
                            echo '</button>';
                            echo '</div>';
                            
                            // Pasillo después de los asientos 2 y 4
                            if ($i % 4 == 2) {
                                echo '<div class="col-3"></div>'; // Espacio pasillo
                            }
                        }
                        ?>
                    </div>
                </div>

                <div class="mt-4">
                    <h6>Leyenda:</h6>
                    <span class="badge bg-primary me-2">💺 Disponible</span>
                    <span class="badge bg-secondary">🔒 Ocupado</span>
                    <span class="badge bg-success">✓ Seleccionado</span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-lg border-0 p-4 sticky-top" style="top: 20px;">
                <h5>Resumen de Compra</h5>
                <hr>
                <p><strong>Viaje:</strong> Lima → Arequipa</p>
                <p><strong>Fecha:</strong> 25/12/2025</p>
                <p><strong>Hora:</strong> 08:00</p>
                <p><strong>Asiento:</strong> <span id="asiento-seleccionado" class="text-primary fw-bold">-</span></p>
                <hr>
                <h4 class="text-primary">Total: S/ 50.00</h4>
                
                <form action="confirmar_compra.php" method="POST">
                    <input type="hidden" name="viaje" value="<?php echo htmlspecialchars($viaje_id); ?>">
                    <input type="hidden" name="asiento" id="asiento-input" value="">
                    
                    <div class="mb-3">
                        <label class="form-label">DNI/Pasaporte</label>
                        <input type="text" class="form-control" name="dni" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100 btn-lg" id="btn-confirmar" disabled>
                        💳 Confirmar Compra
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const botonesAsientos = document.querySelectorAll('.asiento-btn:not(.disabled)');
    const asientoSeleccionadoSpan = document.getElementById('asiento-seleccionado');
    const asientoInput = document.getElementById('asiento-input');
    const btnConfirmar = document.getElementById('btn-confirmar');
    
    let asientoActual = null;
    
    botonesAsientos.forEach(btn => {
        btn.addEventListener('click', function() {
            // Limpiar selección previa
            if (asientoActual) {
                asientoActual.classList.remove('btn-success');
                asientoActual.classList.add('btn-outline-primary');
                asientoActual.innerHTML = '💺 ' + asientoActual.dataset.asiento;
            }
            
            // Nueva selección
            this.classList.remove('btn-outline-primary');
            this.classList.add('btn-success');
            this.innerHTML = '✓ ' + this.dataset.asiento;
            asientoActual = this;
            
            // Actualizar UI
            asientoSeleccionadoSpan.textContent = this.dataset.asiento;
            asientoInput.value = this.dataset.asiento;
            btnConfirmar.disabled = false;
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>
