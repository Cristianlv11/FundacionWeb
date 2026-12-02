<?php
// Sección del Comedor Solidario con el video de Sandra Vivi.
// Se incluye en la portada y en «Apadrina un niño». $comedor_bg permite cambiar el fondo por página.
$comedor_bg = $comedor_bg ?? '#ffffff';
$comedor_apadrinar_url = $comedor_apadrinar_url ?? 'apadrinar';
$comedor_wa = 'https://wa.me/573162522445?text=' . urlencode('¡Hola Fundación ADN de Amor! Vi el video del Comedor Solidario y quiero apoyar. ¿Cómo puedo ayudar?');
?>
<style>
    .comedor-section { background: <?= htmlspecialchars($comedor_bg) ?>; padding: 5rem 0; }
    .comedor-layout { display: grid; grid-template-columns: minmax(260px, 360px) 1fr; gap: 3.5rem; align-items: center; }
    .comedor-video { aspect-ratio: 9 / 16; border-radius: 22px; overflow: hidden; background: #0b1020; box-shadow: 0 22px 45px -18px rgba(0, 16, 62, 0.45); }
    .comedor-video video { width: 100%; height: 100%; object-fit: cover; display: block; }
    .comedor-badge {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(230, 57, 70, 0.08); color: var(--primary);
        padding: 7px 18px; border-radius: 50px; font-weight: 700; font-size: 0.85rem;
        text-transform: uppercase; letter-spacing: 1px; border: 1px solid rgba(230, 57, 70, 0.15); margin-bottom: 1.2rem;
    }
    .comedor-text h2 { font-family: var(--font-heading); color: var(--secondary); font-size: 2.4rem; line-height: 1.2; margin: 0 0 1rem 0; }
    .comedor-text h2 span { color: var(--primary); }
    .comedor-text p { color: var(--text-dark); font-size: 1.05rem; line-height: 1.75; margin: 0 0 1rem 0; }
    .comedor-place { display: flex; align-items: center; gap: 0.6rem; font-weight: 600; color: var(--secondary); margin-bottom: 1.2rem; }
    .comedor-place i { color: var(--primary); }
    .comedor-help { list-style: none; padding: 0; margin: 0 0 1.8rem 0; display: grid; gap: 0.6rem; }
    .comedor-help li { display: flex; gap: 0.7rem; color: var(--text-dark); line-height: 1.5; }
    .comedor-help li i { color: var(--primary); margin-top: 0.25rem; width: 18px; text-align: center; }
    .comedor-actions { display: flex; gap: 0.8rem; flex-wrap: wrap; }
    .comedor-actions .btn { display: inline-flex; align-items: center; gap: 0.5rem; }
    .comedor-actions .btn-wa { background: #ffffff; border: 2px solid var(--secondary); color: var(--secondary); }
    .comedor-actions .btn-wa:hover { background: var(--secondary); color: #ffffff; }
    @media (max-width: 860px) {
        .comedor-section { padding: 3.5rem 0; }
        .comedor-layout { grid-template-columns: 1fr; gap: 2rem; }
        .comedor-video { max-width: 340px; width: 100%; margin: 0 auto; }
        .comedor-text { text-align: center; }
        .comedor-text h2 { font-size: 1.9rem; }
        .comedor-place, .comedor-actions { justify-content: center; }
        .comedor-help { text-align: left; }
        .comedor-actions .btn { width: 100%; justify-content: center; }
    }
</style>
<section class="comedor-section" id="comedor-solidario">
    <div class="container">
        <div class="comedor-layout">
            <div class="comedor-video">
                <video controls playsinline preload="none" poster="uploads/videos/comedor-solidario.jpg" width="720" height="1280">
                    <source src="uploads/videos/comedor-solidario.mp4" type="video/mp4">
                </video>
            </div>
            <div class="comedor-text">
                <div class="comedor-badge"><i class="fas fa-utensils"></i> Comedor Solidario</div>
                <h2>Un plato caliente y un lugar donde los <span>reciben con cariño</span></h2>
                <div class="comedor-place"><i class="fas fa-location-dot"></i> Sectores La Huesera y Santa Elena · Santa Rosa de Cabal</div>
                <p>En nuestro comedor comunitario preparamos y servimos almuerzos para los niños y las familias del sector. Mira el video y conoce cómo funciona, quiénes lo hacen posible y por qué necesitamos tu ayuda para mantenerlo abierto.</p>
                <ul class="comedor-help">
                    <li><i class="fas fa-hand-holding-heart"></i> <span><strong>Hazte padrino o madrina</strong> y acompaña a un niño de forma constante.</span></li>
                    <li><i class="fas fa-bowl-food"></i> <span><strong>Dona alimentos o recursos</strong> para la cocina del comedor.</span></li>
                    <li><i class="fas fa-building"></i> <span><strong>Financia el proyecto</strong> desde tu empresa u organización.</span></li>
                </ul>
                <div class="comedor-actions">
                    <a href="<?= htmlspecialchars($comedor_apadrinar_url) ?>" class="btn btn-primary"><i class="fas fa-heart"></i> Quiero apadrinar</a>
                    <a href="<?= htmlspecialchars($comedor_wa) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-wa"><i class="fab fa-whatsapp"></i> Quiero apoyar el comedor</a>
                </div>
            </div>
        </div>
    </div>
</section>
