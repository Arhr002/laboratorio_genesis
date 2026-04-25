<?php
require_once 'auth.php';

// Procesar formulario para agregar/editar examen
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // La lógica de POST se maneja en otros archivos como add_examen.php, etc.
}

// Obtener todas las indicaciones para el formulario de agregar/editar
$stmt = $conn->query("SELECT * FROM indicacion ORDER BY id");
$todas_indicaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Agregar estilos CSS para las indicaciones
$additionalStyles = "
<style>
    .indicaciones-text {
        white-space: pre-wrap;
        font-family: inherit;
        font-size: inherit;
        background: none;
        border: none;
        padding: 0;
        margin: 0;
        line-height: 1.6;
    }
    .modal-dialog {
        max-width: 600px;
    }
    .modal-body {
        padding: 20px;
    }
    .btn-editar-indicaciones {
        margin-right: 10px;
    }
    .indicaciones-item {
        margin-bottom: 8px;
        position: relative;
        padding-left: 20px;
    }
    .indicaciones-item:before {
        content: '•';
        position: absolute;
        left: 0;
        color: #0061f2;
    }
    .indicaciones-checkbox {
        margin-bottom: 10px;
    }
    .indicaciones-checkbox label {
        cursor: pointer;
        padding-left: 10px;
    }
</style>";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Exámenes - Laboratorio Génesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <?php echo $additionalStyles; ?>
    <link rel="stylesheet" href="../css/admin_styles.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="user-profile">
            <img src="../images/logo-genesis.png" alt="Logo">
            <div class="user-info">
                <h6><?php echo htmlspecialchars($_SESSION['user_name']); ?></h6>
                <small><?php echo htmlspecialchars($_SESSION['user_role']); ?></small>
            </div>
        </div>
        
        <nav class="nav flex-column">
            <a href="dashboard.php" class="nav-link">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="examenes.php" class="nav-link active">
                <i class="fas fa-flask"></i> Exámenes
            </a>
            <a href="tipos_examen.php" class="nav-link">
                <i class="fas fa-list"></i> Tipos de Examen
            </a>
            <a href="pacientes.php" class="nav-link">
                <i class="fas fa-users"></i> Gestionar Pacientes
            </a>
            <a href="resultados.php" class="nav-link">
                <i class="fas fa-file-medical-alt"></i> Resultados Pacientes
            </a>
            <a href="perfil.php" class="nav-link">
                <i class="fas fa-user"></i> Mi Perfil
            </a>
            <a href="../logout.php" class="nav-link">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row mb-4">
            <div class="col-12">
                <h2>Exámenes</h2>
            </div>
        </div>

        <!-- Barra de búsqueda -->
        <div class="row mb-4">
            <div class="col-md-12">
                <form action="" method="GET" class="d-flex">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Buscar examen..." 
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        <?php if(isset($_GET['search']) && !empty($_GET['search'])): ?>
                            <a href="examenes.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php 
            echo $_SESSION['success'];
            unset($_SESSION['success']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php 
            echo $_SESSION['error'];
            unset($_SESSION['error']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <?php
        try {
            $search = isset($_GET['search']) ? $_GET['search'] : '';
            $query = "SELECT e.*, t.nombre as tipo_nombre, t.dias_entrega,
                            GROUP_CONCAT(i.descripcion SEPARATOR '||') as indicaciones_lista,
                            GROUP_CONCAT(i.id SEPARATOR ',') as indicaciones_ids
                     FROM examen e 
                     JOIN tipo_examen t ON e.tipo_examen_id = t.id 
                     LEFT JOIN examen_indicacion ei ON e.id = ei.examen_id
                     LEFT JOIN indicacion i ON ei.indicacion_id = i.id";
            
            if (!empty($search)) {
                $query .= " WHERE e.nombre LIKE :search 
                           OR t.nombre LIKE :search";
            }
            
            $query .= " GROUP BY e.id ORDER BY e.id DESC";
            
            $stmt = $conn->prepare($query);
            
            if (!empty($search)) {
                $searchTerm = "%{$search}%";
                $stmt->bindParam(':search', $searchTerm);
            }
            
            $stmt->execute();
            $examenes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Obtener todas las indicaciones para el formulario de agregar/editar
            $stmt = $conn->query("SELECT * FROM indicacion ORDER BY descripcion");
            $indicaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
        ?>

        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0">Gestión de Exámenes</h5>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExamenModal">
                            <i class="fas fa-plus me-2"></i>Nuevo Examen
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th>Días de Entrega</th>
                                <th>Indicaciones</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($examenes as $examen): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($examen['id']); ?></td>
                                <td><?php echo htmlspecialchars($examen['nombre']); ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?php echo htmlspecialchars($examen['tipo_nombre']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($examen['dias_entrega']); ?> días</td>
                                <td>
                                    <button type="button" class="btn btn-info btn-sm" 
                                            onclick="verIndicaciones('<?php echo htmlspecialchars($examen['nombre']); ?>', 
                                                                   '<?php echo $examen['indicaciones_lista']; ?>', 
                                                                   <?php echo $examen['id']; ?>)">
                                        <i class="fas fa-eye"></i> Ver Indicaciones
                                    </button>
                                </td>
                                <td>
                                    <a href="editar_examen.php?id=<?php echo $examen['id']; ?>" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="eliminar_examen.php?id=<?php echo $examen['id']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('¿Está seguro de que desea eliminar este examen?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Agregar Examen -->
    <div class="modal fade" id="addExamenModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Nuevo Examen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addExamenForm" action="add_examen.php" method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del Examen</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="tipo_examen_id" class="form-label">Tipo de Examen</label>
                            <select class="form-control" id="tipo_examen_id" name="tipo_examen_id" required>
                                <?php
                                $tipos = $conn->query("SELECT * FROM tipo_examen ORDER BY nombre");
                                while ($tipo = $tipos->fetch()) {
                                    echo "<option value='" . $tipo['id'] . "'>" . htmlspecialchars($tipo['nombre']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Indicaciones</label>
                            <div class="indicaciones-container">
                                <?php foreach ($todas_indicaciones as $indicacion): ?>
                                <div class="indicaciones-checkbox">
                                    <input type="checkbox" name="indicaciones[]" 
                                           id="ind_<?php echo $indicacion['id']; ?>" 
                                           value="<?php echo $indicacion['id']; ?>">
                                    <label for="ind_<?php echo $indicacion['id']; ?>">
                                        <?php echo htmlspecialchars($indicacion['descripcion']); ?>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" form="addExamenForm" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para ver indicaciones -->
    <div class="modal fade" id="indicacionesModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Indicaciones - <span id="examenNombre"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="indicacionesLista">
                    <!-- Las indicaciones se cargarán aquí -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="editarIndicaciones()">
                        Editar Indicaciones
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function verIndicaciones(nombre, indicaciones, examenId) {
            document.getElementById('examenNombre').textContent = nombre;
            const indicacionesArray = indicaciones ? indicaciones.split('||') : [];
            const indicacionesHtml = indicacionesArray.length > 0 
                ? '<ul>' + indicacionesArray.map(i => '<li>' + i + '</li>').join('') + '</ul>'
                : '<p>No hay indicaciones específicas para este examen.</p>';
            
            document.getElementById('indicacionesLista').innerHTML = indicacionesHtml;
            window.currentExamenId = examenId; // Guardar el ID para usarlo en edición
            
            const modal = new bootstrap.Modal(document.getElementById('indicacionesModal'));
            modal.show();
        }

        function editarIndicaciones() {
            if (window.currentExamenId) {
                window.location.href = 'editar_examen.php?id=' + window.currentExamenId;
            }
        }


    </script>
</body>
</html>