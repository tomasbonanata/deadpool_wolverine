<?php
require_once '../includes/auth.php';
requerir_admin();

$erroresProd = [];
$erroresCat = [];

// Valores por defecto del formulario de producto
$editId = 0;
$nombre = '';
$categoriaId = 0;
$descripcion = '';
$precio = '';
$stock = '0';
$imagen = '';

// Valores por defecto del formulario de categoría
$catNombre = '';
$catDescripcion = '';

// Procesar acciones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    // 1) Crear o Editar Producto
    if ($accion === 'guardar_producto') {
        $editId = (int)($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $categoriaId = (int)($_POST['categoria_id'] ?? 0);
        $descripcion = trim($_POST['descripcion'] ?? '');
        $precio = trim($_POST['precio'] ?? '');
        $stock = trim($_POST['stock'] ?? '0');
        $imagen = trim($_POST['imagen'] ?? '');

        if (mb_strlen($nombre) < 3 || mb_strlen($nombre) > 120) {
            $erroresProd[] = 'El nombre del producto debe tener entre 3 y 120 caracteres.';
        }

        if ($categoriaId <= 0) {
            $erroresProd[] = 'Seleccioná una categoría válida.';
        } else {
            $stmtCatOk = mysqli_prepare($conexion, "SELECT id FROM categorias WHERE id = ? LIMIT 1");
            mysqli_stmt_bind_param($stmtCatOk, "i", $categoriaId);
            mysqli_stmt_execute($stmtCatOk);
            if (!mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCatOk))) {
                $erroresProd[] = 'La categoría elegida no existe.';
            }
            mysqli_stmt_close($stmtCatOk);
        }

        if (mb_strlen($descripcion) < 10) {
            $erroresProd[] = 'La descripción debe tener al menos 10 caracteres.';
        }

        if (!is_numeric($precio) || (float)$precio <= 0) {
            $erroresProd[] = 'Ingresá un precio válido mayor a 0.';
        }

        if (!ctype_digit((string)$stock) || (int)$stock < 0) {
            $erroresProd[] = 'El stock debe ser un número entero igual o mayor a 0.';
        }

        if ($imagen === '' || !filter_var($imagen, FILTER_VALIDATE_URL)) {
            $erroresProd[] = 'Ingresá una URL de imagen válida (por ejemplo https://...).';
        }

        if (!$erroresProd) {
            $precioFloat = (float)$precio;
            $stockInt = (int)$stock;

            if ($editId > 0) {
                $stmtUpd = mysqli_prepare(
                    $conexion,
                    "UPDATE productos
                     SET categoria_id = ?, nombre = ?, descripcion = ?, precio = ?, stock = ?, imagen = ?
                     WHERE id = ?"
                );
                mysqli_stmt_bind_param($stmtUpd, "issdisi", $categoriaId, $nombre, $descripcion, $precioFloat, $stockInt, $imagen, $editId);
                mysqli_stmt_execute($stmtUpd);
                mysqli_stmt_close($stmtUpd);
                set_flash('ok', 'Producto actualizado correctamente.');
            } else {
                $stmtIns = mysqli_prepare(
                    $conexion,
                    "INSERT INTO productos (categoria_id, nombre, descripcion, precio, stock, imagen)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                mysqli_stmt_bind_param($stmtIns, "issdis", $categoriaId, $nombre, $descripcion, $precioFloat, $stockInt, $imagen);
                mysqli_stmt_execute($stmtIns);
                mysqli_stmt_close($stmtIns);
                set_flash('ok', 'Producto creado y publicado en la tienda.');
            }

            header('Location: productos.php');
            exit;
        }
    }

    // 2) Borrado lógico / Reactivación de Producto
    if ($accion === 'toggle_producto') {
        $prodId = (int)($_POST['id'] ?? 0);
        $nuevoActivo = (int)($_POST['activo'] ?? 0) === 1 ? 1 : 0;

        if ($prodId > 0) {
            $stmtTog = mysqli_prepare($conexion, "UPDATE productos SET activo = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmtTog, "ii", $nuevoActivo, $prodId);
            mysqli_stmt_execute($stmtTog);
            mysqli_stmt_close($stmtTog);
            set_flash('ok', $nuevoActivo === 1 ? 'Producto reactivado en el catálogo.' : 'Producto dado de baja (borrado lógico).');
        }

        header('Location: productos.php');
        exit;
    }

    // 3) Crear Categoría
    if ($accion === 'crear_categoria') {
        $catNombre = trim($_POST['cat_nombre'] ?? '');
        $catDescripcion = trim($_POST['cat_descripcion'] ?? '');

        if (mb_strlen($catNombre) < 3 || mb_strlen($catNombre) > 80) {
            $erroresCat[] = 'El nombre de la categoría debe tener entre 3 y 80 caracteres.';
        } else {
            $stmtDupCat = mysqli_prepare($conexion, "SELECT id FROM categorias WHERE nombre = ? LIMIT 1");
            mysqli_stmt_bind_param($stmtDupCat, "s", $catNombre);
            mysqli_stmt_execute($stmtDupCat);
            if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmtDupCat))) {
                $erroresCat[] = 'Ya existe una categoría con ese nombre.';
            }
            mysqli_stmt_close($stmtDupCat);
        }

        if (!$erroresCat) {
            $stmtInsCat = mysqli_prepare($conexion, "INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmtInsCat, "ss", $catNombre, $catDescripcion);
            mysqli_stmt_execute($stmtInsCat);
            mysqli_stmt_close($stmtInsCat);

            set_flash('ok', 'Categoría "' . $catNombre . '" creada correctamente.');
            header('Location: productos.php');
            exit;
        }
    }

    // 4) Activar / Desactivar Categoría
    if ($accion === 'toggle_categoria') {
        $catId = (int)($_POST['id'] ?? 0);
        $nuevoActivo = (int)($_POST['activo'] ?? 0) === 1 ? 1 : 0;

        if ($catId > 0) {
            $stmtTogCat = mysqli_prepare($conexion, "UPDATE categorias SET activo = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmtTogCat, "ii", $nuevoActivo, $catId);
            mysqli_stmt_execute($stmtTogCat);
            mysqli_stmt_close($stmtTogCat);
            set_flash('ok', $nuevoActivo === 1 ? 'Categoría reactivada.' : 'Categoría desactivada.');
        }

        header('Location: productos.php');
        exit;
    }
}

