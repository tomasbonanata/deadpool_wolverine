<?php
date_default_timezone_set('America/Argentina/Buenos_Aires');

$configPath = __DIR__ . '/config.php';
$config = file_exists($configPath)
    ? require $configPath
    : [
        'local' => [
            'host' => 'localhost',
            'user' => 'root',
            'pass' => '',
            'db'   => 'deadpool_tienda',
        ],
    ];

$hostActual = $_SERVER['HTTP_HOST'] ?? 'localhost';
$esLocal = (
    str_contains($hostActual, 'localhost') ||
    str_contains($hostActual, '127.0.0.1')
);

$entorno = $esLocal ? 'local' : 'prod';
$cred = $config[$entorno] ?? $config['local'];

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conexion = mysqli_connect($cred['host'], $cred['user'], $cred['pass'], $cred['db']);
    mysqli_set_charset($conexion, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Error de conexion MySQL: ' . $e->getMessage());
    http_response_code(500);
    die('Error al conectar con el servidor de datos. Intentá nuevamente en unos minutos.');
}