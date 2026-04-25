<?php
$session_path = '/6/'; 
session_set_cookie_params(0, $session_path);
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cedula = $_POST['cedula'];
    if (empty($cedula)) {
        $_SESSION['error_login'] = "Por favor, ingrese su cédula.";
        header("Location: login_paciente.php");
        exit();
    }

    try {
        $stmt = $conn->prepare("SELECT * FROM pacientes WHERE cedula = ?");
        $stmt->execute([$cedula]);
        $paciente = $stmt->fetch();

        if ($paciente) {
            session_regenerate_id(true);
            $_SESSION['paciente_id'] = $paciente['id'];
            $_SESSION['paciente_nombre'] = $paciente['nombre'];
            
            // Redirigir a la página de resultados del paciente
            header("Location: resultados_paciente.php");
            exit();
        } else {
            $_SESSION['error_login'] = 'La cédula ingresada no se encuentra registrada.';
            header('Location: login_paciente.php');
            exit();
        }
    } catch(PDOException $e) {
        $_SESSION['error_login'] = "Error en el sistema. Por favor, intente más tarde.";
        header("Location: login_paciente.php");
        exit();
    }
} else {
    header("Location: login_paciente.php");
    exit();
}
?>