<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

require_once '../../db/conexion.php';
$sql_despachos = "SELECT * FROM despacho ORDER BY nombre ASC";
$resultado_despachos = $conexion->query($sql_despachos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Visitas</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <div class="container" style="max-width: 700px;"> 
        <h2>Registrar Nueva Visita</h2>
        <p style="margin-top: 0; color: #7f8c8d; margin-bottom: 20px;">
            Usuario activo: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong> | <a href="../../backend/logout.php" style="color: #e74c3c;">Cerrar Sesión</a>
        </p>
        
        <nav>
            <a href="registro.php" style="background: #eee;">➕ Nuevo Registro</a>
            <a href="consultas.php">🔍 Panel de Consultas</a>
            <a href="reportes.php">📊 Reportes</a>
        </nav>

        <?php
        if (isset($_SESSION['mensaje'])) {
            $clase_alerta = ($_SESSION['tipo_mensaje'] == 'success') ? 'alert-success' : 'alert-error';
            echo "<div class='alert {$clase_alerta}'>" . $_SESSION['mensaje'] . "</div>";
            unset($_SESSION['mensaje']);
            unset($_SESSION['tipo_mensaje']);
        }
        ?>

        <form action="../../backend/registro_controller.php" method="POST">
            <div class="form-group">
                <label for="dni">DNI del Visitante:</label>
                <input type="text" id="dni" name="dni" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="nombre_completo">Nombre del Visitante:</label>
                <input type="text" id="nombre_completo" name="nombre_completo" required>
            </div>
            
            <div class="form-group">
                <label for="id_despacho">Despacho/Área a visitar:</label>
                <select id="id_despacho" name="id_despacho" required onchange="cargarFuncionarios()">
                    <option value="">Seleccione un área...</option>
                    <?php
                    if ($resultado_despachos->num_rows > 0) {
                        while($despacho = $resultado_despachos->fetch_assoc()) {
                            // Guardamos el nombre del despacho en un atributo 'data-nombre' para que JS lo lea
                            echo "<option value='" . $despacho['id_despacho'] . "' data-nombre='" . htmlspecialchars($despacho['nombre']) . "'>" . htmlspecialchars($despacho['nombre']) . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="persona_visitada_select">Funcionario a visitar:</label>
                <select id="persona_visitada_select" name="persona_visitada_select" required onchange="manejarSeleccion()">
                    <option value="">Primero seleccione un despacho...</option>
                </select>
            </div>

            <div class="form-group" id="div_ingreso_manual" style="display: none;">
                <label for="persona_visitada_manual">Escriba el nombre del nuevo funcionario:</label>
                <input type="text" id="persona_visitada_manual" name="persona_visitada_manual">
            </div>
            
            <button type="submit" style="width: 100%; margin-top: 10px;">Guardar Visita</button>
        </form>
    </div>
    <script src="../assets/js/main.js"></script>
</body>
</html>