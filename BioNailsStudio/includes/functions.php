<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';

function get_courses()
{
    global $pdo, $defaultCourses;

    try {
        $rows = $pdo->query('SELECT * FROM courses ORDER BY sort_order ASC, id ASC')->fetchAll();
        return $rows ?: $defaultCourses;
    } catch (Exception $e) {
        return $defaultCourses;
    }
}


function ensure_leads_course_column()
{
    global $pdo;

    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM leads LIKE 'course'");

        if (!$stmt->fetch()) {
            $pdo->exec("ALTER TABLE leads ADD COLUMN course VARCHAR(150) NULL AFTER source");
        }
    } catch (Exception $e) {
        // Dacă baza de date este deja pregătită sau nu permite ALTER, aplicația continuă normal.
    }
}

function is_admin()
{
    return isset($_SESSION['admin_id']);
}

function require_admin()
{
    if (!is_admin()) {
        header('Location: login.php');
        exit;
    }
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function check_csrf()
{
    if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? '')) {
        die('Token invalid.');
    }
}
?>
