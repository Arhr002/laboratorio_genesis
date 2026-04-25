<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Exámenes - Laboratorio Clínico Génesis</title>
    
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
        <?php
        try {
            if (!isset($_GET['tipo'])) {
                header('Location: pruebas.php');
                exit;
            }

            $tipo_id = $_GET['tipo'];
            
            $conexion = new PDO("mysql:host=localhost;dbname=laboratorio_genesis", "root", "");
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conexion->exec("SET CHARACTER SET utf8");

            // Obtener información del tipo de examen
            $query = "SELECT * FROM tipo_examen WHERE id = ?";
            $stmt = $conexion->prepare($query);
            $stmt->execute([$tipo_id]);
            $tipo = $stmt->fetch();

            if (!$tipo) {
                throw new Exception('Tipo de examen no encontrado');
            }

            echo '<section class="seccion-detalle">';
            echo '<div class="detalle-header">';
            echo '<a href="pruebas.php" class="btn-volver"><i class="fa-solid fa-arrow-left"></i> Volver a Pruebas</a>';
            echo '<h1 class="titulo-detalle">';
            echo '<i class="' . obtenerIconoTipo($tipo['nombre']) . '"></i>';
            echo htmlspecialchars($tipo['nombre']);
            echo '</h1>';
            echo '<p class="tiempo-entrega-detalle">';
            echo '<i class="fa-regular fa-clock"></i> Tiempo de entrega: ' . $tipo['dias_entrega'] . ' día(s)';
            echo '</p>';
            echo '</div>';

            // Obtener exámenes de este tipo
            $query = "SELECT * FROM examen WHERE tipo_examen_id = ? ORDER BY nombre";
            $stmt = $conexion->prepare($query);
            $stmt->execute([$tipo_id]);
            $examenes = $stmt->fetchAll();

            echo '<div class="examenes-grid">';
            foreach ($examenes as $examen) {
                echo '<div class="examen-card">';
                echo '<div class="examen-header">';
                echo '<h2>' . htmlspecialchars($examen['nombre']) . '</h2>';
                echo '<button class="btn-info" onclick="toggleInfo(' . $examen['id'] . ')">';
                echo '<i class="fa-solid fa-circle-info"></i>';
                echo '</button>';
                echo '</div>';

                // Obtener indicaciones para este examen
                $query = "SELECT i.descripcion 
                         FROM indicacion i 
                         INNER JOIN examen_indicacion ei ON i.id = ei.indicacion_id 
                         WHERE ei.examen_id = ?";
                $stmt = $conexion->prepare($query);
                $stmt->execute([$examen['id']]);
                $indicaciones = $stmt->fetchAll();

                echo '<div class="examen-info" id="info-' . $examen['id'] . '">';
                if (count($indicaciones) > 0) {
                    echo '<div class="indicaciones-lista">';
                    echo '<h3>Indicaciones para esta prueba:</h3>';
                    echo '<ul>';
                    foreach ($indicaciones as $indicacion) {
                        echo '<li>' . htmlspecialchars($indicacion['descripcion']) . '</li>';
                    }
                    echo '</ul>';
                    echo '</div>';
                } else {
                    echo '<p class="no-indicaciones">No se requieren indicaciones especiales para esta prueba.</p>';
                }
                echo '</div>';
                echo '</div>';
            }
            echo '</div>';
            echo '</section>';

        } catch(Exception $e) {
            echo '<div class="error-mensaje">';
            echo '<i class="fa-solid fa-circle-exclamation"></i>';
            echo '<h3>Error</h3>';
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

    <script>
    function toggleInfo(id) {
        const infoDiv = document.getElementById('info-' + id);
        if (infoDiv) {
            if (infoDiv.style.display === 'none' || !infoDiv.style.display) {
                infoDiv.style.display = 'block';
            } else {
                infoDiv.style.display = 'none';
            }
        }
    }
    </script>
</body>
</html> 