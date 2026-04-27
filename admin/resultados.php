<?php
require_once 'auth.php';

// Paginación y Búsqueda
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Obtener lista de pacientes para el dropdown
try {
    $stmt = $conn->query("SELECT id, cedula, nombre FROM pacientes ORDER BY nombre ASC");
    $pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Manejar error si no se pueden cargar los pacientes
    $pacientes = [];
    $error_pacientes = "Error al cargar la lista de pacientes: " . $e->getMessage();
}

// Obtener lista de tipos de examen para el dropdown
try {
    $stmt = $conn->query("SELECT id, nombre FROM tipo_examen ORDER BY nombre ASC");
    $tipos_examen = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $tipos_examen = [];
    $error_examenes = "Error al cargar la lista de tipos de exámenes: " . $e->getMessage();
}

// Obtener resultados subidos
try {
    // Contar el total de registros para la paginación
    $count_sql = "SELECT COUNT(r.id) 
                  FROM resultados r
                  JOIN pacientes p ON r.paciente_id = p.id
                  LEFT JOIN tipo_examen te ON r.tipo_examen_id = te.id";
    if (!empty($search)) {
        $count_sql .= " WHERE p.nombre LIKE :search OR p.cedula LIKE :search OR te.nombre LIKE :search";
    }
    $total_stmt = $conn->prepare($count_sql);
    if (!empty($search)) {
        $total_stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
    }
    $total_stmt->execute();
    $total_records = $total_stmt->fetchColumn();
    $total_pages = ceil($total_records / $records_per_page);

    // Obtener la lista de resultados para la página actual
    $sql = "SELECT r.id, p.nombre AS paciente_nombre, p.cedula, te.nombre AS tipo_examen_nombre, r.nombre_archivo, r.fecha_subida
            FROM resultados r
            JOIN pacientes p ON r.paciente_id = p.id
            LEFT JOIN tipo_examen te ON r.tipo_examen_id = te.id";
    if (!empty($search)) {
        $sql .= " WHERE p.nombre LIKE :search OR p.cedula LIKE :search OR te.nombre LIKE :search";
    }
    $sql .= " ORDER BY r.fecha_subida DESC LIMIT :limit OFFSET :offset";
    
    $stmt = $conn->prepare($sql);
    
    if (!empty($search)) {
        $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
    }
    
    $stmt->bindValue(':limit', $records_per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $resultados = [];
    $error_resultados = "Error al cargar los resultados: " . $e->getMessage();
}


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Resultados - Laboratorio Génesis</title>
    <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin_styles.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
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
            <a href="examenes.php" class="nav-link">
                <i class="fas fa-flask"></i> Exámenes
            </a>
            <a href="tipos_examen.php" class="nav-link">
                <i class="fas fa-list"></i> Tipos de Examen
            </a>
            <a href="pacientes.php" class="nav-link">
                <i class="fas fa-users"></i> Gestionar Pacientes
            </a>
            <a href="resultados.php" class="nav-link active">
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

    <div class="main-content">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="h3 mb-2 text-gray-800">Gestión de Resultados de Pacientes</h2>
                </div>
            </div>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['success_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['error_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>

            <!-- Tabla de resultados subidos -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h6 class="m-0 font-weight-bold text-primary">Historial de Resultados</h6>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                                <i class="fas fa-plus"></i> Subir Resultado
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Formulario de Búsqueda -->
                    <div class="mb-4">
                        <form action="resultados.php" method="GET" class="d-flex">
                            <input type="text" name="search" class="form-control me-2" placeholder="Buscar por paciente, cédula o tipo de examen..." value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Paciente</th>
                                    <th>Cédula</th>
                                    <th>Tipo de Examen</th>
                                    <th>Nombre del Archivo</th>
                                    <th>Fecha de Subida</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($error_resultados)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-danger"><?php echo $error_resultados; ?></td>
                                    </tr>
                                <?php elseif (empty($resultados)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No hay resultados para mostrar.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($resultados as $resultado): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($resultado['paciente_nombre']); ?></td>
                                            <td><?php echo htmlspecialchars($resultado['cedula']); ?></td>
                                            <td><?php echo htmlspecialchars($resultado['tipo_examen_nombre'] ?? 'No especificado'); ?></td>
                                            <td>
                                                <?php 
                                                    $alias = htmlspecialchars($resultado['examen_nombre'] ?? 'Resultado');
                                                    $fecha = date("d-m-Y", strtotime($resultado['fecha_subida']));
                                                    $ext = strtolower(pathinfo($resultado['nombre_archivo'], PATHINFO_EXTENSION));
                                                    echo "{$alias} ({$fecha}).{$ext}";
                                                ?>
                                            </td>
                                            <td><?php echo date("d/m/Y H:i", strtotime($resultado['fecha_subida'])); ?></td>
                                            <td>
                                                <button type="button" class="btn btn-info btn-sm preview-btn" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#previewModal" 
                                                        data-file-path="../uploads/resultados/<?php echo htmlspecialchars($resultado['nombre_archivo']); ?>"
                                                        title="Ver Resultado">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteResultadoModal" data-delete-id="<?php echo $resultado['id']; ?>" title="Eliminar Resultado">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginación -->
                    <?php if ($total_pages > 1): ?>
                    <nav>
                        <ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php if ($page == $i) echo 'active'; ?>">
                                    <a class="page-link" href="resultados.php?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Subir Resultado -->
    <div class="modal fade" id="uploadModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Subir Nuevo Resultado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="uploadResultadoForm" action="upload_resultado.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="paciente_id" class="form-label">Paciente</label>
                            <select class="form-select" id="paciente_id" name="paciente_id" required>
                                <option value="">Seleccione un paciente</option>
                                <?php foreach ($pacientes as $paciente): ?>
                                    <option value="<?php echo $paciente['id']; ?>">
                                        <?php echo htmlspecialchars($paciente['nombre']) . ' (C.I: ' . htmlspecialchars($paciente['cedula']) . ')'; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($error_pacientes)): ?>
                                <div class="text-danger small mt-1"><?php echo $error_pacientes; ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="tipo_examen_id" class="form-label">Tipo de Examen</label>
                            <select class="form-control" id="tipo_examen_id" name="tipo_examen_id" required>
                                <option value="">Seleccione un tipo de examen</option>
                                <?php foreach ($tipos_examen as $tipo): ?>
                                    <option value="<?php echo $tipo['id']; ?>"><?php echo htmlspecialchars($tipo['nombre']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($error_examenes)): ?>
                                <div class="text-danger small mt-1"><?php echo $error_examenes; ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="resultado_file" class="form-label">Archivo del Resultado (PDF, JPG, PNG)</label>
                            <input class="form-control" type="file" id="resultado_file" name="resultado_file" accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" form="uploadResultadoForm" class="btn btn-primary">Subir</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal Eliminar Resultado -->
    <div class="modal fade" id="deleteResultadoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>¿Está seguro de que desea eliminar este resultado? Esta acción no se puede deshacer.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a id="confirmDeleteBtn" href="#" class="btn btn-danger">Eliminar</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Vista Previa -->
    <div class="modal fade" id="previewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalLabel">Vista Previa del Resultado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="previewModalBody" style="height: 75vh;">
                    <!-- El contenido (imagen o PDF) se cargará aquí -->
                </div>
            </div>
        </div>
    </div>

    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        const deleteResultadoModal = document.getElementById('deleteResultadoModal');
        deleteResultadoModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const resultadoId = button.getAttribute('data-delete-id');
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            confirmDeleteBtn.href = `eliminar_resultado.php?id=${resultadoId}`;
        });

        const previewModal = document.getElementById('previewModal');
        previewModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const filePath = button.getAttribute('data-file-path');
            const modalBody = document.getElementById('previewModalBody');
            const fileExtension = filePath.split('.').pop().toLowerCase();

            let content = '<p>No se puede previsualizar este tipo de archivo.</p>';

            if (['jpg', 'jpeg', 'png', 'gif'].includes(fileExtension)) {
                content = `<img src="${filePath}" class="img-fluid" alt="Resultado">`;
            } else if (fileExtension === 'pdf') {
                content = `<iframe src="${filePath}" width="100%" height="100%" frameborder="0"></iframe>`;
            }

            modalBody.innerHTML = content;
        });

        previewModal.addEventListener('hidden.bs.modal', function () {
            document.getElementById('previewModalBody').innerHTML = '';
        });
    </script>
</body>
</html>