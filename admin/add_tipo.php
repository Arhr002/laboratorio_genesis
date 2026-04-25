<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $dias_entrega = $_POST['dias_entrega'];

    try {
        $stmt = $conn->prepare("INSERT INTO tipo_examen (nombre, dias_entrega) VALUES (?, ?)");
        $stmt->execute([$nombre, $dias_entrega]);
        
        $_SESSION['success'] = "Tipo de examen agregado exitosamente.";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error al agregar el tipo de examen: " . $e->getMessage();
    }
}

header("Location: tipos_examen.php");
exit();
?>