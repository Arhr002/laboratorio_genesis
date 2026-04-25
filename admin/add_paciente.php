<?php
session_start();
require_once '../config/database.php';

// 1. Verificación de seguridad: solo administradores
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    $_SESSION['error_message'] = "Acceso no autorizado.";
    header("Location: ../login.php");
    exit();
}

// 2. Verificar que se está usando el método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pacientes.php');
    exit();
}

// 3. Validar los datos del formulario
if (!isset($_POST['nombre']) || empty($_POST['nombre']) || !isset($_POST['cedula']) || empty($_POST['cedula']) || !isset($_POST['email']) || empty($_POST['email'])) {
    $_SESSION['error_message'] = "Por favor, complete todos los campos.";
    header('Location: pacientes.php');
    exit();
}

$nombre = trim($_POST['nombre']);
$cedula = trim($_POST['cedula']);
$email = trim($_POST['email']);
$telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : null;

// Validar formato de email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_message'] = "El formato del correo electrónico no es válido.";
    header('Location: pacientes.php');
    exit();
}

// 4. Verificar si la cédula o el email ya existen
try {
    $stmt = $conn->prepare("SELECT * FROM pacientes WHERE cedula = ? OR email = ?");
    $stmt->execute([$cedula, $email]);
    $existing_paciente = $stmt->fetch();

    if ($existing_paciente) {
        if ($existing_paciente['cedula'] === $cedula) {
            $_SESSION['error_message'] = "Error: La cédula ingresada ya está registrada.";
        } else {
            $_SESSION['error_message'] = "Error: El correo electrónico ingresado ya está registrado.";
        }
        header('Location: pacientes.php');
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Error al verificar el paciente: " . $e->getMessage();
    header('Location: pacientes.php');
    exit();
}


// 5. Insertar el nuevo paciente en la base de datos
try {
    $stmt = $conn->prepare("INSERT INTO pacientes (nombre, cedula, email, telefono) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nombre, $cedula, $email, $telefono]);

    $_SESSION['success_message'] = "Paciente agregado correctamente.";
    header('Location: pacientes.php');
    exit();

} catch (PDOException $e) {
    $_SESSION['error_message'] = "Error al agregar el paciente: " . $e->getMessage();
    header('Location: pacientes.php');
    exit();
}
?>