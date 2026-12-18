<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$user         = require_login();
$userId       = (int) $user['id'];
$stats        = user_stats($userId);
$completedIds = completed_lesson_ids($userId);

/* Prochaine leçon à découvrir */
$stmt = db()->prepare(
    'SELECT l.*, c.name AS category_name, c.emoji
     FROM lessons l
     JOIN categories c ON c.id = l.category_id
     WHERE l.id NOT IN (SELECT lesson_id FROM progress WHERE user_id = ?)
     ORDER BY c.sort_order, l.sort_order
     LIMIT 1'
);
$stmt->execute([$userId]);
$nextLesson = $stmt->fetch() ?: null;

/* Dernières leçons terminées */
$stmt = db()->prepare(
    'SELECT l.id, l.title, p.completed_at, c.emoji
     FROM progress p
     JOIN lessons l ON l.id = p.lesson_id
     JOIN categories c ON c.id = l.category_id
     WHERE p.user_id = ?
     ORDER BY p.completed_at DESC
     LIMIT 4'
);
$stmt->execute([$userId]);
$lastLessons = $stmt->fetchAll();

/* Derniers résultats de quiz */
$stmt = db()->prepare(
    'SELECT r.*, q.title, c.emoji
     FROM quiz_results r
     JOIN quizzes q ON q.id = r.quiz_id
     JOIN categories c ON c.id = q.category_id
     WHERE r.user_id = ?
     ORDER BY r.created_at DESC
     LIMIT 5'
);
$stmt->execute([$userId]);
$recentResults = $stmt->fetchAll();

$active    = 'dashboard';
$pageTitle = 'Tableau de bord';

require __DIR__ . '/includes/header.php';
?>

<section class="dashboard-head">
    <div>
        <span class="eyebrow">Votre espace</span>
        <h1>Bonjour, <?= e($user['full_name']) ?> 👋</h1>
        <p>Voici où vous en êtes dans votre apprentissage du darija.</p>
    </div>
    <a class="btn btn-outline" href="lessons.php">Continuer les leçons</a>
</section>

<div class="stat-grid">
    <article class="stat-card">
        <span class="stat-icon">📘</span>
        <strong><?= (int) $stats['completed'] ?><span>/<?= (int) $stats['total_lessons'] ?></span></strong>
        <p>Leçons terminées</p>
    </article>

    <article class="stat-card">
        <span class="stat-icon">📈</span>
        <strong><?= (int) $stats['percent'] ?><span>%</span></strong>
        <p>Progression globale</p>
    </article>

    <article class="stat-card">
        <span class="stat-icon">🎯</span>
        <strong><?= format_percentage($stats['average']) ?></strong>
        <p>Moyenne aux quiz</p>
    </article>

    <article class="stat-card">
        <span class="stat-icon">✅</span>
        <strong><?= (int) $stats['quiz_count'] ?></strong>
        <p>Quiz réalisés</p>
    </article>
</div>

<div class="progress-panel">
    <div class="progress-panel-text">
        <strong>Votre progression</strong>
        <span><?= (int) $stats['completed'] ?> leçon<?= $stats['completed'] > 1 ? 's' : '' ?> sur <?= (int) $stats['total_lessons'] ?></span>
    </div>
    <div class="progress" role="progressbar" aria-valuenow="<?= (int) $stats['percent'] ?>"
         aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar" style="width: <?= (int) $stats['percent'] ?>%"></div>
    </div>
</div>

<div class="dashboard-grid">
    <section class="panel">
        <div class="panel-head">
            <h2>Prochaine leçon</h2>
            <a class="text-link" href="lessons.php">Toutes les leçons →</a>
        </div>

        <?php if ($nextLesson): ?>
            <article class="next-lesson">
                <span class="next-emoji"><?= e($nextLesson['emoji']) ?></span>
                <div>
                    <span class="eyebrow"><?= e($nextLesson['category_name']) ?></span>
                    <h3><?= e($nextLesson['title']) ?></h3>
                    <p><?= e($nextLesson['description']) ?></p>
                    <div class="lesson-meta">
                        <span class="badge <?= e(level_class($nextLesson['level'])) ?>">
                            <?= e(level_label($nextLesson['level'])) ?>
                        </span>
                        <span>⏱ <?= (int) $nextLesson['duration_min'] ?> min</span>
                    </div>
                    <a class="btn btn-primary" href="lessons.php?id=<?= (int) $nextLesson['id'] ?>">
                        Commencer cette leçon
                    </a>
                </div>
            </article>
        <?php else: ?>
            <div class="empty-state empty-state-sm">
                <p class="empty-emoji">🏆</p>
                <h3>Toutes les leçons sont terminées !</h3>
                <p>Révisez avec un quiz pour consolider vos acquis.</p>
                <a class="btn btn-primary" href="quiz.php">Faire un quiz</a>
            </div>
        <?php endif; ?>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Dernières leçons</h2>
        </div>

        <?php if ($lastLessons): ?>
            <ul class="activity-list">
                <?php foreach ($lastLessons as $lesson): ?>
                    <li>
                        <span class="activity-icon"><?= e($lesson['emoji']) ?></span>
                        <div>
                            <a href="lessons.php?id=<?= (int) $lesson['id'] ?>"><?= e($lesson['title']) ?></a>
                            <small>Terminée le <?= e(format_date($lesson['completed_at'])) ?></small>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="muted">Aucune leçon terminée pour le moment. Votre première leçon vous attend !</p>
            <a class="btn btn-outline" href="lessons.php">Choisir une leçon</a>
        <?php endif; ?>
    </section>
</div>

<section class="panel">
    <div class="panel-head">
        <h2>Derniers résultats de quiz</h2>
        <a class="text-link" href="profile.php">Voir mon profil →</a>
    </div>

    <?php if ($recentResults): ?>
        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Quiz</th>
                        <th scope="col">Score</th>
                        <th scope="col">Résultat</th>
                        <th scope="col">Date</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentResults as $result): ?>
                        <tr>
                            <td><strong><?= e($result['emoji']) ?> <?= e($result['title']) ?></strong></td>
                            <td><?= (int) $result['score'] ?> / <?= (int) $result['total'] ?></td>
                            <td>
                                <span class="badge <?= (float) $result['percentage'] >= 60 ? 'level-beginner' : 'level-inter' ?>">
                                    <?= format_percentage($result['percentage']) ?>
                                </span>
                            </td>
                            <td><?= e(format_date($result['created_at'])) ?></td>
                            <td><a class="text-link" href="quiz.php?id=<?= (int) $result['quiz_id'] ?>">Retenter</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="muted">Vous n'avez pas encore passé de quiz.</p>
        <a class="btn btn-primary" href="quiz.php">Découvrir les quiz</a>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
