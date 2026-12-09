<?php
require_once 'includes/auth.php';

if (esta_logueado()) {
    header('Location: index.php');
    exit;
}

$errores = [];
$identificador = $_COOKIE['recordar_usuario'] ?? '';
$recordarMarcado = !empty($_COOKIE['recordar_usuario']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identificador = trim($_POST['identificador'] ?? '');
    $password = $_POST['password'] ?? '';
    $recordarMarcado = isset($_POST['recordar']);

    if ($identificador === '' || $password === '') {
        $errores[] = 'Completá tu usuario/email y contraseña.';
    } else {
        $stmt = mysqli_prepare(
            $conexion,
            "SELECT id, usuario, nombre, email, password_hash, rol, baneado
             FROM usuarios
             WHERE usuario = ? OR email = ?
             LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "ss", $identificador, $identificador);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errores[] = 'Usuario o contraseña incorrectos.';
        } elseif ((int)$user['baneado'] === 1) {
            $errores[] = 'Tu cuenta se encuentra baneada. Contactá con administración.';
        } else {
            session_regenerate_id(true);
            $_SESSION['usuario'] = [
                'id'      => (int)$user['id'],
                'usuario' => $user['usuario'],
                'nombre'  => $user['nombre'],
                'email'   => $user['email'],
                'rol'     => $user['rol'],
            ];

            // Cookie de preferencia: recordar usuario por 30 días
            if ($recordarMarcado) {
                setcookie('recordar_usuario', $user['usuario'], time() + (60 * 60 * 24 * 30), '/');
            } else {
                setcookie('recordar_usuario', '', time() - 3600, '/');
            }

            set_flash('ok', '¡Bienvenido, ' . $user['nombre'] . '!');
            header('Location: index.php');
            exit;
        }
    }
}

$tituloPagina = 'Iniciar Sesión - Deadpool & Wolverine Store';
require_once 'includes/header.php';
?>

<section class="card-form">
    <h1>Iniciar Sesión</h1>

    <?php if ($errores): ?>
        <div class="alerta alerta-error">
            <?php foreach ($errores as $err): ?>
                <p style="margin: 4px 0;"><?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php" novalidate>
        <div class="campo">
            <label for="identificador">Usuario o Correo Electrónico</label>
            <input type="text" id="identificador" name="identificador" value="<?= e($identificador) ?>" required>
        </div>

        <div class="campo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
        </div>

        <label class="campo-check">
            <input type="checkbox" name="recordar" <?= $recordarMarcado ? 'checked' : '' ?>>
            Recordar mi usuario en este navegador
        </label>

        <button type="submit" class="btn btn-primario">Ingresar</button>
    </form>

    <p style="margin-top: 16px;">¿No tenés cuenta? <a href="registro.php" style="color: #f5c518;">Registrate acá</a>.</p>
</section>

<?php require_once 'includes/footer.php'; ?>