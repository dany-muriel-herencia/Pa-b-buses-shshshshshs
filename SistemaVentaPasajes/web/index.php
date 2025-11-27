<?php include 'includes/header.php'; ?>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Transportes Hnos. Mendoza</h1>
        <p class="lead">Seguridad, confort y puntualidad en cada kilómetro.</p>
        
        <div class="card p-4 mt-4 mx-auto" style="max-width: 800px; background: rgba(255,255,255,0.95);">
            <form action="pages/buscar_viajes.php" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label text-dark fw-bold">Origen</label>
                    <select class="form-select" name="origen">
                        <option selected>Lima</option>
                        <option>Arequipa</option>
                        <option>Cusco</option>
                        <option>Trujillo</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-dark fw-bold">Destino</label>
                    <select class="form-select" name="destino">
                        <option selected>Arequipa</option>
                        <option>Lima</option>
                        <option>Piura</option>
                        <option>Tacna</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-dark fw-bold">Fecha</label>
                    <input type="date" class="form-control" name="fecha" required>
                </div>
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary w-100 btn-lg">Buscar Pasajes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Sección Sobre Nosotros con Imagen -->
<div class="container my-5">
    <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
            <img src="img/Yair2.jpg" alt="Transportes Hnos. Mendoza" class="img-fluid rounded shadow-lg" style="max-height: 500px; object-fit: cover; width: 100%;">
        </div>
        <div class="col-md-6">
            <h2 class="fw-bold mb-3">Sobre Nosotros</h2>
            <p class="lead text-muted">Más de 20 años conectando el Perú</p>
            <p>En <strong>Transportes Hnos. Mendoza</strong> nos dedicamos a brindar el mejor servicio de transporte interprovincial, garantizando seguridad, comodidad y puntualidad en cada viaje.</p>
            <p>Nuestra flota moderna y nuestro equipo profesional están comprometidos con tu satisfacción y bienestar durante todo el trayecto.</p>
            <div class="row mt-4">
                <div class="col-6">
                    <div class="text-center p-3 bg-light rounded">
                        <h3 class="text-primary fw-bold mb-0">20+</h3>
                        <small class="text-muted">Años de experiencia</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-center p-3 bg-light rounded">
                        <h3 class="text-primary fw-bold mb-0">50+</h3>
                        <small class="text-muted">Buses modernos</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <h2 class="text-center mb-4">Nuestros Servicios</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="display-4 text-primary mb-3">🚌</div>
                    <h4 class="card-title">Flota Moderna</h4>
                    <p class="card-text">Buses de última generación con asientos reclinables 160° y entretenimiento a bordo.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="display-4 text-primary mb-3">🛡️</div>
                    <h4 class="card-title">Seguridad Total</h4>
                    <p class="card-text">Monitoreo GPS 24/7, conductores certificados y protocolos de bioseguridad.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="display-4 text-primary mb-3">📦</div>
                    <h4 class="card-title">Encomiendas</h4>
                    <p class="card-text">Envío de paquetes a nivel nacional con entrega garantizada y seguimiento online.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
