<?php require_once 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaña de Navidad 2026 | Fundación ADN de Amor</title>
    <meta name="description" content="Campaña de Navidad 2026 de la Fundación ADN de Amor: regala una sonrisa y apadrina un regalo para un niño. Que ningún niño se quede sin su regalo.">
    <link rel="canonical" href="https://fundacionadndeamor.org/campana-navidad">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://fundacionadndeamor.org/campana-navidad">
    <meta property="og:title" content="Campaña de Navidad 2026 | Fundación ADN de Amor">
    <meta property="og:description" content="Campaña de Navidad 2026 de la Fundación ADN de Amor: regala una sonrisa y apadrina un regalo para un niño. Que ningún niño se quede sin su regalo.">
    <meta property="og:image" content="https://fundacionadndeamor.org/uploads/videos/navidad-2026.jpg">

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
    <section class="pj-hero">
        <div class="container">
            <div class="pj-badge"><i class="fas fa-gift"></i> Campaña de Navidad 2026</div>
            <h1>Regala una sonrisa esta Navidad</h1>
            <p class="pj-sub">Apadrina un regalo para un niño de la Fundación ADN de Amor. Que ningún niño se quede sin su regalo.</p>
            <div class="pj-actions">
                <a href="<?= htmlspecialchars($pj_wa) ?>" class="btn btn-primary" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> Quiero apadrinar un regalo</a>
                <a href="proyectos-activos" class="btn btn-pj-outline"><i class="fas fa-arrow-left"></i> Ver todos los proyectos</a>
            </div>
        </div>
    </section>

    <section class="pj-section alt">
        <div class="container">
            <div class="pj-media">
                <div class="pj-video">
                    <video controls playsinline preload="none" poster="uploads/videos/navidad-2026.jpg" width="720" height="1280">
                        <source src="uploads/videos/navidad-2026.mp4" type="video/mp4">
                    </video>
                </div>
                <div>
                    <h2><i class="fas fa-gift"></i>Apadrina un regalo</h2>
                    <p>Esta Navidad queremos que cada niño y niña de la Fundación ADN de Amor reciba un regalo y sienta que alguien pensó en él.</p>
                    <p><strong>Que ningún niño se quede sin su regalo.</strong> Escríbenos por WhatsApp y te contamos cómo apadrinar el regalo de un niño.</p>
                    <div class="pj-actions" style="justify-content: flex-start; margin-top: 1.4rem;">
                        <a href="<?= htmlspecialchars($pj_wa) ?>" class="btn btn-primary" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> WhatsApp 316 252 2445</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="main.js?v=<?= @filemtime(__DIR__ . '/main.js') ?>"></script>
</body>
</html>
