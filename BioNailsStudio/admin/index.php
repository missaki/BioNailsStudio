<?php
require_once __DIR__ . '/../includes/functions.php';

require_admin();
ensure_leads_course_column();

$adminName = $_SESSION['admin_name'] ?? 'Administrator';

$courseCount = (int) $pdo->query('SELECT COUNT(*) c FROM courses')->fetch()['c'];
$leadCount = (int) $pdo->query('SELECT COUNT(*) c FROM leads')->fetch()['c'];
$newLeadCount = (int) $pdo->query("SELECT COUNT(*) c FROM leads WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch()['c'];
$courseLeadCount = (int) $pdo->query("SELECT COUNT(*) c FROM leads WHERE course IS NOT NULL AND course <> ''")->fetch()['c'];

$recentLeads = $pdo->query('SELECT * FROM leads ORDER BY created_at DESC LIMIT 5')->fetchAll();
$recentCourses = $pdo->query('SELECT * FROM courses ORDER BY sort_order ASC, id ASC LIMIT 5')->fetchAll();
?>
<!doctype html>
<html lang="ro">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard Admin</title>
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
                <a class="active" href="index.php"><span>D</span> Dashboard</a>
                <a href="courses.php"><span>C</span> Cursuri</a>
                <a href="leads.php"><span>I</span> Înscrieri</a>
            </nav>

            <div class="admin-sidebar-footer">
                <a href="../index.php"><span>↗</span> Vezi site-ul</a>
            </div>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar">
                <div>
                    <h1>Dashboard</h1>
                    <p>Privire rapidă asupra cursurilor și cererilor primite.</p>
                </div>
                <div class="admin-user-actions">
                    <span>Bun venit, <?= h($adminName) ?></span>
                    <a class="admin-logout" href="logout.php">Ieșire</a>
                </div>
            </header>

            <section class="admin-stats-grid">
                <article class="admin-stat-card">
                    <span class="admin-stat-icon violet">C</span>
                    <div>
                        <b><?= h($courseCount) ?></b>
                        <p>Cursuri active</p>
                    </div>
                </article>

                <article class="admin-stat-card">
                    <span class="admin-stat-icon pink">I</span>
                    <div>
                        <b><?= h($leadCount) ?></b>
                        <p>Înscrieri total</p>
                    </div>
                </article>

                <article class="admin-stat-card">
                    <span class="admin-stat-icon cyan">N</span>
                    <div>
                        <b><?= h($newLeadCount) ?></b>
                        <p>Înscrieri noi<br><small>ultimele 7 zile</small></p>
                    </div>
                </article>

                <article class="admin-stat-card">
                    <span class="admin-stat-icon green">G</span>
                    <div>
                        <b><?= h($courseLeadCount) ?></b>
                        <p>Înscrieri la curs</p>
                    </div>
                </article>
            </section>

            <section class="admin-panels-grid">
                <article class="admin-panel">
                    <div class="admin-panel-head">
                        <h2>Ultimele înscrieri</h2>
                        <a href="leads.php">Vezi toate</a>
                    </div>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Nume</th>
                                    <th>Email</th>
                                    <th>Curs ales</th>
                                    <th>Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!$recentLeads): ?>
                                    <tr>
                                        <td colspan="4" class="admin-empty">Nu există înscrieri încă.</td>
                                    </tr>
                                <?php endif; ?>

                                <?php foreach ($recentLeads as $lead): ?>
                                    <tr>
                                        <td><?= h($lead['name']) ?></td>
                                        <td><?= h($lead['email']) ?></td>
                                        <td><span class="admin-source-pill"><?= h($lead['course'] ?: '—') ?></span></td>
                                        <td><?= h($lead['created_at']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </article>

                <article class="admin-panel">
                    <div class="admin-panel-head">
                        <h2>Cursuri publicate</h2>
                        <a href="courses.php">Administrează</a>
                    </div>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Curs</th>
                                    <th>Durată</th>
                                    <th>Preț</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentCourses as $course): ?>
                                    <tr>
                                        <td><?= h($course['title']) ?></td>
                                        <td><?= h($course['duration']) ?></td>
                                        <td><b><?= h($course['price']) ?></b></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </article>
            </section>
        </main>
    </body>
</html>
