<?php require_once 'includes/db.php'; require_once 'includes/projects.php'; $projects = get_projects($pdo); ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyectos Activos: Apadrina un Proyecto | Fundación ADN de Amor</title>
    <meta name="description" content="Elige un proyecto de la Fundación ADN de Amor y conviértete en padrino: Comedor Solidario La Huesera y Santa Elena, Campaña de Navidad 2026 y más.">
    <link rel="canonical" href="https://fundacionadndeamor.org/proyectos-activos">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://fundacionadndeamor.org/proyectos-activos">
    <meta property="og:title" content="Proyectos Activos: Apadrina un Proyecto | Fundación ADN de Amor">
    <meta property="og:description" content="Elige un proyecto de la Fundación ADN de Amor y conviértete en padrino: Comedor Solidario La Huesera y Santa Elena, Campaña de Navidad 2026 y más.">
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

    <section class="pj-hero">
        <div class="container">
            <div class="pj-badge"><i class="fas fa-hand-holding-heart"></i> Apadrina un proyecto</div>
            <h1>Proyectos Activos</h1>
            <p class="pj-sub">Elige un proyecto y conviértete en padrino. Cada aporte llega directo a quienes más lo necesitan.</p>
        </div>
    </section>

    <section class="pj-section alt">
        <div class="container">
            <?php
                $activos = array_values(array_filter($projects, fn($p) => $p['status'] !== 'finalizado'));
                $cumplidos = array_values(array_filter($projects, fn($p) => $p['status'] === 'finalizado'));
                $render = function ($p) {
                    $st = project_status($p['status']);
                    $done = $p['status'] === 'finalizado';
                    $url = $p['url'] ?: '#';
                    ?>
                    <article class="pj-card<?= $done ? ' is-done' : '' ?>">
                        <a class="pj-card-img" href="<?= htmlspecialchars($url) ?>" aria-label="Ver proyecto: <?= htmlspecialchars($p['name']) ?>">
                            <?php if (!empty($p['image'])): ?>
                                <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy" decoding="async">
                            <?php endif; ?>
                            <span class="pj-status" style="background: <?= $st['color'] ?>;"><?= htmlspecialchars($st['label']) ?></span>
                        </a>
                        <div class="pj-card-body">
                            <h3><a class="pj-card-title" href="<?= htmlspecialchars($url) ?>"><?= htmlspecialchars($p['name']) ?></a></h3>
                            <?php if (!empty($p['place'])): ?>
                                <div class="pj-place"><i class="fas fa-location-dot"></i> <?= htmlspecialchars($p['place']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($p['highlight'])): ?>
                                <p class="pj-highlight"><?= htmlspecialchars($p['highlight']) ?></p>
                            <?php endif; ?>
                            <?php $vids = project_videos($p); if ($vids): ?>
                                <div class="pj-vids<?= count($vids) === 1 ? ' is-single' : '' ?>">
                                    <span class="pj-vids-title"><i class="fas fa-circle-play"></i> <?= count($vids) === 1 ? 'Míralo en video' : 'Mira cómo son las clases' ?></span>
                                    <div class="pj-vids-row">
                                        <?php foreach ($vids as $v): ?>
                                            <button type="button" class="pj-vid" data-src="<?= htmlspecialchars($v['src']) ?>" data-poster="<?= htmlspecialchars($v['poster'] ?? '') ?>" aria-label="Ver video: <?= htmlspecialchars($v['title'] ?? '') ?>">
                                                <?php if (!empty($v['poster'])): ?><img src="<?= htmlspecialchars($v['poster']) ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
                                                <span class="pj-vid-play"><i class="fas fa-play"></i></span>
                                                <span class="pj-vid-label"><?= htmlspecialchars($v['title'] ?? '') ?></span>
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <a href="<?= htmlspecialchars($url) ?>" class="pj-btn<?= $done ? ' is-muted' : '' ?>">
                                <?php if ($done): ?><i class="fas fa-check"></i> Ver proyecto cumplido<?php else: ?><i class="fas fa-heart"></i> <?= htmlspecialchars(!empty($p['cta']) ? $p['cta'] : 'Apadrinar') ?><?php endif; ?>
                            </a>
                        </div>
                    </article>
                    <?php
                };
            ?>
            <?php if ($activos): ?>
                <div class="pj-grid">
                    <?php foreach ($activos as $p) $render($p); ?>
                </div>
            <?php else: ?>
                <p class="pj-center">Muy pronto publicaremos nuevos proyectos para apadrinar.</p>
            <?php endif; ?>

            <?php if ($cumplidos): ?>
                <h2 class="pj-done-title"><i class="fas fa-circle-check"></i> Proyectos cumplidos</h2>
                <div class="pj-grid">
                    <?php foreach ($cumplidos as $p) $render($p); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="pj-section">
        <div class="container">
            <div class="pj-contact">
                <div>
                    <h2>¿Quieres apoyar de otra forma?</h2>
                    <p>Escríbenos y te contamos cómo puedes ayudar con alimentos, recursos o tu tiempo.</p>
                </div>
                <a class="pj-wa" href="https://wa.me/573162522445?text=<?= rawurlencode('Hola, quiero apoyar los proyectos de la Fundación ADN de Amor') ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> Quiero ayudar</a>
            </div>
        </div>
    </section>

    <!-- Reproductor de videos de las tarjetas -->
    <dialog class="pj-player" id="pjPlayer" aria-label="Video del proyecto">
        <button type="button" class="pj-player-close" aria-label="Cerrar video"><i class="fas fa-times"></i></button>
        <video controls playsinline preload="metadata"></video>
    </dialog>
    <script>
        (() => {
            const dlg = document.getElementById('pjPlayer');
            const video = dlg.querySelector('video');
            const close = () => { video.pause(); video.removeAttribute('src'); video.load(); dlg.close(); };
            document.querySelectorAll('.pj-vid').forEach(btn => btn.addEventListener('click', () => {
                video.poster = btn.dataset.poster || '';
                video.src = btn.dataset.src;
                dlg.showModal();
                video.play().catch(() => {});
            }));
            dlg.querySelector('.pj-player-close').addEventListener('click', close);
            dlg.addEventListener('click', e => { if (e.target === dlg) close(); });
            dlg.addEventListener('cancel', e => { e.preventDefault(); close(); });
        })();
    </script>

    <?php include 'includes/footer.php'; ?>

    <script src="main.js?v=<?= @filemtime(__DIR__ . '/main.js') ?>"></script>
</body>
</html>
