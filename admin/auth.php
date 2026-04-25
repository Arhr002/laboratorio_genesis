<?php
// 1. CONFIGURACIÓN DE SESIÓN CENTRALIZADA
// Establece una cookie de sesión que es válida para todo el sitio (/6/)
// para evitar que se pierda al navegar entre directorios.
$session_path = '/6/'; 
session_set_cookie_params(0, $session_path);

// 2. INICIO DE SESIÓN
session_start();

// 3. VERIFICACIÓN DE AUTENTICACIÓN Y AUTORIZACIÓN
// Comprueba si el usuario ha iniciado sesión y si tiene el rol de 'admin'.
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    // Si no cumple las condiciones, lo redirige a la página de login y detiene el script.
    header("Location: ../login.php");
    exit();
}

// 4. INCLUIR LA CONEXIÓN A LA BASE DE DATOS
// Todas las páginas que incluyan este archivo tendrán acceso a la BD.
require_once '../config/database.php';
?>