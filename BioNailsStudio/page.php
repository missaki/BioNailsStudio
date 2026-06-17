<?php
require_once __DIR__ . '/includes/functions.php';

$p = $_GET['p'] ?? 'privacy';

$pages = [
    'privacy' => [
        'title' => 'Politica de confidențialitate',
        'body' => 'Bio Nails Studio colectează prin formulare nume, email și telefon doar pentru contactarea persoanelor interesate de cursuri. Datele nu sunt vândute către terți. Utilizatorul poate solicita ștergerea sau modificarea datelor.',
    ],
    'terms' => [
        'title' => 'Termeni și condiții',
        'body' => 'Prin utilizarea site-ului și trimiterea unei cereri de înscriere, utilizatorul acceptă să fie contactat pentru detalii despre cursuri. Prețurile și ofertele pot fi actualizate.',
    ],
    'anpc' => [
        'title' => 'ANPC — Protecția Consumatorilor',
        'body' => 'Pentru soluționarea alternativă a litigiilor, consumatorii pot apela la Autoritatea Națională pentru Protecția Consumatorilor.',
    ],
];

$page = $pages[$p] ?? $pages['privacy'];
?>
<!doctype html>
<html lang="ro">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            <?= h($page['title'])?>
        </title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="page-wrapper">
            <div class="container">
                <a href="index.php" class="btn btn-outline-wine mb-4">← Înapoi</a>
                <div class="admin-card">
                    <h1 class="font-serif">
                        <?= h($page['title'])?>
                    </h1>
                    <p class="mt-4 fs-5 lh-lg">
                        <?= h($page['body'])?>
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>
