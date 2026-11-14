<?php
require_once 'includes/header.php';

// Verifico si los datos llegaron por metodo POST
$esPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$errores = [];

if ($esPost) {
    // Saneo y limpio espacios de los datos recibidos
    $nombre   = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $motivo   = trim($_POST['motivo'] ?? '');
    $mensaje  = trim($_POST['mensaje'] ?? '');

    // Validacion 1: que los campos obligatorios no esten vacios
    if (empty($nombre) || empty($apellido) || empty($email) || empty($motivo) || empty($mensaje)) {
        $errores[] = "Todos los campos del formulario son obligatorios.";
    }

    // Validacion 2: longitud minima del nombre
    if (!empty($nombre) && strlen($nombre) < 3) {
        $errores[] = "El nombre ingresado debe tener al menos 3 caracteres.";
    }

    // Validacion 3: formato correcto de correo electronico
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico ingresado no tiene un formato válido.";
    }

    // Texto contextualizado segun el motivo seleccionado
    $mensajeContextual = "";
    switch ($motivo) {
        case 'fan_club':
            $mensajeContextual = "¡Bienvenido a la comunidad de fanáticos de Deadpool & Wolverine!";
            break;
        case 'merchandising':
            $mensajeContextual = "Pronto nos comunicaremos con vos con el catálogo de artículos coleccionables y cómics.";
            break;
        case 'prensa':
            $mensajeContextual = "Tu consulta ha sido derivada al departamento de prensa y difusión oficial.";
            break;
        case 'critica':
            $mensajeContextual = "Agradecemos tu opinión y crítica cinematográfica sobre la obra.";
            break;
        default:
            $mensajeContextual = "Hemos recibido tu consulta y te responderemos a la brevedad.";
            break;
    }
}
?>

<?php if (!$esPost): ?>
    <!-- Si entraron directo por URL sin enviar el formulario -->
    <div class="caja-error">
        <h2>⚠ Acceso Indebido</h2>
        <p>No podés acceder a esta página directamente escribiendo la URL. Los datos deben ser enviados a través del formulario de contacto.</p>
        <br>
        <a href="contacto.php" class="btn-volver">Ir al Formulario</a>
    </div>

<?php elseif (!empty($errores)): ?>
    <!-- Si hubo errores en la validacion de datos -->
    <div class="caja-error">
        <h2>❌ Error en la Validación</h2>
        <p>Por favor, revisá los siguientes campos antes de continuar:</p>
        <ul style="margin: 15px 0 15px 25px;">
            <?php foreach ($errores as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="contacto.php" class="btn-volver">Volver al Formulario</a>
    </div>

<?php else: ?>
    <!-- Si la validacion fue exitosa -->
    <div class="caja-exito">
        <h2>¡Mensaje Recibido con Éxito!</h2>
        <p style="font-size: 1.1rem; margin-top: 10px;">
            Muchas gracias por contactarte, <strong><?php echo htmlspecialchars($nombre . ' ' . $apellido); ?></strong>.
        </p>
        <p>Registramos tu mensaje y te enviaremos una respuesta a: <strong><?php echo htmlspecialchars($email); ?></strong>.</p>

        <div class="detalle-consulta">
            <p><strong>Estado del trámite:</strong> <?php echo $mensajeContextual; ?></p>
        </div>

        <h3 style="margin-top: 20px;">Resumen de tu consulta:</h3>
        <p><strong>Motivo:</strong> <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $motivo))); ?></p>
        <p><strong>Mensaje enviado:</strong></p>
        <p style="background: #111; padding: 12px; border-radius: 4px; border-left: 3px solid #ff3b3b; margin-top: 5px;">
            <?php echo nl2br(htmlspecialchars($mensaje)); ?>
        </p>

        <div style="margin-top: 25px;">
            <a href="index.php" class="btn-volver" style="margin-right: 10px;">Volver al Inicio</a>
            <a href="contacto.php" class="btn-volver">Enviar Otro Mensaje</a>
        </div>
    </div>
<?php endif; ?>

<?php
require_once 'includes/footer.php';
?>