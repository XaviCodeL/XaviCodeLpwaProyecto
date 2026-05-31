<?php
// vistas/admin/clientes.php
session_start();
require_once '../../config/conexion.php';

// Seguridad: Solo administradores
if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] != 1) {
    header('Location: ../login.php');
    exit;
}

$mensaje = '';

// 1. LÓGICA PARA ELIMINAR UN USUARIO
if (isset($_GET['eliminar'])) {
    $id_eliminar = $_GET['eliminar'];
    
    // Evitar que el administrador se elimine a sí mismo por error
    if ($id_eliminar == $_SESSION['usuario_id']) {
        $mensaje = '<div class="alert alert-danger">No puedes eliminar tu propia cuenta activa.</div>';
    } else {
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
        if ($stmt->execute([$id_eliminar])) {
            $mensaje = '<div class="alert alert-success">Usuario eliminado correctamente.</div>';
        } else {
            $mensaje = '<div class="alert alert-danger">Error al eliminar; el usuario podría estar ligado a un trámite activo.</div>';
        }
    }
}

// 2. LÓGICA PARA REGISTRAR UN NUEVO USUARIO (AGENTE O CLIENTE)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $contrasena = trim($_POST['contrasena']);
    $telefono = trim($_POST['telefono']);
    $rol_id = $_POST['rol_id'];

    if (!empty($nombre) && !empty($correo) && !empty($contrasena) && !empty($rol_id)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, correo, contrasena, telefono, rol_id) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$nombre, $correo, $contrasena, $telefono, $rol_id])) {
                $mensaje = '<div class="alert alert-success">Usuario registrado con éxito.</div>';
            }
        } catch (\PDOException $e) {
            // Manejar si el correo ya existe (columna UNIQUE)
            $mensaje = '<div class="alert alert-danger">El correo electrónico ya está registrado por otro usuario.</div>';
        }
    }
}

// 3. CONSULTA PARA TRAER USUARIOS CON SUS ROLES CORRESPONDIENTES
$query = $pdo->query("
    SELECT u.*, r.nombre AS nombre_rol 
    FROM usuarios u 
    INNER JOIN roles r ON u.rol_id = r.id 
    ORDER BY u.id DESC
");
$usuarios = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">👥 Panel Admin - Cuentas y Usuarios</span>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">Volver al Dashboard</a>
    </div>
</nav>

<div class="container">
    <?php echo $mensaje; ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm p-4 mb-4">
                <h4 class="mb-3">Nuevo Usuario</h4>
                <form action="clientes.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nombre Completo</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Juan Pérez" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo Electrónico</label>
                        <input type="email" name="correo" class="form-control" placeholder="user@gmail.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña de Acceso</label>
                        <input type="password" name="contrasena" class="form-control" placeholder="Mínimo 6 caracteres" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono / Celular</label>
                        <input type="text" name="telefono" class="form-control" placeholder="Ej: 0987654321">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rol del Usuario</label>
                        <select name="rol_id" class="form-select" required>
                            <option value="2">Agente inmobiliario</option>
                            <option value="3">Cliente</option>
                        </select>
                    </div>
                    <button type="submit" name="crear" class="btn btn-success w-100">Registrar Usuario</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm p-4">
                <h4 class="mb-3">Usuarios en el Sistema</h4>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usr): ?>
                                <tr>
                                    <td><?php echo $usr['id']; ?></td>
                                    <td><strong><?php echo $usr['nombre']; ?></strong><br><small class="text-muted"><?php echo $usr['telefono']; ?></small></td>
                                    <td><?php echo $usr['correo']; ?></td>
                                    <td>
                                        <?php 
                                        $badge = 'bg-info text-dark';
                                        if ($usr['rol_id'] == 1) $badge = 'bg-danger text-white';
                                        if ($usr['rol_id'] == 2) $badge = 'bg-warning text-dark';
                                        ?>
                                        <span class="badge <?php echo $badge; ?>"><?php echo $usr['nombre_rol']; ?></span>
                                    </td>
                                    <td>
                                        <a href="clientes.php?eliminar=<?php echo $usr['id']; ?>" onclick="return confirm('¿Seguro que deseas dar de baja a este usuario?')" class="btn btn-danger btn-sm">🗑️</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>