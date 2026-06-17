<?php
require_once __DIR__ . '/../includes/functions.php';

require_admin();
ensure_leads_course_column();

if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM leads WHERE id=?')->execute([(int) $_GET['delete']]);

    header('Location: leads.php');
    exit;
}

$source = trim($_GET['source'] ?? '');
$course = trim($_GET['course'] ?? '');
$search = trim($_GET['q'] ?? '');
$params = [];
$where = [];

if ($source !== '') {
    $where[] = 'source = ?';
    $params[] = $source;
}

if ($course !== '') {
    $where[] = 'course = ?';
    $params[] = $course;
}

if ($search !== '') {
    $where[] = '(name LIKE ? OR email LIKE ? OR phone LIKE ? OR course LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

$sql = 'SELECT * FROM leads';

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$leads = $stmt->fetchAll();
$totalLeads = (int) $pdo->query('SELECT COUNT(*) c FROM leads')->fetch()['c'];
$courses = get_courses();
?>
<!doctype html>
<html lang="ro">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Înscrieri Admin</title>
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
                <a href="courses.php"><span>C</span> Cursuri</a>
                <a class="active" href="leads.php"><span>I</span> Înscrieri</a>
            </nav>

            <div class="admin-sidebar-footer">
                <a href="../index.php"><span>↗</span> Vezi site-ul</a>
            </div>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar">
                <div>
                    <h1>Înscrieri</h1>
                    <p>Monitorizează rapid cine s-a înscris și ce format de curs a ales.</p>
                </div>
                <div class="admin-user-actions">
                    <span>Total: <?= h($totalLeads) ?></span>
                    <a class="admin-logout" href="logout.php">Ieșire</a>
                </div>
            </header>

            <section class="admin-filter-card">
                <form method="get" class="admin-filter-form">
                    <input name="q" placeholder="Caută după nume, email, telefon sau curs" value="<?= h($search) ?>">

                    <select name="source">
                        <option value="">Toate sursele</option>
                        <option value="contact" <?= $source === 'contact' ? 'selected' : '' ?>>Înscriere curs</option>
                        <option value="guide" <?= $source === 'guide' ? 'selected' : '' ?>>Ghid gratuit</option>
                    </select>

                    <select name="course">
                        <option value="">Toate cursurile</option>
                        <?php foreach ($courses as $courseOption): ?>
                            <option value="<?= h($courseOption['title']) ?>" <?= $course === $courseOption['title'] ? 'selected' : '' ?>>
                                <?= h($courseOption['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button>Caută</button>
                    <a href="leads.php">Reset</a>
                </form>
            </section>

            <section class="admin-panel admin-wide-panel">
                <div class="admin-panel-head">
                    <h2>Cereri primite</h2>
                    <span><?= h(count($leads)) ?> rezultate</span>
                </div>

                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Nume</th>
                                <th>Email</th>
                                <th>Telefon</th>
                                <th>Curs ales</th>
                                <th>Sursă</th>
                                <th class="text-end">Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$leads): ?>
                                <tr>
                                    <td colspan="7" class="admin-empty">Nu există cereri pentru filtrul ales.</td>
                                </tr>
                            <?php endif; ?>

                            <?php foreach ($leads as $lead): ?>
                                <tr>
                                    <td><?= h($lead['created_at']) ?></td>
                                    <td><b><?= h($lead['name']) ?></b></td>
                                    <td><?= h($lead['email']) ?></td>
                                    <td><?= h($lead['phone']) ?></td>
                                    <td><b><?= h($lead['course'] ?: '—') ?></b></td>
                                    <td><span class="admin-source-pill"><?= h($lead['source']) ?></span></td>
                                    <td class="text-end">
                                        <a class="admin-btn-danger" onclick="return confirm('Ștergi cererea?')" href="leads.php?delete=<?= h($lead['id']) ?>">Șterge</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </body>
</html>
