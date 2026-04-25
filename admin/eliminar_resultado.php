<?php
require_once 'auth.php';

if (!isset($_GET['id'])) {
    header('Location: resultados.php');
    exit();
}

$resultado_id = $_GET['id'];

try {
    // Obtener el nombre del archivo antes de borrar el registro
    $stmt = $conn->prepare("SELECT nombre_archivo FROM resultados WHERE id = ?");
    $stmt->execute([$resultado_id]);
    $resultado = $stmt->fetch();

    if ($resultado) {
        $nombre_archivo = $resultado['nombre_archivo'];
        $file_path = '../uploads/resultados/' . $nombre_archivo;

        // Eliminar el registro de la base de datos
        $stmt = $conn->prepare("DELETE FROM resultados WHERE id = ?");
        $stmt->execute([$resultado_id]);

        // Eliminar el archivo físico del servidor
        if (file_exists($file_path)) {
            unlink($file_path);
        }

        $_SESSION['success_message'] = 'Resultado eliminado exitosamente.';
    } else {
        $_SESSION['error_message'] = 'El resultado que intenta eliminar no existe.';
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = 'Error al eliminar el resultado: ' . $e->getMessage();
}

header('Location: resultados.php');
exit();
?>