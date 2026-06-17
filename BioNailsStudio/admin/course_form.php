<?php
require_once __DIR__ . '/../includes/functions.php';

require_admin();

$id = (int) ($_GET['id'] ?? 0);

$c = [
    'title' => '',
    'badge' => '',
    'audience' => '',
    'duration' => '',
    'format' => '',
    'features' => '',
    'old_price' => '',
    'price' => '',
    'link' => '#ghid',
    'sort_order' => 0,
];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM courses WHERE id=?');
    $stmt->execute([$id]);
    $c = $stmt->fetch() ?: $c;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        trim($_POST['title']),
        trim($_POST['badge']),
        trim($_POST['audience']),
        trim($_POST['duration']),
        trim($_POST['format']),
        trim($_POST['features']),
        trim($_POST['old_price']),
        trim($_POST['price']),
        trim($_POST['link']),
        (int) $_POST['sort_order'],
    ];

    if ($id) {
        $data[] = $id;
        $sql = 'UPDATE courses SET title=?,badge=?,audience=?,duration=?,format=?,features=?,old_price=?,price=?,link=?,sort_order=? WHERE id=?';
    } else {
        $sql = 'INSERT INTO courses(title,badge,audience,duration,format,features,old_price,price,link,sort_order) VALUES(?,?,?,?,?,?,?,?,?,?)';
    }

    $pdo->prepare($sql)->execute($data);

    header('Location: courses.php');
    exit;
}
?>
<!doctype html>
<html lang="ro">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= $id ? 'Editare' : 'Adăugare' ?> curs</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../style.css">
    </head>
    <body class="admin-shell-body">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <span class="admin-brand-mark">N</span>
                <div>
                    <b>Admin</b>
                    <small>Bio Nails Studio</small>
                </div>
            </div>

            <nav class="admin-menu">
                <a href="index.php"><span>D</span> Dashboard</a>
                <a class="active" href="courses.php"><span>C</span> Cursuri</a>
                <a href="leads.php"><span>I</span> Înscrieri</a>
            </nav>

            <div class="admin-sidebar-footer">
                <a href="../index.php"><span>↗</span> Vezi site-ul</a>
            </div>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar">
                <div>
                    <h1><?= $id ? 'Editare curs' : 'Adăugare curs' ?></h1>
                    <p>Completează detaliile cursului exact cum trebuie să apară pe site.</p>
                </div>
                <div class="admin-user-actions">
                    <a class="admin-logout" href="courses.php">Înapoi</a>
                    <a class="admin-logout" href="logout.php">Ieșire</a>
                </div>
            </header>

            <section class="admin-panel admin-wide-panel">
                <form method="post" class="admin-course-form">
                    <div class="admin-form-section">
                        <h2>Informații principale</h2>
                        <div class="admin-form-grid">
                            <label>
                                Titlu curs
                                <input name="title" value="<?= h($c['title']) ?>" required placeholder="Ex: Online">
                            </label>

                            <label>
                                Badge
                                <input name="badge" value="<?= h($c['badge']) ?>" placeholder="Ex: Cel mai popular">
                            </label>

                            <label>
                                Pentru cine
                                <input name="audience" value="<?= h($c['audience']) ?>" placeholder="Ex: Înveți de oriunde">
                            </label>

                            <label>
                                Durată
                                <input name="duration" value="<?= h($c['duration']) ?>" placeholder="Ex: 2 zile">
                            </label>

                            <label>
                                Format
                                <input name="format" value="<?= h($c['format']) ?>" placeholder="Ex: Practică intensivă">
                            </label>

                            <label>
                                Ordine
                                <input type="number" name="sort_order" value="<?= h($c['sort_order']) ?>">
                            </label>
                        </div>
                    </div>

                    <div class="admin-form-section">
                        <h2>Preț și conținut</h2>
                        <div class="admin-form-grid compact">
                            <label>
                                Preț vechi
                                <input name="old_price" value="<?= h($c['old_price']) ?>" placeholder="Ex: 350 €">
                            </label>

                            <label>
                                Preț actual
                                <input name="price" value="<?= h($c['price']) ?>" required placeholder="Ex: 249 €">
                            </label>

                            <label>
                                Link buton
                                <input name="link" value="<?= h($c['link']) ?>" placeholder="#ghid">
                            </label>
                        </div>

                        <label class="admin-full-label">
                            Beneficii / features, separate prin semnul |
                            <textarea name="features" rows="4" placeholder="Beneficiu 1|Beneficiu 2|Beneficiu 3"><?= h($c['features']) ?></textarea>
                        </label>
                    </div>

                    <div class="admin-form-actions">
                        <button type="submit">Salvează cursul</button>
                        <a href="courses.php">Anulează</a>
                    </div>
                </form>
            </section>
        </main>
    </body>
</html>
