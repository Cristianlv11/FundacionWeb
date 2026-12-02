<?php
session_start();
require '../includes/db.php';
require '../includes/projects.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

ensure_projects_table($pdo);
$flash = '';

function pa_upload_image(): ?string
{
    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || !@getimagesize($_FILES['image']['tmp_name'])) {
        return null;
    }
    $dir = __DIR__ . '/../uploads/proyectos/';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $name = time() . '_' . preg_replace('/[^a-z0-9_-]+/i', '-', pathinfo($_FILES['image']['name'], PATHINFO_FILENAME)) . '.' . $ext;
    return move_uploaded_file($_FILES['image']['tmp_name'], $dir . $name) ? 'uploads/proyectos/' . $name : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $status = array_key_exists($_POST['status'] ?? '', PROJECT_STATUSES) ? $_POST['status'] : 'en_curso';
    $fields = [
        trim($_POST['name'] ?? ''),
        trim($_POST['place'] ?? ''),
        trim($_POST['highlight'] ?? ''),
        trim(ltrim($_POST['url'] ?? '', '/')),
        $status,
        (int)($_POST['sort_order'] ?? 0),
    ];
    if ($action === 'save' && $fields[0] !== '') {
        $img = pa_upload_image();
        $sql = "UPDATE projects SET name = ?, place = ?, highlight = ?, url = ?, status = ?, sort_order = ?" . ($img ? ", image = ?" : "") . " WHERE id = ?";
        $params = $fields;
        if ($img) { $params[] = $img; }
        $params[] = (int)$_POST['id'];
        $pdo->prepare($sql)->execute($params);
        $flash = 'Proyecto guardado.';
    } elseif ($action === 'add' && $fields[0] !== '') {
        $params = $fields;
        $params[] = pa_upload_image() ?? '';
        $pdo->prepare("INSERT INTO projects (name, place, highlight, url, status, sort_order, image) VALUES (?, ?, ?, ?, ?, ?, ?)")->execute($params);
        $flash = 'Proyecto agregado.';
    } elseif ($action === 'delete') {
        $pdo->prepare("DELETE FROM projects WHERE id = ?")->execute([(int)$_POST['id']]);
        $flash = 'Proyecto eliminado.';
    }
}

