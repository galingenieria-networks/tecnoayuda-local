<?php
// Incluir la conexión
require_once "conexion.php";

// Verificar que el formulario llegó por POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Recibir los datos del formulario
    $nombre      = $_POST["nombre_completo"] ?? "";
    $correo      = $_POST["correo"] ?? "";
    $telefono    = $_POST["telefono"] ?? "";
    $tipo        = $_POST["tipo_servicio"] ?? "";
    $preferencia = $_POST["preferencia_contacto"] ?? "";
    $descripcion = $_POST["descripcion"] ?? "";

    // 2. Preparar la consulta SQL con parámetros
    $sql = "INSERT INTO solicitudes_servicio 
            (nombre_completo, correo, telefono, tipo_servicio, preferencia_contacto, descripcion) 
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        // 3. Enlazar parámetros (todas cadenas: ssssss)
        $stmt->bind_param("ssssss", $nombre, $correo, $telefono, $tipo, $preferencia, $descripcion);

        // 4. Ejecutar la consulta
        if ($stmt->execute()) {
            echo "Solicitud registrada correctamente.";
        } else {
            echo "Error al registrar la solicitud: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error al preparar la consulta: " . $conexion->error;
    }

    $conexion->close();
} else {
    echo "Acceso no válido.";
}
?>