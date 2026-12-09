<?php
require_once 'includes/auth.php';

// Traer los 4 productos activos más recientes como destacados
$resDestacados = mysqli_query(
    $conexion,
    "SELECT p.id, p.nombre, p.descripcion, p.precio, p.stock, p.imagen, c.nombre AS categoria_nombre
     FROM productos p
     INNER JOIN categorias c ON p.categoria_id = c.id
     WHERE p.activo = 1 AND c.activo = 1
     ORDER BY p.id DESC
     LIMIT 4"
);
$destacados = mysqli_fetch_all($resDestacados, MYSQLI_ASSOC);

$tituloPagina = 'Inicio - Deadpool & Wolverine Store';
require_once 'includes/header.php';
?>

<section class="hero-tienda">
    <h1>Tienda Oficial <span>Deadpool &amp; Wolverine</span></h1>
    <p>
        Conseguí figuras coleccionables, indumentaria exclusiva, cómics edición especial y accesorios
        del dúo más explosivo del multiverso. Stock en tiempo real y seguimiento de tus pedidos.
    </p>
    <div class="acciones-inline">
        <a href="tienda.php" class="btn btn-primario">Explorar Catálogo</a>
        <?php if (esta_logueado()): ?>
            <a href="mis_pedidos.php" class="btn btn-secundario">Ver Mis Pedidos</a>
        <?php else: ?>
            <a href="registro.php" class="btn btn-secundario">Crear Cuenta Gratis</a>
        <?php endif; ?>
    </div>
</section>

<section class="beneficios-grid">
    <article class="beneficio-item">
        <h3>Stock en Tiempo Real</h3>
        <p>Cada compra verifica disponibilidad y actualiza el inventario automáticamente.</p>
    </article>
    <article class="beneficio-item">
        <h3>Seguimiento de Pedidos</h3>
        <p>Consultá el estado de tu orden desde tu perfil: pendiente, en preparación o enviado.</p>
    </article>
    <article class="beneficio-item">
        <h3>Atención Directa</h3>
        <p>¿Buscás un coleccionable puntual? Escribinos desde nuestra sección de contacto.</p>
    </article>
</section>

<div class="admin-header">
    <h2 style="margin: 0; color: #f5c518;">Novedades Destacadas</h2>
    <a href="tienda.php" class="btn btn-gris">Ver todo el catálogo &rarr;</a>
</div>

<?php if (!$destacados): ?>
    <section class="card-form" style="max-width: 100%; text-align: center;">
        <p style="margin: 0; color: #ccc;">Todavía no hay productos publicados en la tienda.</p>
    </section>
<?php else: ?>
    <section class="productos-grid">
        <?php foreach ($destacados as $prod): ?>
            <?php $sinStock = ((int)$prod['stock'] <= 0); ?>
            <article class="prod-card">
                <img src="<?= e($prod['imagen']) ?>" alt="<?= e($prod['nombre']) ?>">
                <div class="prod-body">
                    <span class="prod-cat"><?= e($prod['categoria_nombre']) ?></span>
                    <h3><?= e($prod['nombre']) ?></h3>
                    <p class="prod-desc"><?= e($prod['descripcion']) ?></p>

                    <div class="prod-meta">
                        <span class="prod-precio">$<?= number_format((float)$prod['precio'], 2, ',', '.') ?></span>
                        <span class="prod-stock">
                            <?= $sinStock ? '<strong style="color:#ff6b6b;">Sin stock</strong>' : 'Stock: ' . (int)$prod['stock'] ?>
                        </span>
                    </div>

                    <?php if ($sinStock): ?>
                        <button type="button" class="btn btn-gris" disabled style="width: 100%; opacity: 0.6; cursor: not-allowed;">Agotado</button>
                    <?php elseif (esta_logueado()): ?>
                        <form method="POST" action="carrito.php" class="prod-form">
                            <input type="hidden" name="accion" value="agregar">
                            <input type="hidden" name="producto_id" value="<?= (int)$prod['id'] ?>">
                            <input type="number" name="cantidad" value="1" min="1" max="<?= (int)$prod['stock'] ?>" required>
                            <button type="submit" class="btn btn-primario" style="flex: 1;">Agregar</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-secundario" style="text-align: center;">Ingresá para comprar</a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>