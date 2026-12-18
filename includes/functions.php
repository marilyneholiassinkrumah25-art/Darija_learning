<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$active    = 'vocabulary';
$pageTitle = 'Le vocabulaire';

$categories = db()->query(
    'SELECT id, name, emoji FROM categories ORDER BY sort_order'
)->fetchAll();

$categoryId = isset($_GET['cat']) ? (int) $_GET['cat'] : 0;
$search     = trim((string) ($_GET['q'] ?? ''));

$sql    = 'SELECT v.*, c.name AS category_name, c.emoji
           FROM vocabulary v
           JOIN categories c ON c.id = v.category_id
           WHERE 1 = 1';
$params = [];

if ($categoryId > 0) {
    $sql .= ' AND v.category_id = ?';
    $params[] = $categoryId;
}

if ($search !== '') {
    $sql .= ' AND (v.french LIKE ? OR v.latin LIKE ? OR v.arabic LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$sql .= ' ORDER BY c.sort_order, v.id';

$stmt = db()->prepare($sql);
$stmt->execute($params);
$words = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<section class="page-intro">
    <span class="eyebrow">Étape 3</span>
    <h1>Le vocabulaire</h1>
    <p>
        Les mots indispensables du quotidien, classés par thème, avec la prononciation
        et un exemple pour chaque mot. Utilisez la recherche ou filtrez par catégorie.
    </p>
</section>

<form class="vocab-toolbar" method="get" action="vocabulary.php">
    <div class="search-box">
        <span aria-hidden="true">🔎</span>
        <input type="search" name="q" value="<?= e($search) ?>"
               placeholder="Rechercher un mot en français, en darija ou en translittération…"
               aria-label="Rechercher un mot">
    </div>

    <?php if ($categoryId > 0): ?>
        <input type="hidden" name="cat" value="<?= $categoryId ?>">
    <?php endif; ?>

    <button class="btn btn-primary" type="submit">Rechercher</button>

    <?php if ($search !== '' || $categoryId > 0): ?>
        <a class="btn btn-ghost" href="vocabulary.php">Réinitialiser</a>
    <?php endif; ?>
</form>

<div class="category-chips" aria-label="Filtrer par thème">
    <a class="chip<?= $categoryId === 0 ? ' active' : '' ?>" href="vocabulary.php<?= $search !== '' ? '?q=' . urlencode($search) : '' ?>">
        Tous les thèmes
    </a>

    <?php foreach ($categories as $category): ?>
        <?php
        $url = 'vocabulary.php?cat=' . (int) $category['id'];
        if ($search !== '') {
            $url .= '&q=' . urlencode($search);
        }
        ?>
        <a class="chip<?= $categoryId === (int) $category['id'] ? ' active' : '' ?>"
           href="<?= e($url) ?>">
            <span aria-hidden="true"><?= e($category['emoji']) ?></span>
            <?= e($category['name']) ?>
        </a>
    <?php endforeach; ?>
</div>

<p class="result-count">
    <?= count($words) ?> mot<?= count($words) > 1 ? 's' : '' ?>
    <?= $search !== '' ? 'pour « ' . e($search) . ' »' : '' ?>
</p>

<?php if (!$words): ?>

    <section class="empty-state">
        <p class="empty-emoji">🗂️</p>
        <h2>Aucun mot trouvé</h2>
        <p>Essayez un autre mot-clé ou choisissez un autre thème.</p>
        <a class="btn btn-primary" href="vocabulary.php">Voir tout le vocabulaire</a>
    </section>

<?php else: ?>

    <div class="word-grid">
        <?php foreach ($words as $word): ?>
            <article class="word-card">
                <div class="word-category">
                    <span aria-hidden="true"><?= e($word['emoji']) ?></span>
                    <?= e($word['category_name']) ?>
                </div>

                <div class="word-top">
                    <span class="word-ar" lang="ar" dir="rtl"><?= e($word['arabic']) ?></span>
                    <button class="icon-btn" type="button" data-speak="<?= e($word['arabic']) ?>"
                            aria-label="Écouter <?= e($word['french']) ?>">🔊</button>
                </div>

                <p class="word-latin"><?= e($word['latin']) ?></p>
                <p class="word-fr"><?= e($word['french']) ?></p>

                <?php if (!empty($word['example_ar']) || !empty($word['example_fr'])): ?>
                    <div class="word-example">
                        <?php if (!empty($word['example_ar'])): ?>
                            <p lang="ar" dir="rtl"><?= e($word['example_ar']) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($word['example_fr'])): ?>
                            <p><?= e($word['example_fr']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>

<?php endif; ?>

<section class="cta-band cta-soft">
    <div>
        <h2>Le vocabulaire, c'est plus facile en pratiquant.</h2>
        <p>Testez vos connaissances avec un quiz de 5 questions.</p>
    </div>
    <a class="btn btn-primary btn-lg" href="quiz.php">Faire un quiz</a>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>