<?php
session_start();
$error_login = null;
if (isset($_SESSION['error_login'])) {
    $error_login = $_SESSION['error_login'];
    unset($_SESSION['error_login']);
}
if (isset($_SESSION['error'])) {
    $error_login = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Laboratorio Génesis</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0061f2 0%, #00ba88 100%);
            --hover-gradient: linear-gradient(135deg, #0052cc 0%, #00a376 100%);
            --text-color: #1e293b;
            --light-gray: #f1f5f9;
        }

        body {
            background: var(--primary-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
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
            position: relative;
            overflow: hidden;
        }

        .login-sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('images/pattern.svg') center/cover;
            opacity: 0.1;
        }

        .login-sidebar h1 {
            font-size: 2.5em;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
        }

        .login-sidebar p {
            font-size: 1.1em;
            opacity: 0.9;
            line-height: 1.7;
            position: relative;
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
            height: auto;
            max-width: 100%;
            margin-bottom: 25px;
            border-radius: 15px;
            padding: 10px;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-header img:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }

        .login-header h2 {
            color: var(--text-color);
            font-weight: 600;
            font-size: 1.75em;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        .form-floating {
            margin-bottom: 20px;
            position: relative;
        }

        .form-control {
            padding: 12px 16px;
            border: 2px solid var(--light-gray);
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 1rem;
            width: 100%;
            height: calc(3.5rem + 2px);
            padding-top: 1.625rem;
            padding-bottom: 0.625rem;
        }

        .form-control:focus {
            border-color: #0061f2;
            box-shadow: 0 0 0 4px rgba(0, 97, 242, 0.1);
        }

        .form-floating > label {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            padding: 1rem 0.75rem;
            pointer-events: none;
            border: 1px solid transparent;
            transform-origin: 0 0;
            transition: opacity .1s ease-in-out,transform .1s ease-in-out;
            color: #64748b;
        }

        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
            opacity: .65;
            transform: scale(.85) translateY(-0.5rem) translateX(0.15rem);
            background: white;
            height: auto;
            padding: 0 5px;
            margin-left: 10px;
        }

        .input-group {
            position: relative;
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            width: 100%;
        }

        .input-group-text {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #64748b;
            z-index: 5;
            cursor: pointer;
            padding: 0;
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
        }

        .input-group-text:hover {
            color: #0061f2;
        }

        .form-floating > .input-group .form-control {
            border-radius: 10px;
        }

        .form-floating > .input-group .input-group-text {
            padding-top: 0;
            height: auto;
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
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 97, 242, 0.2);
        }

        .alert {
            border-radius: 10px;
            border: none;
            padding: 16px;
            margin-bottom: 25px;
            background: rgba(220, 38, 38, 0.1);
            color: #dc2626;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .alert i {
            font-size: 1.25em;
            margin-right: 8px;
            flex-shrink: 0;
        }

        .user-profile {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        
        .user-profile img {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            margin-right: 15px;
            padding: 5px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .user-profile img:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        @media (max-width: 768px) {
            body {
                padding: 10px;
                background: white;
            }

            .login-wrapper {
                flex-direction: column;
                margin: 0;
                box-shadow: none;
            }

            .login-sidebar {
                width: 100%;
                padding: 20px;
                border-radius: 20px;
                margin-bottom: 20px;
            }

            .login-main {
                width: 100%;
                padding: 20px;
            }

            .login-header h2 {
                font-size: 1.5em;
            }

            .login-sidebar h1 {
                font-size: 2em;
                text-align: center;
            }

            .login-sidebar p {
                text-align: center;
                font-size: 1em;
            }

            .form-floating > .form-control {
                height: calc(3.2rem + 2px);
                font-size: 16px; /* Previene zoom en iOS */
            }

            .form-floating > label {
                padding: 1rem 0.75rem;
            }

            .btn-primary {
                padding: 12px 24px;
                font-size: 16px;
            }

            .alert {
                font-size: 0.9em;
                padding: 12px;
            }

            .user-profile {
                justify-content: center;
                padding: 10px;
            }

            .user-profile img {
                width: 50px;
                height: 50px;
                margin-right: 10px;
            }

            .login-header img {
                width: 150px;
                padding: 8px;
                margin-bottom: 20px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 5px;
            }

            .login-wrapper {
                border-radius: 0;
            }

            .login-sidebar {
                padding: 15px;
            }

            .login-main {
                padding: 15px;
            }

            .login-header img {
                width: 130px;
                padding: 6px;
                margin-bottom: 15px;
            }

            .login-header h2 {
                font-size: 1.3em;
            }

            .form-control {
                font-size: 16px;
            }

            .user-profile {
                padding: 8px;
            }

            .user-profile img {
                width: 45px;
                height: 45px;
                margin-right: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-sidebar">
            <h1>Bienvenido</h1>
            <p>Sistema de Gestión de Laboratorio Clínico</p>
        </div>
        <div class="login-main">
            <div class="login-header">
                <img src="images/logo-genesis.png" alt="Logo Laboratorio Génesis">
                <h2>Iniciar Sesión</h2>
            </div>

            <?php if (isset($error_login)): ?>
            <div class="alert">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error_login; ?>
            </div>
            <?php endif; ?>

            <form action="login_process.php" method="POST">
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" placeholder="nombre@ejemplo.com" required>
                    <label for="email">Correo Electrónico</label>
                </div>

                <div class="form-floating">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña" required>
                    <label for="password">Contraseña</label>
                    <span class="input-group-text" onclick="togglePassword()">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </span>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-3">Iniciar Sesión</button>
                <a href="index.html" class="btn btn-secondary w-100">
                    <i class="fas fa-home"></i> Volver al Inicio
                </a>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>