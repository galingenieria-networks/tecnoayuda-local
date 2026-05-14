<?php
// Datos de conexión
$servidor   = "localhost";
$usuario    = "root";
$contrasena = ""; // en XAMPP normalmente está vacío
$base_datos = "tecnoayuda_db";

// Crear conexión (objeto mysqli)
$conexion = new mysqli($servidor, $usuario, $contrasena, $base_datos);

// Verificar si hubo error
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>