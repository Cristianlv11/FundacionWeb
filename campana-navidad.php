<?php require_once 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaña de Navidad 2026 | Fundación ADN de Amor</title>
    <meta name="description" content="Campaña de Navidad 2026: queremos bendecir a 25 niños de La Huesera y Guacas (Santa Rosa de Cabal) y Gingarabá (Chocó). Apadrina un regalo, dona o comparte.">
    <link rel="canonical" href="https://fundacionadndeamor.org/campana-navidad">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://fundacionadndeamor.org/campana-navidad">
    <meta property="og:title" content="Campaña de Navidad 2026 | Fundación ADN de Amor">
    <meta property="og:description" content="Campaña de Navidad 2026: queremos bendecir a 25 niños de La Huesera y Guacas (Santa Rosa de Cabal) y Gingarabá (Chocó). Apadrina un regalo, dona o comparte.">
    <meta property="og:image" content="https://fundacionadndeamor.org/uploads/proyectos/navidad-portada.jpg">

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

    <?php $pj_wa = 'https://wa.me/573162522445?text=Hola,%20quiero%20apadrinar%20la%20Campa%C3%B1a%20de%20Navidad%202026'; ?>
    <style>
        .nv-places { list-style: none; padding: 0; margin: 1rem 0 1.4rem 0; display: grid; gap: 0.6rem; }
        .nv-places li { display: flex; gap: 0.7rem; align-items: center; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 0.8rem 1rem; color: var(--secondary); font-weight: 600; }
        .nv-places li i { color: var(--primary); }
        .nv-places li span { color: #64748b; font-weight: 500; }
    </style>

    <!-- 1. Título -->
    <section class="pj-hero">
        <div class="container">
            <div class="pj-badge"><i class="fas fa-gift"></i> Campaña de Navidad 2026</div>
            <h1>Regala una sonrisa esta Navidad</h1>
            <p class="pj-sub">Esta Navidad queremos bendecir a <strong>25 niños</strong> que viven en zonas vulnerables.</p>
            <div class="pj-actions">
                <a href="<?= htmlspecialchars($pj_wa) ?>" class="btn btn-primary" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> Quiero apadrinar</a>
                <a href="#como-ayudar" class="btn btn-pj-outline"><i class="fas fa-hand-holding-heart"></i> Cómo puedo ayudar</a>
            </div>
        </div>
    </section>

    <!-- 2. Video, dónde estamos y a quiénes ayudamos -->
    <section class="pj-section alt">
        <div class="container">
            <div class="pj-media">
                <div class="pj-video">
                    <video controls playsinline preload="none" poster="uploads/videos/navidad-2026.jpg" width="720" height="1280">
                        <source src="uploads/videos/navidad-2026.mp4" type="video/mp4">
                    </video>
                </div>
                <div>
                    <h2><i class="fas fa-location-dot"></i>25 niños, tres comunidades</h2>
                    <ul class="nv-places">
                        <li><i class="fas fa-location-dot"></i> Sector La Huesera <span>· Santa Rosa de Cabal (Risaralda)</span></li>
                        <li><i class="fas fa-location-dot"></i> Sector Guacas <span>· Santa Rosa de Cabal (Risaralda)</span></li>
                        <li><i class="fas fa-location-dot"></i> Gingarabá <span>· Chocó</span></li>
                    </ul>
                    <p>Para muchos de ellos, un regalo es mucho más que un juguete: es saber que alguien pensó en ellos. Con tu ayuda, <strong>ningún niño se quedará sin su sorpresa de Navidad.</strong></p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Cómo puedes ayudar -->
    <section class="pj-section" id="como-ayudar">
        <div class="container">
            <h2 class="pj-center"><i class="fas fa-hands-helping"></i>Cómo puedes ayudar</h2>
            <div class="pj-help">
                <div class="pj-help-card"><i class="fas fa-gift"></i><h3>Apadrina un regalo</h3><p>Elige a un niño y hazle llegar su regalo de Navidad.</p></div>
                <div class="pj-help-card"><i class="fas fa-hand-holding-dollar"></i><h3>Dona</h3><p>Tu aporte nos ayuda a completar los regalos de los 25 niños.</p></div>
                <div class="pj-help-card"><i class="fas fa-share-nodes"></i><h3>Comparte</h3><p>Difunde la campaña; alguien en tu red puede ser el próximo padrino.</p></div>
            </div>
            <div class="pj-actions" style="margin-top: 2rem;">
                <a href="<?= htmlspecialchars($pj_wa) ?>" class="btn btn-primary" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> Quiero apadrinar</a>
            </div>
        </div>
    </section>

    <!-- 4. Contacto -->
    <section class="pj-section alt">
        <div class="container">
            <div class="pj-contact">
                <div>
                    <h2>Fundación ADN de Amor</h2>
                    <p>Web: fundacionadndeamor.org</p>
                    <p>WhatsApp: +57 316 252 2445</p>
                </div>
                <a class="pj-wa" href="<?= htmlspecialchars($pj_wa) ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> Quiero apadrinar</a>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="main.js?v=<?= @filemtime(__DIR__ . '/main.js') ?>"></script>
</body>
</html>
