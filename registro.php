<?php
$conexion = new mysqli("localhost", "root", "", "registro_neon");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']); // <-- Nuevo campo
    $monto = floatval($_POST['monto']);
    $descripcion = trim($_POST['descripcion']);

    if ($nombre && $email && $monto && $direccion) {
        // Ahora la consulta tiene 6 placeholders
        $stmt = $conexion->prepare("INSERT INTO personas_pagos (nombre, email, telefono, direccion, monto, descripcion) VALUES (?, ?, ?, ?, ?, ?)");
        
        if ($stmt) {
            // Tipos: s = string, d = double
            $stmt->bind_param("ssssds", $nombre, $email, $telefono, $direccion, $monto, $descripcion);

            if ($stmt->execute()) {
                echo "¡Registro exitoso!";
            } else {
                echo "Error al guardar: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Error en la preparación de la consulta: " . $conexion->error;
        }
    } else {
        echo "Todos los campos obligatorios deben llenarse.";
    }
} else {
    echo "Acceso denegado.";
}

$conexion->close();
?>
