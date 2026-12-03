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
            'uploads/proyectos/comedor-portada.jpg', 'en_curso', 1]);
        $ins->execute(['Campaña de Navidad 2026', 'Santa Rosa de Cabal, Risaralda',
            'Muy pronto te contamos cómo llevar alegría a los niños esta Navidad', 'campana-navidad',
            'uploads/proyectos/navidad-card.jpg', 'proximamente', 2]);
    }

    // Migración única: el Centro de Desarrollo de Talentos (CDT) también es un proyecto para apadrinar.
    $pdo->exec("CREATE TABLE IF NOT EXISTS site_migrations (name VARCHAR(100) PRIMARY KEY, applied_at DATETIME DEFAULT CURRENT_TIMESTAMP)");
    $chk = $pdo->prepare("SELECT COUNT(*) FROM site_migrations WHERE name = ?");
    $chk->execute(['proyectos_cdt_2026_12']);
    if ((int)$chk->fetchColumn() === 0) {
        $pdo->prepare("INSERT INTO projects (name, place, highlight, url, image, status, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)")
            ->execute(['CDT Móvil: Centro de Desarrollo de Talentos', 'Zonas vulnerables de Santa Rosa de Cabal',
                'Es móvil: llevamos las clases de inglés, arte, música y formación bíblica hasta los barrios más vulnerables, para niños de 6 a 16 años', 'programas#cdt',
                'uploads/proyectos/cdt-clase.jpg', 'en_curso', 1]);
        $pdo->prepare("INSERT INTO site_migrations (name) VALUES (?)")->execute(['proyectos_cdt_2026_12']);
    }

    // Fotos con niños: usar la versión con las caras desenfocadas (solo si sigue la foto original).
    $pdo->exec("UPDATE projects SET image = 'uploads/proyectos/navidad-card.jpg' WHERE image = 'FOTOS BANNERS/FOTO BANNER NAVIDADES SELECCION.png'");
    $pdo->exec("UPDATE projects SET image = 'uploads/proyectos/comedor-portada.jpg' WHERE image IN ('uploads/proyectos/comedor-4106.jpg', 'uploads/proyectos/comedor-card.jpg')");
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

function project_status(string $status): array
{
    return PROJECT_STATUSES[$status] ?? PROJECT_STATUSES['en_curso'];
}