// Cargar producto para edición si viene ?editar=ID
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['editar'])) {
    $idBuscado = (int)$_GET['editar'];
    if ($idBuscado > 0) {
        $stmtEdit = mysqli_prepare(
            $conexion,
            "SELECT id, categoria_id, nombre, descripcion, precio, stock, imagen FROM productos WHERE id = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($stmtEdit, "i", $idBuscado);
        mysqli_stmt_execute($stmtEdit);
        $filaEdit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtEdit));
        mysqli_stmt_close($stmtEdit);

        if ($filaEdit) {
            $editId = (int)$filaEdit['id'];
            $categoriaId = (int)$filaEdit['categoria_id'];
            $nombre = $filaEdit['nombre'];
            $descripcion = $filaEdit['descripcion'];
            $precio = (string)$filaEdit['precio'];
            $stock = (string)$filaEdit['stock'];
            $imagen = $filaEdit['imagen'];
        }
    }
}

// Listados para la vista
$resCats = mysqli_query($conexion, "SELECT id, nombre, descripcion, activo FROM categorias ORDER BY id ASC");
$categorias = mysqli_fetch_all($resCats, MYSQLI_ASSOC);

$resProds = mysqli_query(
    $conexion,
    "SELECT p.id, p.nombre, p.precio, p.stock, p.imagen, p.activo, p.creado_en, c.nombre AS categoria_nombre
     FROM productos p
     INNER JOIN categorias c ON p.categoria_id = c.id
     ORDER BY p.id DESC"
);
$productos = mysqli_fetch_all($resProds, MYSQLI_ASSOC);

$tituloPagina = 'Gestión de Productos y Categorías - Panel Admin';
require_once '../includes/header.php';
?>

<div class="admin-header">
    <h1>Productos y Categorías</h1>
    <nav class="admin-subnav">
        <a href="index.php">Resumen</a>
        <a href="usuarios.php">Usuarios</a>
        <a href="productos.php" class="activo">Productos</a>
        <a href="pedidos.php">Pedidos</a>
    </nav>
</div>

<section class="card-form" style="max-width: 100%; margin-top: 0;">
    <h2><?= $editId > 0 ? 'Editar Producto #' . $editId : 'Nuevo Producto' ?></h2>

    <?php if ($erroresProd): ?>
        <div class="alerta alerta-error">
            <?php foreach ($erroresProd as $err): ?>
                <p style="margin: 4px 0;"><?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="productos.php" novalidate>
        <input type="hidden" name="accion" value="guardar_producto">
        <input type="hidden" name="id" value="<?= $editId ?>">

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
            <div class="campo">
                <label for="nombre">Nombre del Producto</label>
                <input type="text" id="nombre" name="nombre" value="<?= e($nombre) ?>" required>
            </div>

            <div class="campo">
                <label for="categoria_id">Categoría</label>
                <select id="categoria_id" name="categoria_id" required>
                    <option value="0">-- Elegir categoría --</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= $categoriaId === (int)$cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['nombre']) ?><?= (int)$cat['activo'] === 0 ? ' (Inactiva)' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label for="precio">Precio ($)</label>
                <input type="number" id="precio" name="precio" step="0.01" min="1" value="<?= e($precio) ?>" required>
            </div>

            <div class="campo">
                <label for="stock">Stock disponible</label>
                <input type="number" id="stock" name="stock" min="0" value="<?= e($stock) ?>" required>
            </div>
        </div>

        <div class="campo">
            <label for="imagen">URL de la Imagen</label>
            <input type="text" id="imagen" name="imagen" value="<?= e($imagen) ?>" placeholder="https://..." required>
        </div>

        <div class="campo">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3" required><?= e($descripcion) ?></textarea>
        </div>

        <div class="acciones-inline">
            <button type="submit" class="btn btn-primario">
                <?= $editId > 0 ? 'Guardar Cambios' : 'Crear Producto' ?>
            </button>
            <?php if ($editId > 0): ?>
                <a href="productos.php" class="btn btn-gris">Cancelar edición</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<h2 style="color: #f5c518; margin: 28px 0 12px;">Catálogo Cargado (<?= count($productos) ?>)</h2>
