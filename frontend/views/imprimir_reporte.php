<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
require_once '../../db/conexion.php';
$sql = "SELECT * FROM visitas ORDER BY fecha DESC, hora_entrada DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Visitas</title>
    <style>
        /* Estilos en blanco y negro especiales para impresoras/PDF */
        body { font-family: Arial, sans-serif; color: #000; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        
        /* Ocultamos los botones al momento de imprimir */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h2>Reporte General de Visitas</h2>
        <p>Generado el: <?php echo date('d/m/Y H:i'); ?></p>
    </div>

    <button class="no-print" onclick="window.print()" style="margin-bottom:20px; padding:10px; cursor:pointer;">
        Imprimir / Guardar como PDF
    </button>

    <table>
        <thead>
            <tr>
                <th>DNI</th>
                <th>Visitante</th>
                <th>A quién visitó</th>
                <th>Despacho</th>
                <th>Fecha</th>
                <th>Entrada</th>
                <th>Salida</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($resultado->num_rows > 0) {
                while($fila = $resultado->fetch_assoc()) {
                    $salida = ($fila['hora_salida'] == null) ? "En curso" : $fila['hora_salida'];
                    echo "<tr>";
                    echo "<td>" . $fila['dni'] . "</td>";
                    echo "<td>" . $fila['nombre_completo'] . "</td>";
                    echo "<td>" . $fila['a_quien_visita'] . "</td>";
                    echo "<td>" . $fila['despacho'] . "</td>";
                    echo "<td>" . date('d/m/Y', strtotime($fila['fecha'])) . "</td>";
                    echo "<td>" . $fila['hora_entrada'] . "</td>";
                    echo "<td>" . $salida . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>No hay visitas registradas.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>
<?php $conexion->close(); ?>