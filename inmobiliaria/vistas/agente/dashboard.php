<?php
// vistas/agent/dashboard.php
session_start();

// Seguridad: Si no hay sesión o el rol NO es de Agente (2), al login
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] != 2) {
    header('Location: ../login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Agente - Inmobiliaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-secondary shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">💼 Inmobiliaria - Espacio del Agente</span>
        <div class="d-flex align-items-center text-white">
            <span class="me-3">Agente: <strong><?php echo $_SESSION['usuario_nombre']; ?></strong></span>
            <a href="../login.php" class="btn btn-danger btn-sm">Salir</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12 mb-4">
            <h2>Panel de Operaciones Comerciales</h2>
            <p class="text-muted">Bienvenido al sistema de seguimiento. Aquí puedes gestionar el catálogo de propiedades disponibles y registrar los contratos de venta o alquiler con los clientes.</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm text-center p-4 mb-3">
                <div class="fs-1 mb-2">🏠</div>
                <h4 class="card-title">Catálogo de Inmuebles</h4>
                <p class="card-text text-muted">Revisar el estado actual de las casas, oficinas y departamentos.</p>
                <a href="../admin/inmuebles.php" class="btn btn-secondary">Ver Catálogo</a>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm text-center p-4 mb-3">
                <div class="fs-1 mb-2">📑</div>
                <h4 class="card-title">Cerrar Operaciones</h4>
                <p class="card-text text-muted">Registrar nuevos alquileres o ventas a clientes del sistema.</p>
                <a href="operaciones.php" class="btn btn-warning text-white">Gestionar Contratos</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>