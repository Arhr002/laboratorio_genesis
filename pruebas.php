<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pruebas - Laboratorio Clínico Génesis</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <header class="header-principal">
        <input type="checkbox" id="menu-toggle" class="menu-checkbox">
        <label for="menu-toggle" class="menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </label>

        <div class="header-superior">
            <div class="logo">
                <img src="images/logo-genesis.png" alt="Laboratorio Clínico Génesis">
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
                <li style="--i:0"><a href="index.html">INICIO</a></li>
                <li style="--i:1"><a href="nosotros.html">NOSOTROS</a></li>
                <li style="--i:2"><a href="pruebas.php">PRUEBAS</a></li>
                <li style="--i:3"><a href="preguntas-frecuentes.html">PREGUNTAS FRECUENTES</a></li>
                <li style="--i:4"><a href="contacto.html">CONTACTO</a></li>
            </ul>
        </nav>
    </header>

    <main class="contenedor">
        <section class="seccion-pruebas">
            <div class="pruebas-header">
                <h1 class="titulo-principal">Nuestras Pruebas de Laboratorio</h1>
                <p class="descripcion-pruebas">
                    En Laboratorio Clínico Génesis ofrecemos una amplia gama de pruebas diagnósticas, 
                    realizadas con la más alta tecnología y personal altamente calificado.
                </p>
            </div>
            
            <?php
            try {
                $conexion = new PDO("mysql:host=localhost;dbname=laboratorio_genesis", "root", "");
                $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $conexion->exec("SET CHARACTER SET utf8");

                // Obtener todos los tipos de exámenes
                $query = "SELECT t.*, COUNT(e.id) as total_examenes 
                         FROM tipo_examen t 
                         LEFT JOIN examen e ON t.id = e.tipo_examen_id 
                         GROUP BY t.id 
                         ORDER BY t.nombre";
                $tipos = $conexion->query($query);

                echo '<div class="tipos-grid">';
                
                foreach ($tipos as $tipo) {
                    echo '<a href="detalle_examen.php?tipo=' . $tipo['id'] . '" class="tipo-card">';
                    echo '<div class="tipo-icon">';
                    echo '<i class="' . obtenerIconoTipo($tipo['nombre']) . '"></i>';
                    echo '</div>';
                    echo '<h2>' . htmlspecialchars($tipo['nombre']) . '</h2>';
                    echo '<div class="tipo-info">';
                    echo '<span class="total-examenes">' . $tipo['total_examenes'] . ' exámenes disponibles</span>';
                    echo '<span class="tiempo-entrega"><i class="fa-regular fa-clock"></i> ' . $tipo['dias_entrega'] . ' día(s)</span>';
                    echo '</div>';
                    echo '<div class="tipo-footer">';
                    echo '<span class="ver-mas">Ver exámenes <i class="fa-solid fa-arrow-right"></i></span>';
                    echo '</div>';
                    echo '</a>';
                }
                
                echo '</div>';

            } catch(PDOException $e) {
                echo '<div class="error-mensaje">';
                echo '<i class="fa-solid fa-circle-exclamation"></i>';
                echo '<h3>Error de Conexión</h3>';
                echo '<p>Lo sentimos, ha ocurrido un error al cargar la información.</p>';
                echo '<p>Por favor, intente más tarde o contacte con el administrador.</p>';
                echo '</div>';
            }

            function obtenerIconoTipo($nombreTipo) {
                $iconos = [
                    'HEMATOLOGÍA' => 'fa-solid fa-droplet',
                    'QUÍMICA' => 'fa-solid fa-flask-vial',
                    'SEROLOGÍA' => 'fa-solid fa-vial-virus',
                    'ORINA' => 'fa-solid fa-flask',
                    'HECES' => 'fa-solid fa-vial',
                    'CULTIVOS' => 'fa-solid fa-bacteria',
                    'ESPECIALES' => 'fa-solid fa-microscope'
                ];
                
                return isset($iconos[$nombreTipo]) ? $iconos[$nombreTipo] : 'fa-solid fa-flask';
            }
            ?>
        </section>
    </main>

    <footer class="footer-principal">
        <nav class="navegacion-footer">
            <ul class="menu">
                <li><a href="index.html">Inicio</a></li>
                <li><a href="nosotros.html">Nosotros</a></li>
                <li><a href="pruebas.php">Pruebas</a></li>
                <li><a href="preguntas-frecuentes.html">Preguntas Frecuentes</a></li>
                <li><a href="contacto.html">Contacto</a></li>
            </ul>
        </nav>
        <div class="copyright">
            <p>© 2025 Laboratorio Clínico Génesis - Todos los derechos reservados</p>
        </div>
    </footer>
</body>
</html> 