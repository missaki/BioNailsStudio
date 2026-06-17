<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

ensure_leads_course_column();

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$source = trim($_POST['source'] ?? 'contact');
$course = trim($_POST['course'] ?? '');

if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Date invalide. Verifică numele și emailul.');
}

if ($source === 'contact' && $course === '') {
    die('Alege formatul cursului dorit.');
}

if ($phone && !preg_match('/^[0-9+ ]{7,20}$/', $phone)) {
    die('Telefon invalid.');
}

$stmt = $pdo->prepare('INSERT INTO leads(name,email,phone,source,course,created_at) VALUES(?,?,?,?,?,NOW())');
$stmt->execute([$name, $email, $phone, $source, $course]);

header('Location: index.php?sent=' . urlencode($source) . '#' . ($source === 'guide' ? 'ghid' : 'inscriere'));
exit;
?>
