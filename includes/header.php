<?php
require_once __DIR__ . '/auth.php';
$base = ruta_base();
$tituloPagina = $tituloPagina ?? 'Deadpool & Wolverine Store';
$cantidadCarrito = 0;
if (!empty($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $cant) {
        $cantidadCarrito += (int)$cant;
    }
}
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tituloPagina) ?></title>
    <link rel="stylesheet" href="<?= $base ?>css/estilos.css">
</head>
<body>
<header class="site-header">
    <div class="nav-wrap">
        <a href="<?= $base ?>index.php" class="brand">DEADPOOL &amp; WOLVERINE <span>STORE</span></a>
        <nav class="main-nav">
            <a href="<?= $base ?>index.php">Inicio</a>
            <a href="<?= $base ?>tienda.php">Tienda</a>
            <a href="<?= $base ?>contacto.php">Contacto</a>

            <?php if (esta_logueado()): ?>
                <a href="<?= $base ?>carrito.php">Carrito<?= $cantidadCarrito > 0 ? " ($cantidadCarrito)" : '' ?></a>
                <a href="<?= $base ?>mis_pedidos.php">Mis Pedidos</a>
                <a href="<?= $base ?>perfil.php">Mi Perfil (<?= e($_SESSION['usuario']['usuario']) ?>)</a>
                <?php if (es_admin()): ?>
                    <a href="<?= $base ?>admin/index.php" class="nav-admin">Panel Admin</a>
                <?php endif; ?>
                <a href="<?= $base ?>logout.php" class="nav-salir">Salir</a>
            <?php else: ?>
                <a href="<?= $base ?>login.php">Ingresar</a>
                <a href="<?= $base ?>registro.php" class="nav-registro">Registrarse</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="contenedor-principal">
    <?php if ($flash): ?>
        <div class="alerta alerta-<?= e($flash['tipo']) ?>">
            <?= e($flash['mensaje']) ?>
        </div>
    <?php endif; ?>