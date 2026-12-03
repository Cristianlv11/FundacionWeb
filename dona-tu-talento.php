<?php require_once 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dona tu Talento: Talento que Transforma | Fundación ADN de Amor</title>
    <meta name="description" content="Dona lo que sabes hacer y cambia vidas. Con Talento que Transforma, personas como tú regalan talleres, clases o actividades, y lo recaudado apoya la obra social de la Fundación ADN de Amor.">
    <link rel="canonical" href="https://fundacionadndeamor.org/dona-tu-talento">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://fundacionadndeamor.org/dona-tu-talento">
    <meta property="og:title" content="Dona tu Talento: Talento que Transforma | Fundación ADN de Amor">
    <meta property="og:description" content="Dona lo que sabes hacer y cambia vidas. Con Talento que Transforma, personas como tú regalan talleres, clases o actividades, y lo recaudado apoya la obra social de la Fundación ADN de Amor.">
    <meta property="og:image" content="https://fundacionadndeamor.org/uploads/proyectos/dona-talento-portada.jpg">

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
                        <a href="dona-tu-talento">Dona tu Talento</a>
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
        // Página de proyecto «Dona tu Talento» (programa Talento que Transforma), hecha con la plantilla del comedor.
        $pj_wa = 'https://wa.me/573162522445?text=' . rawurlencode('Hola, quiero donar mi talento a la Fundación ADN de Amor (programa Talento que Transforma)');
    ?>
    <style>
        .dt-intro { font-size: 1.15rem !important; }
        .dt-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.3rem; margin-top: 1.5rem; }
        .dt-step { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 1.6rem 1.3rem; }
        .dt-step-n { width: 46px; height: 46px; border-radius: 50%; background: var(--primary); color: #fff; font-weight: 800; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; margin-bottom: 0.9rem; box-shadow: 0 6px 14px rgba(230, 57, 70, 0.3); }
        .dt-step h3 { font-family: var(--font-heading); color: var(--secondary); font-size: 1.1rem; margin: 0 0 0.45rem 0; }
        .dt-step p { font-size: 0.95rem !important; line-height: 1.6 !important; margin: 0 !important; }
        .dt-story { display: grid; grid-template-columns: minmax(240px, 320px) 1fr; gap: 2.5rem; align-items: center; }
        .dt-story .pj-video { max-width: 320px; }
        .dt-ally { display: flex; align-items: center; gap: 1rem; margin-bottom: 1.2rem; }
        .dt-ally img { width: 96px; height: 96px; border-radius: 50%; box-shadow: 0 8px 18px -8px rgba(0, 16, 62, 0.35); }
        .dt-ally strong { display: block; color: var(--secondary); font-size: 1.15rem; }
        .dt-ally span { color: #64748b; font-size: 0.92rem; }
        .dt-ig { display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 700; color: #c13584; text-decoration: none; margin-top: 0.4rem; }
        .dt-ig:hover { color: #833ab4; }
        @media (max-width: 980px) { .dt-steps { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 768px) {
            .dt-steps { grid-template-columns: 1fr; }
            .dt-story { grid-template-columns: 1fr; }
            .dt-story .pj-video { margin: 0 auto; }
        }
    </style>

    <!-- 1. Título -->
    <section class="pj-hero">
        <div class="container">
            <div class="pj-badge"><i class="fas fa-hand-holding-heart"></i> Talento que Transforma</div>
            <h1>Dona tu Talento</h1>
            <p class="pj-sub">Dona lo que sabes hacer y cambia vidas.</p>
            <div class="pj-actions">
                <a href="<?= htmlspecialchars($pj_wa) ?>" class="btn btn-primary" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> Quiero donar mi talento</a>
                <a href="#como-funciona" class="btn btn-pj-outline"><i class="fas fa-list-check"></i> ¿Cómo funciona?</a>
            </div>
        </div>
    </section>

    <!-- 2. Presentación -->
    <section class="pj-section alt">
        <div class="container pj-narrow">
            <p class="dt-intro"><strong>¿Eres estilista, cocinera, maestra, fotógrafo, enfermera, artesano, contadora o músico? ¿Hay algo que haces con el corazón y que otros podrían aprender de ti?</strong></p>
            <p>En la Fundación ADN de Amor creemos que el talento también se puede donar. Por eso creamos <strong>Talento que Transforma</strong>, un programa en el que personas como tú regalan sus conocimientos a través de talleres, clases o actividades. Lo que se recauda apoya la obra social de la Fundación.</p>
        </div>
    </section>

    <!-- 3. Cómo funciona -->
    <section class="pj-section" id="como-funciona">
        <div class="container">
            <h2 class="pj-center"><i class="fas fa-gears"></i>¿Cómo funciona?</h2>
            <div class="dt-steps">
                <div class="dt-step"><div class="dt-step-n">1</div><h3>Nos cuentas qué sabes hacer</h3><p>Cualquier oficio, profesión o habilidad tiene valor.</p></div>
                <div class="dt-step"><div class="dt-step-n">2</div><h3>Diseñamos juntos un taller</h3><p>Tú decides el tema, la duración y la fecha que te queda mejor.</p></div>
                <div class="dt-step"><div class="dt-step-n">3</div><h3>Nosotros nos encargamos del resto</h3><p>El lugar, la difusión, las inscripciones y la logística.</p></div>
                <div class="dt-step"><div class="dt-step-n">4</div><h3>Compartes tu talento</h3><p>Las personas aprenden algo nuevo y todo lo que se recauda se queda en la Fundación para seguir ayudando.</p></div>
            </div>
        </div>
    </section>

    <!-- 4. Por qué unirte -->
    <section class="pj-section alt">
        <div class="container">
            <h2 class="pj-center"><i class="fas fa-heart"></i>¿Por qué unirte?</h2>
            <div class="pj-help">
                <div class="pj-help-card"><i class="fas fa-hand-holding-heart"></i><h3>Ayudas sin poner dinero</h3><p>Tu aporte es tu conocimiento.</p></div>
                <div class="pj-help-card"><i class="fas fa-seedling"></i><h3>Das a conocer tu trabajo</h3><p>Te presentamos en nuestras redes y en la web como aliado de la Fundación.</p></div>
                <div class="pj-help-card"><i class="fas fa-handshake"></i><h3>Haces parte de una red</h3><p>De personas que creen que el amor se demuestra con acciones.</p></div>
                <div class="pj-help-card"><i class="fas fa-wand-magic-sparkles"></i><h3>Vives una experiencia que transforma</h3><p>A quien aprende y también a quien enseña.</p></div>
            </div>
        </div>
    </section>

    <!-- 5. Una historia que inspira -->
    <section class="pj-section">
        <div class="container">
            <div class="dt-story">
                <div class="pj-video">
                    <video controls playsinline preload="none" poster="uploads/videos/dona-talento-leidy.jpg" width="720" height="1280">
                        <source src="uploads/videos/dona-talento-leidy.mp4" type="video/mp4">
                    </video>
                </div>
                <div>
                    <h2><i class="fas fa-star"></i>Una historia que inspira</h2>
                    <div class="dt-ally">
                        <img src="uploads/proyectos/aliado-leidy-daza.png" alt="Leidy Daza Estética Integral" loading="lazy" decoding="async" width="96" height="96">
                        <div><strong>Leidy Daza</strong><span>Leidy Daza Estética Integral</span></div>
                    </div>
                    <p>Leidy Daza, cosmetóloga, asistente médica y mujer emprendedora, de Leidy Daza Estética Integral, fue una de las primeras en sumarse. Donó su <strong>Taller Spa Facial · Skincare</strong>, en el que enseñó a cuidar la piel, y todo lo recaudado fue para la Fundación. <strong>Tú puedes ser la próxima historia.</strong></p>
                    <a class="dt-ig" href="https://www.instagram.com/esteticaintegral.ld" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i> @esteticaintegral.ld</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Contacto -->
    <section class="pj-section alt">
        <div class="container">
            <div class="pj-contact">
                <div>
                    <h2>¿Te animas a donar tu talento?</h2>
                    <p>WhatsApp: +57 316 252 2445</p>
                    <p>Correo: <a href="mailto:info@fundacionadndeamor.org" style="color: #fff;">info@fundacionadndeamor.org</a></p>
                    <p style="margin-top: 0.8rem;"><strong>Tu talento puede ser el regalo que alguien está esperando.</strong></p>
                </div>
                <a class="pj-wa" href="<?= htmlspecialchars($pj_wa) ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> Quiero donar mi talento</a>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="main.js?v=<?= @filemtime(__DIR__ . '/main.js') ?>"></script>
</body>
</html>
