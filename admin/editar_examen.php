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
    $tipo_examen_id = $_POST['tipo_examen_id'];
    $indicaciones = $_POST['indicaciones'] ?? [];

    try {
        $conn->beginTransaction();

        // Actualizar el examen
        $stmt = $conn->prepare("UPDATE examen SET nombre = ?, tipo_examen_id = ? WHERE id = ?");
        $stmt->execute([$nombre, $tipo_examen_id, $id]);
        
        // Eliminar todas las indicaciones anteriores
        $stmt = $conn->prepare("DELETE FROM examen_indicacion WHERE examen_id = ?");
        $stmt->execute([$id]);
        
        // Insertar las nuevas indicaciones seleccionadas
        if (!empty($indicaciones)) {
            $stmt = $conn->prepare("INSERT INTO examen_indicacion (examen_id, indicacion_id) VALUES (?, ?)");
            foreach ($indicaciones as $indicacion_id) {
                $stmt->execute([$id, $indicacion_id]);
            }
        }

        $conn->commit();
        $_SESSION['success'] = "Examen actualizado exitosamente.";
        header("Location: examenes.php");
        exit();
    } catch (PDOException $e) {
        $conn->rollBack();
        $_SESSION['error'] = "Error al actualizar el examen: " . $e->getMessage();
    }
}

if (!isset($_GET['id'])) {
    header("Location: examenes.php");
    exit();
}

try {
    // Obtener información del examen
    $stmt = $conn->prepare("
        SELECT e.*, t.nombre as tipo_nombre,
               GROUP_CONCAT(ei.indicacion_id) as indicaciones_seleccionadas
        FROM examen e 
        JOIN tipo_examen t ON e.tipo_examen_id = t.id 
        LEFT JOIN examen_indicacion ei ON e.id = ei.examen_id
        WHERE e.id = ?
        GROUP BY e.id
    ");
    $stmt->execute([$_GET['id']]);
    $examen = $stmt->fetch();

    if (!$examen) {
        $_SESSION['error'] = "Examen no encontrado.";
        header("Location: examenes.php");
        exit();
    }

    // Obtener todas las indicaciones
    $stmt = $conn->query("SELECT * FROM indicacion ORDER BY id");
    $todas_indicaciones = $stmt->fetchAll();

    // Convertir las indicaciones seleccionadas a un array
    $indicaciones_seleccionadas = $examen['indicaciones_seleccionadas'] ? 
                                 explode(',', $examen['indicaciones_seleccionadas']) : 
                                 [];
} catch (PDOException $e) {
    $_SESSION['error'] = "Error al obtener el examen: " . $e->getMessage();
    header("Location: examenes.php");
    exit();
}

// Obtener tipos de exámenes para el select
$tipos = $conn->query("SELECT * FROM tipo_examen ORDER BY nombre")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Examen - Laboratorio Génesis</title>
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

        .indicaciones-checkbox {
            margin-bottom: 10px;
            padding: 8px;
            border-radius: 5px;
            transition: background-color 0.2s;
        }

        .indicaciones-checkbox:hover {
            background-color: #f8f9fa;
        }

        .indicaciones-checkbox label {
            cursor: pointer;
            padding-left: 10px;
            display: inline-block;
            width: calc(100% - 30px);
            vertical-align: middle;
        }

        .indicaciones-checkbox input[type="checkbox"] {
            width: 18px;
            height: 18px;
            vertical-align: middle;
        }

        .indicaciones-container {
            max-height: 400px;
            overflow-y: auto;
            padding: 15px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            background-color: white;
        }

        .indicaciones-container::-webkit-scrollbar {
            width: 8px;
        }

        .indicaciones-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .indicaciones-container::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        .indicaciones-container::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        .search-indicaciones {
            margin-bottom: 15px;
        }

        .form-control:focus {
            border-color: #0061f2;
            box-shadow: 0 0 0 0.2rem rgba(0, 97, 242, 0.25);
        }

        .select2-container--bootstrap5 .select2-selection {
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Editar Examen</h4>
            </div>
            <div class="card-body">
                <form action="editar_examen.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($examen['id']); ?>">
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Examen</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?php echo htmlspecialchars($examen['nombre']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tipo_examen_id" class="form-label">Tipo de Examen</label>
                        <select class="form-control" id="tipo_examen_id" name="tipo_examen_id" required>
                            <?php foreach ($tipos as $tipo): ?>
                                <option value="<?php echo $tipo['id']; ?>" 
                                        <?php echo $tipo['id'] == $examen['tipo_examen_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($tipo['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Indicaciones</label>
                        <input type="text" class="form-control search-indicaciones" 
                               id="searchIndicaciones" 
                               placeholder="Buscar indicaciones...">
                        <div class="indicaciones-container">
                            <?php foreach ($todas_indicaciones as $indicacion): ?>
                            <div class="indicaciones-checkbox">
                                <input type="checkbox" name="indicaciones[]" 
                                       id="ind_<?php echo $indicacion['id']; ?>" 
                                       value="<?php echo $indicacion['id']; ?>"
                                       <?php echo in_array($indicacion['id'], $indicaciones_seleccionadas) ? 'checked' : ''; ?>>
                                <label for="ind_<?php echo $indicacion['id']; ?>">
                                    <?php echo htmlspecialchars($indicacion['descripcion']); ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="examenes.php" class="btn btn-secondary">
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
    <script>
        // Función de búsqueda de indicaciones
        document.getElementById('searchIndicaciones').addEventListener('input', function(e) {
            const searchText = e.target.value.toLowerCase();
            const indicaciones = document.querySelectorAll('.indicaciones-checkbox');
            
            indicaciones.forEach(function(indicacion) {
                const texto = indicacion.querySelector('label').textContent.toLowerCase();
                if (texto.includes(searchText)) {
                    indicacion.style.display = '';
                } else {
                    indicacion.style.display = 'none';
                }
            });
        });

    </script>
</body>
</html>