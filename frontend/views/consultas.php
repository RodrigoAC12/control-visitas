<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

require_once '../../db/conexion.php';

// Cargar despachos para el filtro
$sql_despachos = "SELECT * FROM despacho ORDER BY nombre ASC";
$resultado_despachos = $conexion->query($sql_despachos);

// --- SISTEMA DE FILTROS AVANZADOS ---
$where = "WHERE 1=1"; 
$filtro_fecha = $_GET['fecha'] ?? '';
$filtro_visitante = $_GET['visitante'] ?? '';
$filtro_despacho = $_GET['id_despacho'] ?? '';

if (!empty($filtro_fecha)) {
    $where .= " AND v.fecha = '" . $conexion->real_escape_string($filtro_fecha) . "'";
}
if (!empty($filtro_visitante)) {
    $termino = $conexion->real_escape_string($filtro_visitante);
    $where .= " AND (p.nombre_completo LIKE '%$termino%' OR p.dni LIKE '%$termino%')";
}
if (!empty($filtro_despacho)) {
    $where .= " AND d.id_despacho = '" . $conexion->real_escape_string($filtro_despacho) . "'";
}

// Límite inteligente: solo si no hay filtros activos
$limite = "";
if (empty($filtro_fecha) && empty($filtro_visitante) && empty($filtro_despacho)) {
    $limite = " LIMIT 7";
}

// --- CONSULTA PRINCIPAL ---
$sql = "SELECT 
            v.id_visita, 
            p.dni, 
            p.nombre_completo, 
            v.persona_visitada, 
            d.nombre AS despacho, 
            v.fecha, 
            v.hora_entrada, 
            v.hora_salida,
            TIMEDIFF(v.hora_salida, v.hora_entrada) AS tiempo_permanencia
        FROM visita v
        INNER JOIN persona p ON v.id_persona = p.id_persona
        INNER JOIN despacho d ON v.id_despacho = d.id_despacho
        $where
        ORDER BY v.fecha DESC, v.hora_entrada DESC
        $limite";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultas y Filtros</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <div class="container">
        <h2>Panel de Consultas</h2>
        <p style="margin-top: 0; color: #7f8c8d; margin-bottom: 20px;">
            Usuario activo: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong> | <a href="../../backend/logout.php" style="color: #e74c3c;">Cerrar Sesión</a>
        </p>
        
        <nav>
            <a href="registro.php">➕ Nuevo Registro</a>
            <a href="consultas.php">🔄 Limpiar Filtros</a>
            <a href="reportes.php">📊 Reportes</a>
        </nav>

        <div class="filter-container">
            <form action="consultas.php" method="GET" class="filter-grid">
                <div class="filter-group">
                    <label for="fecha">Fecha:</label>
                    <input type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($filtro_fecha); ?>">
                </div>
                
                <div class="filter-group">
                    <label for="visitante">Visitante o DNI:</label>
                    <input type="text" id="visitante" name="visitante" placeholder="Nombre o DNI..." value="<?php echo htmlspecialchars($filtro_visitante); ?>">
                </div>
                
                <div class="filter-group">
                    <label for="id_despacho">Despacho:</label>
                    <select id="id_despacho" name="id_despacho">
                        <option value="">Todos...</option>
                        <?php
                        if ($resultado_despachos->num_rows > 0) {
                            while($despacho = $resultado_despachos->fetch_assoc()) {
                                $selected = ($filtro_despacho == $despacho['id_despacho']) ? "selected" : "";
                                echo "<option value='" . $despacho['id_despacho'] . "' $selected>" . htmlspecialchars($despacho['nombre']) . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <button type="submit">Buscar</button>
                </div>
            </form>

            <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <?php if (empty($filtro_fecha) && empty($filtro_visitante) && empty($filtro_despacho)): ?>
                        <span class="text-muted">* Mostrando los 7 registros más recientes.</span>
                    <?php else: ?>
                        <span class="text-muted" style="color: #27ae60; font-weight: 600;">Filtrando historial completo...</span>
                    <?php endif; ?>
                </div>
                
                <a href="../../backend/exportar_excel.php?fecha=<?php echo $filtro_fecha; ?>&visitante=<?php echo $filtro_visitante; ?>&id_despacho=<?php echo $filtro_despacho; ?>" 
                   class="btn" 
                   style="background-color: #27ae60; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                   📊 Exportar a Excel
                </a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Visitante</th>
                    <th>Visitado</th>
                    <th>Despacho</th>
                    <th>Fecha</th>
                    <th>Entrada</th>
                    <th>Salida</th>
                    <th>Tiempo</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($resultado->num_rows > 0) {
                    while($fila = $resultado->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($fila['dni']) . "</td>";
                        echo "<td>" . htmlspecialchars($fila['nombre_completo']) . "</td>";
                        echo "<td>" . htmlspecialchars($fila['persona_visitada']) . "</td>";
                        echo "<td>" . htmlspecialchars($fila['despacho']) . "</td>";
                        echo "<td>" . date('d/m/Y', strtotime($fila['fecha'])) . "</td>";
                        echo "<td>" . htmlspecialchars($fila['hora_entrada']) . "</td>";
                        
                        if ($fila['hora_salida'] == null) {
                            echo "<td><span class='badge-warning'>En curso</span></td>";
                            echo "<td>-</td>"; 
                            echo "<td>
                                    <form action='../../backend/salida_controller.php' method='POST' style='margin:0;'>
                                        <input type='hidden' name='id_visita' value='" . $fila['id_visita'] . "'>
                                        <button type='submit' style='background-color: #e74c3c; height: auto; padding: 5px 10px; font-size: 11px;'>Salida</button>
                                    </form>
                                  </td>";
                        } else {
                            echo "<td>" . htmlspecialchars($fila['hora_salida']) . "</td>";
                            echo "<td><strong>" . htmlspecialchars($fila['tiempo_permanencia'] ?? '00:00') . "</strong></td>";
                            echo "<td><span class='badge-success'>Finalizada</span></td>";
                        }
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='9' style='text-align:center; padding: 30px;'>No se encontraron registros coincidentes.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php $conexion->close(); ?>