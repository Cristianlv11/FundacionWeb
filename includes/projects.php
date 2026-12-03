<?php
// Proyectos Activos: tabla, datos iniciales y etiquetas de estado.
// El estado de cada proyecto se cambia desde admin/proyectos.php.

const PROJECT_STATUSES = [
    'en_curso'     => ['label' => 'En curso',     'color' => '#16a34a'],
    'proximamente' => ['label' => 'Próximamente', 'color' => '#ea580c'],
    'finalizado'   => ['label' => 'Finalizado',   'color' => '#6b7280'],
];

function ensure_projects_table(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS projects (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(160) NOT NULL,
        place VARCHAR(160) NOT NULL DEFAULT '',
        highlight VARCHAR(255) NOT NULL DEFAULT '',
        url VARCHAR(255) NOT NULL DEFAULT '',
        image VARCHAR(255) NOT NULL DEFAULT '',
        status VARCHAR(20) NOT NULL DEFAULT 'en_curso',
        sort_order INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    if ((int)$pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn() === 0) {
        $ins = $pdo->prepare("INSERT INTO projects (name, place, highlight, url, image, status, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $ins->execute(['Comedor Solidario La Huesera y Santa Elena', 'Santa Rosa de Cabal, Risaralda',
            '52 personas · unos 20 niños · más de 30 adultos mayores', 'comedor-solidario',
            'uploads/proyectos/comedor-portada-v2.jpg', 'en_curso', 1]);
        $ins->execute(['Campaña de Navidad 2026', 'Santa Rosa de Cabal, Risaralda',
            'Muy pronto te contamos cómo llevar alegría a los niños esta Navidad', 'campana-navidad',
            'uploads/proyectos/navidad-portada.jpg', 'proximamente', 2]);
    }

    // Migración única: el Centro de Desarrollo de Talentos (CDT) también es un proyecto para apadrinar.
    $pdo->exec("CREATE TABLE IF NOT EXISTS site_migrations (name VARCHAR(100) PRIMARY KEY, applied_at DATETIME DEFAULT CURRENT_TIMESTAMP)");
    $chk = $pdo->prepare("SELECT COUNT(*) FROM site_migrations WHERE name = ?");
    $chk->execute(['proyectos_cdt_2026_12']);
    if ((int)$chk->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO projects (name, place, highlight, url, image, status, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)")
            ->execute(['CDT Móvil: Centro de Desarrollo de Talentos', 'Zonas vulnerables de Santa Rosa de Cabal',
                'Es móvil: llevamos las clases de inglés, arte, música y formación bíblica hasta los barrios más vulnerables, para niños de 6 a 16 años', 'programas#cdt',
                'uploads/proyectos/cdt-portada.jpg', 'en_curso', 1]);
        $pdo->prepare("INSERT INTO site_migrations (name) VALUES (?)")->execute(['proyectos_cdt_2026_12']);
    }

    // Videos por proyecto (JSON: [{src, poster, title}]). Se muestran como miniaturas en la tarjeta.
    $cols = $pdo->query("SHOW COLUMNS FROM projects")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('videos', $cols, true)) {
        $pdo->exec("ALTER TABLE projects ADD COLUMN videos TEXT NULL");
    }
    $chk->execute(['proyectos_cdt_videos_2026_12']);
    if ((int)$chk->fetchColumn() === 0) {
        $vids = json_encode([
            ['src' => 'uploads/videos/cdt-clase-ingles.mp4', 'poster' => 'uploads/videos/cdt-clase-ingles.jpg', 'title' => 'Clases de Inglés'],
            ['src' => 'uploads/videos/cdt-clase-biblica.mp4', 'poster' => 'uploads/videos/cdt-clase-biblica.jpg', 'title' => 'Clase Bíblica: Salmo 23'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $pdo->prepare("UPDATE projects SET videos = ? WHERE url = 'programas#cdt'")->execute([$vids]);
        $pdo->prepare("INSERT INTO site_migrations (name) VALUES (?)")->execute(['proyectos_cdt_videos_2026_12']);
    }

    $chk->execute(['proyectos_comedor_video_2026_12']);
    if ((int)$chk->fetchColumn() === 0) {
        $vids = json_encode([
            ['src' => 'uploads/videos/comedor-solidario.mp4', 'poster' => 'uploads/videos/comedor-solidario.jpg', 'title' => 'Comedor Solidario La Huesera y Santa Elena'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $pdo->prepare("UPDATE projects SET videos = ? WHERE url = 'comedor-solidario'")->execute([$vids]);
        $pdo->prepare("INSERT INTO site_migrations (name) VALUES (?)")->execute(['proyectos_comedor_video_2026_12']);
    }

    // Texto del botón por proyecto (por defecto «Apadrinar») y proyecto «Dona tu Talento».
    if (!in_array('cta', $cols, true)) {
        $pdo->exec("ALTER TABLE projects ADD COLUMN cta VARCHAR(60) NULL");
    }
    $chk->execute(['proyectos_dona_talento_2026_12']);
    if ((int)$chk->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO projects (name, place, highlight, url, image, status, sort_order, cta) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute(['Dona tu Talento', 'Santa Rosa de Cabal, Risaralda',
                '¿Sabes música, arte, idiomas, deporte o un oficio? Regala unas horas y enséñale a los niños del CDT lo que sabes.',
                'dona-tu-talento', 'uploads/proyectos/dona-talento-portada.jpg', 'en_curso', 3, 'Quiero donar mi talento']);
        $pdo->prepare("INSERT INTO site_migrations (name) VALUES (?)")->execute(['proyectos_dona_talento_2026_12']);
    }

    $chk->execute(['proyectos_talento_video_2026_12']);
    if ((int)$chk->fetchColumn() === 0) {
        $vids = json_encode([
            ['src' => 'uploads/videos/dona-talento-leidy.mp4', 'poster' => 'uploads/videos/dona-talento-leidy.jpg', 'title' => 'Leidy Daza dona su talento: Taller Spa Facial'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $pdo->prepare("UPDATE projects SET videos = ? WHERE name = 'Dona tu Talento'")->execute([$vids]);
        $pdo->prepare("INSERT INTO site_migrations (name) VALUES (?)")->execute(['proyectos_talento_video_2026_12']);
    }

    // Dona tu Talento tiene página propia y el video es de Leidy Daza (antes se rotuló mal).
    $chk->execute(['proyectos_dona_talento_pagina_2026_12']);
    if ((int)$chk->fetchColumn() === 0) {
        $vids = json_encode([
            ['src' => 'uploads/videos/dona-talento-leidy.mp4', 'poster' => 'uploads/videos/dona-talento-leidy.jpg', 'title' => 'Leidy Daza dona su talento: Taller Spa Facial'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $pdo->prepare("UPDATE projects SET url = 'dona-tu-talento', videos = ? WHERE name = 'Dona tu Talento'")->execute([$vids]);
        $pdo->prepare("INSERT INTO site_migrations (name) VALUES (?)")->execute(['proyectos_dona_talento_pagina_2026_12']);
    }

    // Campaña de Navidad 2026 lanzada: video, texto y estado «En curso».
    $chk->execute(['proyectos_navidad_video_2026_12']);
    if ((int)$chk->fetchColumn() === 0) {
        $vids = json_encode([
            ['src' => 'uploads/videos/navidad-2026.mp4', 'poster' => 'uploads/videos/navidad-2026.jpg', 'title' => 'Regala una sonrisa esta Navidad'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $pdo->prepare("UPDATE projects SET videos = ?, status = 'en_curso', highlight = ?, cta = ? WHERE url = 'campana-navidad'")
            ->execute([$vids, 'Regala una sonrisa: apadrina un regalo para un niño. Que ningún niño se quede sin su regalo.', 'Apadrinar un regalo']);
        $pdo->prepare("INSERT INTO site_migrations (name) VALUES (?)")->execute(['proyectos_navidad_video_2026_12']);
    }

    $chk->execute(['proyectos_navidad_texto_2026_12']);
    if ((int)$chk->fetchColumn() === 0) {
        $pdo->prepare("UPDATE projects SET place = ?, highlight = ? WHERE url = 'campana-navidad'")
            ->execute(['La Huesera y Guacas (Santa Rosa de Cabal) · Gingarabá (Chocó)',
                'Queremos bendecir a 25 niños de zonas vulnerables: que ninguno se quede sin su sorpresa de Navidad.']);
        $pdo->prepare("INSERT INTO site_migrations (name) VALUES (?)")->execute(['proyectos_navidad_texto_2026_12']);
    }

    $chk->execute(['proyectos_navidad_portada_2026_12']);
    if ((int)$chk->fetchColumn() === 0) {
        $pdo->exec("UPDATE projects SET image = 'uploads/proyectos/navidad-portada.jpg' WHERE url = 'campana-navidad'");
        $pdo->prepare("INSERT INTO site_migrations (name) VALUES (?)")->execute(['proyectos_navidad_portada_2026_12']);
    }

    $chk->execute(['proyectos_cdt_portada_2026_12']);
    if ((int)$chk->fetchColumn() === 0) {
        $pdo->exec("UPDATE projects SET image = 'uploads/proyectos/cdt-portada.jpg' WHERE url = 'programas#cdt'");
        $pdo->prepare("INSERT INTO site_migrations (name) VALUES (?)")->execute(['proyectos_cdt_portada_2026_12']);
    }

    $chk->execute(['proyectos_talento_portada_2026_12']);
    if ((int)$chk->fetchColumn() === 0) {
        $pdo->exec("UPDATE projects SET image = 'uploads/proyectos/dona-talento-portada.jpg' WHERE url = 'dona-tu-talento'");
        $pdo->prepare("INSERT INTO site_migrations (name) VALUES (?)")->execute(['proyectos_talento_portada_2026_12']);
    }

    // Fotos actuales de las tarjetas (sin desenfoque, decidido el 3/12/2026). Solo cambia las que siguen con una foto anterior.
    $pdo->exec("UPDATE projects SET image = 'uploads/proyectos/navidad-card-v2.jpg' WHERE image IN ('FOTOS BANNERS/FOTO BANNER NAVIDADES SELECCION.png', 'uploads/proyectos/navidad-card.jpg')");
    $pdo->exec("UPDATE projects SET image = 'uploads/proyectos/comedor-portada-v2.jpg' WHERE image IN ('uploads/proyectos/comedor-4106.jpg', 'uploads/proyectos/comedor-card.jpg', 'uploads/proyectos/comedor-portada.jpg')");
    $pdo->exec("UPDATE projects SET image = 'uploads/proyectos/cdt-clase-v2.jpg' WHERE image = 'uploads/proyectos/cdt-clase.jpg'");
    $pdo->exec("UPDATE projects SET image = 'uploads/proyectos/dona-talento.jpg' WHERE image = 'FOTOS BANNERS/CDT_musica_nino_guitarra.png'");
}

/** Proyectos ordenados: en curso y próximos primero; los finalizados siempre al final. */
function get_projects(PDO $pdo): array
{
    try {
        ensure_projects_table($pdo);
        return $pdo->query("SELECT * FROM projects
            ORDER BY CASE status WHEN 'finalizado' THEN 1 ELSE 0 END, sort_order ASC, id ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}

/** Lista de videos de un proyecto (vacía si no tiene). */
function project_videos(array $p): array
{
    $v = json_decode($p['videos'] ?? '', true);
    return is_array($v) ? array_values(array_filter($v, fn($x) => !empty($x['src']))) : [];
}

function project_status(string $status): array
{
    return PROJECT_STATUSES[$status] ?? PROJECT_STATUSES['en_curso'];
}
