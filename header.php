<?php
// Determina la página actual para marcar el enlace como 'activo'
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header class="header-principal">
    <input type="checkbox" id="menu-toggle" class="menu-checkbox">
    <label for="menu-toggle" class="menu-toggle">
        <span></span>
        <span></span>
        <span></span>
    </label>

    <div class="header-superior">
        <div class="logo">
            <a href="index.php"><img src="images/logo-genesis.png" alt="Laboratorio Clínico Génesis"></a>
        </div>
        <div class="contacto-header">
            <div class="item-contacto">
                <i class="fas fa-phone"></i>
                <p>(0058)2712313751</p>
            </div>
            <div class="item-contacto">
                <i class="fas fa-envelope"></i>
                <p>contactolabgenesis@gmail.com</p>
            </div>
            <a href="login.php" class="login-button-header">
                <i class="fas fa-user"></i>
                <span>Iniciar Sesión</span>
            </a>
        </div>
    </div>

    <nav class="navegacion-principal">
        <ul class="menu">
            <li style="--i:0"><a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">INICIO</a></li>
            <li style="--i:1"><a href="nosotros.php" class="<?php echo ($current_page == 'nosotros.php') ? 'active' : ''; ?>">NOSOTROS</a></li>
            <li style="--i:2"><a href="pruebas.php" class="<?php echo ($current_page == 'pruebas.php') ? 'active' : ''; ?>">PRUEBAS</a></li>
            <li style="--i:3"><a href="preguntas-frecuentes.php" class="<?php echo ($current_page == 'preguntas-frecuentes.php') ? 'active' : ''; ?>">PREGUNTAS FRECUENTES</a></li>
            <li style="--i:4"><a href="contacto.php" class="<?php echo ($current_page == 'contacto.php') ? 'active' : ''; ?>">CONTACTO</a></li>
            <li style="--i:5"><a href="login_paciente.php" class="<?php echo ($current_page == 'login_paciente.php') ? 'active' : ''; ?>">ACCESO PACIENTES</a></li>
        </ul>
    </nav>
</header>