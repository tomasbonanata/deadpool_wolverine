<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

$sql = "SELECT * FROM personajes ORDER BY id ASC";
$resultado = mysqli_query($conexion, $sql);

$rutaBase = '../';
require_once '../includes/header.php';
?>

<h2>Panel de Administración - Reparto</h2>
<p>Gestioná los personajes almacenados en la base de datos MySQL:</p>

<?php if (isset($_SESSION['flash'])): ?>
    <div class="alerta-flash alerta-<?php echo htmlspecialchars($_SESSION['flash_tipo'] ?? 'success', ENT_QUOTES, 'UTF-8'); ?>">
        <?php echo htmlspecialchars($_SESSION['flash'], ENT_QUOTES, 'UTF-8'); ?>
    </div>
    <?php unset($_SESSION['flash'], $_SESSION['flash_tipo']); ?>
<?php endif; ?>

<p style="margin: 20px 0;">
    <a href="crear.php" class="btn-volver">+ Agregar Nuevo Personaje</a>
</p>

<div class="tabla-responsive">
    <table class="tabla-admin">
        <thead>
            <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Personaje</th>
                <th>Actor</th>
                <th>Categoría</th>
                <th>Protagonista</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                <tr>
                    <td><?php echo (int)$fila['id']; ?></td>
                    <td>
                        <img src="<?php echo htmlspecialchars($fila['imagen'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($fila['personaje'], ENT_QUOTES, 'UTF-8'); ?>" class="img-tabla">
                    </td>
                    <td><strong><?php echo htmlspecialchars($fila['personaje'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                    <td><?php echo htmlspecialchars($fila['actor'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($fila['categoria'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo ($fila['destacado'] ? 'Sí' : 'No'); ?></td>
                    <td>
                        <div class="acciones-admin">
                            <a href="editar.php?id=<?php echo (int)$fila['id']; ?>" class="btn-editar">Editar</a>
                            <form action="eliminar.php" method="POST" style="margin: 0;" onsubmit="return confirm('¿Seguro que querés eliminar este personaje?');">
                                <input type="hidden" name="id" value="<?php echo (int)$fila['id']; ?>">
                                <button type="submit" class="btn-eliminar">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php
mysqli_free_result($resultado);
mysqli_close($conexion);
require_once '../includes/footer.php';
?>