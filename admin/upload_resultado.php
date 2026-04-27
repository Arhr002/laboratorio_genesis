<?php
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paciente_id = $_POST['paciente_id'] ?? null;
    $tipo_examen_id = $_POST['tipo_examen_id'] ?? null;
    $resultado_file = $_FILES['resultado_file'] ?? null;

    if (!$paciente_id || !$tipo_examen_id || !$resultado_file || $resultado_file['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error_message'] = 'Por favor, complete todos los campos y seleccione un archivo válido.';
        header("Location: resultados.php");
        exit();
    }

    $file_name = $resultado_file['name'];
    $file_tmp_name = $resultado_file['tmp_name'];
    $file_size = $resultado_file['size'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];

    if (!in_array($file_ext, $allowed_ext)) {
        $_SESSION['error_message'] = 'Error: Tipo de archivo no permitido. Solo se aceptan PDF, JPG, y PNG.';
        header("Location: resultados.php");
        exit();
    }

    if ($file_size > 5000000) { // 5MB
        $_SESSION['error_message'] = 'Error: El archivo es demasiado grande. El tamaño máximo es de 5MB.';
        header("Location: resultados.php");
        exit();
    }

    $upload_dir = '../uploads/resultados/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $new_file_name = "resultado_" . $paciente_id . "_" . uniqid('', true) . "." . $file_ext;
    $destination = $upload_dir . $new_file_name;

    if (move_uploaded_file($file_tmp_name, $destination)) {
        try {
            $stmt = $conn->prepare("INSERT INTO resultados (paciente_id, examen_id, tipo_examen_id, nombre_archivo) VALUES (?, NULL, ?, ?)");
            $stmt->execute([$paciente_id, $tipo_examen_id, $new_file_name]);
            $_SESSION['success_message'] = 'Resultado subido y registrado exitosamente.';
        } catch (PDOException $e) {
            unlink($destination);
            $_SESSION['error_message'] = 'Error al registrar el resultado en la base de datos: ' . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = 'Error al mover el archivo subido.';
    }

    
    header("Location: resultados.php");
    exit();
}

// Si no es POST, redirigir de todas formas, pero sin tocar la sesión.
header("Location: resultados.php");
exit();

?>