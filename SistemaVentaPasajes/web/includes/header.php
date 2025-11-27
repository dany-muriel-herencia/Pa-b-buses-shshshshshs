<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Detectar ruta base de forma robusta verificando la existencia del directorio 'pages'
// Si el script actual ve el directorio 'pages', estamos en la raíz.
// Si no, asumimos que estamos dentro de 'pages' (u otro subdirectorio) y subimos un nivel.
$base_path = is_dir('pages') ? '.' : '..';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BusInterprovincial - Viajes Seguros</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base_path; ?>/css/style.css">
    <link rel="stylesheet" href="<?php echo $base_path; ?>/css/animations.css">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top navbar-glass">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="<?php echo $base_path; ?>/index.php">
        <i class="bi bi-bus-front-fill me-2 text-accent"></i> 
        <span>Hnos. Mendoza</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>/index.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>/pages/buscar_viajes.php">Buscar Pasajes</a></li>
        
        <?php if (isset($_SESSION['usuario'])): ?>
            <!-- Menú Usuario Logueado -->
            <li class="nav-item dropdown ms-lg-3">
                <a class="nav-link dropdown-toggle btn btn-outline-light rounded-pill px-3 py-1 user-pill" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['nombre']); ?> 
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 animate slideIn">
                    <li class="px-3 py-2 text-muted small">Rol: <?php echo $_SESSION['rol']; ?></li>
                    <li><hr class="dropdown-divider"></li>
                    <?php if ($_SESSION['rol'] == 'Administrador'): ?>
                        <li><a class="dropdown-item" href="<?php echo $base_path; ?>/pages/panel_admin.php"><i class="bi bi-gear me-2"></i> Panel Admin</a></li>
                    <?php else: ?>
                        <li><a class="dropdown-item" href="<?php echo $base_path; ?>/pages/panel_cliente.php"><i class="bi bi-person me-2"></i> Mi Perfil</a></li>
                        <li><a class="dropdown-item" href="<?php echo $base_path; ?>/pages/mis_viajes.php"><i class="bi bi-ticket-perforated me-2"></i> Mis Viajes</a></li>
                    <?php endif; ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?php echo $base_path; ?>/pages/logout.php"><i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión</a></li>
                </ul>
            </li>
        <?php else: ?>
            <!-- Botones Visitante -->
            <li class="nav-item ms-lg-2">
                <a class="nav-link" href="<?php echo $base_path; ?>/pages/login.php">Iniciar Sesión</a>
            </li>
            <li class="nav-item ms-lg-2">
                <a class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" href="<?php echo $base_path; ?>/pages/registro.php">Registrarse</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<!-- Spacer to prevent content from hiding behind fixed navbar -->
<div style="height: 80px;"></div>
