<?php
require_once 'config/database.php';

// Nueva contraseña
$nueva_password = 'admin123';

// Email del admin
$email = 'admin@sistema.com';

try {
    $stmt = $conn->prepare("UPDATE usuario SET password = ? WHERE email = ?");
    $stmt->execute([$nueva_password, $email]);
    if ($stmt->rowCount() > 0) {
        echo "Contraseña actualizada correctamente. Nueva contraseña: admin123";
    } else {
        echo "No se encontró el usuario admin o la contraseña ya es la misma.";
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>