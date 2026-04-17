<?php
require_once '../db/conexion.php';

// 1. Configurar cabeceras para descarga de Excel
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=Reporte_Visitas_" . date('Y-m-d') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// 2. Capturar los filtros (igual que en consultas.php)
$where = "WHERE 1=1";
$fecha = $_GET['fecha'] ?? '';
$visitante = $_GET['visitante'] ?? '';
$id_despacho = $_GET['id_despacho'] ?? '';

if (!empty($fecha)) {
    $where .= " AND v.fecha = '" . $conexion->real_escape_string($fecha) . "'";
}
if (!empty($visitante)) {
    $termino = $conexion->real_escape_string($visitante);
    $where .= " AND (p.nombre_completo LIKE '%$termino%' OR p.dni LIKE '%$termino%')";
}
if (!empty($id_despacho)) {
    $where .= " AND d.id_despacho = '" . $conexion->real_escape_string($id_despacho) . "'";
}

// 3. Consultar la data
$sql = "SELECT p.dni, p.nombre_completo, v.persona_visitada, d.nombre AS despacho, 
               v.fecha, v.hora_entrada, v.hora_salida 
        FROM visita v
        INNER JOIN persona p ON v.id_persona = p.id_persona
        INNER JOIN despacho d ON v.id_despacho = d.id_despacho
        $where
        ORDER BY v.fecha DESC";

$resultado = $conexion->query($sql);

// 4. Generar la tabla HTML que Excel leerá automáticamente
echo "<table border='1'>";
echo "<tr style='background-color: #2c3e50; color: white;'>
        <th>DNI</th>
        <th>Visitante</th>
        <th>Persona Visitada</th>
        <th>Despacho</th>
        <th>Fecha</th>
        <th>Entrada</th>
        <th>Salida</th>
      </tr>";

if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $fila['dni'] . "</td>";
        echo "<td>" . utf8_decode($fila['nombre_completo']) . "</td>";
        echo "<td>" . utf8_decode($fila['persona_visitada']) . "</td>";
        echo "<td>" . utf8_decode($fila['despacho']) . "</td>";
        echo "<td>" . $fila['fecha'] . "</td>";
        echo "<td>" . $fila['hora_entrada'] . "</td>";
        echo "<td>" . ($fila['hora_salida'] ?? 'En curso') . "</td>";
        echo "</tr>";
    }
}
echo "</table>";

$conexion->close();
?>