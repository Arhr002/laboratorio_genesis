<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = trim($_POST['nombre']);
    $dias_entrega = $_POST['dias_entrega'];

    try {
        $stmt = $conn->prepare("UPDATE tipo_examen SET nombre = ?, dias_entrega = ? WHERE id = ?");
        $stmt->execute([$nombre, $dias_entrega, $id]);
        
        $_SESSION['success'] = "Tipo de examen actualizado exitosamente.";
        header("Location: tipos_examen.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error al actualizar el tipo de examen: " . $e->getMessage();
    }
}

if (!isset($_GET['id'])) {
    header("Location: tipos_examen.php");
    exit();
}

try {
    $stmt = $conn->prepare("SELECT * FROM tipo_examen WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $tipo = $stmt->fetch();

    if (!$tipo) {
        $_SESSION['error'] = "Tipo de examen no encontrado.";
        header("Location: tipos_examen.php");
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Error al obtener el tipo de examen: " . $e->getMessage();
    header("Location: tipos_examen.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tipo de Examen - Laboratorio Génesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0061f2 0%, #00ba88 100%);
            --hover-gradient: linear-gradient(135deg, #0052cc 0%, #00a376 100%);
        }
        
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        
        .card-header {
            background: var(--primary-gradient);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .form-label {
            font-weight: 500;
            color: #333;
        }
        
        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            padding: 8px 20px;
        }
        
        .btn-primary:hover {
            background: var(--hover-gradient);
        }
        
        .btn-secondary {
            background: #6c757d;
            border: none;
            padding: 8px 20px;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Editar Tipo de Examen</h4>
            </div>
            <div class="card-body">
                <form action="editar_tipo.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($tipo['id']); ?>">
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?php echo htmlspecialchars($tipo['nombre']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="dias_entrega" class="form-label">Días de Entrega</label>
                        <input type="number" class="form-control" id="dias_entrega" name="dias_entrega" 
                               value="<?php echo htmlspecialchars($tipo['dias_entrega']); ?>" required min="1">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="tipos_examen.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Volver
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>