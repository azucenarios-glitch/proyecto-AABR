<?php
require_once __DIR__ . "/../config/auth.php";

$servidor   = "localhost";
$usuario    = "root";
$password   = "";
$base_datos = "proyecto-aabr";

$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");

return $conexion;
