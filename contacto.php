<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Laboratorio Clínico Génesis</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="contenedor">
        <h1>Contáctanos</h1>
        
        <div class="contenedor-contacto">
            <div class="info-contacto">
                <div class="whatsapp-info">
                    <h2>Contáctanos por WhatsApp</h2>
                    <p>Estamos disponibles para atenderte por WhatsApp. Escríbenos para agendar tu cita o resolver tus dudas.</p>
                    <a href="https://wa.me/582712313751" class="boton-whatsapp" target="_blank">
                        <i class="fab fa-whatsapp"></i>
                        Enviar mensaje
                    </a>
                </div>

                <div class="horario-info">
                    <h3><i class="far fa-clock"></i> Horario de Atención</h3>
                    <div class="horario-detalle">
                        <div class="dias">
                            <h4>Lunes a Viernes</h4>
                            <p>7:00 AM - 5:00 PM</p>
                        </div>
                        <div class="dias">
                            <h4>Sábados</h4>
                            <p>7:00 AM - 12:00 PM</p>
                        </div>
                    </div>
                </div>

                <div class="sedes-info">
                    <h3><i class="fas fa-map-marker-alt"></i> Nuestras Sedes</h3>
                    <div class="sede">
                        <h4>Sede Principal</h4>
                        <p>Carrera 19 con calle 32 y 33, Barquisimeto, Lara</p>
                    </div>
                    <div class="sede">
                        <h4>Sucursal</h4>
                        <p>Carrera 21 entre calles 33 y 34, Barquisimeto, Lara</p>
                    </div>
                </div>

                <div class="contacto-directo">
                    <h3><i class="fas fa-address-book"></i> Contacto Directo</h3>
                    <div class="contacto-item">
                        <h4>Teléfono</h4>
                        <p><a href="tel:+582712313751">(0058) 271-231-3751</a></p>
                    </div>
                    <div class="contacto-item">
                        <h4>Correo Electrónico</h4>
                        <p><a href="mailto:contactolabgenesis@gmail.com">contactolabgenesis@gmail.com</a></p>
                    </div>
                </div>
            </div>
        </div>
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
        <p class="copyright">&copy; 2024 Laboratorio Clínico Génesis. Todos los derechos reservados.</p>
    </footer>
</body>
</html>