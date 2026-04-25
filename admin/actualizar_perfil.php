<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = filter_var($_POST['nombre'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    try {
        // Verificar si el correo ya existe (excluyendo el usuario actual)
        $stmt = $conn->prepare("SELECT id FROM usuario WHERE email = ? AND id != ?");
        $stmt->execute([$email, $_SESSION['user_id']]);
        if ($stmt->fetch()) {
            $_SESSION['error'] = "El correo electrónico ya está en uso";
            header("Location: dashboard.php");
            exit();
        }
        
        // Si se proporciona una nueva contraseña
        if (!empty($password)) {
            if ($password !== $password_confirm) {
                $_SESSION['error'] = "Las contraseñas no coinciden";
                header("Location: dashboard.php");
                exit();
            }
            
            if (strlen($password) < 8) {
                $_SESSION['error'] = "La contraseña debe tener al menos 8 caracteres";
                header("Location: dashboard.php");
                exit();
            }
            
            $stmt = $conn->prepare("UPDATE usuario SET nombre = ?, email = ?, password = ? WHERE id = ?");
            $stmt->execute([$nombre, $email, $password, $_SESSION['user_id']]);
        } else {
            // Actualizar solo nombre y email
            $stmt = $conn->prepare("UPDATE usuario SET nombre = ?, email = ? WHERE id = ?");
            $stmt->execute([$nombre, $email, $_SESSION['user_id']]);
        }
        
        // Actualizar la sesión con el nuevo nombre
        $_SESSION['user_name'] = $nombre;
        $_SESSION['success'] = "Perfil actualizado exitosamente";
    } catch(PDOException $e) {
        $_SESSION['error'] = "Error al actualizar el perfil: " . $e->getMessage();
    }
    
    header("Location: dashboard.php");
    exit();
}

</body>
</html>