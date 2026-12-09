<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

function e($texto): string {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

function ruta_base(): string {
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    return str_contains($script, '/admin/') ? '../' : '';
}

function formatear_fecha(?string $fecha): string {
    if (!$fecha) {
        return '-';
    }
    try {
        $dt = new DateTime($fecha);
        return $dt->format('d/m/Y H:i');
    } catch (Exception $e) {
        return '-';
    }
}

function set_flash(string $tipo, string $mensaje): void {
    $_SESSION['flash'] = [
        'tipo' => $tipo,
        'mensaje' => $mensaje,
    ];
}

function get_flash(): ?array {
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function cerrar_sesion_completa(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    session_destroy();
}

function validar_sesion_activa(mysqli $conexion): void {
    if (empty($_SESSION['usuario']['id'])) {
        return;
    }

    $id = (int)$_SESSION['usuario']['id'];
    $stmt = mysqli_prepare(
        $conexion,
        "SELECT id, usuario, nombre, email, rol, baneado FROM usuarios WHERE id = ? LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!$user || (int)$user['baneado'] === 1) {
        cerrar_sesion_completa();
        session_start();
        set_flash('error', 'Tu cuenta fue suspendida o ya no está activa.');
        header('Location: ' . ruta_base() . 'login.php');
        exit;
    }

    // Mantiene rol y datos sincronizados si un admin los cambia en vivo
    $_SESSION['usuario'] = [
        'id'      => (int)$user['id'],
        'usuario' => $user['usuario'],
        'nombre'  => $user['nombre'],
        'email'   => $user['email'],
        'rol'     => $user['rol'],
    ];
}

validar_sesion_activa($conexion);

function esta_logueado(): bool {
    return !empty($_SESSION['usuario']['id']);
}

function es_admin(): bool {
    return esta_logueado() && ($_SESSION['usuario']['rol'] ?? '') === 'admin';
}

function requerir_login(): void {
    if (!esta_logueado()) {
        set_flash('error', 'Tenés que iniciar sesión para acceder a esa sección.');
        header('Location: ' . ruta_base() . 'login.php');
        exit;
    }
}

function requerir_admin(): void {
    requerir_login();
    if (!es_admin()) {
        set_flash('error', 'Acceso denegado: se requieren permisos de administrador.');
        header('Location: ' . ruta_base() . 'index.php');
        exit;
    }
}