<?php

$host = "localhost";
$dbname = "crud_php";
$user = "root";
$password = ""; // En XAMPP normalmente va vacío

try {
    $conexion = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $password
    );

    // Configuración recomendada
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}