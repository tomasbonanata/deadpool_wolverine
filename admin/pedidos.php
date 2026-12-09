<?php
require_once '../includes/auth.php';
requerir_admin();

$estadosValidos = ['Pendiente', 'En preparación', 'Enviado', 'Entregado', 'Cancelado'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pedidoId = (int)($_POST['pedido_id'] ?? 0);
    $nuevoEstado = $_POST['estado'] ?? '';

    if ($pedidoId <= 0 || !in_array($nuevoEstado, $estadosValidos, true)) {
        set_flash('error', 'Datos inválidos para actualizar el pedido.');
    } else {
        $stmtUpd = mysqli_prepare($conexion, "UPDATE pedidos SET estado = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmtUpd, "si", $nuevoEstado, $pedidoId);
        mysqli_stmt_execute($stmtUpd);
        mysqli_stmt_close($stmtUpd);
        set_flash('ok', 'Estado del pedido #' . $pedidoId . ' actualizado a "' . $nuevoEstado . '".');
    }

    header('Location: pedidos.php');
    exit;
}

// Filtro opcional por estado
$filtroEstado = trim($_GET['estado'] ?? '');
$sql = "SELECT p.id, p.total, p.estado, p.direccion_envio, p.creado_en, u.usuario, u.nombre, u.email
        FROM pedidos p
        INNER JOIN usuarios u ON p.usuario_id = u.id";

if ($filtroEstado !== '' && in_array($filtroEstado, $estadosValidos, true)) {
    $sql .= " WHERE p.estado = ? ORDER BY p.id DESC";
    $stmtPed = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmtPed, "s", $filtroEstado);
} else {
    $filtroEstado = '';
    $sql .= " ORDER BY p.id DESC";
    $stmtPed = mysqli_prepare($conexion, $sql);
}

mysqli_stmt_execute($stmtPed);
$pedidos = mysqli_fetch_all(mysqli_stmt_get_result($stmtPed), MYSQLI_ASSOC);
mysqli_stmt_close($stmtPed);

$stmtDet = mysqli_prepare(
    $conexion,
    "SELECT d.cantidad, d.precio_unitario, pr.nombre
     FROM detalle_pedido d
     INNER JOIN productos pr ON d.producto_id = pr.id
     WHERE d.pedido_id = ?"
);

$tituloPagina = 'Gestión de Pedidos - Panel Admin';
require_once '../includes/header.php';
?>

<div class="admin-header">
    <h1>Gestión de Pedidos</h1>
    <nav class="admin-subnav">
        <a href="index.php">Resumen</a>
        <a href="usuarios.php">Usuarios</a>
        <a href="productos.php">Productos</a>
        <a href="pedidos.php" class="activo">Pedidos</a>
    </nav>
</div>

<form method="GET" action="pedidos.php" class="filtros-bar">
    <select name="estado">
        <option value="">Todos los estados</option>
        <?php foreach ($estadosValidos as $est): ?>
            <option value="<?= e($est) ?>" <?= $filtroEstado === $est ? 'selected' : '' ?>>
                <?= e($est) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primario">Filtrar</button>
    <?php if ($filtroEstado !== ''): ?>
        <a href="pedidos.php" class="btn btn-gris">Ver todos</a>
    <?php endif; ?>
</form>

<?php if (!$pedidos): ?>
    <section class="card-form" style="max-width: 100%; text-align: center;">
        <p style="margin: 0; color: #ccc;">No hay pedidos registrados para mostrar.</p>
    </section>
<?php else: ?>
    <?php foreach ($pedidos as $ped): ?>
        <?php
        $pedId = (int)$ped['id'];
        mysqli_stmt_bind_param($stmtDet, "i", $pedId);
        mysqli_stmt_execute($stmtDet);
        $detalles = mysqli_fetch_all(mysqli_stmt_get_result($stmtDet), MYSQLI_ASSOC);
        ?>
        <article class="pedido-card">
            <div class="pedido-head">
                <div>
                    <strong style="color: #fff; font-size: 1.05rem;">Pedido #<?= $pedId ?></strong>
                    <span style="color: #aaa; margin-left: 10px;"><?= e(formatear_fecha($ped['creado_en'])) ?></span>
                </div>
                <span class="estado-pill"><?= e($ped['estado']) ?></span>
            </div>

            <p style="color: #ccc; margin: 0 0 6px;">
                <strong>Cliente:</strong> <?= e($ped['nombre']) ?> (@<?= e($ped['usuario']) ?> &mdash; <?= e($ped['email']) ?>)
            </p>
            <p style="color: #ccc; margin: 0 0 12px;">
                <strong>Envío a:</strong> <?= e($ped['direccion_envio']) ?>
            </p>

            <ul style="margin: 0 0 14px; padding-left: 20px; color: #ddd;">
                <?php foreach ($detalles as $det): ?>
                    <li>
                        <?= e($det['nombre']) ?> &times; <?= (int)$det['cantidad'] ?>
                        ($<?= number_format((float)$det['precio_unitario'], 2, ',', '.') ?> c/u)
                    </li>
                <?php endforeach; ?>
            </ul>

            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; border-top: 1px solid #2a2a2a; padding-top: 12px;">
                <strong style="font-size: 1.1rem; color: #f5c518;">
                    Total: $<?= number_format((float)$ped['total'], 2, ',', '.') ?>
                </strong>

                <form method="POST" action="pedidos.php" class="acciones-inline">
                    <input type="hidden" name="pedido_id" value="<?= $pedId ?>">
                    <select name="estado" style="padding: 7px 10px; border-radius: 6px; border: 1px solid #444; background: #0f0f0f; color: #fff;">
                        <?php foreach ($estadosValidos as $est): ?>
                            <option value="<?= e($est) ?>" <?= $ped['estado'] === $est ? 'selected' : '' ?>>
                                <?= e($est) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn-sm btn-secundario">Actualizar Estado</button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
<?php endif; ?>

<?php
mysqli_stmt_close($stmtDet);
require_once '../includes/footer.php';
?>