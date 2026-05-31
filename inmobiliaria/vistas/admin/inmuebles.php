<?php
// vistas/admin/inmuebles.php
session_start();
require_once '../../config/conexion.php';

if (!isset($_SESSION['usuario_rol']) || ($_SESSION['usuario_rol'] != 1 && $_SESSION['usuario_rol'] != 2)) {
    header('Location: ../login.php');
    exit;
}

$mensaje = '';

// 1. LÓGICA PARA ELIMINAR PROPIEDAD
if (isset($_GET['eliminar'])) {
    $id_eliminar = $_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM inmuebles WHERE id = ?");
    if ($stmt->execute([$id_eliminar])) {
        $mensaje = '<div class="alert alert-success">Propiedad eliminada correctamente.</div>';
    } else {
        $mensaje = '<div class="alert alert-danger">Error al eliminar la propiedad.</div>';
    }
}

// 2. LÓGICA PARA CREAR PROPIEDAD
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {
    $tipo = $_POST['tipo'];
    $ubicacion = $_POST['ubicacion'];
    $superficie = $_POST['superficie'];
    $precio = $_POST['precio'];
    $descripcion = $_POST['descripcion'];

    if (!empty($tipo) && !empty($ubicacion) && !empty($superficie) && !empty($precio)) {
        $stmt = $pdo->prepare("INSERT INTO inmuebles (tipo, ubicacion, superficie, precio, descripcion) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$tipo, $ubicacion, $superficie, $precio, $descripcion])) {
            $mensaje = '<div class="alert alert-success">Propiedad registrada correctamente.</div>';
        }
    }
}

// 3. LÓGICA PARA ACTUALIZAR (EDITAR) PROPIEDAD
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar'])) {
    $id_editar = $_POST['id'];
    $tipo = $_POST['tipo'];
    $ubicacion = $_POST['ubicacion'];
    $superficie = $_POST['superficie'];
    $precio = $_POST['precio'];
    $estado = $_POST['estado'];
    $descripcion = $_POST['descripcion'];

    $stmt = $pdo->prepare("UPDATE inmuebles SET tipo=?, ubicacion=?, superficie=?, precio=?, estado=?, descripcion=? WHERE id=?");
    if ($stmt->execute([$tipo, $ubicacion, $superficie, $precio, $estado, $descripcion, $id_editar])) {
        $mensaje = '<div class="alert alert-success">Propiedad actualizada correctamente.</div>';
    }
}

// TRAER DATOS DE LA PROPIEDAD A EDITAR (SI SE SELECCIONÓ)
$inmueble_a_editar = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare("SELECT * FROM inmuebles WHERE id = ?");
    $stmt->execute([$_GET['editar']]);
    $inmueble_a_editar = $stmt->fetch();
}

// CONSULTA GENERAL
$query = $pdo->query("SELECT * FROM inmuebles ORDER BY id DESC");
$inmuebles = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Inmuebles - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">🏠 Panel Admin - Inmuebles</span>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Volver al Dashboard</a>
    </div>
</nav>

<div class="container">
    <?php echo $mensaje; ?>

    <div class="row">
        
        <div class="col-md-4">
            <div class="card shadow-sm p-4 mb-4">
                <?php if ($inmueble_a_editar): ?>
                    <h4 class="mb-3 text-warning">Editar Propiedad #<?php echo $inmueble_a_editar['id']; ?></h4>
                    <form action="inmuebles.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $inmueble_a_editar['id']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Tipo</label>
                            <select name="tipo" class="form-select" required>
                                <option value="Casa" <?php echo $inmueble_a_editar['tipo'] == 'Casa' ? 'selected' : ''; ?>>Casa</option>
                                <option value="Departamento" <?php echo $inmueble_a_editar['tipo'] == 'Departamento' ? 'selected' : ''; ?>>Departamento</option>
                                <option value="Terreno" <?php echo $inmueble_a_editar['tipo'] == 'Terreno' ? 'selected' : ''; ?>>Terreno</option>
                                <option value="Oficina" <?php echo $inmueble_a_editar['tipo'] == 'Oficina' ? 'selected' : ''; ?>>Oficina</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ubicación</label>
                            <input type="text" name="ubicacion" class="form-control" value="<?php echo $inmueble_a_editar['ubicacion']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Superficie ($m^2$)</label>
                            <input type="number" name="superficie" class="form-control" value="<?php echo $inmueble_a_editar['superficie']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Precio ($)</label>
                            <input type="number" step="0.01" name="precio" class="form-control" value="<?php echo $inmueble_a_editar['precio']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Estado</label>
                            <select name="estado" class="form-select">
                                <option value="Disponible" <?php echo $inmueble_a_editar['estado'] == 'Disponible' ? 'selected' : ''; ?>>Disponible</option>
                                <option value="Vendido" <?php echo $inmueble_a_editar['estado'] == 'Vendido' ? 'selected' : ''; ?>>Vendido</option>
                                <option value="Alquilado" <?php echo $inmueble_a_editar['estado'] == 'Alquilado' ? 'selected' : ''; ?>>Alquilado</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3" required><?php echo $inmueble_a_editar['descripcion']; ?></textarea>
                        </div>
                        <button type="submit" name="actualizar" class="btn btn-warning text-white w-100">Actualizar Cambios</button>
                        <a href="inmuebles.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                    </form>
                <?php else: ?>
                    <h4 class="mb-3">Registrar Propiedad</h4>
                    <form action="inmuebles.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Tipo de Inmueble</label>
                            <select name="tipo" class="form-select" required>
                                <option value="Casa">Casa</option>
                                <option value="Departamento">Departamento</option>
                                <option value="Terreno">Terreno</option>
                                <option value="Oficina">Oficina</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ubicación / Dirección</label>
                            <input type="text" name="ubicacion" class="form-control" placeholder="Ej: Av. Principal 123" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Superficie ($m^2$)</label>
                            <input type="number" name="superficie" class="form-control" placeholder="Ej: 120" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Precio ($)</label>
                            <input type="number" step="0.01" name="precio" class="form-control" placeholder="Ej: 85000" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3" placeholder="Detalles..." required></textarea>
                        </div>
                        <button type="submit" name="crear" class="btn btn-primary w-100">Guardar Propiedad</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm p-4">
                <h4 class="mb-3">Lista de Propiedades</h4>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Tipo</th>
                                <th>Ubicación</th>
                                <th>Precio</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($inmuebles) == 0): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No hay propiedades.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($inmuebles as $inmueble): ?>
                                    <tr>
                                        <td><?php echo $inmueble['id']; ?></td>
                                        <td><span class="badge bg-secondary"><?php echo $inmueble['tipo']; ?></span></td>
                                        <td><?php echo $inmueble['ubicacion']; ?></td>
                                        <td><strong>$<?php echo number_format($inmueble['precio'], 2); ?></strong></td>
                                        <td>
                                            <?php 
                                            $badge_class = 'bg-success';
                                            if ($inmueble['estado'] == 'Vendido') $badge_class = 'bg-danger';
                                            if ($inmueble['estado'] == 'Alquilado') $badge_class = 'bg-warning text-dark';
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>"><?php echo $inmueble['estado']; ?></span>
                                        </td>
                                        <td>
                                            <a href="inmuebles.php?editar=<?php echo $inmueble['id']; ?>" class="btn btn-warning btn-sm text-white">⚙️</a>
                                            <a href="inmuebles.php?eliminar=<?php echo $inmueble['id']; ?>" onclick="return confirm('¿Seguro que quieres borrar este inmueble?')" class="btn btn-danger btn-sm">🗑️</a>
                                        </td>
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