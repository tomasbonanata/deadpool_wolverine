<?php
require_once 'includes/db.php';

$categoriasValidas = ['Todas', 'Protagonista', 'Villano', 'Aliado', 'Resistencia'];

if (isset($_GET['categoria']) && in_array($_GET['categoria'], $categoriasValidas, true)) {
    $categoriaActual = $_GET['categoria'];
    setcookie('ultima_categoria', $categoriaActual, time() + (30 * 24 * 60 * 60), '/');
} elseif (isset($_COOKIE['ultima_categoria']) && in_array($_COOKIE['ultima_categoria'], $categoriasValidas, true)) {
    $categoriaActual = $_COOKIE['ultima_categoria'];
} else {
    $categoriaActual = 'Todas';
}

$busqueda = trim($_GET['buscar'] ?? '');

if ($categoriaActual !== 'Todas' && $busqueda !== '') {
    $sql = "SELECT * FROM personajes WHERE categoria = ? AND (personaje LIKE ? OR actor LIKE ?) ORDER BY destacado DESC, id ASC";
    $stmt = mysqli_prepare($conexion, $sql);
    $paramLike = "%" . $busqueda . "%";
    mysqli_stmt_bind_param($stmt, "sss", $categoriaActual, $paramLike, $paramLike);
} elseif ($categoriaActual !== 'Todas') {
    $sql = "SELECT * FROM personajes WHERE categoria = ? ORDER BY destacado DESC, id ASC";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "s", $categoriaActual);
} elseif ($busqueda !== '') {
    $sql = "SELECT * FROM personajes WHERE personaje LIKE ? OR actor LIKE ? ORDER BY destacado DESC, id ASC";
    $stmt = mysqli_prepare($conexion, $sql);
    $paramLike = "%" . $busqueda . "%";
    mysqli_stmt_bind_param($stmt, "ss", $paramLike, $paramLike);
} else {
    $sql = "SELECT * FROM personajes ORDER BY destacado DESC, id ASC";
    $stmt = mysqli_prepare($conexion, $sql);
}

mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

require_once 'includes/header.php';
?>

<h2>Reparto Principal</h2>
<p>Conocé a los actores y personajes que le dan vida a esta historia:</p>

<div class="barra-filtros">
    <div class="filtros-categorias">
        <?php foreach ($categoriasValidas as $cat): ?>
            <a href="reparto.php?categoria=<?php echo urlencode($cat); ?>" class="btn-filtro <?php echo ($categoriaActual === $cat ? 'activo' : ''); ?>">
                <?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <form action="reparto.php" method="GET" class="form-busqueda">
        <input type="hidden" name="categoria" value="<?php echo htmlspecialchars($categoriaActual, ENT_QUOTES, 'UTF-8'); ?>">
        <input type="text" name="buscar" placeholder="Buscar personaje o actor..." value="<?php echo htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8'); ?>">
        <button type="submit">Buscar</button>
    </form>

    <?php if ($categoriaActual !== 'Todas'): ?>
        <p class="info-cookie">Preferencia guardada en cookie: mostrando categoría <strong><?php echo htmlspecialchars($categoriaActual, ENT_QUOTES, 'UTF-8'); ?></strong>.</p>
    <?php endif; ?>
</div>

<div class="contenedor-tarjetas">
    <?php if (mysqli_num_rows($resultado) === 0): ?>
        <p>No se encontraron personajes con ese criterio de búsqueda.</p>
    <?php else: ?>
        <?php while ($actor = mysqli_fetch_assoc($resultado)): ?>
            <article class="tarjeta <?php echo ($actor['destacado'] ? 'tarjeta-destacada' : ''); ?>">
                <?php if ($actor['destacado']): ?>
                    <span class="badge-protagonista">⭐ Protagonista</span>
                <?php endif; ?>
                <img src="<?php echo htmlspecialchars($actor['imagen'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($actor['personaje'], ENT_QUOTES, 'UTF-8'); ?>">
                <h3><?php echo htmlspecialchars($actor['personaje'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <h4><?php echo htmlspecialchars($actor['actor'], ENT_QUOTES, 'UTF-8'); ?></h4>
                <p style="color: #ffcb05; font-size: 0.8rem; margin-bottom: 8px;"><?php echo htmlspecialchars($actor['categoria'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><?php echo htmlspecialchars($actor['descripcion'], ENT_QUOTES, 'UTF-8'); ?></p>
            </article>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conexion);
require_once 'includes/footer.php';
?>