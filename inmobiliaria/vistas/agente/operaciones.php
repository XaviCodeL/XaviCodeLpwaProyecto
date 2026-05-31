<?php
// vistas/agente/operaciones.php
session_start();
require_once '../../config/conexion.php';

// Seguridad: Solo Agentes inmobiliarios
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] != 2) {
    header('Location: ../login.php');
    exit;
}

$mensaje = '';

// LÓGICA PARA REGISTRAR UNA VENTA O ALQUILER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_contrato'])) {
    $tipo = $_POST['tipo']; // Venta o Alquiler
    $inmueble_id = $_POST['inmueble_id'];
    $cliente_id = $_POST['cliente_id'];
    $fecha_inicio = date('Y-m-d H:i:s');
    $estado = 'Activo';

    if (!empty($tipo) && !empty($inmueble_id) && !empty($cliente_id)) {
        try {
            // 1. Insertamos el registro de la operación
            $stmt = $pdo->prepare("INSERT INTO operaciones_inmobiliarias (tipo, inmueble_id, cliente_id, fecha_inicio, estado) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$tipo, $inmueble_id, $cliente_id, $fecha_inicio, $estado])) {
                
                // 2. CAMBIO DE ESTADO AUTOMÁTICO DEL INMUEBLE
                // Si la operación fue Alquiler, pasa a 'Alquilado', si fue Venta pasa a 'Vendido'
                $nuevo_estado = ($tipo === 'Alquiler') ? 'Alquilado' : 'Vendido';
                $stmt_update = $pdo->prepare("UPDATE inmuebles SET estado = ? WHERE id = ?");
                $stmt_update->execute([$nuevo_estado, $inmueble_id]);

                $mensaje = '<div class="alert alert-success">¡Contrato generado con éxito! El inmueble ha cambiado su estado.</div>';
            }
        } catch (\PDOException $e) {
            $mensaje = '<div class="alert alert-danger">Error al procesar la operación: ' . $e->getMessage() . '</div>';
        }
    }
}

// CONSULTA A: Traer inmuebles que estén únicamente 'Disponible' para poder ofrecerlos
$query_inmuebles = $pdo->query("SELECT * FROM inmuebles WHERE estado = 'Disponible' ORDER BY id DESC");
$inmuebles_disponibles = $query_inmuebles->fetchAll();

// CONSULTA B: Traer los usuarios que sean Clientes (Rol ID = 3) para asignarle el contrato
$query_clientes = $pdo->query("SELECT * FROM usuarios WHERE rol_id = 3 ORDER BY nombre ASC");
$clientes = $query_clientes->fetchAll();

// CONSULTA C: Listar los contratos históricos guardados para ver el reporte en pantalla
$query_reporte = $pdo->query("
    SELECT o.*, i.tipo AS inmueble_tipo, i.ubicacion, u.nombre AS cliente_nombre 
    FROM operaciones_inmobiliarias o
    INNER JOIN inmuebles i ON o.inmueble_id = i.id
    INNER JOIN usuarios u ON o.cliente_id = u.id
    ORDER BY o.id DESC
");
$operaciones = $query_reporte->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Contratos - Agente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-secondary mb-4">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">📑 Registro de Contratos y Cierres</span>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Volver al Panel</a>
    </div>
</nav>

<div class="container">
    <?php echo $mensaje; ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm p-4 mb-4">
                <h4 class="mb-3">Nueva Operación</h4>
                <form action="operaciones.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Tipo de Trámite</label>
                        <select name="tipo" class="form-select" required>
                            <option value="Alquiler">Alquiler</option>
                            <option value="Venta">Venta</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Seleccionar Propiedad Libre</label>
                        <select name="inmueble_id" class="form-select" required>
                            <?php if(count($inmuebles_disponibles) == 0): ?>
                                <option value="">No hay propiedades disponibles</option>
                            <?php else: ?>
                                <?php foreach($inmuebles_disponibles as $inm): ?>
                                    <option value="<?php echo $inm['id']; ?>">
                                        <?php echo $inm['tipo'] . " - " . $inm['ubicacion'] . " ($" . number_format($inm['precio']) . ")"; ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Asignar al Cliente</label>
                        <select name="cliente_id" class="form-select" required>
                            <?php if(count($clientes) == 0): ?>
                                <option value="">No hay clientes registrados aún</option>
                            <?php else: ?>
                                <?php foreach($clientes as $cli): ?>
                                    <option value="<?php echo $cli['id']; ?>"><?php echo $cli['nombre']; ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <button type="submit" name="crear_contrato" class="btn btn-warning text-white w-100" <?php echo (count($inmuebles_disponibles) == 0 || count($clientes) == 0) ? 'disabled' : ''; ?>>
                        Firmar y Registrar Contrato
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm p-4">
                <h4 class="mb-3">Historial de Trámites y Ventas</h4>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Trámite</th>
                                <th>Inmueble</th>
                                <th>Adquiriente / Inquilino</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($operaciones) == 0): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No se han cerrado operaciones comerciales todavía.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($operaciones as $op): ?>
                                    <tr>
                                        <td><?php echo $op['id']; ?></td>
                                        <td>
                                            <span class="badge <?php echo ($op['tipo'] == 'Venta') ? 'bg-danger' : 'bg-warning text-dark'; ?>">
                                                <?php echo $op['tipo']; ?>
                                            </span>
                                        </td>
                                        <td><strong><?php echo $op['inmueble_tipo']; ?></strong><br><small class="text-muted"><?php echo $op['ubicacion']; ?></small></td>
                                        <td><?php echo $op['cliente_nombre']; ?></td>
                                        <td><small><?php echo date('d/m/Y', strtotime($op['fecha_inicio'])); ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>