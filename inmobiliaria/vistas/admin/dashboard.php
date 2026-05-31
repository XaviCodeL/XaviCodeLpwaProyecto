<?php
// vistas/admin/dashboard.php
session_start();

// Seguridad: Si no hay sesión iniciada o el rol no es de Administrador (1), lo mandamos de patitas al login
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] != 1) {
    header('Location: ../login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración - Inmobiliaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">🏢 Inmobiliaria - Panel de Control</span>
        <div class="d-flex align-items-center text-white">
            <span class="me-3">Bienvenido, <strong><?php echo $_SESSION['usuario_nombre']; ?></strong> (Admin)</span>
            <a href="../login.php" class="btn btn-danger btn-sm">Salir</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12 mb-4">
            <h2>Gestión del Sistema Inmobiliario</h2>
            <p class="text-muted">Desde aquí puedes administrar el catálogo de inmuebles, los usuarios del sistema y las operaciones comerciales.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm text-center p-4 mb-3">
                <div class="fs-1 mb-2">🏠</div>
                <h4 class="card-title">Inmuebles</h4>
                <p class="card-text text-muted">Añadir, editar o eliminar casas y departamentos.</p>
                <a href="inmuebles.php" class="btn btn-primary">Gestionar Propiedades</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm text-center p-4 mb-3">
                <div class="fs-1 mb-2">👥</div>
                <h4 class="card-title">Usuarios</h4>
                <p class="card-text text-muted">Administrar Agentes y Clientes registrados.</p>
                <a href="clientes.php" class="btn btn-success">Gestionar Usuarios</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm text-center p-4 mb-3">
                <div class="fs-1 mb-2">💼</div>
                <h4 class="card-title">Operaciones</h4>
                <p class="card-text text-muted">Ver contratos, ventas y alquileres vigentes.</p>
                <a href="#" class="btn btn-warning text-white">Ver Trámites</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>