<?php
require_once 'auth.php';
require_once '../config/database.php';

// Procesar formulario para agregar/editar tipo de examen
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // La lógica de POST se maneja en otros archivos como add_tipo.php, etc.
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipos de Exámenes - Laboratorio Génesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0061f2 0%, #00ba88 100%);
            --hover-gradient: linear-gradient(135deg, #0052cc 0%, #00a376 100%);
            --sidebar-width: 250px;
        }
        
        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            background: var(--primary-gradient);
            color: white;
            padding: 20px;
            z-index: 1000;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        
        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }
        
        .user-info {
            flex-grow: 1;
        }
        
        .user-info h6 {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }
        
        .user-info small {
            opacity: 0.7;
            font-size: 12px;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        
        .nav-link:hover, .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
        }
        
        .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 10px;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 20px;
        }
        
        .table th {
            font-weight: 600;
            color: #1e293b;
        }
        
        .badge {
            padding: 8px 12px;
            border-radius: 6px;
        }
        
        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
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
            <a href="examenes.php" class="nav-link">
                <i class="fas fa-flask"></i> Exámenes
            </a>
            <a href="tipos_examen.php" class="nav-link active">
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
                <h2>Tipos de Exámenes</h2>
            </div>
        </div>

        <!-- Barra de búsqueda -->
        <div class="row mb-4">
            <div class="col-md-12">
                <form action="" method="GET" class="d-flex">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Buscar tipo de examen..." 
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        <?php if(isset($_GET['search']) && !empty($_GET['search'])): ?>
                            <a href="tipos_examen.php" class="btn btn-secondary">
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

        <?php if (isset($_SESSION['warning']) && is_array($_SESSION['warning'])): ?>
            <script>
                if (confirm("<?php echo $_SESSION['warning']['message']; ?>")) {
                    window.location.href = "eliminar_tipo.php?id=<?php echo $_SESSION['warning']['tipo_id']; ?>&confirm=true";
                }
            </script>
            <?php unset($_SESSION['warning']); ?>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0">Tipos de Exámenes</h5>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTipoModal">
                            <i class="fas fa-plus me-2"></i>Nuevo Tipo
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
                                <th>Días de Entrega</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $search = isset($_GET['search']) ? $_GET['search'] : '';
                                $query = "SELECT * FROM tipo_examen";
                                
                                if (!empty($search)) {
                                    $query .= " WHERE nombre LIKE :search";
                                }
                                
                                $query .= " ORDER BY id DESC";
                                
                                $stmt = $conn->prepare($query);
                                
                                if (!empty($search)) {
                                    $searchTerm = "%{$search}%";
                                    $stmt->bindParam(':search', $searchTerm);
                                }
                                
                                $stmt->execute();
                                $tipos = $stmt->fetchAll();
                            } catch(PDOException $e) {
                                echo "Error: " . $e->getMessage();
                            }
                            ?>
                            <?php foreach ($tipos as $tipo): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($tipo['id']); ?></td>
                                <td><?php echo htmlspecialchars($tipo['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($tipo['dias_entrega']); ?> días</td>
                                <td>
                                    <button class="btn btn-sm btn-info btn-action" 
                                            onclick="editarTipo(<?php echo $tipo['id']; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger btn-action" 
                                            onclick="eliminarTipo(<?php echo $tipo['id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Agregar Tipo -->
    <div class="modal fade" id="addTipoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Nuevo Tipo de Examen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addTipoForm" action="add_tipo.php" method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre del Tipo</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="dias_entrega" class="form-label">Días de Entrega</label>
                            <input type="number" class="form-control" id="dias_entrega" name="dias_entrega" required min="1">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" form="addTipoForm" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editarTipo(id) {
            window.location.href = `editar_tipo.php?id=${id}`;
        }

        function eliminarTipo(id) {
            if (confirm('¿Está seguro de que desea eliminar este tipo de examen?')) {
                window.location.href = `eliminar_tipo.php?id=${id}`;
            }
        }
    </script>
</body>
</html>