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
    <base href="/6/">
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome/css/all.min.css" rel="stylesheet">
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
                <a href="logout.php?from=paciente" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
            
            <h2 class="h4 mb-3">Sus Resultados</h2>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
            <?php elseif (empty($resultados)): ?>
                <p>Actualmente no tiene resultados para mostrar. Vuelva más tarde.</p>
            <?php else: ?>
                <div class="resultados-list">
                    <?php foreach ($resultados as $resultado): ?>
                        <?php
                            $file_path = "uploads/resultados/" . htmlspecialchars($resultado['nombre_archivo']);
                            $file_ext = strtolower(pathinfo($resultado['nombre_archivo'], PATHINFO_EXTENSION));
                            $fecha = new DateTime($resultado['fecha_subida']);

                            $icon_class = 'fa-file-alt'; // Icono por defecto
                            if ($file_ext === 'pdf') {
                                $icon_class = 'fa-file-pdf';
                            } elseif (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                $icon_class = 'fa-file-image';
                            }
                        ?>
                        <div class="card shadow-sm mb-3">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas <?php echo $icon_class; ?> fa-3x text-primary opacity-75" style="width: 50px;"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="mb-0">Resultado de Examen</h5>
                                        <small class="text-muted">
                                            <?php echo "Subido el " . $fecha->format('d/m/Y H:i'); ?> &middot; Archivo <?php echo strtoupper($file_ext); ?>
                                        </small>
                                    </div>
                                    <div class="ms-auto">
                                        <a href="<?php echo $file_path; ?>" class="btn btn-outline-primary" target="_blank" title="Visualizar">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?php echo $file_path; ?>" class="btn btn-outline-secondary" download title="Descargar">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>