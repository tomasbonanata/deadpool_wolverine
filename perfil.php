<?php
require_once 'includes/auth.php';
requerir_login();

$userId = (int)$_SESSION['usuario']['id'];
$erroresDatos = [];
$erroresPass = [];

// Traer datos actuales desde MySQL
$stmtUser = mysqli_prepare(
    $conexion,
    "SELECT id, usuario, nombre, email, rol, creado_en FROM usuarios WHERE id = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmtUser, "i", $userId);
mysqli_stmt_execute($stmtUser);
$perfil = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtUser));
mysqli_stmt_close($stmtUser);

$usuario = $perfil['usuario'] ?? '';
$nombre = $perfil['nombre'] ?? '';
$email = $perfil['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    // 1) Actualizar datos personales
    if ($accion === 'datos') {
        $usuario = trim($_POST['usuario'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $usuario)) {
            $erroresDatos[] = 'El usuario debe tener entre 3 y 30 caracteres (solo letras, números y guion bajo).';
        }

        if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 100) {
            $erroresDatos[] = 'El nombre completo debe tener entre 2 y 100 caracteres.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erroresDatos[] = 'Ingresá un correo electrónico válido.';
        }

        // Verificar que usuario/email no pertenezcan a otra cuenta
        if (!$erroresDatos) {
            $stmtDup = mysqli_prepare(
                $conexion,
                "SELECT id FROM usuarios WHERE (usuario = ? OR email = ?) AND id != ? LIMIT 1"
            );
            mysqli_stmt_bind_param($stmtDup, "ssi", $usuario, $email, $userId);
            mysqli_stmt_execute($stmtDup);
            if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmtDup))) {
                $erroresDatos[] = 'Ese nombre de usuario o correo ya está en uso por otra cuenta.';
            }
            mysqli_stmt_close($stmtDup);
        }

        if (!$erroresDatos) {
            $stmtUpd = mysqli_prepare(
                $conexion,
                "UPDATE usuarios SET usuario = ?, nombre = ?, email = ? WHERE id = ?"
            );
            mysqli_stmt_bind_param($stmtUpd, "sssi", $usuario, $nombre, $email, $userId);
            mysqli_stmt_execute($stmtUpd);
            mysqli_stmt_close($stmtUpd);

            // Actualizar sesión en vivo
            $_SESSION['usuario']['usuario'] = $usuario;
            $_SESSION['usuario']['nombre'] = $nombre;
            $_SESSION['usuario']['email'] = $email;

            set_flash('ok', 'Datos de tu perfil actualizados correctamente.');
            header('Location: perfil.php');
            exit;
        }
    }

    // 2) Actualizar contraseña validando la actual
    if ($accion === 'password') {
        $passActual = $_POST['pass_actual'] ?? '';
        $passNueva = $_POST['pass_nueva'] ?? '';
        $passConfirm = $_POST['pass_confirm'] ?? '';

        if ($passActual === '' || $passNueva === '' || $passConfirm === '') {
            $erroresPass[] = 'Completá todos los campos de contraseña.';
        }

        if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{6,}$/', $passNueva)) {
            $erroresPass[] = 'La nueva contraseña debe tener al menos 6 caracteres con letras y números.';
        }

        if ($passNueva !== $passConfirm) {
            $erroresPass[] = 'La confirmación no coincide con la nueva contraseña.';
        }

        if (!$erroresPass) {
            $stmtHash = mysqli_prepare(
                $conexion,
                "SELECT password_hash FROM usuarios WHERE id = ? LIMIT 1"
            );
            mysqli_stmt_bind_param($stmtHash, "i", $userId);
            mysqli_stmt_execute($stmtHash);
            $filaHash = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtHash));
            mysqli_stmt_close($stmtHash);

            if (!$filaHash || !password_verify($passActual, $filaHash['password_hash'])) {
                $erroresPass[] = 'La contraseña actual ingresada es incorrecta.';
            } else {
                $nuevoHash = password_hash($passNueva, PASSWORD_DEFAULT);
                $stmtPass = mysqli_prepare(
                    $conexion,
                    "UPDATE usuarios SET password_hash = ? WHERE id = ?"
                );
                mysqli_stmt_bind_param($stmtPass, "si", $nuevoHash, $userId);
                mysqli_stmt_execute($stmtPass);
                mysqli_stmt_close($stmtPass);

                set_flash('ok', 'Tu contraseña se actualizó correctamente.');
                header('Location: perfil.php');
                exit;
            }
        }
    }
}

$tituloPagina = 'Mi Perfil - Deadpool & Wolverine Store';
require_once 'includes/header.php';
?>

<section class="card-form">
    <h1>Mi Perfil</h1>
    <p style="color: #bbb; margin-top: -8px;">
        Rol: <strong style="color: #f5c518;"><?= e(strtoupper($perfil['rol'])) ?></strong>
        &bull; Miembro desde: <?= e(formatear_fecha($perfil['creado_en'])) ?>
    </p>

    <?php if ($erroresDatos): ?>
        <div class="alerta alerta-error">
            <?php foreach ($erroresDatos as $err): ?>
                <p style="margin: 4px 0;"><?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="perfil.php" novalidate>
        <input type="hidden" name="accion" value="datos">

        <div class="campo">
            <label for="usuario">Nombre de Usuario</label>
            <input type="text" id="usuario" name="usuario" value="<?= e($usuario) ?>" required>
        </div>

        <div class="campo">
            <label for="nombre">Nombre Completo</label>
            <input type="text" id="nombre" name="nombre" value="<?= e($nombre) ?>" required>
        </div>

        <div class="campo">
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>

        <button type="submit" class="btn btn-primario">Guardar Cambios</button>
    </form>
</section>

<section class="card-form">
    <h2>Cambiar Contraseña</h2>

    <?php if ($erroresPass): ?>
        <div class="alerta alerta-error">
            <?php foreach ($erroresPass as $err): ?>
                <p style="margin: 4px 0;"><?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="perfil.php" novalidate>
        <input type="hidden" name="accion" value="password">

        <div class="campo">
            <label for="pass_actual">Contraseña Actual</label>
            <input type="password" id="pass_actual" name="pass_actual" required>
        </div>

        <div class="campo">
            <label for="pass_nueva">Nueva Contraseña</label>
            <input type="password" id="pass_nueva" name="pass_nueva" placeholder="Mínimo 6 caracteres con letras y números" required>
        </div>

        <div class="campo">
            <label for="pass_confirm">Confirmar Nueva Contraseña</label>
            <input type="password" id="pass_confirm" name="pass_confirm" required>
        </div>

        <button type="submit" class="btn btn-secundario">Actualizar Contraseña</button>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>