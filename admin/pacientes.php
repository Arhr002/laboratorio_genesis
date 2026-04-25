<?php
require_once 'auth.php';

// Paginación y Búsqueda
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10; // Puedes ajustar este valor
$offset = ($page - 1) * $records_per_page;

try {
    // Contar el total de registros para la paginación
    $count_sql = "SELECT COUNT(*) FROM pacientes";
    $params = [];
    if (!empty($search)) {
        $count_sql .= " WHERE nombre LIKE ? OR cedula LIKE ? OR email LIKE ?";
        $search_param = "%$search%";
        $params = [$search_param, $search_param, $search_param];
    }
    $total_stmt = $conn->prepare($count_sql);
    $total_stmt->execute($params);
    $total_records = $total_stmt->fetchColumn();
    $total_pages = ceil($total_records / $records_per_page);

    // Obtener la lista de pacientes para la página actual
    $sql = "SELECT * FROM pacientes";
    if (!empty($search)) {
        $sql .= " WHERE nombre LIKE ? OR cedula LIKE ? OR email LIKE ?";
    }
    $sql .= " ORDER BY nombre ASC LIMIT :limit OFFSET :offset";
    
    $stmt = $conn->prepare($sql);
    
    if (!empty($search)) {
        $stmt->bindValue(1, $search_param, PDO::PARAM_STR);
        $stmt->bindValue(2, $search_param, PDO::PARAM_STR);
        $stmt->bindValue(3, $search_param, PDO::PARAM_STR);
    }
    
    $stmt->bindValue(':limit', $records_per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    $stmt->execute();
    $pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $pacientes = [];
    $error_pacientes = "Error al cargar la lista de pacientes: " . $e->getMessage();
}


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pacientes - Laboratorio Génesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
            <a href="pacientes.php" class="nav-link active">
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

    <div class="main-content">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="h3 mb-2 text-gray-800">Gestión de Pacientes</h2>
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

            <!-- Formulario para agregar nuevo paciente -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h6 class="m-0 font-weight-bold text-primary">Lista de Pacientes</h6>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPacienteModal">
                                <i class="fas fa-plus"></i> Nuevo Paciente
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <form action="pacientes.php" method="GET">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Buscar por nombre, cédula o email..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Cédula</th>
                                    <th>Email</th>
                                    <th>Teléfono</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($error_pacientes)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-danger"><?php echo $error_pacientes; ?></td>
                                    </tr>
                                <?php elseif (empty($pacientes)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center">No hay pacientes registrados.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($pacientes as $paciente): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($paciente['nombre']); ?></td>
                                            <td><?php echo htmlspecialchars($paciente['cedula']); ?></td>
                                            <td><?php echo htmlspecialchars($paciente['email']); ?></td>
                                            <td><?php echo htmlspecialchars($paciente['telefono'] ?? 'N/A'); ?></td>
                                            <td>
                                                <span class="badge <?php echo ($paciente['estado'] == 'Activo') ? 'bg-success' : 'bg-secondary'; ?>">
                                                    <?php echo htmlspecialchars($paciente['estado']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="edit_paciente.php?id=<?php echo $paciente['id']; ?>" class="btn btn-primary btn-sm" title="Editar Paciente">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deletePacienteModal" data-delete-id="<?php echo $paciente['id']; ?>" title="Eliminar Paciente">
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
                        <nav class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">Anterior</a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">Siguiente</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>

    <!-- Modal Agregar Paciente -->
    <div class="modal fade" id="addPacienteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Nuevo Paciente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addPacienteForm" action="add_paciente.php" method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="cedula" class="form-label">Cédula de Identidad</label>
                            <input type="text" class="form-control" id="cedula" name="cedula" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" form="addPacienteForm" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal Eliminar Paciente -->
    <div class="modal fade" id="deletePacienteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar Eliminación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>¿Está seguro de que desea eliminar a este paciente? Se eliminarán también todos sus resultados asociados. Esta acción no se puede deshacer.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a id="confirmDeleteBtn" href="#" class="btn btn-danger">Eliminar</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const deletePacienteModal = document.getElementById('deletePacienteModal');
        deletePacienteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const pacienteId = button.getAttribute('data-delete-id');
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            confirmDeleteBtn.href = `delete_paciente.php?id=${pacienteId}`;
        });
    </script>
</body>
</html>