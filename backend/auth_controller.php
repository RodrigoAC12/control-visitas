<?php
// Iniciamos las sesiones para que el sistema "recuerde" que el usuario ya entró
session_start();

// Traemos nuestro puente de conexión a la base de datos
require_once '../db/conexion.php';

// Verificamos que los datos hayan llegado por POST (desde el formulario)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_ingresado = $_POST['usuario'];
    $password_ingresada = $_POST['password'];

    // Preparamos la consulta para buscar al usuario de forma segura
    $stmt = $conexion->prepare("SELECT id, password FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario_ingresado);
    $stmt->execute();
    $resultado = $stmt->get_result();

    // Verificamos si el usuario existe en la base de datos
    if ($fila = $resultado->fetch_assoc()) {
        
        // Verificamos si la contraseña coincide (como es prueba, texto plano)
        if ($password_ingresada === $fila['password']) {
            // ¡Éxito! Guardamos datos en la sesión y enviamos al sistema
            $_SESSION['usuario'] = $usuario_ingresado;
            header("Location: ../frontend/views/registro.php");
            exit();
        } else {
            // Contraseña mal
            echo "<h3>Contraseña incorrecta.</h3>";
            echo "<a href='../frontend/views/login.php'>Volver a intentar</a>";
        }
    } else {
        // Usuario no existe
        echo "<h3>Usuario no encontrado en el sistema.</h3>";
        echo "<a href='../frontend/views/login.php'>Volver a intentar</a>";
    }

    $stmt->close();
}
$conexion->close();
?>