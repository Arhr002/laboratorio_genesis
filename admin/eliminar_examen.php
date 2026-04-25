<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: examenes.php");
    exit();
}

try {
    // Iniciar transacción
    $conn->beginTransaction();

    // Primero eliminar los registros relacionados en examen_indicacion
    $stmt = $conn->prepare("DELETE FROM examen_indicacion WHERE examen_id = ?");
    $stmt->execute([$_GET['id']]);

    // Luego eliminar el examen
    $stmt = $conn->prepare("DELETE FROM examen WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    
    // Confirmar la transacción
    $conn->commit();
    
    $_SESSION['success'] = "Examen eliminado exitosamente.";
} catch (PDOException $e) {
    // Revertir la transacción en caso de error
    $conn->rollBack();
    $_SESSION['error'] = "Error al eliminar el examen: " . $e->getMessage();
}

header("Location: examenes.php");
exit();
?>