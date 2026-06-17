<?php
require_once __DIR__ . '/../includes/functions.php';

require_admin();

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM courses WHERE id=?');
    $stmt->execute([(int) $_GET['delete']]);

    header('Location: courses.php');
    exit;
}

$courses = $pdo->query('SELECT * FROM courses ORDER BY sort_order ASC, id ASC')->fetchAll();
?>
<!doctype html>
<html lang="ro">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Cursuri Admin</title>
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
                    <h1>Cursuri</h1>
                    <p>Adaugă, editează sau șterge cursurile afișate pe site.</p>
                </div>
                <div class="admin-user-actions">
                    <a class="admin-action-primary" href="course_form.php">+ Adaugă curs</a>
                    <a class="admin-logout" href="logout.php">Ieșire</a>
                </div>
            </header>

            <section class="admin-panel admin-wide-panel">
                <div class="admin-panel-head">
                    <h2>Lista cursurilor</h2>
                    <span><?= h(count($courses)) ?> cursuri</span>
                </div>

                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Ordine</th>
                                <th>Titlu</th>
                                <th>Badge</th>
                                <th>Durată</th>
                                <th>Format</th>
                                <th>Preț</th>
                                <th class="text-end">Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td><?= h($course['sort_order']) ?></td>
                                    <td><b><?= h($course['title']) ?></b></td>
                                    <td><span class="admin-source-pill"><?= h($course['badge']) ?></span></td>
                                    <td><?= h($course['duration']) ?></td>
                                    <td><?= h($course['format']) ?></td>
                                    <td><b><?= h($course['price']) ?></b></td>
                                    <td class="text-end">
                                        <a class="admin-btn-soft" href="course_form.php?id=<?= h($course['id']) ?>">Edit</a>
                                        <a class="admin-btn-danger" onclick="return confirm('Ștergi cursul?')" href="courses.php?delete=<?= h($course['id']) ?>">Șterge</a>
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
