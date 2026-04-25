<?php
require_once 'auth.php';

if (!isset($_GET['id'])) {
    header('Location: pacientes.php');
    exit();
}

$paciente_id = $_GET['id'];

try {
    $conn->beginTransaction();

    // Primero, eliminar los resultados asociados al paciente
    $stmt = $conn->prepare("DELETE FROM resultados WHERE paciente_id = ?");
    $stmt->execute([$paciente_id]);

    // Luego, eliminar al paciente
    $stmt = $conn->prepare("DELETE FROM pacientes WHERE id = ?");
    $stmt->execute([$paciente_id]);

    $conn->commit();
    $_SESSION['success_message'] = "Paciente y sus resultados asociados eliminados correctamente.";

} catch (PDOException $e) {
    $conn->rollBack();
    $_SESSION['error_message'] = "Error al eliminar el paciente: " . $e->getMessage();
}

header('Location: pacientes.php');
exit();
?>