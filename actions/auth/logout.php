<?php
// 1. Reanudar la sesión existente para poder manipularla
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Vaciar todas las variables de sesión
$_SESSION = array();

// 3. Destruir la sesión en el servidor
session_destroy();

// 4. Redirigir al usuario a la pantalla de Login (Ajusta 'login.php' o 'index.php' según el nombre de tu archivo de inicio)
header("Location: ../../index.php");
exit();