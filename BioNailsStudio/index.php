<?php
require_once __DIR__ . '/includes/functions.php';

$courses = get_courses();
$msg = $_GET['sent'] ?? '';
?>
<!doctype html>
<html lang="ro">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Bio Nails Studio</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header class="navbar navbar-expand-lg fixed-top nav-dark">
            <div class="container-xl">
                <a class="navbar-brand d-flex align-items-center gap-2 text-white" href="#">
                    <img src="assets/logo.jpg" class="logo" alt="<?= h($nav['brand'])?>">
                    <span>
                        <?= h($nav['brand'])?>
                    </span>
                </a>
                <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
                    <span class="navbar-toggler-icon">
                    </span>
                </button>
                <div id="nav" class="collapse navbar-collapse justify-content-end">
                    <ul class="navbar-nav align-items-lg-center gap-lg-3">
                        <?php foreach ($nav['links'] as $l):?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= h($l['href'])?>">
                                    <?= h($l['label'])?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                        <li>
                            <a class="btn btn-blush" href="#ghid">
                                <?= h($nav['cta'])?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>
        <main>
            <section class="hero-section">
                <img src="assets/hero-glow.png" class="hero-bg" alt="">
                <span class="vertical-label">
                    <?= h($hero['sideLabel'])?>
                </span>
                <img src="assets/bottle-blur.png" class="decor bottle" alt="">
                <img src="assets/product-jar.png" class="decor jar" alt="">
                <img src="assets/hero-hand.png" class="hero-hand" alt="Manichiură Dip Powder">
                <button class="video-bubble" data-bs-toggle="modal" data-bs-target="#videoModal">
                    <img src="assets/video-bubble.png" alt="Prezentare video">
                </button>
                <div class="format-chips">
                    <?php
                    $formatImages = [
                        'online' => 'comp.png',
                        'manicure-for-myself' => '1z.png',
                        'fizic-2-zile' => '2z.png',
                        'fizic-4-zile' => '1w.png',
                    ];
                    ?>

                    <?php foreach ($hero['formats'] as $f): ?>
                        <?php $formatImage = $formatImages[$f['course']] ?? ''; ?>

                        <a href="#curs-<?= slugify($f['course']) ?>">
                            <?php if ($formatImage): ?>
                                <img
                                    src="assets/<?= h($formatImage) ?>"
                                    class="format-chip-icon"
                                    alt=""
                                    aria-hidden="true"
                                >
                            <?php endif; ?>

                            <span><?= h($f['label']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
                <div class="container-fluid hero-content">
                    <h1>
                        <?= h($hero['title'])?>
                    </h1>
                    <div class="hero-bottom">
                        <ul>
                            <?php foreach ($hero['perks'] as $p):?>
                                <li><img src="assets/ifas.png"> <?=h($p)?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <a class="btn btn-hero" href="#cursuri"><img src="assets/Symbol1.png"> <?= h($hero['cta'])?>
                        </a>
                    </div>
                </div>
                <a href="#cursuri" class="scroll-down"><img src="assets/arrow2.png"> </a>
            </section>
            <section id="cursuri" class="courses-section">
                <img src="assets/brush.png" class="decor brush-left" alt="">
                <img src="assets/bottle-blur.png" class="decor bottle-right" alt="">
                <div class="container-xl">
                    <div class="text-center">
                        <span class="badge-pill">Alege formatul potrivit</span>
                        <h2>Compară cursurile disponibile</h2>
                        <p>Găsește varianta perfectă pentru nivelul și obiectivele tale</p>
                    </div>
                    <div class="row g-4 mt-4">
                        <?php foreach ($courses as $i => $c): $features = explode('|', $c['features']);?>
                        <div class="col-md-6 col-lg-3">
                            <article id="curs-<?=slugify($c['title'])?>" class="course-card <?=($i == 1? 'highlight' : '')?>">
                                <?php if ($i == 1):?>
                                    <div class="top-line">
                                    </div>
                                <?php endif; ?>
                                <div class="d-flex justify-content-between gap-2">
                                    <span class="card-icon">✦</span>
                                    <span class="course-badge">
                                        <?= h($c['badge'])?>
                                    </span>
                                </div>
                                <h3>
                                    <?= h($c['title'])?>
                                </h3>
                                <dl>
                                    <div>
                                        <dt>👤 Pentru cine:</dt>
                                        <dd>
                                            <?= h($c['audience'])?>
                                        </dd>
                                    </div>
                                    <div>
                                        <dt>⏱ Durată:</dt>
                                        <dd>
                                            <?= h($c['duration'])?>
                                        </dd>
                                    </div>
                                    <div>
                                        <dt>📄 Format:</dt>
                                        <dd>
                                            <?= h($c['format'])?>
                                        </dd>
                                    </div>
                                </dl>
                                <ul class="features">
                                    <?php foreach ($features as $f):?>
                                        <li>✓ <?= h($f)?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                <div class="price-box">
                                    <?php if (!empty($c['old_price'])):?>
                                        <span class="old-price">
                                            <?= h($c['old_price'])?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="price">
                                        <?= h($c['price'])?>
                                    </span>
                                    <button
                                        type="button"
                                        class="btn <?=($i == 1? 'btn-blush w-100' : 'btn-outline-wine w-100')?> course-details-trigger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#courseDetailsModal"
                                        data-course-index="<?= h($i) ?>"
                                    >Vezi detalii</button>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <section class="benefits-section">
    
            <div class="container-lg">
                <div class="text-center">
                    <span class="badge-pill white">De ce să alegi cursurile mele</span>
                    <h2>Ce primești la final</h2>
                </div>
                <div class="row g-4 mt-5">
    <?php
        $benefitImages = [
            'assets/1poza.png',
            'assets/2poza.png',
            'assets/3poza.png',
            'assets/4poza.png',
            'assets/5poza.png',
            'assets/6poza.png'
        ];
    ?>

    <?php foreach ($benefits as $index => $b): ?>
        <div class="col-sm-6 col-lg-4">
            <article class="benefit-card">

                <span class="benefit-icon">
                    <img 
                        src="<?= h($benefitImages[$index] ?? 'assets/benefit-default.png') ?>" 
                        alt="<?= h($b['title']) ?>"
                        style="width: 28px; height: 28px; object-fit: contain;"
                    >
                </span>

                <h3>
                    <?= h($b['title']) ?>
                </h3>

                <p>
                    <?= h($b['text']) ?>
                </p>

            </article>
        </div>
    <?php endforeach; ?>
</div>
            </div>
            <img src="assets/product-jar.png" class="decor benefit-jar-left" alt="">
            <img src="assets/brush.png" class="decor benefit-brush" alt="">
            <img src="assets/product-jar.png" class="decor benefit-jar-right" alt="">
        </section>
        <section id="despre" class="about-section">
            <img src="assets/nails-fan.png" class="about-fan" alt="">
            <div class="container-xl">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5 position-relative pb-5">
                        <img src="assets/aliona.png" class="aliona" alt="<?= h($about['name'])?>">
                        <div class="stats">
                            <?php foreach ($about['stats'] as $s):?>
                                <div>
                                    <b>
                                        <?= h($s['value'])?>
                                    </b>
                                    <span>
                                        <?= h($s['label'])?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-lg-6 offset-lg-1">
                        <span class="badge-pill dark">
                            <?= h($about['badge'])?>
                        </span>
                        <h2>
                            <?= h($about['name'])?>
                        </h2>
                        <?php foreach ($about['paragraphs'] as $p):?>
                            <p>
                                <?= h($p)?>
                            </p>
                        <?php endforeach; ?>
                        <ul class="about-list">
                            <?php foreach ($about['highlights'] as $hig):?>
                                <li>🏆 <?= h($hig)?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="socials">
                            <a href="#"><img src="assets/insta.png"></a>
                            <a href="#"><img src="assets/tt.png"></a>
                            <a href="#"><img src="assets/yt.png"></a>
                            <a href="#"><img src="assets/face.png"></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="inscriere" class="lead-section">
            <div class="lead-left">
                <img src="assets/nails-fan.png" class="lead-fan" alt="Mostre de culori">
                <div class="lead-logo">
                    <img src="assets/n-letter.png" alt="">
                    <p>
                        <?= h($lead['caption'])?>
                    </p>
                </div>
            </div>
            <div class="lead-right">
                <div class="lead-box">
                    <h2>
                        <?= h($lead['heading'])?>
                    </h2>
                    <?php if ($msg === 'contact'):?>
                        <p class="success">
                            <?= h($lead['success'])?>
                        </p>
                    <?php endif; ?>
                    <form method="post" action="submit_lead.php">
                        <input type="hidden" name="source" value="contact">
                        <input class="input-line" name="name" placeholder="Nume" required minlength="2">
                        <input class="input-line" type="email" name="email" placeholder="E-Mail" required>
                        <input class="input-line" name="phone" placeholder="Telefon" pattern="[0-9+ ]{7,20}">
                        <select class="input-line input-line-select" name="course" id="courseSelect" required>
                            <option value="">Alege formatul cursului</option>
                            <?php foreach ($courses as $courseOption): ?>
                                <option value="<?= h($courseOption['title']) ?>">
                                    <?= h($courseOption['title']) ?> — <?= h($courseOption['price']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-lead" type="submit">Trimite  <img src="assets/Symbol1.png" alt=""></button>
                    </form>
                </div>
            </div>
        </section>
        <section id="testimoniale" class="testimonials-section">
            <img src="assets/brush.png" class="decor test-brush" alt="">
            <img src="assets/product-jar.png" class="decor test-jar" alt="">
            <div class="container-lg">
                <div class="text-center">
                    <span class="badge-pill white">Povești de succes</span>
                    <h2>Ce spun cursantele mele</h2>
                    <p>Rezultate reale de la femei ca tine</p>
                </div>
                <div class="row g-4 mt-4">
                    <?php foreach ($testimonials as $t):?>
                        <div class="col-md-6">
                            <article class="testimonial-card">
                                <?php if ($t['topBadge']):?>
                                    <span class="top-badge">
                                        <?= h($t['topBadge'])?>
                                    </span>
                                <?php endif; ?>
                                <div class="stars">★★★★★</div>
                                <p>
                                    <?= h($t['quote'])?>
                                </p>
                                <div class="avatar">
                                    <span>
                                        <?= h(substr($t['name'],0,1))?>
                                    </span>
                                    <div>
                                        <b>
                                            <?= h($t['name'])?>
                                        </b>
                                        <small>
                                            <?= h($t['course'])?>
                                        </small>
                                    </div>
                                </div>
                                <div class="result">
                                    <?= h($t['result'])?>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="row g-4 gallery mt-5">
                    <div class="col-md-4">
                        <img src="assets/nails-1.png" alt="Manichiură realizată">
                    </div>
                    <div class="col-md-4">
                        <img src="assets/nails-2.png" alt="Manichiură realizată">
                    </div>
                    <div class="col-md-4">
                        <img src="assets/nails-3.png" alt="Manichiură realizată">
                    </div>
                </div>
                <div class="text-center mt-5">
                    <p class="gallery-question">Vrei și tu rezultate ca acestea?</p>
                    <a class="btn btn-wine" href="#cursuri">Alege cursul tău</a>
                </div>
            </div>
        </section>
        <section id="faq" class="faq-section">
            <img src="assets/brush.png" class="decor faq-brush" alt="">
            <img src="assets/bottle-blur.png" class="decor faq-bottle" alt="">
            <div class="container-md">
                <div class="text-center">
                    <span class="badge-pill white">Întrebări frecvente</span>
                    <h2>Ai întrebări? Am răspunsuri</h2>
                </div>
                <div class="accordion mt-5" id="faqAcc">
                    <?php foreach ($faq as $i => $f):?>
                        <div class="accordion-item">
    <h2 class="accordion-header">
        <button 
            class="accordion-button collapsed" 
            type="button"
            data-bs-toggle="collapse" 
            data-bs-target="#faq<?=$i?>"
            aria-expanded="false"
        >
            <?= h($f['q']) ?>
        </button>
    </h2>

    <div 
        id="faq<?=$i?>" 
        class="accordion-collapse collapse" 
        data-bs-parent="#faqAcc"
    >
        <div class="accordion-body">
            <?= h($f['a']) ?>
        </div>
    </div>
</div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <section id="ghid" class="guide-section">
            <div class="container-lg">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                    <span class="guide-badge">
                        <img src="assets/freeic.png" alt="Gratuit" class="guide-badge-icon">
                        Gratuit
                    </span>
                        <h2>Nu știi dacă sistemul Dip Powder este pentru tine?</h2>
                        <p>Descarcă gratuit ghidul care îți răspunde la toate întrebările înainte de a investi într-un curs.</p>
                        <ul>
                            <li>✓ Avantaje vs dezavantaje Dip Powder</li>
                            <li>✓ Top 10 greșeli frecvente ale începătoarelor</li>
                            <li>✓ Ce materiale ai nevoie (lista completă)</li>
                            <li>✓ Cum alegi cursul potrivit pentru tine</li>
                        </ul>
                    </div>
                    <div class="col-lg-6">
                        <div class="guide-card">
                        <div class="pdf-card">
                            <span>
                                <img class="pdf-book-img" src="assets/book.png" alt="Ghid PDF">
                            </span>

                            <b>Ghidul Începătorului în Dip System</b>
                            <small>PDF • 24 pagini • Instant download</small>
                        </div>
                            <?php if ($msg === 'guide'):?>
                                <div class="success">Ghidul este pe drum! <a href="assets/ghid-incepator-dip-system.pdf" download>Descarcă aici</a>
                                </div>
                            <?php endif; ?>
                            <form method="post" action="submit_lead.php">
                                <input type="hidden" name="source" value="guide">
                                <input class="input-soft" name="name" placeholder="Numele tău" required>
                                <input class="input-soft" type="email" name="email" placeholder="Adresa de email" required>
                                <input class="input-soft" name="phone" placeholder="Telefon (opțional)">
                                <button class="btn btn-blush w-100">⬇ Descarcă ghidul gratuit</button>
                            </form>
                            <p class="privacy">! Nu împărtășim datele tale. Doar conținut valoros.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer class="footer">
        <div class="container-xl">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-3">
                        <img src="assets/logo.jpg" class="footer-logo" alt="">
                        <h3>
                            <?= h($nav['brand'])?>
                        </h3>
                    </div>
                    <p>
                        <?= h($footer['tagline'])?>
                    </p>
                    <div class="socials">
                    <a href="#"><img src="assets/insta.png"></a>
                    <a href="#"><img src="assets/tt.png"></a>
                    <a href="#"><img src="assets/yt.png"></a>
                    <a href="#"><img src="assets/face.png"></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h4>Cursuri</h4>
                    <a href="#cursuri">Curs Online</a>
                    <a href="#cursuri">Fizic 4 Zile</a>
                    <a href="#cursuri">Fizic 2 Zile</a>
                    <a href="#cursuri">Manicure for Myself</a>
                </div>
                <div class="col-6 col-lg-2">
                    <h4>Resurse</h4>
                    <a href="#ghid">Ghid Gratuit</a>
                    <a href="#testimoniale">Testimoniale</a>
                    <a href="#faq">FAQ</a>
                    <a href="#despre">Despre mine</a>
                </div>
                <div class="col-lg-4 footer-contact">
                    <h4>Contact</h4>

                    <p>
                        <img src="assets/Sy1.png" alt="Email" class="footer-contact-icon">
                        <?= h($footer['email']) ?>
                    </p>

                    <p>
                        <img src="assets/Sy2.png" alt="Telefon" class="footer-contact-icon">
                        <?= h($footer['phone']) ?>
                    </p>

                    <p>
                        <img src="assets/Sy3.png" alt="Locație" class="footer-contact-icon">
                        <?= h($footer['location']) ?>
                    </p>

                    <a class="btn whatsapp" href="https://wa.me/<?= h($footer['whatsappNumber']) ?>">
                        <img src="assets/what.png" alt="WhatsApp" class="footer-contact-icon">
                        <?= h($footer['whatsapp']) ?>
                    </a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>
                    <?= h($footer['copyright'])?>
                </p>
                <p>
                    <a href="page.php?p=privacy">Politica de confidențialitate</a>
                    <a href="page.php?p=terms">Termeni și condiții</a>
                    <a href="page.php?p=anpc">ANPC</a>
                    <a href="admin/login.php">Admin</a>
                </p>
            </div>
        </div>
    </footer>

    <div class="modal fade course-details-modal" id="courseDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <button class="btn-close course-details-close" data-bs-dismiss="modal" aria-label="Închide"></button>
                <div id="courseDetailsCarousel" class="carousel slide" data-bs-interval="false">
                    <div class="carousel-inner">
                        <?php foreach ($courses as $i => $c): ?>
                            <?php $features = explode('|', $c['features']); ?>
                            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                                <article class="course-details-card">
                                    <div class="course-details-info">
                                        <span class="course-badge"><?= h($c['badge']) ?></span>
                                        <h2><?= h($c['title']) ?></h2>
                                        <p class="course-details-intro">
                                            Acest format este potrivit pentru: <b><?= h($c['audience']) ?></b>.
                                            Ai parte de un curs clar, structurat și orientat spre rezultate reale.
                                        </p>
                                        <div class="course-details-grid">
                                            <div>
                                                <small>Durată</small>
                                                <b><?= h($c['duration']) ?></b>
                                            </div>
                                            <div>
                                                <small>Format</small>
                                                <b><?= h($c['format']) ?></b>
                                            </div>
                                            <div>
                                                <small>Preț</small>
                                                <b><?= h($c['price']) ?></b>
                                            </div>
                                        </div>
                                        <ul class="course-details-list">
                                            <?php foreach ($features as $feature): ?>
                                                <li><?= h($feature) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <button
                                            type="button"
                                            class="btn course-register-btn"
                                            data-course-title="<?= h($c['title']) ?>"
                                        >Vreau să mă înscriu</button>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <button class="carousel-control-prev course-details-control" type="button" data-bs-target="#courseDetailsCarousel" data-bs-slide="prev">
                        <span aria-hidden="true">‹</span>
                        <span class="visually-hidden">Înapoi</span>
                    </button>
                    <button class="carousel-control-next course-details-control" type="button" data-bs-target="#courseDetailsCarousel" data-bs-slide="next">
                        <span aria-hidden="true">›</span>
                        <span class="visually-hidden">Înainte</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="videoModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered video-modal-dialog">
            <div class="modal-content bg-dark video-modal-content">
                <div class="modal-body p-0 position-relative">
                    <button class="btn-close btn-close-white position-absolute end-0 m-3" data-bs-dismiss="modal"></button>
                    <video src="assets/presentation.mp4" controls class="video-player"></video>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="assets/js/main.js"></script>
</body>
</html>
