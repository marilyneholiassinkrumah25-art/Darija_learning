<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$active   = 'quiz';
$user     = current_user();
$quizId   = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$quiz     = null;
$questions = [];
$result   = null;
$answers  = [];
$optionKeys = ['a', 'b', 'c', 'd'];

/* ------------------------------------------------------------------
 *  Détail d'un quiz et correction
 * ------------------------------------------------------------------ */
if ($quizId > 0) {
    $user = require_login();

    $stmt = db()->prepare(
        'SELECT q.*, c.name AS category_name, c.emoji
         FROM quizzes q
         JOIN categories c ON c.id = q.category_id
         WHERE q.id = ?'
    );
    $stmt->execute([$quizId]);
    $quiz = $stmt->fetch() ?: null;

    if ($quiz) {
        $stmt = db()->prepare(
            'SELECT * FROM questions WHERE quiz_id = ? ORDER BY sort_order, id'
        );
        $stmt->execute([$quizId]);
        $questions = $stmt->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $answers = is_array($_POST['answers'] ?? null) ? $_POST['answers'] : [];
            $score   = 0;

            foreach ($questions as $question) {
                $given = $answers[$question['id']] ?? '';
                $given = is_string($given) ? $given : '';

                if ($given === $question['correct_option']) {
                    $score++;
                }
            }

            $total     = count($questions);
            $percentage = $total > 0 ? round($score / $total * 100, 2) : 0.0;

            $stmt = db()->prepare(
                'INSERT INTO quiz_results (user_id, quiz_id, score, total, percentage)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$user['id'], $quiz['id'], $score, $total, $percentage]);

            $result = [
                'score'      => $score,
                'total'      => $total,
                'percentage' => (float) $percentage,
            ];
        }
    }
}

$pageTitle = $quiz ? $quiz['title'] : 'Les quiz';

require __DIR__ . '/includes/header.php';
?>

<?php if ($quizId > 0 && !$quiz): ?>

    <section class="empty-state">
        <p class="empty-emoji">🔎</p>
        <h1>Quiz introuvable</h1>
        <p>Ce quiz n'existe pas ou a été supprimé.</p>
        <a class="btn btn-primary" href="quiz.php">Retour aux quiz</a>
    </section>

<?php elseif ($quiz && $result !== null): ?>

    <?php
    if ($result['percentage'] >= 80) {
        $feedbackTitle = 'Excellent !';
        $feedbackText  = 'Vous maîtrisez très bien ce thème. Continuez sur cette lancée !';
        $feedbackClass = 'great';
    } elseif ($result['percentage'] >= 60) {
        $feedbackTitle = 'Bien joué !';
        $feedbackText  = 'C\'est un bon score. Relisez les réponses manquées pour progresser encore.';
        $feedbackClass = 'good';
    } else {
        $feedbackTitle = 'À revoir';
        $feedbackText  = 'Pas de panique : relisez la leçon correspondante, puis retentez le quiz.';
        $feedbackClass = 'low';
    }
    ?>

    <section class="quiz-result">
        <div class="score-ring <?= e($feedbackClass) ?>" style="--score: <?= (float) $result['percentage'] ?>">
            <span><?= (int) round($result['percentage']) ?><small>%</small></span>
        </div>

        <div class="quiz-result-text">
            <span class="eyebrow"><?= e($quiz['category_name']) ?></span>
            <h1><?= e($feedbackTitle) ?></h1>
            <p><?= e($feedbackText) ?></p>
            <p class="score-detail">
                <strong><?= (int) $result['score'] ?> / <?= (int) $result['total'] ?></strong> bonnes réponses
            </p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="quiz.php?id=<?= (int) $quiz['id'] ?>">Recommencer</a>
                <a class="btn btn-outline" href="quiz.php">Autres quiz</a>
                <a class="btn btn-ghost" href="profile.php">Mon profil</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-heading">
            <h2>Correction détaillée</h2>
            <p>Comparez vos réponses et lisez les explications.</p>
        </div>

        <div class="correction-list">
            <?php foreach ($questions as $index => $question): ?>
                <?php
                $given     = $answers[$question['id']] ?? '';
                $given     = is_string($given) ? $given : '';
                $correct   = $question['correct_option'];
                $isCorrect = $given === $correct;
                $givenText = isset($question['option_' . $given]) ? $question['option_' . $given] : null;
                ?>
                <article class="correction-item <?= $isCorrect ? 'correct' : 'wrong' ?>">
                    <div class="correction-head">
                        <span class="q-num"><?= $index + 1 ?></span>
                        <h3><?= e($question['question']) ?></h3>
                        <span class="correction-badge"><?= $isCorrect ? '✓ Correct' : '✗ Incorrect' ?></span>
                    </div>

                    <p class="correction-answer">
                        Votre réponse :
                        <strong><?= $givenText !== null ? e($givenText) : 'Aucune réponse' ?></strong>
                    </p>

                    <?php if (!$isCorrect): ?>
                        <p class="correction-answer">
                            Bonne réponse :
                            <strong><?= e($question['option_' . $correct]) ?></strong>
                        </p>
                    <?php endif; ?>

                    <?php if (!empty($question['explanation'])): ?>
                        <p class="correction-explain">💡 <?= e($question['explanation']) ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

