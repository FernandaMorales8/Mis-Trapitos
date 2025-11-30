<?php
// --- Control de sesión ---
//session_start();

// Si no hay usuario logueado, mandar al login, EXCEPTO si ya estamos en login.php

// --- Conexión y header ---
require 'includes/db.php';
require 'includes/header.php';

$sqlMovimientos = "
    SELECT 
        i.id_inventario,
        i.id_producto,
        i.tipo_movimiento,
        i.cantidad,
        i.fecha_movimiento,
        i.observaciones,
        p.nombre AS producto_nombre,
        p.talla,
        p.color
    FROM Inventario i
    LEFT JOIN Producto p ON i.id_producto = p.id_producto
    ORDER BY i.fecha_movimiento DESC
";

$movimientos = $pdo->query($sqlMovimientos)->fetchAll(PDO::FETCH_ASSOC);

$mensaje = isset($_GET['msg']) ? trim($_GET['msg']) : '';
?>

<div class="container">
    <div class="page-header">
        <div>
            <p class="eyebrow">Inventario</p>
            <h1>Historial de movimientos</h1>
            <p class="muted">Consulta todas las entradas, salidas y ajustes de tu inventario.</p>
        </div>
        <div class="page-actions">
            <a class="btn" href="agregar_movimiento.php">Registrar movimiento</a>
        </div>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert success">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <div class="table-wrapper">
        <div class="table-header">
            <h2>Movimientos registrados</h2>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Producto</th>
                    <th>Talla</th>
                    <th>Color</th>
                    <th>Tipo de movimiento</th>
                    <th>Cantidad</th>
                    <th>Fecha</th>
                    <th>Observaciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($movimientos) > 0): ?>
                    <?php foreach ($movimientos as $mov): ?>
                        <tr>
                            <td><?= htmlspecialchars($mov['id_inventario']) ?></td>
                            <td><?= htmlspecialchars($mov['producto_nombre'] ?? 'Sin nombre') ?></td>
                            <td><?= htmlspecialchars($mov['talla'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($mov['color'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($mov['tipo_movimiento']) ?></td>
                            <td><?= htmlspecialchars($mov['cantidad']) ?></td>
                            <td><?= htmlspecialchars($mov['fecha_movimiento']) ?></td>
                            <td><?= htmlspecialchars($mov['observaciones'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align:center; padding:20px;">
                            Aún no hay movimientos registrados.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
