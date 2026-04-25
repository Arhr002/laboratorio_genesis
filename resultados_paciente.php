<?php
$session_path = '/6/'; 
session_set_cookie_params(0, $session_path);
session_start();

// Si el paciente no ha iniciado sesión, redirigir a la página de login
if (!isset($_SESSION['paciente_id'])) {
    header("Location: login_paciente.php");
    exit();
}

$nombre_paciente = $_SESSION['paciente_nombre'];
$paciente_id = $_SESSION['paciente_id'];

require_once 'config/database.php';

try {
    $stmt = $conn->prepare("SELECT * FROM resultados WHERE paciente_id = ? ORDER BY fecha_subida DESC");
    $stmt->execute([$paciente_id]);
    $resultados = $stmt->fetchAll();
} catch (PDOException $e) {
    // Manejo básico de errores
    $resultados = [];
    $error_message = "Error al conectar con la base de datos. Intente más tarde.";
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Resultados - Laboratorio Génesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .resultados-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="resultados-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">Bienvenido, <?php echo htmlspecialchars($nombre_paciente); ?></h1>
                <a href="logout.php" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
            
            <h2 class="h4 mb-3">Sus Resultados</h2>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
            <?php elseif (empty($resultados)): ?>
                <p>Actualmente no tiene resultados para mostrar. Vuelva más tarde.</p>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($resultados as $resultado): ?>
                        <a href="uploads/resultados/<?php echo htmlspecialchars($resultado['nombre_archivo']); ?>" 
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                           target="_blank">
                            <span>
                                <i class="fas fa-file-pdf me-2"></i>
                                <?php 
                                    // Opcional: mostrar un nombre más amigable basado en la fecha
                                    $fecha = new DateTime($resultado['fecha_subida']);
                                    echo "Resultado del " . $fecha->format('d/m/Y H:i');
                                ?>
                            </span>
                            <i class="fas fa-download"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>