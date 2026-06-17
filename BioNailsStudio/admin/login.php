<?php
require_once __DIR__ . '/../includes/functions.php';

if (is_admin()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === 'admin') {
        $email = 'admin@bionails.local';
    }

    $stmt = $pdo->prepare('SELECT * FROM admins WHERE email=? LIMIT 1');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];

        header('Location: index.php');
        exit;
    }

    $error = 'Datele introduse nu sunt corecte.';
}
?>
<!doctype html>
<html lang="ro">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../style.css">
    </head>
    <body class="admin-login-body">
        <main class="admin-login-screen">
            <section class="admin-login-info">
                <span class="admin-login-line"></span>
                <h1>Bio Nails Studio</h1>
                <p>Panou de administrare pentru cursuri, cereri și conținutul principal al site-ului.</p>
                <a href="../index.php">← Înapoi la site</a>
            </section>

            <section class="admin-login-card">
                <span class="admin-login-avatar">N</span>
                <h2>Aliona Guțuțui</h2>
                <p>Panou de Administrare</p>

                <?php if ($error): ?>
                    <div class="admin-alert">
                        <?= h($error) ?>
                    </div>
                <?php endif; ?>

                <form method="post" class="admin-form">
                    <label>Email sau admin</label>
                    <input name="email" type="text" required value="admin@bionails.local">

                    <label>Parolă</label>
                    <input name="password" type="password" required placeholder="admin123">

                    <button type="submit">Intră în panou</button>
                </form>
            </section>
        </main>
    </body>
</html>
