<?php require_once 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comedor Solidario La Huesera y Santa Elena | Fundación ADN de Amor</title>
    <meta name="description" content="Apoya el Comedor Solidario del sector La Huesera y Santa Elena, en Santa Rosa de Cabal. 52 personas, entre niños y adultos mayores, necesitan tu ayuda.">
    <link rel="canonical" href="https://fundacionadndeamor.org/comedor-solidario">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://fundacionadndeamor.org/comedor-solidario">
    <meta property="og:title" content="Comedor Solidario La Huesera y Santa Elena | Fundación ADN de Amor">
    <meta property="og:description" content="Apoya el Comedor Solidario del sector La Huesera y Santa Elena, en Santa Rosa de Cabal. 52 personas, entre niños y adultos mayores, necesitan tu ayuda.">
    <meta property="og:image" content="https://fundacionadndeamor.org/uploads/proyectos/comedor-portada-v2.jpg">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="LOGO%20Y%20VISUAL%20WEB%20BOTONES/logo%20ADN_de_Amor_color_cuadrado.png">
    <link rel="apple-touch-icon" href="LOGO%20Y%20VISUAL%20WEB%20BOTONES/logo%20ADN_de_Amor_color_cuadrado.png">

    <!-- Preconnect fuentes y assets externos -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="stylesheet" href="styles.css?v=<?= @filemtime(__DIR__ . '/styles.css') ?>">
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&family=Inter:wght@400;500;600;700&family=Great+Vibes&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php include 'includes/project-styles.php'; ?>
</head>

