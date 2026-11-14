<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

$categoriasValidas = ['Protagonista', 'Villano', 'Aliado', 'Resistencia'];
$errores = [];

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($conexion, "SELECT * FROM personajes WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$registro = mysqli_fetch_assoc($resultado);
mysqli_stmt_close($stmt);

if (!$registro) {
    $_SESSION['flash'] = "El personaje solicitado no existe.";
    $_SESSION['flash_tipo'] = "danger";
    header("Location: index.php");
    exit;
}

$personaje = $registro['personaje'];
$actor = $registro['actor'];
$categoria = $registro['categoria'];
$descripcion = $registro['descripcion'];
$imagen = $registro['imagen'];
$destacado = (int)$registro['destacado'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $personaje = trim($_POST['personaje'] ?? '');
    $actor = trim($_POST['actor'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $imagen = trim($_POST['imagen'] ?? '');
    $destacado = isset($_POST['destacado']) ? 1 : 0;

    if (empty($personaje) || empty($actor) || empty($categoria) || empty($descripcion) || empty($imagen)) {
        $errores[] = "Todos los campos son obligatorios.";
    }

    if (!in_array($categoria, $categoriasValidas, true)) {
        $errores[] = "La categoría seleccionada no es válida.";
    }

    if (empty($errores)) {
        $sqlUpd = "UPDATE personajes SET personaje = ?, actor = ?, categoria = ?, descripcion = ?, imagen = ?, destacado = ? WHERE id = ?";
        $stmtUpd = mysqli_prepare($conexion, $sqlUpd);
        mysqli_stmt_bind_param($stmtUpd, "sssssii", $personaje, $actor, $categoria, $descripcion, $imagen, $destacado, $id);

        if (mysqli_stmt_execute($stmtUpd)) {
            mysqli_stmt_close($stmtUpd);
            mysqli_close($conexion);
            $_SESSION['flash'] = "Personaje actualizado correctamente.";
            $_SESSION['flash_tipo'] = "success";
            header("Location: index.php");
            exit;
        } else {
            $errores[] = "Error al actualizar el registro.";
        }
        mysqli_stmt_close($stmtUpd);
    }
}

$rutaBase = '../';
require_once '../includes/header.php';
?>

<h2>Editar Personaje</h2>

<?php if (!empty($errores)): ?>
    <div class="caja-error">
        <ul style="margin-left: 20px;">
            <?php foreach ($errores as $err): ?>
                <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="editar.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <fieldset>
        <legend><span>Modificar Datos</span></legend>

        <p>
            <label for="personaje">Nombre del Personaje *</label>
            <input type="text" id="personaje" name="personaje" required value="<?php echo htmlspecialchars($personaje, ENT_QUOTES, 'UTF-8'); ?>">
        </p>

        <p>
            <label for="actor">Actor / Actriz *</label>
            <input type="text" id="actor" name="actor" required value="<?php echo htmlspecialchars($actor, ENT_QUOTES, 'UTF-8'); ?>">
        </p>

        <p>
            <label for="categoria">Categoría *</label>
            <select id="categoria" name="categoria" required>
                <?php foreach ($categoriasValidas as $cat): ?>
                    <option value="<?php echo $cat; ?>" <?php echo ($categoria === $cat ? 'selected' : ''); ?>><?php echo $cat; ?></option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="imagen">URL o Ruta de la Imagen *</label>
            <input type="text" id="imagen" name="imagen" required value="<?php echo htmlspecialchars($imagen, ENT_QUOTES, 'UTF-8'); ?>">
        </p>

        <p>
            <label for="descripcion">Descripción *</label>
            <textarea id="descripcion" name="descripcion" rows="4" required><?php echo htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8'); ?></textarea>
        </p>

        <p>
            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="destacado" value="1" <?php echo ($destacado ? 'checked' : ''); ?>>
                Destacar como Protagonista (borde dorado)
            </label>
        </p>

        <p style="margin-top: 20px;">
            <button type="submit">Actualizar Cambios</button>
            <a href="index.php" class="btn-volver" style="margin-left: 10px;">Cancelar</a>
        </p>
    </fieldset>
</form>

<?php
mysqli_close($conexion);
require_once '../includes/footer.php';
?>