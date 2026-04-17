<?php
session_start();

// Validar que el usuario esté logeado por seguridad
if (!isset($_SESSION['usuario'])) {
    header("Location: ../frontend/views/login.php");
    exit();
}

require_once '../db/conexion.php';

// Verificamos que los datos vengan por el método POST (al presionar el botón)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_visita'])) {
    
    // Obtenemos el ID de la visita y lo sanitizamos (forzando que sea un número entero)
    $id_visita = intval($_POST['id_visita']);

    // Preparamos la consulta para actualizar solo la hora de salida
    // CURTIME() es una función de MySQL que obtiene la hora exacta del servidor en ese instante
    $sql = "UPDATE visita SET hora_salida = CURTIME() WHERE id_visita = ?";
    $stmt = $conexion->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("i", $id_visita);
        $stmt->execute();
        $stmt->close();
    }
}

$conexion->close();

// Una vez actualizada la base de datos, redirigimos inmediatamente de vuelta a la tabla
header("Location: ../frontend/views/consultas.php");
exit();
?>