<div class="tabla-wrap" style="margin-bottom: 32px;">
    <table class="tabla-admin">
        <thead>
            <tr>
                <th>ID</th>
                <th>Foto</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td><?= (int)$p['id'] ?></td>
                    <td>
                        <img src="<?= e($p['imagen']) ?>" alt="<?= e($p['nombre']) ?>" style="width: 58px; height: 42px; object-fit: cover; border-radius: 6px; background: #0d0d0d;">
                    </td>
                    <td><strong><?= e($p['nombre']) ?></strong></td>
                    <td><?= e($p['categoria_nombre']) ?></td>
                    <td>$<?= number_format((float)$p['precio'], 2, ',', '.') ?></td>
                    <td><?= (int)$p['stock'] ?></td>
                    <td>
                        <?php if ((int)$p['activo'] === 1): ?>
                            <span class="badge badge-ok">Activo</span>
                        <?php else: ?>
                            <span class="badge badge-ban">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="acciones-inline">
                            <a href="productos.php?editar=<?= (int)$p['id'] ?>" class="btn-sm btn-secundario" style="text-decoration: none;">Editar</a>
                            <form method="POST" action="productos.php">
                                <input type="hidden" name="accion" value="toggle_producto">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <input type="hidden" name="activo" value="<?= (int)$p['activo'] === 1 ? '0' : '1' ?>">
                                <?php if ((int)$p['activo'] === 1): ?>
                                    <button type="submit" class="btn-sm btn-peligro">Dar de baja</button>
                                <?php else: ?>
                                    <button type="submit" class="btn-sm btn-exito">Reactivar</button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<section class="card-form" style="max-width: 100%;">
    <h2>Gestión de Categorías</h2>

    <?php if ($erroresCat): ?>
        <div class="alerta alerta-error">
            <?php foreach ($erroresCat as $err): ?>
                <p style="margin: 4px 0;"><?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="productos.php" style="margin-bottom: 20px;" novalidate>
        <input type="hidden" name="accion" value="crear_categoria">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
            <div class="campo" style="margin-bottom: 0;">
                <label for="cat_nombre">Nueva Categoría</label>
                <input type="text" id="cat_nombre" name="cat_nombre" value="<?= e($catNombre) ?>" placeholder="ej: Pósters Edición Limitada" required>
            </div>
            <div class="campo" style="margin-bottom: 0;">
                <label for="cat_descripcion">Descripción (opcional)</label>
                <input type="text" id="cat_descripcion" name="cat_descripcion" value="<?= e($catDescripcion) ?>" placeholder="Breve descripción">
            </div>
        </div>
        <button type="submit" class="btn btn-secundario" style="margin-top: 12px;">Agregar Categoría</button>
    </form>

    <div class="tabla-wrap">
        <table class="tabla-admin">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Categoría</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categorias as $c): ?>
                    <tr>
                        <td><?= (int)$c['id'] ?></td>
                        <td><strong><?= e($c['nombre']) ?></strong></td>
                        <td><?= e($c['descripcion'] ?? '-') ?></td>
                        <td>
                            <span class="badge <?= (int)$c['activo'] === 1 ? 'badge-ok' : 'badge-ban' ?>">
                                <?= (int)$c['activo'] === 1 ? 'Activa' : 'Inactiva' ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="productos.php" style="margin: 0;">
                                <input type="hidden" name="accion" value="toggle_categoria">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                <input type="hidden" name="activo" value="<?= (int)$c['activo'] === 1 ? '0' : '1' ?>">
                                <button type="submit" class="btn-sm <?= (int)$c['activo'] === 1 ? 'btn-peligro' : 'btn-exito' ?>">
                                    <?= (int)$c['activo'] === 1 ? 'Desactivar' : 'Activar' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>