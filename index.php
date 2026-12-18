<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$active = 'home';
$pageTitle = 'Apprendre le darija marocain';

$stats = db()->query(
    'SELECT
        (SELECT COUNT(*) FROM lessons)     AS lessons,
        (SELECT COUNT(*) FROM vocabulary)  AS words,
        (SELECT COUNT(*) FROM quizzes)     AS quizzes,
        (SELECT COUNT(*) FROM categories)  AS categories'
)->fetch();

$sampleWords = db()->query(
    'SELECT arabic, latin, french
     FROM vocabulary
     ORDER BY RAND()
     LIMIT 6'
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <span class="eyebrow">🇲🇦 Langue & culture marocaines</span>
        <h1>Apprenez le <span class="gradient-text">darija</span>, simplement.</h1>
        <p class="hero-lead">
            Des leçons courtes, du vocabulaire du quotidien et des quiz interactifs
            pour comprendre et parler le dialecte marocain, même en partant de zéro.
        </p>
        <div class="hero-actions">
            <a class="btn btn-primary btn-lg" href="lessons.php">Commencer les leçons</a>
            <?php if (is_logged_in()): ?>
                <a class="btn btn-outline btn-lg" href="dashboard.php">Mon tableau de bord</a>
            <?php else: ?>
                <a class="btn btn-outline btn-lg" href="register.php">Créer un compte gratuit</a>
            <?php endif; ?>
        </div>
        <div class="hero-stats">
            <div><strong><?= (int) $stats['lessons'] ?></strong><span>leçons</span></div>
            <div><strong><?= (int) $stats['words'] ?></strong><span>mots</span></div>
            <div><strong><?= (int) $stats['quizzes'] ?></strong><span>quiz</span></div>
            <div><strong><?= (int) $stats['categories'] ?></strong><span>thèmes</span></div>
        </div>
    </div>

    <div class="hero-card" aria-hidden="true">
        <div class="hero-card-top">
            <span class="dot"></span><span class="dot"></span><span class="dot"></span>
            <span class="hero-card-label">Mot du jour</span>
        </div>
        <p class="hero-arabic" lang="ar" dir="rtl">السلام عليكم</p>
        <p class="hero-latin">salam 3likom</p>
        <p class="hero-french">Bonjour — que la paix soit sur vous.</p>
        <div class="hero-card-line"></div>
        <p class="hero-tip">💡 On répond : <strong>وعليكم السلام</strong> (wa 3likom salam).</p>
        <button class="btn btn-soft btn-sm" type="button" data-speak="السلام عليكم">
            🔊 Écouter la prononciation
        </button>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <span class="eyebrow">Comment ça marche</span>
        <h2>Un parcours simple et progressif</h2>
        <p>Quatre étapes pour passer de la découverte à la conversation.</p>
    </div>

    <div class="feature-grid">
        <article class="feature-card">
            <span class="feature-icon">🔤</span>
            <h3>L'alphabet</h3>
            <p>Les 28 lettres arabes avec leur nom, leur son et un exemple prononcé.</p>
            <a href="alphabet.php" class="text-link">Découvrir l'alphabet →</a>
        </article>

        <article class="feature-card">
            <span class="feature-icon">📘</span>
            <h3>Des leçons courtes</h3>
            <p>Six thèmes de la vie quotidienne, avec des expressions prêtes à réutiliser.</p>
            <a href="lessons.php" class="text-link">Voir les leçons →</a>
        </article>

        <article class="feature-card">
            <span class="feature-icon">🗂️</span>
            <h3>Le vocabulaire</h3>
            <p>Les mots essentiels, classés par thème, avec translittération et exemples.</p>
            <a href="vocabulary.php" class="text-link">Explorer les mots →</a>
        </article>

        <article class="feature-card">
            <span class="feature-icon">🎯</span>
            <h3>Des quiz</h3>
            <p>Testez vos acquis, obtenez votre score et suivez votre progression.</p>
            <a href="quiz.php" class="text-link">Lancer un quiz →</a>
        </article>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <span class="eyebrow">Un avant-goût</span>
        <h2>Quelques mots à connaître</h2>
        <p>Des expressions entendues chaque jour au Maroc.</p>
    </div>

    <div class="word-grid">
        <?php foreach ($sampleWords as $word): ?>
            <article class="word-card">
                <div class="word-top">
                    <span class="word-ar" lang="ar" dir="rtl"><?= e($word['arabic']) ?></span>
                    <button class="icon-btn" type="button" data-speak="<?= e($word['arabic']) ?>"
                            aria-label="Écouter <?= e($word['french']) ?>">🔊</button>
                </div>
                <p class="word-latin"><?= e($word['latin']) ?></p>
                <p class="word-fr"><?= e($word['french']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="center">
        <a class="btn btn-outline" href="vocabulary.php">Voir tout le vocabulaire</a>
    </div>
</section>

<section class="cta-band">
    <div>
        <h2>Prêt à dire votre premier mot ?</h2>
        <p>Créez un compte gratuit pour enregistrer votre progression et vos résultats.</p>
    </div>
    <?php if (is_logged_in()): ?>
        <a class="btn btn-light btn-lg" href="dashboard.php">Continuer mon parcours</a>
    <?php else: ?>
        <a class="btn btn-light btn-lg" href="register.php">Je m'inscris</a>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>