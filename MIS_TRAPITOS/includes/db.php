<?php
date_default_timezone_set('America/Mexico_City');

$host = 'localhost';
$db   = 'mistrapitosdb';
$user = 'root';
$pass = ''; // En XAMPP suele ser vacío

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?> 