<body>
    <!-- Preloader -->
    <div id="preloader" class="preloader">
        <div class="loader-content">
            <img src="LOGO Y VISUAL WEB BOTONES/logo ADN_de_Amor_color_rectangulo.png" alt="Fundación ADN de Amor"
                class="loader-logo">
            <div class="loader-bar-container">
                <div class="loader-bar"></div>
            </div>
            <p class="loader-text">Abriendo caminos de esperanza...</p>
        </div>
    </div>

    <!-- Navbar -->
    <header class="navbar">
        <div class="container nav-container">
            <a href="/" class="logo">
                <img src="LOGO Y VISUAL WEB BOTONES/logo ADN_de_Amor_color_rectangulo.png"
                    alt="Fundación ADN de Amor Logo">
            </a>
            <button class="mobile-menu-btn"><i class="fas fa-bars"></i></button>
            <nav class="nav-links">
                <div class="dropdown">
                    <button class="dropbtn">
                        <i class="fas fa-user-friends nav-icon"></i>
                        <span class="nav-text">Quiénes Somos <i class="fas fa-chevron-down dropdown-icon"></i></span>
                    </button>
                    <div class="dropdown-content">
                        <a href="nosotros">¿Quiénes Somos?</a>
                        <a href="nosotros#mision">Nuestra Misión y Creencias</a>
                        <a href="nosotros#historia">Nuestra Historia</a>
                    </div>
                </div>

                <div class="dropdown">
                    <button class="dropbtn">
                        <i class="fas fa-hands-holding nav-icon"></i>
                        <span class="nav-text">Qué Hacemos <i class="fas fa-chevron-down dropdown-icon"></i></span>
                    </button>
                    <div class="dropdown-content">
                        <a href="programas#donde-estamos">Dónde Estamos</a>
                        <a href="programas#que-hacemos">¿Qué Hacemos?</a>
                        <a href="programas#cdt">Centro de Desarrollo de Talentos</a>
                        <a href="programas#esperanza">Programa Esperanza</a>
                        <a href="programas#choco">Misión Chocó</a>
                        <a href="programas#eventos">Eventos: Charlas de los Jueves</a>
                        <a href="programas#linea">Línea de Ayuda ADN</a>
                        <a href="memorias">Memorias de Nuestra Labor</a>
                    </div>
                </div>

                <div class="dropdown">
                    <button class="dropbtn">
                        <i class="fas fa-hands-holding-child nav-icon"></i>
                        <span class="nav-text">Proyectos Activos <i class="fas fa-chevron-down dropdown-icon"></i></span>
                    </button>
                    <div class="dropdown-content">
                        <a href="comedor-solidario">Comedor Solidario La Huesera y Santa Elena</a>
                        <a href="programas#cdt">CDT Móvil: Centro de Desarrollo de Talentos</a>
                        <a href="campana-navidad">Campaña de Navidad 2026</a>
                        <a href="proyectos-activos">Ver todos los proyectos</a>
                    </div>
                </div>

                <div class="dropdown">
                    <button class="dropbtn">
                        <i class="fas fa-hand-holding-heart nav-icon"></i>
                        <span class="nav-text">Qué Puedes Hacer <i class="fas fa-chevron-down dropdown-icon"></i></span>
                    </button>
                    <div class="dropdown-content">
                        <a href="apadrinar">Apadrina un Niño</a>
                        <a href="/#donar">Dona por una Causa</a>
                        <a href="empresas">Empresas y Aliados</a>
                        <a href="practicas">Prácticas Profesionales</a>
                        <a href="voluntariado">Ser Voluntario</a>
                        <a href="tienda">Tienda Solidaria</a>
                    </div>
                </div>


                <a href="servicios" style="font-weight: 600; color: var(--text-dark); text-decoration: none;">
                    <i class="fas fa-laptop-code nav-icon"></i>
                    <span class="nav-text">Servicios</span>
                </a>
                
                <a href="blog" style="font-weight: 600; color: var(--text-dark); text-decoration: none;">
                    <i class="fas fa-newspaper nav-icon"></i>
                    <span class="nav-text">Blog</span>
                </a>

                <a href="/#contacto" class="btn btn-primary">Contacto</a>
            </nav>
        </div>
    </header>

    <?php
        // Plantilla de página de proyecto: copiar este archivo para un proyecto nuevo y cambiar los textos.
        $pj_wa = 'https://wa.me/573162522445?text=Hola,%20quiero%20ayudar%20al%20Comedor%20Solidario%20de%20La%20Huesera%20y%20Santa%20Elena';
        $pj_gallery = ['comedor-foto1.jpg', 'comedor-foto2.jpg', 'comedor-foto3.jpg', 'comedor-foto4.jpg', 'comedor-g5.jpg', 'comedor-g6.jpg'];
    ?>

    <!-- 1. Título y subtítulo -->
    <section class="pj-hero">
        <div class="container">
            <div class="pj-badge"><i class="fas fa-utensils"></i> Proyecto en curso</div>
            <h1>Comedor Solidario La Huesera y Santa Elena</h1>
            <p class="pj-sub">Un plato de comida, una mano amiga y un lugar donde nadie se siente solo.</p>
            <div class="pj-actions">
                <a href="<?= htmlspecialchars($pj_wa) ?>" class="btn btn-primary" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> Quiero ayudar</a>
                <a href="#como-ayudar" class="btn btn-pj-outline"><i class="fas fa-hand-holding-heart"></i> Cómo puedo ayudar</a>
            </div>
        </div>
    </section>

    <!-- 2. Video y galería -->
    <section class="pj-section alt">
        <div class="container">
            <div class="pj-media">
                <div class="pj-video">
                    <video controls playsinline preload="none" poster="uploads/videos/comedor-solidario.jpg" width="720" height="1280">
                        <source src="uploads/videos/comedor-solidario.mp4" type="video/mp4">
                    </video>
                </div>
                <div class="pj-gallery">
                    <?php foreach ($pj_gallery as $g): ?>
                        <img src="uploads/proyectos/<?= $g ?>" alt="Comedor Solidario La Huesera y Santa Elena" loading="lazy" decoding="async">
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Dónde estamos -->
    <section class="pj-section">
        <div class="container pj-narrow">
            <h2><i class="fas fa-location-dot"></i>Dónde estamos</h2>
            <p>En el sector de La Huesera y Santa Elena, en Santa Rosa de Cabal (Risaralda, Colombia), hay familias que cada día hacen un gran esfuerzo para salir adelante. Allí funciona el Comedor Solidario, un espacio donde los niños y los abuelos de la zona encuentran algo más que comida: encuentran cariño, compañía y esperanza.</p>
        </div>
    </section>

    <!-- 4. A quiénes ayudamos -->
    <section class="pj-section alt">
        <div class="container pj-narrow pj-center">
            <h2><i class="fas fa-people-group"></i>A quiénes ayudamos</h2>
            <div class="pj-stats">
                <div class="pj-stat"><strong>52</strong><span>personas</span></div>
                <div class="pj-stat"><strong>~20</strong><span>niños</span></div>
                <div class="pj-stat"><strong>+30</strong><span>adultos mayores</span></div>
            </div>
            <p>Detrás de cada número hay un rostro, una historia y una familia que necesita apoyo.</p>
        </div>
    </section>

    <!-- 5. Historia -->
    <section class="pj-section">
        <div class="container pj-narrow">
            <h2><i class="fas fa-heart"></i>Una comunidad que no se rinde</h2>
            <p>El comedor existe gracias a Mónica, líder social del sector, que entrega su tiempo, su casa y sus manos para que nadie se quede sin su plato. Con el acompañamiento de la Fundación ADN de Amor, inspirada en Nidia López de Giraldo, queremos que este esfuerzo siga vivo y llegue cada vez a más personas.</p>
        </div>
    </section>

    <!-- 6. Necesitamos tu ayuda -->
    <section class="pj-section alt">
        <div class="container pj-narrow">
            <h2><i class="fas fa-hand-holding-heart"></i>Necesitamos tu ayuda</h2>
            <p>Para que el comedor siga abierto buscamos padrinos y financiación. Puedes apadrinar un mes completo de mantenimiento del comedor o las semanas que tú elijas. Con tu ayuda, ningún niño ni abuelo del sector de La Huesera y Santa Elena se queda sin su plato.</p>
        </div>
    </section>

    <!-- 7. Cómo puedes ayudar -->
    <section class="pj-section" id="como-ayudar">
        <div class="container">
            <h2 class="pj-center"><i class="fas fa-hands-helping"></i>Cómo puedes ayudar</h2>
            <div class="pj-help">
                <div class="pj-help-card"><i class="fas fa-calendar-check"></i><h3>Apadrina un mes del comedor</h3><p>Cubre el mantenimiento del comedor durante un mes completo: alimentos, gas y todo lo necesario para que las 52 personas tengan su plato cada día de servicio.</p></div>
                <div class="pj-help-card"><i class="fas fa-calendar-week"></i><h3>Apadrina una o varias semanas</h3><p>Si prefieres, puedes apadrinar el comedor por semanas. Tú eliges cuántas: cada semana cuenta.</p></div>
                <div class="pj-help-card"><i class="fas fa-bowl-food"></i><h3>Apadrina un plato</h3><p>Con tu aporte aseguras la comida de un niño o de un adulto mayor.</p></div>
                <div class="pj-help-card"><i class="fas fa-basket-shopping"></i><h3>Dona alimentos o recursos</h3><p>Mercado, utensilios de cocina o dinero: todo suma.</p></div>
                <div class="pj-help-card"><i class="fas fa-share-nodes"></i><h3>Comparte este video</h3><p>Difundirlo también es ayudar. Alguien en tu red puede ser el próximo padrino.</p></div>
            </div>
        </div>
    </section>

    <!-- 8. Contacto -->
    <section class="pj-section alt">
        <div class="container">
            <div class="pj-contact">
                <div>
                    <h2>Contáctanos</h2>
                    <p><strong>Fundación ADN de Amor</strong></p>
                    <p>Web: fundacionadndeamor.org</p>
                    <p>WhatsApp / Teléfono: +57 316 252 2445</p>
                </div>
                <a class="pj-wa" href="<?= htmlspecialchars($pj_wa) ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> Quiero ayudar</a>
            </div>
            <p class="pj-credits">Música del video: "Joy" - ASHUTOSH y "Feel Good" - MBB.</p>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="main.js?v=<?= @filemtime(__DIR__ . '/main.js') ?>"></script>
</body>
</html>
