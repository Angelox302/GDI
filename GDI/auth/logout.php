<?php
session_start();

// Cargamos el Log ANTES de destruir la sesión
// (necesitamos los datos del usuario aún disponibles)
require_once '../classes/Log.php';

// 📋 Registramos el cierre de sesión
Log::registrar('LOGOUT', "El usuario '{$_SESSION['user_name']}' cerró sesión.");

// Borramos TODOS los datos de la sesión
session_unset();
session_destroy();

// Mandamos al login
header("Location: login.php");
exit();
?>