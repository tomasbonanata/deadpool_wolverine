<?php
session_start();

$_SESSION['visitas_sesion'] = ($_SESSION['visitas_sesion'] ?? 0) + 1;

$visitas_historicas = (int)($_COOKIE['visitas_historicas'] ?? 0) + 1;

setcookie('visitas_historicas', (string)$visitas_historicas, time() + (30 * 24 * 60 * 60), '/');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contador de Visitas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121212;
            color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .caja {
            background-color: #1e1e1e;
            border: 2px solid #333333;
            border-radius: 8px;
            padding: 30px;
            max-width: 450px;
            text-align: center;
        }
        h2 {
            color: #ffcb05;
            margin-bottom: 20px;
        }
        p {
            font-size: 1.1rem;
            margin: 15px 0;
        }
        span {
            color: #ff3b3b;
            font-weight: bold;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #ba0c0c;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        a:hover {
            background-color: #ffcb05;
            color: #000000;
        }
    </style>
</head>
<body>
    <div class="caja">
        <h2>Control de Visitas</h2>
        <p>Páginas vistas en esta sesión: <span><?php echo $_SESSION['visitas_sesion']; ?></span></p>
        <p>Visitas totales históricas en este dispositivo: <span><?php echo $visitas_historicas; ?></span></p>
        <a href="contador.php">Recargar página</a>
    </div>
</body>
</html>