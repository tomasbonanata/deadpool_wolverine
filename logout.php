<?php
require_once 'includes/auth.php';

cerrar_sesion_completa();
session_start();
set_flash('ok', 'Cerraste sesión correctamente.');
header('Location: login.php');
exit;