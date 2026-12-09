<?php
require_once '../includes/auth.php';
requerir_admin();

// Estadísticas generales desde MySQL
$totalUsuarios = (int)mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS c FROM usuarios"))['c'];
$totalBaneados = (int)mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS c FROM usuarios WHERE baneado = 1"))['c'];
$totalProductos = (int)mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS c FROM productos WHERE activo = 1"))['c'];
$totalPedidos = (int)mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS c FROM pedidos"))['c'];

$tituloPagina = 'Panel de Administración - Deadpool & Wolverine Store';
require_once '../includes/header.php';
?>

<div class="admin-header">
    <h1>Panel de Administración</h1>
    <nav class="admin-subnav">
        <a href="index.php" class="activo">Resumen</a>
        <a href="usuarios.php">Usuarios</a>
        <a href="productos.php">Productos</a>
        <a href="pedidos.php">Pedidos</a>
    </nav>
</div>

<section class="stats-grid">
    <article class="stat-card">
        <h3>Usuarios Registrados</h3>
        <p class="stat-num"><?= $totalUsuarios ?></p>
        <small style="color: #aaa;">Baneados: <?= $totalBaneados ?></small>
    </article>

    <article class="stat-card">
        <h3>Productos Activos</h3>
        <p class="stat-num"><?= $totalProductos ?></p>
        <small style="color: #aaa;">Catálogo de la tienda</small>
    </article>

    <article class="stat-card">
        <h3>Pedidos Totales</h3>
        <p class="stat-num"><?= $totalPedidos ?></p>
        <small style="color: #aaa;">Órdenes registradas</small>
    </article>
</section>

<section class="card-form" style="max-width: 100%; margin-top: 0;">
    <h2>Accesos Rápidos</h2>
    <p style="color: #ccc;">Desde acá administrás las cuentas del sistema, el catálogo de productos y el estado de los pedidos de los clientes.</p>
    <div class="acciones-inline" style="margin-top: 14px;">
        <a href="usuarios.php" class="btn btn-primario">Gestionar Usuarios</a>
        <a href="productos.php" class="btn btn-secundario">Gestionar Productos</a>
        <a href="pedidos.php" class="btn btn-gris">Gestionar Pedidos</a>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>