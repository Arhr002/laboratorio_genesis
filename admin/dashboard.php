<?php
require_once 'auth.php';

// Obtener total de exámenes
$stmt = $conn->query("SELECT COUNT(*) as total FROM examen");
$total_examenes = $stmt->fetch()['total'];

// Obtener total de tipos de exámenes
$stmt = $conn->query("SELECT COUNT(*) as total FROM tipo_examen");
$total_tipos = $stmt->fetch()['total'];

// Obtener información del usuario
$stmt = $conn->prepare("SELECT * FROM usuario WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$usuario = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Laboratorio Génesis</title>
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
            background: linear-gradient(180deg, #0061f2 0%, #00ba88 100%);
            color: white;
            padding: 20px;
            z-index: 1000;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            margin-bottom: 25px;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .user-profile:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .user-profile img {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            margin-right: 12px;
            padding: 3px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
        }

        .user-profile img:hover {
            transform: scale(1.05);
            background: rgba(255, 255, 255, 0.3);
        }
        
        .user-info {
            flex-grow: 1;
        }
        
        .user-info h6 {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
            color: white;
            margin-bottom: 4px;
        }
        
        .user-info small {
            color: rgba(255, 255, 255, 0.85);
            font-size: 13px;
            font-weight: 500;
            text-transform: capitalize;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.9);
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }
        
        .nav-link:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0) 100%);
            transform: translateX(-100%);
            transition: transform 0.5s ease;
        }
        
        .nav-link:hover:before {
            transform: translateX(100%);
        }
        
        .nav-link:hover, .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.15);
            transform: translateX(5px);
        }
        
        .nav-link i {
            width: 24px;
            text-align: center;
            margin-right: 12px;
            font-size: 1.1em;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 20px;
        }
        
        .stat-card {
            padding: 20px;
            text-align: center;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #0061f2;
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 5px;
            color: #1e293b;
        }
        
        .stat-label {
            color: #64748b;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                padding: 15px;
            }

            .user-profile {
                padding: 12px;
                margin-bottom: 20px;
            }

            .user-profile img {
                width: 40px;
                height: 40px;
            }

            .user-info h6 {
                font-size: 14px;
            }

            .user-info small {
                font-size: 12px;
            }

            .nav-link {
                padding: 10px 14px;
                margin-bottom: 6px;
            }

            .nav-link:hover, .nav-link.active {
                transform: translateX(0);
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
            <a href="dashboard.php" class="nav-link active">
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
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mb-4">Dashboard</h2>
                </div>
            </div>

            <div class="row">
                <!-- Total de Exámenes -->
                <div class="col-md-6">
                    <div class="card stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-flask"></i>
                        </div>
                        <div class="stat-number"><?php echo $total_examenes; ?></div>
                        <div class="stat-label">Total de Exámenes</div>
                    </div>
                </div>

                <!-- Total de Tipos de Exámenes -->
                <div class="col-md-6">
                    <div class="card stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-list"></i>
                        </div>
                        <div class="stat-number"><?php echo $total_tipos; ?></div>
                        <div class="stat-label">Tipos de Exámenes</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>