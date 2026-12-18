<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$user = current_user();

/* ------------------------------------------------------------------
 *  Marquer une leçon comme terminée
 * ------------------------------------------------------------------ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete_lesson'])) {
    $user = require_login();
    verify_csrf();

    $lessonId = (int) $_POST['complete_lesson'];

    $check = db()->prepare('SELECT id FROM lessons WHERE id = ?');
    $check->execute([$lessonId]);

    if ($check->fetchColumn()) {
        mark_lesson_completed((int) $user['id'], $lessonId);
        flash('success', 'Leçon terminée. Bravo, continuez comme ça !');
    }

    redirect('lessons.php?id=' . $lessonId);
}

$completedIds = $user ? completed_lesson_ids((int) $user['id']) : [];
$stats        = $user ? user_stats((int) $user['id']) : null;
$lessonId     = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$lesson       = null;
$items        = [];
$prevLesson   = null;
$nextLesson   = null;

/* ------------------------------------------------------------------
 *  Détail d'une leçon
 * ------------------------------------------------------------------ */
if ($lessonId > 0) {
    $stmt = db()->prepare(
        'SELECT l.*, c.name AS category_name, c.emoji
         FROM lessons l
         JOIN categories c ON c.id = l.category_id
         WHERE l.id = ?'
    );
    $stmt->execute([$lessonId]);
    $lesson = $stmt->fetch() ?: null;

    if ($lesson) {
        $stmt = db()->prepare(
            'SELECT * FROM lesson_items WHERE lesson_id = ? ORDER BY sort_order, id'
        );
        $stmt->execute([$lessonId]);
        $items = $stmt->fetchAll();

        $stmt = db()->prepare(
            'SELECT id, title FROM lessons
             WHERE category_id = ? AND sort_order < ?
             ORDER BY sort_order DESC LIMIT 1'
        );
        $stmt->execute([$lesson['category_id'], $lesson['sort_order']]);
        $prevLesson = $stmt->fetch() ?: null;

        $stmt = db()->prepare(
            'SELECT id, title FROM lessons
             WHERE category_id = ? AND sort_order > ?
             ORDER BY sort_order ASC LIMIT 1'
        );
        $stmt->execute([$lesson['category_id'], $lesson['sort_order']]);
        $nextLesson = $stmt->fetch() ?: null;
    }
}

$pageTitle = $lesson ? $lesson['title'] : 'Les leçons';
$active    = 'lessons';

require __DIR__ . '/includes/header.php';
?>

<?php if ($lessonId > 0 && !$lesson): ?>

    <section class="empty-state">
        <p class="empty-emoji">🔎</p>
        <h1>Leçon introuvable</h1>
        <p>Cette leçon n'existe pas ou a été supprimée.</p>
        <a class="btn btn-primary" href="lessons.php">Retour aux leçons</a>
    </section>

<?php elseif ($lesson): ?>

    <?php
    $isDone    = in_array((int) $lesson['id'], $completedIds, true);
    $categoryId = (int) $lesson['category_id'];
    ?>

    <nav class="breadcrumb" aria-label="Fil d'Ariane">
        <a href="lessons.php">Leçons</a>
        <span aria-hidden="true">/</span>
        <span><?= e($lesson['category_name']) ?></span>
    </nav>

    <section class="lesson-detail">
        <div class="lesson-detail-head">
            <div>
                <div class="lesson-meta">
                    <span class="badge <?= e(level_class($lesson['level'])) ?>">
                        <?= e(level_label($lesson['level'])) ?>
                    </span>
                    <span>⏱ <?= (int) $lesson['duration_min'] ?> min</span>
                    <span>📚 <?= count($items) ?> expressions</span>
                </div>
                <h1><?= e($lesson['title']) ?></h1>
                <p class="lead"><?= e($lesson['description']) ?></p>
            </div>

            <div class="lesson-detail-action">
                <?php if ($isDone): ?>
                    <span class="status-done status-done-lg">✓ Leçon terminée</span>
                <?php elseif ($user): ?>
                    <form method="post" action="lessons.php?id=<?= (int) $lesson['id'] ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="complete_lesson" value="<?= (int) $lesson['id'] ?>">
                        <button class="btn btn-primary" type="submit">Marquer comme terminée</button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-primary" href="login.php">Se connecter pour progresser</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Expression</th>
                        <th scope="col">Translittération</th>
                        <th scope="col">Français</th>
                        <th scope="col">Exemple</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td class="cell-arabic">
                                <span lang="ar" dir="rtl"><?= e($item['arabic']) ?></span>
                                <button class="icon-btn icon-btn-sm" type="button"
                                        data-speak="<?= e($item['arabic']) ?>"
                                        aria-label="Écouter <?= e($item['french']) ?>">🔊</button>
                            </td>
                            <td class="cell-latin"><?= e($item['latin']) ?></td>
                            <td><strong><?= e($item['french']) ?></strong></td>
                            <td>
                                <?= e($item['example_fr']) ?>
                                <?php if (!empty($item['note'])): ?>
                                    <span class="cell-note"><?= e($item['note']) ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="lesson-nav">
            <?php if ($prevLesson): ?>
                <a class="lesson-nav-link" href="lessons.php?id=<?= (int) $prevLesson['id'] ?>">
                    <span>← Leçon précédente</span>
                    <strong><?= e($prevLesson['title']) ?></strong>
                </a>
            <?php else: ?>
                <span></span>
            <?php endif; ?>

            <?php if ($nextLesson): ?>
                <a class="lesson-nav-link lesson-nav-next" href="lessons.php?id=<?= (int) $nextLesson['id'] ?>">
                    <span>Leçon suivante →</span>
                    <strong><?= e($nextLesson['title']) ?></strong>
                </a>
            <?php endif; ?>
        </div>
    </section>

