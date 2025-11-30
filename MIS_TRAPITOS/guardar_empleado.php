<?php
require 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: agregar_empleado.php');
    exit;
}

$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
$contrasena = isset($_POST['contrasena']) ? trim($_POST['contrasena']) : '';
$rol = isset($_POST['rol']) ? trim($_POST['rol']) : '';

if ($nombre === '' || $usuario === '' || $contrasena === '') {
    $params = http_build_query([
        'error' => 'El nombre, usuario y contraseña son obligatorios.',
        'nombre' => $nombre,
        'usuario' => $usuario,
        'rol' => $rol
    ]);
    header('Location: agregar_empleado.php?' . $params); 
    exit;
}

try {

    $stmt = $pdo->prepare('INSERT INTO Empleado (nombre, usuario, contrasena, rol) VALUES (?, ?, ?, ?)');
     $stmt->execute([$nombre, $usuario, $contrasena, $rol]);
    header('Location: empleados.php?msg=Empleado registrado correctamente');
    exit;
} catch (PDOException $e) {
    $params = http_build_query([
        'error' => 'No se pudo guardar el empleado. Inténtalo de nuevo.',
        'nombre' => $nombre,
        'usuario' => $usuario,
        'rol' => $rol
    ]);
    header('Location: agregar_empleado.php?' . $params);
    exit;
}