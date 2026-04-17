<?php
session_start();
require_once '../db/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dni = $_POST['dni'];
    $nombre = $_POST['nombre_completo'];
    $id_despacho = $_POST['id_despacho'];
    
    // --- NUEVA LÓGICA: Determinar a qué persona está visitando ---
    // Si en la lista eligió "Otro", tomamos lo que escribió a mano. Si no, tomamos el de la lista.
    if ($_POST['persona_visitada_select'] === 'Otro') {
        $persona_visitada = $_POST['persona_visitada_manual'];
    } else {
        $persona_visitada = $_POST['persona_visitada_select'];
    }
    // -------------------------------------------------------------
    
    // Verificar si el visitante ya existe
    $stmt_persona = $conexion->prepare("SELECT id_persona FROM persona WHERE dni = ?");
    $stmt_persona->bind_param("s", $dni);
    $stmt_persona->execute();
    $resultado_persona = $stmt_persona->get_result();
    
    if ($fila_persona = $resultado_persona->fetch_assoc()) {
        $id_persona = $fila_persona['id_persona'];
    } else {
        // Insertar nuevo visitante
        $stmt_insert_persona = $conexion->prepare("INSERT INTO persona (dni, nombre_completo) VALUES (?, ?)");
        $stmt_insert_persona->bind_param("ss", $dni, $nombre);
        $stmt_insert_persona->execute();
        $id_persona = $stmt_insert_persona->insert_id; 
        $stmt_insert_persona->close();
    }
    $stmt_persona->close();

    // Registrar visita
    $sql_visita = "INSERT INTO visita (id_persona, id_despacho, persona_visitada, fecha, hora_entrada) 
                   VALUES (?, ?, ?, CURDATE(), CURTIME())";
    $stmt_visita = $conexion->prepare($sql_visita);
    $stmt_visita->bind_param("iis", $id_persona, $id_despacho, $persona_visitada);

    if ($stmt_visita->execute()) {
        $_SESSION['mensaje'] = "✅ ¡Visita registrada correctamente!";
        $_SESSION['tipo_mensaje'] = "success";
    } else {
        $_SESSION['mensaje'] = "❌ Error al registrar la visita: " . $conexion->error;
        $_SESSION['tipo_mensaje'] = "error";
    }
    $stmt_visita->close();
    
    header("Location: ../frontend/views/registro.php");
    exit();
}
$conexion->close();
?>