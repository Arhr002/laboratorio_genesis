<?php
session_start();
$error_login = null;
if (isset($_SESSION['error_login'])) {
    $error_login = $_SESSION['error_login'];
    unset($_SESSION['error_login']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Pacientes - Laboratorio Génesis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #4285f4 0%, #1a73e8 100%);
            --hover-gradient: linear-gradient(135deg, #3367d6 0%, #1a73e8 100%);
            --text-color: #333333;
            --light-gray: #f1f5f9;
        }

        body {
            background: var(--primary-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Roboto', sans-serif;
            color: var(--text-color);
            padding: 15px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 900px;
            margin: 10px;
            display: flex;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            border-radius: 20px;
            overflow: hidden;
            background: white;
        }

        .login-sidebar {
            background: var(--primary-gradient);
            padding: 40px;
            width: 40%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            text-align: center;
        }

        .login-sidebar h1 {
            font-size: 2.5em;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .login-sidebar p {
            font-size: 1.1em;
            opacity: 0.9;
            line-height: 1.7;
        }

        .login-main {
            padding: 40px;
            width: 60%;
            background: white;
        }

        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-header img {
            width: 180px;
            margin-bottom: 25px;
        }

        .login-header h2 {
            color: var(--text-color);
            font-weight: 600;
            font-size: 1.75em;
        }

        .form-floating {
            margin-bottom: 20px;
        }

        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            padding: 14px 28px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 10px;
        }

        .btn-primary:hover {
            background: var(--hover-gradient);
        }

        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-sidebar">
            <h1>Consulta de Resultados</h1>
            <p>Acceda a sus resultados de laboratorio de forma segura y confidencial.</p>
        </div>
        <div class="login-main">
            <div class="login-header">
                <img src="images/logo-genesis.png" alt="Logo Laboratorio Génesis">
                <h2>Acceso para Pacientes</h2>
            </div>

            <?php if (isset($error_login)): ?>
            <div class="alert alert-danger">
                <?php echo $error_login; ?>
            </div>
            <?php endif; ?>

            <form action="paciente_login_process.php" method="POST">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="cedula" name="cedula" placeholder="Cédula de Identidad" required>
                    <label for="cedula">Cédula de Identidad</label>
                </div>

                

                <button type="submit" class="btn btn-primary w-100 mb-3">Consultar</button>
                <a href="index.html" class="btn btn-secondary w-100">
                    <i class="fas fa-home"></i> Volver al Inicio
                </a>
            </form>
        </div>
    </div>
</body>
</html>