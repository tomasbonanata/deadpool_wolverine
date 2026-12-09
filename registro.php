<?php
require_once 'includes/auth.php';

if (esta_logueado()) {
    header('Location: index.php');
    exit;
}

$errores = [];
$usuario = '';
$nombre = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    // Validaciones en servidor con Expresiones Regulares (Clase 15)
    if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $usuario)) {
        $errores[] = 'El usuario debe tener entre 3 y 30 caracteres (solo letras, números y guion bajo).';
    }

    if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 100) {
        $errores[] = 'El nombre completo debe tener entre 2 y 100 caracteres.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Ingresá un correo electrónico válido.';
    }

    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{6,}$/', $password)) {
        $errores[] = 'La contraseña debe tener al menos 6 caracteres e incluir letras y números.';
    }

    if ($password !== $passwordConfirm) {
        $errores[] = 'Las contraseñas no coinciden.';
    }

    // Comprobar duplicados con consulta preparada
    if (!$errores) {
        $stmtCheck = mysqli_prepare(
            $conexion,
            "SELECT id FROM usuarios WHERE usuario = ? OR email = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($stmtCheck, "ss", $usuario, $email);
        mysqli_stmt_execute($stmtCheck);
        $resCheck = mysqli_stmt_get_result($stmtCheck);

        if (mysqli_fetch_assoc($resCheck)) {
            $errores[] = 'El nombre de usuario o el correo electrónico ya están registrados.';
        }
        mysqli_stmt_close($stmtCheck);
    }

    // Insertar nuevo usuario con rol estándar fijo y password_hash()
    if (!$errores) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmtInsert = mysqli_prepare(
            $conexion,
            "INSERT INTO usuarios (usuario, nombre, email, password_hash, rol) VALUES (?, ?, ?, ?, 'usuario')"
        );
        mysqli_stmt_bind_param($stmtInsert, "ssss", $usuario, $nombre, $email, $hash);
        mysqli_stmt_execute($stmtInsert);
        mysqli_stmt_close($stmtInsert);

        set_flash('ok', '¡Cuenta creada con éxito! Ya podés iniciar sesión.');
        header('Location: login.php');
        exit;
    }
}

$tituloPagina = 'Registrarse - Deadpool & Wolverine Store';
require_once 'includes/header.php';
?>

<section class="card-form">
    <h1>Crear Cuenta</h1>

    <?php if ($errores): ?>
        <div class="alerta alerta-error">
            <?php foreach ($errores as $err): ?>
                <p style="margin: 4px 0;"><?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="registro.php" novalidate>
        <div class="campo">
            <label for="usuario">Nombre de Usuario</label>
            <input type="text" id="usuario" name="usuario" value="<?= e($usuario) ?>" placeholder="ej: peter_pool" required>
        </div>

        <div class="campo">
            <label for="nombre">Nombre Completo</label>
            <input type="text" id="nombre" name="nombre" value="<?= e($nombre) ?>" placeholder="ej: Peter Wisdom" required>
        </div>

        <div class="campo">
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="ejemplo@correo.com" required>
        </div>

        <div class="campo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Mínimo 6 caracteres con letras y números" required>
        </div>

        <div class="campo">
            <label for="password_confirm">Confirmar Contraseña</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
        </div>

        <button type="submit" class="btn btn-primario">Registrarme</button>
    </form>

    <p style="margin-top: 16px;">¿Ya tenés cuenta? <a href="login.php" style="color: #f5c518;">Iniciá sesión acá</a>.</p>
</section>

<?php require_once 'includes/footer.php'; ?>