<?php
require_once 'includes/auth.php';
requerir_login();

if (!isset($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$errores = [];
$direccionEnvio = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'agregar') {
        $prodId = (int)($_POST['producto_id'] ?? 0);
        $cant = max(1, (int)($_POST['cantidad'] ?? 1));

        $stmt = mysqli_prepare($conexion, "SELECT id, nombre, stock FROM productos WHERE id = ? AND activo = 1 LIMIT 1");
        mysqli_stmt_bind_param($stmt, "i", $prodId);
        mysqli_stmt_execute($stmt);
        $prod = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if (!$prod || (int)$prod['stock'] <= 0) {
            set_flash('error', 'El producto seleccionado no está disponible.');
        } else {
            $actualEnCarrito = (int)($_SESSION['carrito'][$prodId] ?? 0);
            $nuevaCant = min((int)$prod['stock'], $actualEnCarrito + $cant);
            $_SESSION['carrito'][$prodId] = $nuevaCant;
            set_flash('ok', 'Agregaste "' . $prod['nombre'] . '" al carrito.');
        }

        header('Location: carrito.php');
        exit;
    }

    if ($accion === 'actualizar') {
        $prodId = (int)($_POST['producto_id'] ?? 0);
        $cant = (int)($_POST['cantidad'] ?? 0);

        if ($cant <= 0) {
            unset($_SESSION['carrito'][$prodId]);
            set_flash('ok', 'Producto quitado del carrito.');
        } else {
            $stmt = mysqli_prepare($conexion, "SELECT stock FROM productos WHERE id = ? AND activo = 1 LIMIT 1");
            mysqli_stmt_bind_param($stmt, "i", $prodId);
            mysqli_stmt_execute($stmt);
            $prod = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            mysqli_stmt_close($stmt);

            if ($prod && (int)$prod['stock'] > 0) {
                $_SESSION['carrito'][$prodId] = min((int)$prod['stock'], $cant);
                set_flash('ok', 'Cantidad actualizada.');
            } else {
                unset($_SESSION['carrito'][$prodId]);
            }
        }

        header('Location: carrito.php');
        exit;
    }

    if ($accion === 'vaciar') {
        $_SESSION['carrito'] = [];
        set_flash('ok', 'Vaciaste el carrito.');
        header('Location: carrito.php');
        exit;
    }

    if ($accion === 'confirmar') {
        $direccionEnvio = trim($_POST['direccion_envio'] ?? '');

        if (empty($_SESSION['carrito'])) {
            $errores[] = 'Tu carrito está vacío.';
        }

        if (mb_strlen($direccionEnvio) < 6 || mb_strlen($direccionEnvio) > 255) {
            $errores[] = 'Ingresá una dirección de envío válida (mínimo 6 caracteres).';
        }

        if (!$errores) {
            $userId = (int)$_SESSION['usuario']['id'];
            mysqli_begin_transaction($conexion);

            try {
                $itemsConfirmados = [];
                $totalPedido = 0.0;

                $stmtLock = mysqli_prepare(
                    $conexion,
                    "SELECT id, nombre, precio, stock FROM productos WHERE id = ? AND activo = 1 FOR UPDATE"
                );

                foreach ($_SESSION['carrito'] as $prodId => $cantSolicitada) {
                    $prodId = (int)$prodId;
                    $cantSolicitada = (int)$cantSolicitada;

                    mysqli_stmt_bind_param($stmtLock, "i", $prodId);
                    mysqli_stmt_execute($stmtLock);
                    $fila = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtLock));

                    if (!$fila) {
                        throw new RuntimeException('Uno de los productos ya no está disponible.');
                    }
                    if ((int)$fila['stock'] < $cantSolicitada) {
                        throw new RuntimeException('Stock insuficiente para "' . $fila['nombre'] . '" (disponible: ' . (int)$fila['stock'] . ').');
                    }

                    $precioUnit = (float)$fila['precio'];
                    $subtotal = $precioUnit * $cantSolicitada;
                    $totalPedido += $subtotal;

                    $itemsConfirmados[] = [
                        'id'       => $prodId,
                        'cantidad' => $cantSolicitada,
                        'precio'   => $precioUnit,
                    ];
                }
                mysqli_stmt_close($stmtLock);

                // 1) Insertar cabecera del pedido
                $stmtPedido = mysqli_prepare(
                    $conexion,
                    "INSERT INTO pedidos (usuario_id, total, estado, direccion_envio) VALUES (?, ?, 'Pendiente', ?)"
                );
                mysqli_stmt_bind_param($stmtPedido, "ids", $userId, $totalPedido, $direccionEnvio);
                mysqli_stmt_execute($stmtPedido);
                $pedidoId = mysqli_insert_id($conexion);
                mysqli_stmt_close($stmtPedido);

                // 2) Insertar detalles y descontar stock
                $stmtDetalle = mysqli_prepare(
                    $conexion,
                    "INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)"
                );
                $stmtStock = mysqli_prepare(
                    $conexion,
                    "UPDATE productos SET stock = stock - ? WHERE id = ?"
                );

                foreach ($itemsConfirmados as $it) {
                    mysqli_stmt_bind_param($stmtDetalle, "iiid", $pedidoId, $it['id'], $it['cantidad'], $it['precio']);
                    mysqli_stmt_execute($stmtDetalle);

                    mysqli_stmt_bind_param($stmtStock, "ii", $it['cantidad'], $it['id']);
                    mysqli_stmt_execute($stmtStock);
                }
                mysqli_stmt_close($stmtDetalle);
                mysqli_stmt_close($stmtStock);

                mysqli_commit($conexion);
                $_SESSION['carrito'] = [];

                set_flash('ok', '¡Compra confirmada! Tu pedido #' . $pedidoId . ' fue registrado.');
                header('Location: mis_pedidos.php');
                exit;
            } catch (Throwable $e) {
                mysqli_rollback($conexion);
                $errores[] = $e->getMessage();
            }
        }
    }
}

