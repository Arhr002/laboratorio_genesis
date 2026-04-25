<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $tipo_examen_id = $_POST['tipo_examen_id'];
    $indicaciones = $_POST['indicaciones'] ?? [];

    try {
        $conn->beginTransaction();

        // Insertar el examen
        $stmt = $conn->prepare("INSERT INTO examen (nombre, tipo_examen_id) VALUES (?, ?)");
        $stmt->execute([$nombre, $tipo_examen_id]);
        $examen_id = $conn->lastInsertId();
        
        // Insertar las indicaciones seleccionadas
        if (!empty($indicaciones)) {
            $stmt = $conn->prepare("INSERT INTO examen_indicacion (examen_id, indicacion_id) VALUES (?, ?)");
            foreach ($indicaciones as $indicacion_id) {
                $stmt->execute([$examen_id, $indicacion_id]);
            }
        }

        $conn->commit();
        $_SESSION['success'] = "Examen agregado exitosamente.";
    } catch (PDOException $e) {
        $conn->rollBack();
        $_SESSION['error'] = "Error al agregar el examen: " . $e->getMessage();
    }
}

header("Location: examenes.php");
exit();
?>