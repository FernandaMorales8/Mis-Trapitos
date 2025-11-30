<?php
require 'includes/db.php';
require 'includes/header.php';

$mensaje = isset($_GET['msg']) ? trim($_GET['msg']) : '';
$error = isset($_GET['error']) ? trim($_GET['error']) : '';

// Variables para mostrar el rango seleccionado
$rango_seleccionado = '';
$fecha_inicio_display = '';
$fecha_fin_display = '';
$ventas = [];

// Verificar si se seleccionó un rango de tiempo
if (isset($_POST['rango']) && !empty($_POST['rango'])) {
    $rango = $_POST['rango'];
    $rango_seleccionado = $rango;
    
    // Configurar las fechas dependiendo del rango seleccionado
    if ($rango == 'diario') {
        // HOY - desde inicio del día hasta fin del día
        $fecha_inicio = date('Y-m-d 00:00:00');
        $fecha_fin = date('Y-m-d 23:59:59');
        $fecha_inicio_display = date('d/m/Y');
        $fecha_fin_display = date('d/m/Y');
        
    } elseif ($rango == 'semanal') {
        // SEMANA ACTUAL - desde lunes hasta domingo
        $fecha_inicio = date('Y-m-d 00:00:00', strtotime('monday this week'));
        $fecha_fin = date('Y-m-d 23:59:59', strtotime('sunday this week'));
        $fecha_inicio_display = date('d/m/Y', strtotime('monday this week'));
        $fecha_fin_display = date('d/m/Y', strtotime('sunday this week'));
        
    } elseif ($rango == 'mensual') {
        // MES ACTUAL - desde primer día hasta último día
        $fecha_inicio = date('Y-m-01 00:00:00');
        $fecha_fin = date('Y-m-t 23:59:59');
        $fecha_inicio_display = date('01/m/Y');
        $fecha_fin_display = date('t/m/Y');
    }

    // DEBUG: Mostrar las fechas que se están usando
    error_log("Rango: $rango");
    error_log("Fecha inicio: $fecha_inicio");
    error_log("Fecha fin: $fecha_fin");

    if ($fecha_inicio && $fecha_fin) {
        // Consulta CORREGIDA - comparar datetime completo, no solo DATE()
        $sql = "SELECT v.*, c.nombre AS cliente_nombre, e.nombre AS empleado_nombre
                FROM Venta v
                LEFT JOIN Cliente c ON v.id_cliente = c.id_cliente
                INNER JOIN Empleado e ON v.id_empleado = e.id_empleado
                WHERE v.fecha BETWEEN ? AND ?
                ORDER BY v.fecha DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$fecha_inicio, $fecha_fin]);
        $ventas = $stmt->fetchAll();
        
        // DEBUG: Mostrar resultados
        error_log("Ventas encontradas: " . count($ventas));
    }
}
?>

<div class="container">
    <div class="page-header">
        <div>
            <p class="eyebrow">Ventas</p>
            <h1>Generar reporte de ventas</h1>
            <p class="muted">Selecciona el rango de fechas para generar el reporte.</p>
        </div>
    </div>

    <form method="POST" action="reportes_ventas.php">
        <div class="form-group">
            <label class="form-label">Selecciona un rango de tiempo:</label>
            <select name="rango" class="form-input" required>
                <option value="">Selecciona...</option>
                <option value="diario" <?= $rango_seleccionado == 'diario' ? 'selected' : '' ?>>Diario (hoy)</option>
                <option value="semanal" <?= $rango_seleccionado == 'semanal' ? 'selected' : '' ?>>Semanal (esta semana)</option>
                <option value="mensual" <?= $rango_seleccionado == 'mensual' ? 'selected' : '' ?>>Mensual (este mes)</option>
            </select>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Generar reporte</button>
        </div>
    </form>

    <?php if ($rango_seleccionado): ?>
        <div class="alert info">
            <strong>Rango seleccionado:</strong> <?= ucfirst($rango_seleccionado) ?><br>
            <strong>Periodo:</strong> <?= $fecha_inicio_display ?> - <?= $fecha_fin_display ?>
        </div>
    <?php endif; ?>

    <?php if (count($ventas) > 0): ?>
        <div class="table-wrapper">
    <h2>Ventas del periodo</h2>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Empleado</th>
                <th>Total</th>
                <th>Método de pago</th> <!-- Nueva columna para el método de pago -->
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ventas as $venta): ?>
                <tr>
                    <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($venta['fecha']))) ?></td>
                    <td><?= $venta['cliente_nombre'] ? htmlspecialchars($venta['cliente_nombre']) : 'Público general' ?></td>
                    <td><?= htmlspecialchars($venta['empleado_nombre']) ?></td>
                    <td>$<?= number_format($venta['total'], 2) ?></td>
                    <td><?= htmlspecialchars($venta['metodo_pago']) ?></td> <!-- Mostrar el método de pago -->
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


    <?php else: ?>
        <?php if ($rango_seleccionado): ?>
            <div class="alert error">
                No hay ventas registradas en el rango seleccionado.<br>
                <small>Periodo: <?= $fecha_inicio_display ?> - <?= $fecha_fin_display ?></small>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