<?php else: ?>

    <section class="page-intro">
        <span class="eyebrow">Étape 2</span>
        <h1>Les leçons</h1>
        <p>
            Six thèmes, des expressions courtes et des exemples concrets.
            <?php if ($user): ?>
                Marquez chaque leçon comme terminée pour suivre votre progression.
            <?php else: ?>
                <a href="login.php">Connectez-vous</a> pour enregistrer votre progression.
            <?php endif; ?>
        </p>
    </section>

    <?php if ($user && $stats): ?>
        <div class="progress-panel">
            <div class="progress-panel-text">
                <strong><?= $stats['completed'] ?> / <?= $stats['total_lessons'] ?> leçons terminées</strong>
                <span>Progression globale : <?= $stats['percent'] ?> %</span>
            </div>
            <div class="progress" role="progressbar" aria-valuenow="<?= $stats['percent'] ?>"
                 aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar" style="width: <?= $stats['percent'] ?>%"></div>
            </div>
        </div>
    <?php endif; ?>

    <?php
    $rows = db()->query(
        'SELECT l.*, c.name AS category_name, c.description AS category_description, c.emoji,
                (SELECT COUNT(*) FROM lesson_items WHERE lesson_id = l.id) AS item_count
         FROM lessons l
         JOIN categories c ON c.id = l.category_id
         ORDER BY c.sort_order, l.sort_order'
    )->fetchAll();

    $groups = [];
    foreach ($rows as $row) {
        $categoryId = (int) $row['category_id'];

        if (!isset($groups[$categoryId])) {
            $groups[$categoryId] = [
                'name'        => $row['category_name'],
                'description' => $row['category_description'],
                'emoji'       => $row['emoji'],
                'lessons'     => [],
                'completed'   => 0,
            ];
        }

        $groups[$categoryId]['lessons'][] = $row;

        if (in_array((int) $row['id'], $completedIds, true)) {
            $groups[$categoryId]['completed']++;
        }
    }
    ?>

    <?php foreach ($groups as $group): ?>
        <section class="lesson-group">
            <div class="group-head">
                <div class="group-title">
                    <span class="group-emoji"><?= e($group['emoji']) ?></span>
                    <div>
                        <h2><?= e($group['name']) ?></h2>
                        <p><?= e($group['description']) ?></p>
                    </div>
                </div>
                <?php if ($user): ?>
                    <span class="group-progress">
                        <?= $group['completed'] ?>/<?= count($group['lessons']) ?> terminées
                    </span>
                <?php endif; ?>
            </div>

            <div class="lesson-grid">
                <?php foreach ($group['lessons'] as $item): ?>
                    <?php $done = in_array((int) $item['id'], $completedIds, true); ?>
                    <article class="lesson-card<?= $done ? ' is-done' : '' ?>">
                        <div class="lesson-meta">
                            <span class="badge <?= e(level_class($item['level'])) ?>">
                                <?= e(level_label($item['level'])) ?>
                            </span>
                            <span>⏱ <?= (int) $item['duration_min'] ?> min</span>
                        </div>

                        <h3>
                            <a href="lessons.php?id=<?= (int) $item['id'] ?>"><?= e($item['title']) ?></a>
                        </h3>
                        <p><?= e($item['description']) ?></p>

                        <div class="lesson-foot">
                            <span><?= (int) $item['item_count'] ?> expressions</span>
                            <?php if ($done): ?>
                                <span class="status-done">✓ Terminée</span>
                            <?php else: ?>
                                <a class="text-link" href="lessons.php?id=<?= (int) $item['id'] ?>">Ouvrir →</a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>