<?php
require_once 'includes/auth.php';

// Obtener categorías activas para el selector
$resCats = mysqli_query($conexion, "SELECT id, nombre FROM categorias WHERE activo = 1 ORDER BY nombre ASC");
$categorias = mysqli_fetch_all($resCats, MYSQLI_ASSOC);

// Filtros por GET + Cookie de preferencia de última categoría
$busqueda = trim($_GET['q'] ?? '');

if (isset($_GET['cat'])) {
    $categoriaId = (int)$_GET['cat'];
    if ($categoriaId > 0) {
        setcookie('ultima_categoria', (string)$categoriaId, time() + (60 * 60 * 24 * 7), '/');
    } else {
        setcookie('ultima_categoria', '', time() - 3600, '/');
    }
} elseif (!isset($_GET['q']) && !empty($_COOKIE['ultima_categoria'])) {
    $categoriaId = (int)$_COOKIE['ultima_categoria'];
} else {
    $categoriaId = 0;
}

// Cláusula WHERE segura compartida entre COUNT y SELECT
$where = "WHERE p.activo = 1 AND c.activo = 1";
$tiposWhere = "";
$paramsWhere = [];

if ($busqueda !== '') {
    $where .= " AND p.nombre LIKE ?";
    $tiposWhere .= "s";
    $paramsWhere[] = "%{$busqueda}%";
}

if ($categoriaId > 0) {
    $where .= " AND p.categoria_id = ?";
    $tiposWhere .= "i";
    $paramsWhere[] = $categoriaId;
}

// 1) Contar total de productos filtrados para calcular páginas
$sqlCount = "SELECT COUNT(*) AS total
             FROM productos p
             INNER JOIN categorias c ON p.categoria_id = c.id
             $where";
$stmtCount = mysqli_prepare($conexion, $sqlCount);
if ($tiposWhere !== "") {
    mysqli_stmt_bind_param($stmtCount, $tiposWhere, ...$paramsWhere);
}
mysqli_stmt_execute($stmtCount);
$totalRegistros = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCount))['total'];
mysqli_stmt_close($stmtCount);

// Configuración de paginación (LIMIT / OFFSET)
$porPagina = 6;
$totalPaginas = max(1, (int)ceil($totalRegistros / $porPagina));
$paginaActual = max(1, min($totalPaginas, (int)($_GET['pagina'] ?? 1)));
$offset = ($paginaActual - 1) * $porPagina;

// 2) Traer los productos de la página actual
$sql = "SELECT p.id, p.nombre, p.descripcion, p.precio, p.stock, p.imagen, c.nombre AS categoria_nombre
        FROM productos p
        INNER JOIN categorias c ON p.categoria_id = c.id
        $where
        ORDER BY p.id DESC
        LIMIT ? OFFSET ?";

$tiposData = $tiposWhere . "ii";
$paramsData = array_merge($paramsWhere, [$porPagina, $offset]);

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, $tiposData, ...$paramsData);
mysqli_stmt_execute($stmt);
$productos = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

function url_pagina(int $numPagina, string $busqueda, int $categoriaId): string {
    $query = ['pagina' => $numPagina];
    if ($busqueda !== '') {
        $query['q'] = $busqueda;
    }
    if ($categoriaId > 0) {
        $query['cat'] = $categoriaId;
    }
    return 'tienda.php?' . http_build_query($query);
}

$tituloPagina = 'Tienda Oficial - Deadpool & Wolverine Store';
require_once 'includes/header.php';
?>

<h1 style="color: #f5c518; margin-bottom: 6px;">Tienda Oficial de Merchandising</h1>
<p style="color: #bbb; margin-top: 0;">
    Mostrando <?= count($productos) ?> de <?= $totalRegistros ?> productos disponibles (Página <?= $paginaActual ?> de <?= $totalPaginas ?>).
</p>

<form method="GET" action="tienda.php" class="filtros-bar">
    <input type="text" name="q" value="<?= e($busqueda) ?>" placeholder="Buscar producto por nombre...">

    <select name="cat">
        <option value="0">Todas las categorías</option>
        <?php foreach ($categorias as $cat): ?>
            <option value="<?= (int)$cat['id'] ?>" <?= $categoriaId === (int)$cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn btn-primario">Filtrar</button>
    <?php if ($busqueda !== '' || $categoriaId > 0): ?>
        <a href="tienda.php?cat=0" class="btn btn-gris">Limpiar filtros</a>
    <?php endif; ?>
</form>

<?php if (!$productos): ?>
    <div class="card-form" style="max-width: 100%; text-align: center;">
        <p style="margin: 0; color: #ccc;">No se encontraron productos que coincidan con tu búsqueda.</p>
    </div>
<?php else: ?>
    <section class="productos-grid">
        <?php foreach ($productos as $prod): ?>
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

    <?php if ($totalPaginas > 1): ?>
        <nav class="paginacion" aria-label="Paginación de productos">
            <?php if ($paginaActual > 1): ?>
                <a href="<?= e(url_pagina($paginaActual - 1, $busqueda, $categoriaId)) ?>">&laquo; Anterior</a>
            <?php else: ?>
                <span class="deshabilitado">&laquo; Anterior</span>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                <?php if ($i === $paginaActual): ?>
                    <span class="actual"><?= $i ?></span>
                <?php else: ?>
                    <a href="<?= e(url_pagina($i, $busqueda, $categoriaId)) ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($paginaActual < $totalPaginas): ?>
                <a href="<?= e(url_pagina($paginaActual + 1, $busqueda, $categoriaId)) ?>">Siguiente &raquo;</a>
            <?php else: ?>
                <span class="deshabilitado">Siguiente &raquo;</span>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>