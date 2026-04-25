<?php
require_once 'auth.php';

try {
    // Obtener información del usuario actual
    $stmt = $conn->prepare("SELECT * FROM usuario WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $usuario = $stmt->fetch();
} catch (PDOException $e) {
    $_SESSION['error'] = "Error al obtener los datos del usuario: " . $e->getMessage();
    header("Location: dashboard.php");
    exit();
}

// Procesar actualización del perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password_actual = $_POST['password_actual'] ?? '';
    $password_nuevo = $_POST['password_nuevo'] ?? '';
    $password_confirmar = $_POST['password_confirmar'] ?? '';

    try {
        $actualizar_password = false;
        
        // Verificar si se quiere actualizar la contraseña
        if (!empty($password_actual) && !empty($password_nuevo) && !empty($password_confirmar)) {
            // Verificar contraseña actual
            if ($password_actual !== $usuario['password']) {
                $_SESSION['error'] = "La contraseña actual es incorrecta.";
                header("Location: perfil.php");
                exit();
            }

            // Verificar que las nuevas contraseñas coincidan
            if ($password_nuevo !== $password_confirmar) {
                $_SESSION['error'] = "Las nuevas contraseñas no coinciden.";
                header("Location: perfil.php");
                exit();
            }

            $actualizar_password = true;
        }

        // Iniciar transacción
        $conn->beginTransaction();

        if ($actualizar_password) {
            $stmt = $conn->prepare("UPDATE usuario SET nombre = ?, email = ?, password = ? WHERE id = ?");
            $stmt->execute([$nombre, $email, $password_nuevo, $_SESSION['user_id']]);
        } else {
            $stmt = $conn->prepare("UPDATE usuario SET nombre = ?, email = ? WHERE id = ?");
            $stmt->execute([$nombre, $email, $_SESSION['user_id']]);
        }

        $conn->commit();
        $_SESSION['user_name'] = $nombre;
        $_SESSION['success'] = "Perfil actualizado exitosamente.";
        header("Location: perfil.php");
        exit();
    } catch (PDOException $e) {
        $conn->rollBack();
        $_SESSION['error'] = "Error al actualizar el perfil: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Laboratorio Génesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0061f2 0%, #00ba88 100%);
            --hover-gradient: linear-gradient(135deg, #0052cc 0%, #00a376 100%);
            --sidebar-width: 250px;
        }
        
        body {
            background-color: #f8f9fa;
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
        
        .nav-link {
            color: white;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 10px;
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
        
        .btn-primary {
            background: var(--primary-gradient);
            border: none;
        }
        
        .btn-primary:hover {
            background: var(--hover-gradient);
        }

        .form-control:focus {
            border-color: #0061f2;
            box-shadow: 0 0 0 0.2rem rgba(0, 97, 242, 0.25);
        }

        .password-section {
            border-top: 1px solid #dee2e6;
            margin-top: 20px;
            padding-top: 20px;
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
            <a href="tipos_examen.php" class="nav-link">
                <i class="fas fa-list"></i> Tipos de Examen
            </a>
            <a href="pacientes.php" class="nav-link">
                <i class="fas fa-users"></i> Gestionar Pacientes
            </a>
            <a href="resultados.php" class="nav-link">
                <i class="fas fa-file-medical-alt"></i> Resultados Pacientes
            </a>
            <a href="perfil.php" class="nav-link active">
                <i class="fas fa-user"></i> Mi Perfil
            </a>
            <a href="../logout.php" class="nav-link">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Mi Perfil</h4>
            </div>
            <div class="card-body">
                <form action="perfil.php" method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                    </div>

                    <div class="password-section">
                        <h5 class="mb-3">Cambiar Contraseña</h5>
                        <div class="mb-3">
                            <label for="password_actual" class="form-label">Contraseña Actual</label>
                            <input type="password" class="form-control" id="password_actual" name="password_actual">
                        </div>

                        <div class="mb-3">
                            <label for="password_nuevo" class="form-label">Nueva Contraseña</label>
                            <input type="password" class="form-control" id="password_nuevo" name="password_nuevo">
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmar" class="form-label">Confirmar Nueva Contraseña</label>
                            <input type="password" class="form-control" id="password_confirmar" name="password_confirmar">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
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