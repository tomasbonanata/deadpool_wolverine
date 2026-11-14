<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$rutaBase = $rutaBase ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deadpool & Wolverine - Sitio Oficial</title>
    <link rel="stylesheet" href="<?php echo $rutaBase; ?>css/estilos.css">
</head>
<body>
    <header>
        <h1>Deadpool & Wolverine</h1>
        <nav>
            <ul>
                <li><a href="<?php echo $rutaBase; ?>index.php">Inicio</a></li>
                <li><a href="<?php echo $rutaBase; ?>sobre.php">Sobre la Película</a></li>
                <li><a href="<?php echo $rutaBase; ?>reparto.php">Reparto</a></li>
                <li><a href="<?php echo $rutaBase; ?>produccion.php">Producción</a></li>
                <li><a href="<?php echo $rutaBase; ?>curiosidades.php">Curiosidades</a></li>
                <li><a href="<?php echo $rutaBase; ?>contacto.php">Contacto</a></li>
                <li><a href="<?php echo $rutaBase; ?>admin/index.php">Panel Admin</a></li>
            </ul>
        </nav>
    </header>

    <main>