<?php
// config/conexion.php

$host = '127.0.0.1';
$db   = 'inmobiliaria_db'; // El nombre de la base de datos que creamos
$user = 'root';            // Usuario por defecto de XAMPP
$pass = '';                // En XAMPP viene vacío (sin contraseña)
$charset = 'utf8mb4';      // Para que acepte tildes y la Ñ

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Intentamos conectar con la base de datos usando PDO (un método muy seguro)
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Si algo sale mal, nos avisa qué pasó
    die("Error al conectar a la base de datos: " . $e->getMessage());
}
?>