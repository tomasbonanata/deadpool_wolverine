<?php
require_once 'includes/auth.php';
requerir_login();

$userId = (int)$_SESSION['usuario']['id'];

$stmtPedidos = mysqli_prepare(
    $conexion,
    "SELECT id, total, estado, direccion_envio, creado_en
     FROM pedidos
     WHERE usuario_id = ?
     ORDER BY id DESC"
);
mysqli_stmt_bind_param($stmtPedidos, "i", $userId);
mysqli_stmt_execute($stmtPedidos);
$pedidos = mysqli_fetch_all(mysqli_stmt_get_result($stmtPedidos), MYSQLI_ASSOC);
mysqli_stmt_close($stmtPedidos);

$stmtDetalle = mysqli_prepare(
    $conexion,
    "SELECT d.cantidad, d.precio_unitario, p.nombre
     FROM detalle_pedido d
     INNER JOIN productos p ON d.producto_id = p.id
     WHERE d.pedido_id = ?"
);

$tituloPagina = 'Mis Pedidos - Deadpool & Wolverine Store';
require_once 'includes/header.php';
?>

<h1 style="color: #f5c518;">Mis Pedidos</h1>
<p style="color: #bbb; margin-top: -8px;">Consultá el detalle y el estado actualizado de tus compras.</p>

<?php if (!$pedidos): ?>
    <section class="card-form" style="max-width: 100%; text-align: center;">
        <p style="color: #ccc; margin-bottom: 16px;">Todavía no realizaste ningún pedido.</p>
        <a href="tienda.php" class="btn btn-primario">Explorar Tienda</a>
    </section>
<?php else: ?>
    <?php foreach ($pedidos as $ped): ?>
        <?php
        $pedId = (int)$ped['id'];
        mysqli_stmt_bind_param($stmtDetalle, "i", $pedId);
        mysqli_stmt_execute($stmtDetalle);
        $detalles = mysqli_fetch_all(mysqli_stmt_get_result($stmtDetalle), MYSQLI_ASSOC);
        ?>
        <article class="pedido-card">
            <div class="pedido-head">
                <div>
                    <strong style="color: #fff; font-size: 1.05rem;">Pedido #<?= $pedId ?></strong>
                    <span style="color: #aaa; margin-left: 10px;"><?= e(formatear_fecha($ped['creado_en'])) ?></span>
                </div>
                <span class="estado-pill"><?= e($ped['estado']) ?></span>
            </div>

            <p style="color: #ccc; margin: 0 0 12px;">
                <strong>Envío a:</strong> <?= e($ped['direccion_envio']) ?>
            </p>

            <ul style="margin: 0 0 12px; padding-left: 20px; color: #ddd;">
                <?php foreach ($detalles as $det): ?>
                    <li>
                        <?= e($det['nombre']) ?> &times; <?= (int)$det['cantidad'] ?>
                        ($<?= number_format((float)$det['precio_unitario'], 2, ',', '.') ?> c/u)
                    </li>
                <?php endforeach; ?>
            </ul>

            <p style="margin: 0; text-align: right; font-size: 1.1rem; color: #f5c518; font-weight: 800;">
                Total: $<?= number_format((float)$ped['total'], 2, ',', '.') ?>
            </p>
        </article>
    <?php endforeach; ?>
<?php endif; ?>

<?php
mysqli_stmt_close($stmtDetalle);
require_once 'includes/footer.php';
?>