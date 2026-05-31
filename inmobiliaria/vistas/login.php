<?php
// vistas/login.php
session_start();
require_once '../config/conexion.php'; // Llamamos a la conexión

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo']);
    $contrasena = trim($_POST['contrasena']);

    if (!empty($correo) && !empty($contrasena)) {
        // Buscamos al usuario por su correo
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        $usuario = $stmt->fetch();

        // En un sistema real usaríamos password_verify, pero para tu entorno de desarrollo
        // validaremos directamente el texto plano que tengas guardado en la base de datos.
        if ($usuario && $contrasena === $usuario['contrasena']) {
            // Guardamos los datos del usuario en la sesión del navegador
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_rol'] = $usuario['rol_id'];

            // Redireccionamos según su Rol ID (1 = Admin, 2 = Agente, 3 = Cliente)
            if ($usuario['rol_id'] == 1) {
                header('Location: admin/dashboard.php');
            } elseif ($usuario['rol_id'] == 2) {
                header('Location: agente/dashboard.php');
            } else {
                header('Location: cliente/buscar.php');
            }
            exit;
        } else {
            $error = 'Correo o contraseña incorrectos.';
        }
    } else {
        $error = 'Por favor, llena todos los campos.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inmobiliaria - Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm p-4">
                <h3 class="text-center mb-4">Acceso al Sistema</h3>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo Electrónico</label>
                        <input type="email" name="correo" id="correo" class="form-class form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="contrasena" class="form-label">Contraseña</label>
                        <input type="password" name="contrasena" id="contrasena" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Ingresar</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>