$projects = $pdo->query("SELECT * FROM projects ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
$count_nuevos = 0;
try {
    $count_nuevos = (int)$pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'nuevo'")->fetchColumn();
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyectos Activos | Panel ADN de Amor</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #EA5A00;
            --primary-dark: #cc4e00;
            --secondary: #00103E;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-light: #e2e8f0;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --header-bg: #ffffff;
        }

        body.dark-mode {
            --bg-body: #090d16;
            --bg-card: #131b2e;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-light: #1e293b;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5);
            --header-bg: #0f172a;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-body); color: var(--text-main); line-height: 1.5; }
        
        .top-navbar {
            background-color: var(--header-bg);
            border-bottom: 1px solid var(--border-light);
            padding: 0 2rem;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo-area { display: flex; align-items: center; gap: 1.5rem; }
        .logo-area img { height: 40px; }
        .logo-divider { width: 1px; height: 30px; background: var(--border-light); }
        .page-selector { display: flex; align-items: center; gap: 0.5rem; }
        .page-tab {
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s;
            cursor: pointer;
        }
        .page-tab:hover, .page-tab.active {
            background: rgba(234, 90, 0, 0.1);
            color: var(--primary);
        }
        .user-actions { display: flex; align-items: center; gap: 1rem; }
        .btn-icon {
            background: transparent;
            border: 1px solid var(--border-light);
            color: var(--text-muted);
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-outline {
            border: 1px solid var(--border-light);
            background: transparent;
            color: var(--text-main);
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
        }
        .btn-logout { color: #ef4444; border-color: rgba(239, 68, 68, 0.3); }

        .main-content { max-width: 1200px; margin: 2rem auto; padding: 0 1.5rem; }
        .header-title { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; }
        .header-title h1 { font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 700; }
        .header-title p { color: var(--text-muted); font-size: 0.95rem; }

        .filters-bar {
            display: flex;
            gap: 0.5rem;
            background: var(--bg-card);
            padding: 0.5rem;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 0.4rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-muted);
            transition: all 0.2s;
        }
        .filter-btn.active, .filter-btn:hover {
            background: var(--primary);
            color: white;
        }

        .messages-list { display: flex; flex-direction: column; gap: 1rem; }
        .message-card {
            background: var(--bg-card);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .message-card:hover { transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0,0,0,0.06); }
        .message-card.status-nuevo { border-left: 5px solid var(--primary); }
        .message-card.status-atendido { border-left: 5px solid #10b981; }

        .card-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.8rem; }
        .sender-info h3 { font-size: 1.15rem; font-weight: 600; color: var(--text-main); margin-bottom: 0.2rem; }
        .sender-meta { display: flex; gap: 1rem; color: var(--text-muted); font-size: 0.85rem; flex-wrap: wrap; }
        .sender-meta a { color: var(--primary); text-decoration: none; }
        
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-contacto { background: rgba(0, 16, 62, 0.1); color: var(--secondary); }
        body.dark-mode .badge-contacto { background: rgba(255, 255, 255, 0.1); color: #93c5fd; }
        .badge-apadrinar { background: rgba(234, 90, 0, 0.15); color: var(--primary); }
        .badge-empresa { background: rgba(0, 80, 133, 0.15); color: #005085; }
        body.dark-mode .badge-empresa { background: rgba(56, 189, 248, 0.2); color: #38bdf8; }
        .badge-practicas { background: rgba(16, 185, 129, 0.15); color: #059669; }
        body.dark-mode .badge-practicas { background: rgba(52, 211, 153, 0.2); color: #34d399; }
        .badge-voluntario { background: rgba(245, 158, 11, 0.15); color: #d97706; }
        body.dark-mode .badge-voluntario { background: rgba(245, 158, 11, 0.25); color: #fbbf24; }

        .card-body {
            background: var(--bg-body);
            border-radius: 8px;
            padding: 1rem 1.25rem;
            margin: 1rem 0;
            font-size: 0.95rem;
            line-height: 1.6;
            color: var(--text-main);
            white-space: pre-wrap;
        }

        .card-actions { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; font-size: 0.85rem; }
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            border: 1px solid var(--border-light);
            background: var(--bg-card);
            color: var(--text-main);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-action:hover { border-color: var(--primary); color: var(--primary); }
        .btn-whatsapp { color: #16a34a; border-color: rgba(22, 163, 74, 0.3); }
        .btn-whatsapp:hover { background: rgba(22, 163, 74, 0.1); color: #16a34a; }
        .btn-delete { color: #ef4444; border-color: rgba(239, 68, 68, 0.3); }
        .btn-delete:hover { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

        .empty-state { text-align: center; padding: 4rem 1rem; background: var(--bg-card); border-radius: 12px; border: 1px solid var(--border-light); }
        .empty-state i { font-size: 3.5rem; color: var(--text-muted); margin-bottom: 1rem; }

        .pa-flash { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; padding: 0.8rem 1rem; border-radius: 10px; margin-bottom: 1.2rem; font-weight: 600; }
        .pa-card { background: var(--bg-card); border: 1px solid var(--border-light); border-radius: 14px; box-shadow: var(--card-shadow); padding: 1.2rem; margin-bottom: 1.2rem; display: grid; grid-template-columns: 220px 1fr; gap: 1.4rem; }
        .pa-new { grid-template-columns: 1fr; border-style: dashed; }
        .pa-new h2 { font-family: 'Outfit', sans-serif; font-size: 1.2rem; margin-bottom: 0.6rem; }
        .pa-thumb { position: relative; border-radius: 10px; overflow: hidden; background: var(--border-light); aspect-ratio: 4 / 3; }
        .pa-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .pa-pill { position: absolute; top: 8px; right: 8px; color: #fff; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; padding: 4px 10px; border-radius: 20px; }
        .pa-fields { display: flex; flex-direction: column; gap: 0.7rem; }
        .pa-row { display: flex; gap: 0.8rem; flex-wrap: wrap; }
        .pa-grow { flex: 1 1 220px; }
        .pa-fields label { display: flex; flex-direction: column; gap: 0.3rem; font-size: 0.8rem; font-weight: 600; color: var(--text-muted); }
        .pa-fields input, .pa-fields select { padding: 0.55rem 0.7rem; border: 1px solid var(--border-light); border-radius: 8px; font-size: 0.95rem; background: var(--bg-body); color: var(--text-main); font-family: inherit; }
        .pa-actions { display: flex; gap: 0.6rem; align-items: center; flex-wrap: wrap; margin-top: 0.3rem; }
        .pa-btn { background: var(--primary); color: #fff; border: none; padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .pa-link { color: var(--secondary); font-weight: 600; text-decoration: none; font-size: 0.9rem; }
        body.dark-mode .pa-link { color: #93c5fd; }
        .pa-del { margin-left: auto; background: none; border: 1px solid rgba(239, 68, 68, 0.35); color: #ef4444; padding: 0.5rem 0.9rem; border-radius: 8px; cursor: pointer; }
        .pa-hint { color: var(--text-muted); font-size: 0.85rem; }
        @media (max-width: 760px) { .pa-card { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-mode');
        }
    </script>

    <header class="top-navbar">
        <div class="logo-area">
            <img src="../LOGO Y VISUAL WEB BOTONES/logo ADN_de_Amor_color_rectangulo.png" alt="ADN de Amor">
            <div class="logo-divider"></div>
            <div class="page-selector">
                <a href="dashboard.php#inicio" class="page-tab">Inicio</a>
                <a href="dashboard.php#nosotros" class="page-tab">Quiénes Somos</a>
                <a href="dashboard.php#programas" class="page-tab">Qué Hacemos</a>
                <a href="dashboard.php#apadrinar" class="page-tab">Qué Puedes Hacer</a>
                <a href="productos.php" class="page-tab"><i class="fas fa-store"></i> Gestionar Tienda</a>
                <a href="eventos.php" class="page-tab"><i class="fas fa-calendar-alt"></i> Charlas y Eventos</a>
                <a href="proyectos.php" class="page-tab active"><i class="fas fa-hands-holding-child"></i> Proyectos</a>
                <a href="mensajes.php" class="page-tab" style="border-left: 1px solid var(--border-light); margin-left: 10px; padding-left: 15px;">
                    <i class="fas fa-inbox"></i> Formularios Recibidos
                    <?php if ($count_nuevos > 0): ?>
                        <span style="background: var(--primary); color: white; border-radius: 10px; padding: 2px 7px; font-size: 0.75rem; margin-left: 4px;"><?= $count_nuevos ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
        <div class="user-actions">
            <button class="btn-icon" id="darkModeToggle" title="Cambiar Tema">
                <i class="fas fa-moon"></i>
            </button>
            <a href="/" target="_blank" class="btn-outline"><i class="fas fa-globe"></i> Ver Web</a>
            <a href="logout.php" class="btn-outline btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</a>
        </div>
    </header>

    <main class="main-content">
        <div class="header-title">
            <div>
                <h1><i class="fas fa-hands-holding-child"></i> Proyectos Activos</h1>
                <p>Lo que cambies aquí se ve de inmediato en <a href="/proyectos-activos" target="_blank">/proyectos-activos</a>. Los proyectos <strong>finalizados</strong> se siguen mostrando al final de la página.</p>
            </div>
        </div>

        <?php if ($flash): ?>
            <div class="pa-flash"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($flash) ?></div>
        <?php endif; ?>

        <?php foreach ($projects as $p): $st = project_status($p['status']); ?>
            <form method="POST" enctype="multipart/form-data" class="pa-card">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <div class="pa-thumb">
                    <?php if ($p['image']): ?><img src="../<?= htmlspecialchars($p['image']) ?>" alt=""><?php endif; ?>
                    <span class="pa-pill" style="background: <?= $st['color'] ?>;"><?= htmlspecialchars($st['label']) ?></span>
                </div>
                <div class="pa-fields">
                    <div class="pa-row">
                        <label class="pa-grow">Nombre del proyecto<input name="name" value="<?= htmlspecialchars($p['name']) ?>" required></label>
                        <label>Estado
                            <select name="status">
                                <?php foreach (PROJECT_STATUSES as $k => $s): ?>
                                    <option value="<?= $k ?>" <?= $p['status'] === $k ? 'selected' : '' ?>><?= $s['label'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                    <div class="pa-row">
                        <label class="pa-grow">Lugar<input name="place" value="<?= htmlspecialchars($p['place']) ?>"></label>
                        <label>Orden<input name="sort_order" type="number" value="<?= (int)$p['sort_order'] ?>" style="width: 90px;"></label>
                    </div>
                    <label>Frase corta o cifra<input name="highlight" value="<?= htmlspecialchars($p['highlight']) ?>"></label>
                    <div class="pa-row">
                        <label class="pa-grow">Página del proyecto (dirección)<input name="url" value="<?= htmlspecialchars($p['url']) ?>" placeholder="comedor-solidario"></label>
                        <label class="pa-grow">Cambiar foto<input type="file" name="image" accept="image/*"></label>
                    </div>
                    <div class="pa-actions">
                        <button type="submit" class="pa-btn"><i class="fas fa-save"></i> Guardar</button>
                        <a class="pa-link" href="/<?= htmlspecialchars($p['url']) ?>" target="_blank"><i class="fas fa-up-right-from-square"></i> Ver página</a>
                        <button type="submit" name="action" value="delete" class="pa-del" onclick="return confirm('¿Eliminar este proyecto de la lista? Si ya terminó, mejor márcalo como Finalizado.');"><i class="fas fa-trash-alt"></i> Eliminar</button>
                    </div>
                </div>
            </form>
        <?php endforeach; ?>

        <form method="POST" enctype="multipart/form-data" class="pa-card pa-new">
            <input type="hidden" name="action" value="add">
            <div class="pa-fields">
                <h2><i class="fas fa-plus-circle"></i> Agregar proyecto</h2>
                <div class="pa-row">
                    <label class="pa-grow">Nombre del proyecto<input name="name" required></label>
                    <label>Estado
                        <select name="status">
                            <?php foreach (PROJECT_STATUSES as $k => $s): ?><option value="<?= $k ?>"><?= $s['label'] ?></option><?php endforeach; ?>
                        </select>
                    </label>
                </div>
                <div class="pa-row">
                    <label class="pa-grow">Lugar<input name="place" value="Santa Rosa de Cabal, Risaralda"></label>
                    <label>Orden<input name="sort_order" type="number" value="<?= count($projects) + 1 ?>" style="width: 90px;"></label>
                </div>
                <label>Frase corta o cifra<input name="highlight"></label>
                <div class="pa-row">
                    <label class="pa-grow">Página del proyecto (dirección)<input name="url" placeholder="nombre-del-proyecto"></label>
                    <label class="pa-grow">Foto<input type="file" name="image" accept="image/*"></label>
                </div>
                <p class="pa-hint">Para la página del proyecto se copia la plantilla de <em>comedor-solidario.php</em> con los textos nuevos (lo hace el programador).</p>
                <div class="pa-actions"><button type="submit" class="pa-btn"><i class="fas fa-plus"></i> Agregar</button></div>
            </div>
        </form>
    </main>

    <script>
        const darkModeBtn = document.getElementById('darkModeToggle');
        darkModeBtn.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            const isDark = document.body.classList.contains('dark-mode');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            darkModeBtn.innerHTML = isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
        });

        if (document.body.classList.contains('dark-mode')) {
            darkModeBtn.innerHTML = '<i class="fas fa-sun"></i>';
        }
    </script>
</body>
</html>
