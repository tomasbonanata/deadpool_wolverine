<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        $stmt = mysqli_prepare($conexion, "DELETE FROM personajes WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['flash'] = "Personaje eliminado de la base de datos.";
            $_SESSION['flash_tipo'] = "success";
        } else {
            $_SESSION['flash'] = "No se pudo eliminar el personaje.";
            $_SESSION['flash_tipo'] = "danger";
        }
        mysqli_stmt_close($stmt);
    }
}

mysqli_close($conexion);
header("Location: index.php");
exit;