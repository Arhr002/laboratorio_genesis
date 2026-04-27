<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros - Laboratorio Clínico Génesis</title>
    
    <!-- Mismas dependencias que index.html -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="contenedor">
        <section class="seccion-nosotros">
            <h1 class="titulo-principal">Conozca Más Sobre Nosotros</h1>
            
            <div class="tarjetas-nosotros">
                <div class="tarjeta-expandible">
                    <div class="tarjeta-header">
                        <i class="fa-solid fa-bullseye"></i>
                        <h2>Misión</h2>
                        <i class="fa-solid fa-chevron-down icono-expandir"></i>
                    </div>
                    <div class="tarjeta-contenido">
                        <p>Brindar servicios de diagnóstico clínico con tecnología de punta, precisión y calidez humana, contribuyendo al bienestar de nuestros pacientes y la comunidad médica, garantizando resultados confiables y oportunos.</p>
                    </div>
                </div>

                <div class="tarjeta-expandible">
                    <div class="tarjeta-header">
                        <i class="fa-solid fa-eye"></i>
                        <h2>Visión</h2>
                        <i class="fa-solid fa-chevron-down icono-expandir"></i>
                    </div>
                    <div class="tarjeta-contenido">
                        <p>Ser el laboratorio clínico líder en la región, reconocido por su excelencia en el servicio, innovación tecnológica y compromiso con la salud de la comunidad, manteniendo los más altos estándares de calidad y ética profesional.</p>
                    </div>
                </div>

                <div class="tarjeta-expandible">
                    <div class="tarjeta-header">
                        <i class="fa-solid fa-heart"></i>
                        <h2>Filosofía</h2>
                        <i class="fa-solid fa-chevron-down icono-expandir"></i>
                    </div>
                    <div class="tarjeta-contenido">
                        <p>Creemos en la importancia de brindar un servicio integral, donde la calidad técnica se combina con un trato humano y personalizado. Nos comprometemos con la mejora continua y la actualización constante para ofrecer el mejor servicio a nuestros pacientes.</p>
                    </div>
                </div>
            </div
        </section>

        <section class="seccion-historia">
            <div class="historia-contenedor">
                <div class="historia-header">
                    <i class="fa-solid fa-book-open"></i>
                    <h2>Nuestra Historia</h2>
                </div>

                <div class="historia-contenido">
                    <p>El Laboratorio Clínico Génesis, C.A. fue fundado en el año 1999 por un grupo de profesionales de la salud con el objetivo de ofrecer un servicio de laboratorio de alta calidad a la ciudad de Valera. En sus inicios, el laboratorio contaba con un espacio físico pequeño y una gama limitada de exámenes.</p>
                    
                    <p>Sin embargo, gracias a su compromiso con la calidad y la satisfacción de sus clientes, el laboratorio ha experimentado un crecimiento sostenido a lo largo de los años. En la actualidad, Laboratorio Clínico Génesis, C.A. cuenta la sede principal y una sucursal, con una moderna infraestructura, un equipo de profesionales altamente calificado y una amplia gama de exámenes de laboratorio disponibles.</p>
                    
                    <p>La empresa está comprometida con la mejora continua de sus servicios y con la satisfacción de sus clientes. Además, tiene un fuerte compromiso con la responsabilidad social y participa activamente en la comunidad.</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Mismo footer que index.html -->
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

    <script src="js/main.js"></script>
</body>
</html>