// Cargar datos actuales de los ítems del carrito para mostrar
$itemsVista = [];
$totalGeneral = 0.0;

if (!empty($_SESSION['carrito'])) {
    $stmtItem = mysqli_prepare(
        $conexion,
        "SELECT id, nombre, precio, stock, imagen FROM productos WHERE id = ? AND activo = 1 LIMIT 1"
    );
    foreach ($_SESSION['carrito'] as $prodId => $cant) {
        $prodId = (int)$prodId;
        mysqli_stmt_bind_param($stmtItem, "i", $prodId);
        mysqli_stmt_execute($stmtItem);
        $fila = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtItem));

        if ($fila && (int)$fila['stock'] > 0) {
            $cantValida = min((int)$fila['stock'], (int)$cant);
            $_SESSION['carrito'][$prodId] = $cantValida;
            $subtotal = (float)$fila['precio'] * $cantValida;
            $totalGeneral += $subtotal;
            $fila['cantidad'] = $cantValida;
            $fila['subtotal'] = $subtotal;
            $itemsVista[] = $fila;
        } else {
            unset($_SESSION['carrito'][$prodId]);
        }
    }
    mysqli_stmt_close($stmtItem);
}

$tituloPagina = 'Mi Carrito - Deadpool & Wolverine Store';
require_once 'includes/header.php';
?>

<div class="admin-header">
    <h1>Mi Carrito de Compras</h1>
    <a href="tienda.php" class="btn btn-gris">&larr; Seguir comprando</a>
</div>

<?php if ($errores): ?>
    <div class="alerta alerta-error">
        <?php foreach ($errores as $err): ?>
            <p style="margin: 4px 0;"><?= e($err) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (!$itemsVista): ?>
    <section class="card-form" style="max-width: 100%; text-align: center;">
        <p style="color: #ccc; margin-bottom: 16px;">Todavía no agregaste productos a tu carrito.</p>
        <a href="tienda.php" class="btn btn-primario">Ir al Catálogo</a>
    </section>
<?php else: ?>
    <div class="tabla-wrap" style="margin-bottom: 24px;">
        <table class="tabla-admin">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio Unit.</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Quitar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itemsVista as $item): ?>
                    <tr>
                        <td><strong><?= e($item['nombre']) ?></strong></td>
                        <td>$<?= number_format((float)$item['precio'], 2, ',', '.') ?></td>
                        <td>
                            <form method="POST" action="carrito.php" class="acciones-inline">
                                <input type="hidden" name="accion" value="actualizar">
                                <input type="hidden" name="producto_id" value="<?= (int)$item['id'] ?>">
                                <input type="number" name="cantidad" value="<?= (int)$item['cantidad'] ?>" min="1" max="<?= (int)$item['stock'] ?>" style="width: 64px; padding: 6px; background: #0f0f0f; color: #fff; border: 1px solid #444; border-radius: 4px;">
                                <button type="submit" class="btn-sm btn-secundario">Actualizar</button>
                            </form>
                        </td>
                        <td><strong>$<?= number_format((float)$item['subtotal'], 2, ',', '.') ?></strong></td>
                        <td>
                            <form method="POST" action="carrito.php">
                                <input type="hidden" name="accion" value="actualizar">
                                <input type="hidden" name="producto_id" value="<?= (int)$item['id'] ?>">
                                <input type="hidden" name="cantidad" value="0">
                                <button type="submit" class="btn-sm btn-peligro">Quitar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <section class="card-form" style="max-width: 560px; margin-right: 0;">
        <h2>Confirmar Compra</h2>
        <p style="font-size: 1.3rem; color: #f5c518; font-weight: 800;">
            Total a pagar: $<?= number_format($totalGeneral, 2, ',', '.') ?>
        </p>

        <form method="POST" action="carrito.php" novalidate>
            <input type="hidden" name="accion" value="confirmar">

            <div class="campo">
                <label for="direccion_envio">Dirección de Envío</label>
                <input type="text" id="direccion_envio" name="direccion_envio" value="<?= e($direccionEnvio) ?>" placeholder="ej: Av. San Martín 1450, Villa Ballester" required>
            </div>

            <div class="acciones-inline">
                <button type="submit" class="btn btn-primario">Confirmar Pedido</button>
            </div>
        </form>

        <form method="POST" action="carrito.php" style="margin-top: 12px;">
            <input type="hidden" name="accion" value="vaciar">
            <button type="submit" class="btn-sm btn-gris">Vaciar carrito</button>
        </form>
    </section>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>