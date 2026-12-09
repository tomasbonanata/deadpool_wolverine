<?php
require_once 'includes/auth.php';

$errores = [];
$enviado = false;
$resumen = [];

$nombre = esta_logueado() ? ($_SESSION['usuario']['nombre'] ?? '') : '';
$email = esta_logueado() ? ($_SESSION['usuario']['email'] ?? '') : '';
$telefono = '';
$asunto = '';
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $asunto = trim($_POST['asunto'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    if (empty($nombre) || mb_strlen($nombre) < 2) {
        $errores[] = 'Ingresá tu nombre (mínimo 2 caracteres).';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Ingresá un correo electrónico válido.';
    }

    if ($telefono !== '' && !preg_match('/^[0-9+\-\s()]{8,20}$/', $telefono)) {
        $errores[] = 'El teléfono solo puede incluir números, espacios o guiones (8 a 20 caracteres).';
    }

    if (empty($asunto) || mb_strlen($asunto) < 4) {
        $errores[] = 'Ingresá un asunto de al menos 4 caracteres.';
    }

    if (empty($mensaje) || mb_strlen($mensaje) < 10) {
        $errores[] = 'El mensaje debe tener al menos 10 caracteres.';
    }

    if (!$errores) {
        $enviado = true;
        $resumen = [
            'nombre'   => $nombre,
            'email'    => $email,
            'telefono' => $telefono !== '' ? $telefono : 'No informado',
            'asunto'   => $asunto,
            'mensaje'  => $mensaje,
            'fecha'    => (new DateTime())->format('d/m/Y H:i'),
        ];
        // Limpiar campos tras envío exitoso
        $telefono = '';
        $asunto = '';
        $mensaje = '';
    }
}

$tituloPagina = 'Contacto - Deadpool & Wolverine Store';
require_once 'includes/header.php';
?>

<section class="card-form" style="max-width: 640px;">
    <h1>Contacto</h1>
    <p style="color: #bbb; margin-top: -8px;">¿Tenés dudas sobre un pedido, stock o envíos? Escribinos y te respondemos a la brevedad.</p>

    <?php if ($enviado): ?>
        <div class="resumen-contacto">
            <h2>¡Mensaje enviado correctamente!</h2>
            <p><strong>Fecha:</strong> <?= e($resumen['fecha']) ?></p>
            <p><strong>Nombre:</strong> <?= e($resumen['nombre']) ?></p>
            <p><strong>Correo:</strong> <?= e($resumen['email']) ?></p>
            <p><strong>Teléfono:</strong> <?= e($resumen['telefono']) ?></p>
            <p><strong>Asunto:</strong> <?= e($resumen['asunto']) ?></p>
            <p><strong>Mensaje:</strong><br><?= nl2br(e($resumen['mensaje'])) ?></p>
        </div>
    <?php endif; ?>

    <?php if ($errores): ?>
        <div class="alerta alerta-error">
            <?php foreach ($errores as $err): ?>
                <p style="margin: 4px 0;"><?= e($err) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="contacto.php" novalidate>
        <div class="campo">
            <label for="nombre">Nombre Completo</label>
            <input type="text" id="nombre" name="nombre" value="<?= e($nombre) ?>" required>
        </div>

        <div class="campo">
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>

        <div class="campo">
            <label for="telefono">Teléfono (opcional)</label>
            <input type="text" id="telefono" name="telefono" value="<?= e($telefono) ?>" placeholder="ej: 11-5555-1234">
        </div>

        <div class="campo">
            <label for="asunto">Asunto</label>
            <input type="text" id="asunto" name="asunto" value="<?= e($asunto) ?>" placeholder="ej: Consulta sobre stock de figuras" required>
        </div>

        <div class="campo">
            <label for="mensaje">Mensaje</label>
            <textarea id="mensaje" name="mensaje" rows="5" required><?= e($mensaje) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primario">Enviar Consulta</button>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>