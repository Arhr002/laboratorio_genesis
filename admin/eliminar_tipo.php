<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: tipos_examen.php");
    exit();
}

try {
    // Primero verificamos si hay exámenes asociados a este tipo
    $stmt = $conn->prepare("SELECT COUNT(*) FROM examen WHERE tipo_examen_id = ?");
    $stmt->execute([$_GET['id']]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        if (isset($_GET['confirm']) && $_GET['confirm'] === 'true') {
            // Si el usuario confirmó, eliminamos en cascada
            $conn->beginTransaction();
            
            // Primero eliminamos las relaciones en examen_indicacion
            $stmt = $conn->prepare("
                DELETE ei FROM examen_indicacion ei
                INNER JOIN examen e ON ei.examen_id = e.id
                WHERE e.tipo_examen_id = ?
            ");
            $stmt->execute([$_GET['id']]);
            
            // Luego eliminamos los exámenes
            $stmt = $conn->prepare("DELETE FROM examen WHERE tipo_examen_id = ?");
            $stmt->execute([$_GET['id']]);
            
            // Finalmente eliminamos el tipo de examen
            $stmt = $conn->prepare("DELETE FROM tipo_examen WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            
            $conn->commit();
            $_SESSION['success'] = "Tipo de examen y sus exámenes asociados eliminados exitosamente.";
        } else {
            // Si no ha confirmado, mostramos el mensaje de confirmación
            $_SESSION['warning'] = array(
                'message' => "Este tipo de examen tiene exámenes asociados. ¿Desea eliminar el tipo de examen y todos los exámenes asociados?",
                'tipo_id' => $_GET['id']
            );
        }
    } else {
        // Si no hay exámenes asociados, eliminamos directamente
        $stmt = $conn->prepare("DELETE FROM tipo_examen WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $_SESSION['success'] = "Tipo de examen eliminado exitosamente.";
    }
} catch (PDOException $e) {
    if (isset($conn)) {
        $conn->rollBack();
    }
    $_SESSION['error'] = "Error al eliminar el tipo de examen: " . $e->getMessage();
}

header("Location: tipos_examen.php");
exit();
?>