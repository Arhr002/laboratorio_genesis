<?php
$session_path = '/6/'; 
session_set_cookie_params(0, $session_path);
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Por favor, complete todos los campos";
        header("Location: login.php");
        exit();
    }

    try {
        $stmt = $conn->prepare("SELECT * FROM usuario WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Verificar credenciales
        if ($user && $password === $user['password']) {
            // Regenerar el ID de la sesión para seguridad
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nombre'];
            $_SESSION['user_role'] = $user['rol'];
            
            
            
            if ($user['rol'] == 'admin') {
                header("Location: admin/dashboard.php");
                exit();
            } else {
                header("Location: index.html");
                exit();
            }
        } else {
            $_SESSION['error_login'] = 'Correo electrónico o contraseña incorrectos.';
            header('Location: login.php');
            exit();
        }
    } catch(PDOException $e) {
        $_SESSION['error'] = "Error en el sistema: " . $e->getMessage();
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>