<?php
// Videos de las clases del CDT (inglés y bíblica). Se usa en programas (#cdt) y en la portada.
// $cdt_videos_link: si es true, muestra el botón para ir al CDT (útil en la portada).
$cdt_videos_link = $cdt_videos_link ?? false;
?>
            <style>
                .cdt-videos-head { text-align: center; margin: 4rem auto 2rem auto; max-width: 700px; }
                .cdt-videos-head h3 { font-size: 2rem; color: var(--secondary); margin-bottom: 0.6rem; }
                .cdt-videos-head p { color: var(--text-dark); margin: 0; }
                .cdt-videos { display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap; }
                .cdt-video-card { width: 320px; max-width: 100%; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; box-shadow: 0 14px 30px -16px rgba(0, 16, 62, 0.3); }
                .cdt-video-card .cdt-video-frame { aspect-ratio: 9 / 16; background: #0b1020; }
                .cdt-video-card video { width: 100%; height: 100%; object-fit: cover; display: block; }
                .cdt-video-card h4 { margin: 1rem 1.2rem 0.3rem 1.2rem; color: var(--secondary); font-size: 1.15rem; }
                .cdt-video-card p { margin: 0 1.2rem 1.2rem 1.2rem; font-size: 0.92rem; color: #4b5563; line-height: 1.55; }
            </style>
            <div class="cdt-videos-head">
                <h3>Así son nuestras clases</h3>
                <p>Nuestro CDT es <strong>móvil</strong>: no esperamos a que los niños lleguen, vamos nosotros a las zonas vulnerables. Mira cómo aprenden y crecen en las clases de inglés y en la clase bíblica.</p>
            </div>
            <div class="cdt-videos">
                <article class="cdt-video-card">
                    <div class="cdt-video-frame">
                        <video controls playsinline preload="none" poster="uploads/videos/cdt-clase-ingles.jpg" width="720" height="1280">
                            <source src="uploads/videos/cdt-clase-ingles.mp4" type="video/mp4">
                        </video>
                    </div>
                    <h4>Clases de Inglés</h4>
                    <p>Con juegos, canciones y mucha alegría: el inglés es divertido.</p>
                </article>
                <article class="cdt-video-card">
                    <div class="cdt-video-frame">
                        <video controls playsinline preload="none" poster="uploads/videos/cdt-clase-biblica.jpg" width="720" height="1280">
                            <source src="uploads/videos/cdt-clase-biblica.mp4" type="video/mp4">
                        </video>
                    </div>
                    <h4>Clase Bíblica: Salmo 23</h4>
                    <p>Leemos, preguntamos y sembramos fe y valores con Lorena.</p>
                </article>
            </div>

<?php if ($cdt_videos_link): ?>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="programas#cdt" class="btn btn-primary">Conoce el Centro de Desarrollo de Talentos</a>
            </div>
<?php endif; ?>
