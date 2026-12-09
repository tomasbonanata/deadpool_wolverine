<?php
require_once '../includes/auth.php';
requerir_admin();

$adminActualId = (int)$_SESSION['usuario']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $targetId = (int)($_POST['id'] ?? 0);

    if ($targetId <= 0) {
        set_flash('error', 'ID de usuario inválido.');
        header('Location: usuarios.php');
        exit;
    }

    // Verificar que el usuario objetivo exista
    $stmtCheck = mysqli_prepare($conexion, "SELECT id, usuario, rol, baneado FROM usuarios WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmtCheck, "i", $targetId);
    mysqli_stmt_execute($stmtCheck);
    $objetivo = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCheck));
    mysqli_stmt_close($stmtCheck);

    if (!$objetivo) {
        set_flash('error', 'El usuario indicado no existe.');
        header('Location: usuarios.php');
        exit;
    }

    if ($accion === 'elevar_admin') {
        $stmt = mysqli_prepare($conexion, "UPDATE usuarios SET rol = 'admin' WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $targetId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        set_flash('ok', 'El usuario "' . $objetivo['usuario'] . '" ahora es Administrador.');
    } elseif ($accion === 'quitar_admin') {
        if ($targetId === $adminActualId) {
            set_flash('error', 'No podés degradar tu propia cuenta de administrador.');
        } else {
            $stmt = mysqli_prepare($conexion, "UPDATE usuarios SET rol = 'usuario' WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $targetId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            set_flash('ok', 'Se cambió el rol de "' . $objetivo['usuario'] . '" a Usuario estándar.');
        }
    } elseif ($accion === 'banear') {
        if ($targetId === $adminActualId) {
            set_flash('error', 'No podés banear tu propia cuenta.');
        } else {
            $stmt = mysqli_prepare($conexion, "UPDATE usuarios SET baneado = 1 WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $targetId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            set_flash('ok', 'Cuenta "' . $objetivo['usuario'] . '" baneada correctamente (borrado lógico).');
        }
    } elseif ($accion === 'reactivar') {
        $stmt = mysqli_prepare($conexion, "UPDATE usuarios SET baneado = 0 WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $targetId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        set_flash('ok', 'Cuenta "' . $objetivo['usuario'] . '" reactivada correctamente.');
    } else {
        set_flash('error', 'Acción no permitida.');
    }

    header('Location: usuarios.php');
    exit;
}

// Listado de todos los usuarios
$resUsuarios = mysqli_query(
    $conexion,
    "SELECT id, usuario, nombre, email, rol, baneado, creado_en FROM usuarios ORDER BY id ASC"
);
$usuarios = mysqli_fetch_all($resUsuarios, MYSQLI_ASSOC);

$tituloPagina = 'Gestión de Usuarios - Panel Admin';
require_once '../includes/header.php';
?>

<div class="admin-header">
    <h1>Gestión de Usuarios</h1>
    <nav class="admin-subnav">
        <a href="index.php">Resumen</a>
        <a href="usuarios.php" class="activo">Usuarios</a>
        <a href="productos.php">Productos</a>
        <a href="pedidos.php">Pedidos</a>
    </nav>
</div>

<div class="tabla-wrap">
    <table class="tabla-admin">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Alta</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
                <?php $esPropio = ((int)$u['id'] === $adminActualId); ?>
                <tr>
                    <td><?= (int)$u['id'] ?></td>
                    <td>
                        <strong><?= e($u['usuario']) ?></strong>
                        <?php if ($esPropio): ?>
                            <small style="color: #f5c518;">(Vos)</small>
                        <?php endif; ?>
                    </td>
                    <td><?= e($u['nombre']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td>
                        <span class="badge <?= $u['rol'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                            <?= e(strtoupper($u['rol'])) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ((int)$u['baneado'] === 1): ?>
                            <span class="badge badge-ban">Baneado</span>
                        <?php else: ?>
                            <span class="badge badge-ok">Activo</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e(formatear_fecha($u['creado_en'])) ?></td>
                    <td>
                        <?php if ($esPropio): ?>
                            <span style="color: #888; font-size: 0.85rem;">Cuenta actual protegida</span>
                        <?php else: ?>
                            <div class="acciones-inline">
                                <?php if ($u['rol'] === 'usuario'): ?>
                                    <form method="POST" action="usuarios.php">
                                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                        <input type="hidden" name="accion" value="elevar_admin">
                                        <button type="submit" class="btn-sm btn-secundario">Hacer Admin</button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" action="usuarios.php">
                                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                        <input type="hidden" name="accion" value="quitar_admin">
                                        <button type="submit" class="btn-sm btn-gris">Pasar a Usuario</button>
                                    </form>
                                <?php endif; ?>

                                <?php if ((int)$u['baneado'] === 0): ?>
                                    <form method="POST" action="usuarios.php" onsubmit="return confirm('¿Seguro que querés banear a <?= e($u['usuario']) ?>?');">
                                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                        <input type="hidden" name="accion" value="banear">
                                        <button type="submit" class="btn-sm btn-peligro">Banear</button>
                                    </form>
                                <?php else: ?>
                                    <form method="POST" action="usuarios.php">
                                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                                        <input type="hidden" name="accion" value="reactivar">
                                        <button type="submit" class="btn-sm btn-exito">Reactivar</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>