<?php elseif ($quiz): ?>

    <nav class="breadcrumb" aria-label="Fil d'Ariane">
        <a href="quiz.php">Quiz</a>
        <span aria-hidden="true">/</span>
        <span><?= e($quiz['title']) ?></span>
    </nav>

    <section class="quiz-head">
        <div>
            <span class="eyebrow"><?= e($quiz['emoji']) ?> <?= e($quiz['category_name']) ?></span>
            <h1><?= e($quiz['title']) ?></h1>
            <p class="lead"><?= e($quiz['description']) ?></p>
            <div class="lesson-meta">
                <span class="badge <?= e(level_class($quiz['level'])) ?>"><?= e(level_label($quiz['level'])) ?></span>
                <span><?= count($questions) ?> questions</span>
                <span>1 point par bonne réponse</span>
            </div>
        </div>
    </section>

    <form method="post" action="quiz.php?id=<?= (int) $quiz['id'] ?>" class="quiz-form">
        <?= csrf_field() ?>

        <?php foreach ($questions as $index => $question): ?>
            <fieldset class="question-card">
                <legend>
                    <span class="q-num"><?= $index + 1 ?></span>
                    <?= e($question['question']) ?>
                </legend>

                <?php
                // On mélange l'ordre d'affichage (la clé d'origine reste la valeur envoyée).
                $options = [];
                foreach ($optionKeys as $key) {
                    $optionText = $question['option_' . $key] ?? '';
                    if ($optionText !== '') {
                        $options[] = ['key' => $key, 'text' => $optionText];
                    }
                }
                shuffle($options);
                ?>

                <div class="options">
                    <?php foreach ($options as $position => $option): ?>
                        <label class="option">
                            <input type="radio"
                                   name="answers[<?= (int) $question['id'] ?>]"
                                   value="<?= e($option['key']) ?>" required>
                            <span class="option-letter"><?= e(chr(65 + $position)) ?></span>
                            <span class="option-text"><?= e($option['text']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
        <?php endforeach; ?>

        <div class="quiz-actions">
            <button class="btn btn-primary btn-lg" type="submit">Valider mes réponses</button>
            <a class="btn btn-ghost" href="quiz.php">Annuler</a>
        </div>
    </form>

<?php else: ?>

    <section class="page-intro">
        <span class="eyebrow">Étape 4</span>
        <h1>Les quiz</h1>
        <p>
            Cinq questions par thème pour vérifier vos acquis. Votre score est enregistré
            et visible dans votre profil.
        </p>
    </section>

    <?php
    $quizzes = db()->query(
        'SELECT q.*, c.name AS category_name, c.emoji,
                (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) AS question_count
         FROM quizzes q
         JOIN categories c ON c.id = q.category_id
         ORDER BY c.sort_order, q.sort_order'
    )->fetchAll();
    ?>

    <div class="quiz-grid">
        <?php foreach ($quizzes as $item): ?>
            <?php
            $best = $user ? best_score((int) $user['id'], (int) $item['id']) : null;
            ?>
            <article class="quiz-card">
                <div class="quiz-card-top">
                    <span class="quiz-emoji"><?= e($item['emoji']) ?></span>
                    <?php if ($best !== null): ?>
                        <span class="badge <?= $best >= 60 ? 'level-beginner' : 'level-inter' ?>">
                            Meilleur : <?= format_percentage($best) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <h2><?= e($item['title']) ?></h2>
                <p><?= e($item['description']) ?></p>

                <div class="lesson-meta">
                    <span class="badge <?= e(level_class($item['level'])) ?>"><?= e(level_label($item['level'])) ?></span>
                    <span><?= (int) $item['question_count'] ?> questions</span>
                </div>

                <a class="btn btn-primary btn-block" href="quiz.php?id=<?= (int) $item['id'] ?>">
                    <?= $best !== null ? 'Retenter le quiz' : 'Commencer le quiz' ?>
                </a>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if (!$user): ?>
        <div class="info-strip">
            <span>🔐</span>
            <p>
                <a href="login.php">Connectez-vous</a> ou <a href="register.php">créez un compte</a>
                pour passer les quiz et enregistrer vos résultats.
            </p>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
