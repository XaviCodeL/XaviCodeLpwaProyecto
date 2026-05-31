<?php
// vistas/cliente/buscar.php
session_start();
require_once '../../config/conexion.php';

// Seguridad: Si no hay sesión o el rol NO es de Cliente (3), al login
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] != 3) {
    header('Location: ../login.php');
    exit;
}

// Consulta para traer solo las propiedades que estén libres en el mercado
$query = $pdo->query("SELECT * FROM inmuebles WHERE estado = 'Disponible' ORDER BY id DESC");
$inmuebles = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Portal del Cliente - Catálogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">🏠 Portal de Clientes - Encuentra tu Hogar</span>
        <div class="d-flex align-items-center text-white">
            <span class="me-3">Bienvenido, <strong><?php echo $_SESSION['usuario_nombre']; ?></strong></span>
            <a href="../login.php" class="btn btn-danger btn-sm">Cerrar Sesión</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2>Propiedades Disponibles</h2>
            <p class="text-muted">Explora nuestro catálogo en tiempo real. Si estás interesado en alguna, ponte en contacto con uno de nuestros agentes autorizados.</p>
        </div>
    </div>

    <div class="row">
        <?php if (count($inmuebles) == 0): ?>
            <div class="col-12 text-center py-5">
                <div class="fs-1">📭</div>
                <h4 class="text-muted mt-2">Por el momento no hay propiedades disponibles en exhibición.</h4>
            </div>
        <?php else: ?>
            <?php foreach ($inmuebles as $inm): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary"><?php echo $inm['tipo']; ?></span>
                                <span class="badge bg-success">¡Disponible!</span>
                            </div>
                            <h3 class="card-title text-success mb-3">
                                <strong>$<?php echo number_format($inm['precio'], 2); ?></strong>
                            </h3>
                            <p class="card-text mb-1"><strong>📍 Ubicación:</strong> <?php echo $inm['ubicacion']; ?></p>
                            <p class="card-text mb-3 text-secondary"><strong>📐 Superficie:</strong> <?php echo $inm['superficie']; ?> m²</p>
                            <hr>
                            <p class="card-text text-muted"><small><?php echo $inm['descripcion']; ?></small></p>
                        </div>
                        <div class="card-footer bg-white border-0 pb-3">
                            <button class="btn btn-outline-primary w-100" onclick="alert('Solicitud enviada. Un agente se comunicará contigo pronto.')">
                                📞 Solicitar Información
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
