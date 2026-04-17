<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
require_once '../../db/conexion.php';

// --- CONSULTAS SQL (IGUALES A LA VERSIÓN ANTERIOR) ---

// 1. Total de visitas hoy
$res_hoy = $conexion->query("SELECT COUNT(*) as total FROM visita WHERE fecha = CURDATE()");
$total_hoy = $res_hoy->fetch_assoc()['total'];

// 2. Total de visitas en el mes
$res_mes = $conexion->query("SELECT COUNT(*) as total FROM visita WHERE MONTH(fecha) = MONTH(CURDATE()) AND YEAR(fecha) = YEAR(CURDATE())");
$total_mes = $res_mes->fetch_assoc()['total'];

// 3. Despacho más visitado
$res_top = $conexion->query("SELECT d.nombre, COUNT(v.id_visita) as total 
                             FROM visita v 
                             INNER JOIN despacho d ON v.id_despacho = d.id_despacho 
                             GROUP BY v.id_despacho 
                             ORDER BY total DESC LIMIT 1");
$top_despacho = $res_top->fetch_assoc();

// 4. Listado completo para el Ranking y el Gráfico
$res_lista = $conexion->query("SELECT d.nombre, COUNT(v.id_visita) as cant 
                               FROM visita v 
                               INNER JOIN despacho d ON v.id_despacho = d.id_despacho 
                               GROUP BY d.id_despacho 
                               ORDER BY cant DESC");

// --- PREPARAR DATOS PARA EL GRÁFICO (MAGIA DE PHP A JS) ---
$labels = [];
$data = [];
$ranking_data = []; // Guardamos para la tabla

if ($res_lista->num_rows > 0) {
    while($row = $res_lista->fetch_assoc()) {
        $labels[] = htmlspecialchars($row['nombre']);
        $data[] = $row['cant'];
        $ranking_data[] = $row; // Guardamos para reusar en la tabla
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes Estadísticos Pro</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* CSS específico para el gráfico para que se vea simétrico */
        .chart-container {
            position: relative;
            margin: auto;
            height: 400px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reportes Estadísticos</h2>
        <p style="color: #7f8c8d;">Análisis visual de movimientos del mes actual.</p>

        <nav>
            <a href="registro.php">➕ Registro</a>
            <a href="consultas.php">🔍 Consultas</a>
            <a href="reportes.php" style="background: #eee;">📊 Reportes</a>
        </nav>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Visitas Hoy</h3>
                <p><?php echo $total_hoy; ?></p>
            </div>
            <div class="stat-card">
                <h3>Visitas este Mes</h3>
                <p><?php echo $total_mes; ?></p>
            </div>
            <div class="stat-card">
                <h3>Área más concurrida</h3>
                <p style="font-size: 18px; color: #3498db; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?php echo htmlspecialchars($top_despacho['nombre'] ?? 'N/A'); ?>">
                    <?php echo $top_despacho ? htmlspecialchars($top_despacho['nombre']) : 'N/A'; ?>
                </p>
            </div>
        </div>

        <div class="stat-card" style="margin-bottom: 30px; padding: 30px;">
            <h3 style="text-align: left; margin-bottom: 20px;">Visitas por Despacho - Mes Actual (Gráfico Visual)</h3>
            <div class="chart-container">
                <canvas id="graficoDespachos"></canvas>
            </div>
        </div>

        <h3>Ranking Detallado de Visitas</h3>
        <table>
            <thead>
                <tr>
                    <th>Nombre del Despacho / Área</th>
                    <th style="text-align: center;">Total de Visitas</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($ranking_data)): ?>
                    <?php foreach ($ranking_data as $fila): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                        <td style="text-align: center;"><strong><?php echo $fila['cant']; ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="2" style="text-align:center;">No hay datos para mostrar el ranking aún.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        // Obtenemos el contexto del canvas
        const ctx = document.getElementById('graficoDespachos').getContext('2d');

        // Definimos una paleta de colores profesionales y vibrantes (no monocromática)
        const coloresVibrantes = [
            'rgba(52, 152, 219, 0.85)',  /* Azul (Sistemas) */
            'rgba(46, 204, 113, 0.85)',  /* Verde (RRHH) */
            'rgba(155, 89, 182, 0.85)',  /* Violeta (Gerencia) */
            'rgba(241, 196, 15, 0.85)',  /* Amarillo/Oro (Legal) */
            'rgba(231, 76, 60, 0.85)',   /* Rojo (Fiscalía) */
            'rgba(230, 126, 34, 0.85)'   /* Naranja */
        ];

        // Usamos JSON_ENCODE para pasar los arrays de PHP a JavaScript de forma segura
        const etiquetas = <?php echo json_encode($labels); ?>;
        const datos = <?php echo json_encode($data); ?>;

        const myChart = new Chart(ctx, {
            type: 'bar', // Tipo de gráfico: barras
            data: {
                labels: etiquetas,
                datasets: [{
                    label: 'Cantidad de Visitas',
                    data: datos,
                    // Asignamos la paleta de colores (Chart.js los cicla automáticamente)
                    backgroundColor: coloresVibrantes,
                    borderColor: coloresVibrantes.map(color => color.replace('0.85', '1')), // Bordes más sólidos
                    borderWidth: 1,
                    borderRadius: 5 // Bordes redondeados modernos
                }]
            },
            options: {
                indexAxis: 'y', // MAGIA AQUÍ: Convierte la barra en horizontal (más profesional para nombres largos)
                responsive: true,
                maintainAspectRatio: false, // Permite que el CSS controle la altura
                plugins: {
                    legend: {
                        display: false // Ocultamos la leyenda para una apariencia más limpia
                    },
                    tooltip: {
                        enabled: true, // Mostramos información al pasar el mouse
                        backgroundColor: 'rgba(44, 62, 80, 0.9)'
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true, // El eje X siempre empieza en 0
                        grid: {
                            color: 'rgba(200, 200, 200, 0.2)' // Cuadrícula sutil
                        },
                        title: {
                            display: true,
                            text: 'Total de Visitas'
                        }
                    },
                    y: {
                        grid: {
                            display: false // Ocultamos la cuadrícula vertical para limpieza
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>