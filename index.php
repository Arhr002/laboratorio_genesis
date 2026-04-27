<!DOCTYPE html>
<html lang="es">
<head>
     <!--Asegurar meta viewport -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"> 
    <!-- MODIFICACIÓN -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratorio Clínico Génesis</title>
    
    <!-- Fuentes de Google recomendadas -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!--Agregar CSS mobile-first -->
    <link rel="stylesheet" href="css/estilos.css">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Hoja de estilos principal (la crearás después) -->
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <section class="hero">
            <div class="slider-container">
                <div class="slider">
                    <div class="slide active">
                        <img src="images/slider/slide1.jpg" alt="Laboratorio Clínico Génesis">
                        <div class="slide-content">
                            <h1>Laboratorio Clínico <span class="genesis">Génesis</span> <span class="ca">C.A.</span></h1>
                            <p>Tecnología de punta, precisión y calidez humana al servicio de tu bienestar.</p>
                        </div>
                    </div>
                    <div class="slide">
                        <img src="images/slider/slide2.jpg" alt="Profesionales Calificados">
                        <div class="slide-content">
                            <h2>Profesionales Altamente Calificados</h2>
                            <p>Nuestro equipo está especializado en brindar el mejor servicio con precisión y confiabilidad.</p>
                        </div>
                    </div>
                </div>
                <button class="slider-button prev" aria-label="Anterior">&lt;</button>
                <button class="slider-button next" aria-label="Siguiente">&gt;</button>
                <div class="slider-dots"></div>
            </div>
        </section>

        <section class="seccion-informativa contenedor">
            <article class="tarjeta">
                <h2><i class="fa-solid fa-bullseye"></i> Nuestra Enfoque</h2>
                <p>Brindar servicios de diagnóstico clínico con tecnología de punta, precisión y calidez humana, contribuyendo al bienestar de nuestros pacientes.</p>
            </article>

            <article class="tarjeta">
                <!--<h2><i class="fa-solid fa-calculator"></i> Presupuesto</h2>-->
                <h2> Por qué elegirnos?</h2>
                <p>Ubicación estratégica: Sede central y sucursal para tu comodidad<br>
                    Contamos con una sede central y una sucursal ubicada en el corazón de la ciudad, 
                    facilitando tu acceso a nuestros servicios. Ambas locaciones ofrecen un horario amplio y continuo,
                    adaptándonos a tus necesidades.</p>
                <p>Profesionales altamente calificados<br>
                    Nuestro equipo, está especializado en la toma de muestras, análisis clínicos y entrega de resultados. 
                    Cada miembro del personal está capacitado para garantizar precisión y confiabilidad en cada procedimiento.<br>
                <p>Atención personalizada   <br>                                                                   
                    Nos preocupamos por tu bienestar. Además de brindarte un trato cercano en nuestras instalaciones, 
                    llevamos nuestros servicios hasta tu hogar o empresa, manteniendo siempre los más altos estándares de calidad y calidez humana.</p>
                <p>Amplia variedad de análisis clínicos <br>
                    Realizamos desde exámenes de rutina hasta estudios especializados, utilizando tecnología moderna para resultados
                     rápidos y confiables. Si requerimos apoyo adicional, contamos con excelentes aliados profesionales de alta tecnología,
                      asegurando la exactitud en cada diagnóstico.</p>
                
                <section class="genesis-servicios">
                    <h2>Génesis va hacia ti</h2>
                    <div class="servicios-grid">
                        <div class="servicio-card">
                            <i class="fa-solid fa-house"></i>
                            <h3>A tu hogar</h3>
                            <p>Atención segura, confiable y humana, priorizando tu comodidad. Profesionales certificados disponibles todos los días.</p>
                        </div>
                        
                        <div class="servicio-card">
                            <i class="fa-solid fa-building"></i>
                            <h3>A tu empresa</h3>
                            <p>Servicios integrales y eficientes para optimizar el bienestar de sus colaboradores y cumplir normativas laborales.</p>
                        </div>
                        
                        <div class="servicio-card">
                            <i class="fa-solid fa-car"></i>
                            <h3>A tu vehículo</h3>
                            <p>Realizamos la toma de muestra sin que necesites bajarte de tu vehículo, mediante nuestro servicio especializado.</p>
                        </div>
                    </div>
                </section>
                
                <!--<a href="ubicacion.html" class="boton">Ubicación</a>-->
            </article>
        </section>

        <section class="accesos-directos contenedor">
            <div class="acceso">
                <!-- En la sección de Planes Empresariales -->
                <section class="genesis-servicios">
                    <i class="fas fa-briefcase icono-empresa"></i>
                    <h2>Planes Empresariales</h2>
                    <p>Salud preventiva para equipos de trabajo. Ofrecemos soluciones adaptadas a las necesidades de tu empresa.</p>
                    <a href="planes.html" class="boton">Ver Planes</a>
                </section>

                <!-- En la sección de ¿Dónde estamos? -->
                <section class="ubicacion-seccion">
                    <i class="fas fa-map-marker-alt icono-ubicacion"></i>
                    <h2>¿Dónde estamos?</h2>
                    <p>Encuéntrenos fácilmente. Estamos ubicados en puntos estratégicos de la ciudad para tu conveniencia.</p>
                    <a href="https://maps.app.goo.gl/AWejscvjo9Gbte2X8" target="_blank" class="boton">Ver Ubicación</a>
                </section>
            </div>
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

    <!-- Scripts modernos -->
    <script src="js/main.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelector('.slider-dots');
    const prevButton = document.querySelector('.slider-button.prev');
    const nextButton = document.querySelector('.slider-button.next');
    let currentSlide = 0;

    // Crear solo 2 dots
    for (let i = 0; i < 2; i++) {
        const dot = document.createElement('div');
        dot.classList.add('dot');
        if (i === 0) dot.classList.add('active');
        dot.addEventListener('click', () => goToSlide(i));
        dots.appendChild(dot);
    }

    function updateSlides() {
        slides.forEach(slide => slide.classList.remove('active'));
        slides[currentSlide].classList.add('active');
        
        const allDots = dots.querySelectorAll('.dot');
        allDots.forEach(dot => dot.classList.remove('active'));
        allDots[currentSlide].classList.add('active');
    }

    function goToSlide(index) {
        currentSlide = index;
        updateSlides();
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        updateSlides();
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        updateSlides();
    }

    prevButton.addEventListener('click', prevSlide);
    nextButton.addEventListener('click', nextSlide);

    // Auto-avance cada 5 segundos
    setInterval(nextSlide, 5000);

    
});
</script>



</body>
</html>