<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$user   = require_login();
$userId = (int) $user['id'];

$profileErrors  = [];
$passwordErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $action = (string) ($_POST['action'] ?? '');

    /* --------------------------------------------------------------
     *  Mise à jour du nom et de l'e-mail
     * -------------------------------------------------------------- */
    if ($action === 'update') {
        $name  = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        if (mb_strlen($name) < 2) {
            $profileErrors[] = 'Votre nom doit contenir au moins 2 caractères.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $profileErrors[] = 'Veuillez saisir une adresse e-mail valide.';
        }

        if (!$profileErrors) {
            $stmt = db()->prepare('SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1');
            $stmt->execute([$email, $userId]);

            if ($stmt->fetchColumn()) {
                $profileErrors[] = 'Cette adresse e-mail est déjà utilisée par un autre compte.';
            }
        }

        if (!$profileErrors) {
            $stmt = db()->prepare('UPDATE users SET full_name = ?, email = ? WHERE id = ?');
            $stmt->execute([$name, $email, $userId]);

            flash('success', 'Vos informations ont été mises à jour.');
            redirect('profile.php');
        }

        $user['full_name'] = $name;
        $user['email']     = $email;
    }

    /* --------------------------------------------------------------
     *  Changement de mot de passe
     * -------------------------------------------------------------- */
    if ($action === 'password') {
        $current = (string) ($_POST['current_password'] ?? '');
        $new     = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['new_password_confirm'] ?? '');

        $stmt = db()->prepare('SELECT password_hash FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$userId]);
        $hash = (string) $stmt->fetchColumn();

        if (!password_verify($current, $hash)) {
            $passwordErrors[] = 'Le mot de passe actuel est incorrect.';
        }

        if (mb_strlen($new) < 8) {
            $passwordErrors[] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        }

        if ($new !== $confirm) {
            $passwordErrors[] = 'Les deux nouveaux mots de passe ne correspondent pas.';
        }

        if (!$passwordErrors) {
            $stmt = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $stmt->execute([password_hash($new, PASSWORD_DEFAULT), $userId]);

            flash('success', 'Votre mot de passe a été modifié.');
            redirect('profile.php');
        }
    }
}

$stats = user_stats($userId);

$stmt = db()->prepare(
    'SELECT r.*, q.title, c.emoji
     FROM quiz_results r
     JOIN quizzes q ON q.id = r.quiz_id
     JOIN categories c ON c.id = q.category_id
     WHERE r.user_id = ?
     ORDER BY r.created_at DESC
     LIMIT 10'
);
$stmt->execute([$userId]);
$results = $stmt->fetchAll();

$active    = 'profile';
$pageTitle = 'Mon profil';

require __DIR__ . '/includes/header.php';
?>

<section class="profile-head">
    <div class="profile-identity">
        <span class="avatar avatar-lg"><?= e(initials($user['full_name'])) ?></span>
        <div>
            <span class="eyebrow">Mon compte</span>
            <h1><?= e($user['full_name']) ?></h1>
            <p><?= e($user['email']) ?></p>
            <p class="muted">
                Membre depuis le <?= e(format_date($user['created_at'])) ?>
                <?php if (!empty($user['last_login_at'])): ?>
                    · Dernière connexion le <?= e(format_date($user['last_login_at'])) ?>
                <?php endif; ?>
            </p>
        </div>
    </div>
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
        <p>Progression</p>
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

<div class="profile-grid">
    <section class="panel">
        <div class="panel-head">
            <h2>Mes informations</h2>
        </div>

        <?php if ($profileErrors): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach ($profileErrors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="profile.php" class="auth-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update">

            <div class="field">
                <label for="full_name">Nom complet</label>
                <input type="text" id="full_name" name="full_name"
                       value="<?= e($user['full_name']) ?>" required autocomplete="name">
            </div>

            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email"
                       value="<?= e($user['email']) ?>" required autocomplete="email">
            </div>

            <button class="btn btn-primary" type="submit">Enregistrer</button>
        </form>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Changer de mot de passe</h2>
        </div>

        <?php if ($passwordErrors): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach ($passwordErrors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="profile.php" class="auth-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="password">

            <div class="field">
                <label for="current_password">Mot de passe actuel</label>
                <input type="password" id="current_password" name="current_password"
                       required autocomplete="current-password">
            </div>

            <div class="field">
                <label for="new_password">Nouveau mot de passe</label>
                <input type="password" id="new_password" name="new_password"
                       required minlength="8" autocomplete="new-password">
                <small>8 caractères minimum.</small>
            </div>

            <div class="field">
                <label for="new_password_confirm">Confirmer le nouveau mot de passe</label>
                <input type="password" id="new_password_confirm" name="new_password_confirm"
                       required minlength="8" autocomplete="new-password">
            </div>

            <button class="btn btn-outline" type="submit">Modifier le mot de passe</button>
        </form>
    </section>
</div>

<section class="panel">
    <div class="panel-head">
        <h2>Mes derniers résultats</h2>
        <a class="text-link" href="quiz.php">Passer un quiz →</a>
    </div>

    <?php if ($results): ?>
        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Quiz</th>
                        <th scope="col">Score</th>
                        <th scope="col">Pourcentage</th>
                        <th scope="col">Date</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $result): ?>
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
        <p class="muted">Aucun résultat pour l'instant.</p>
        <a class="btn btn-primary" href="quiz.php">Faire mon premier quiz</a>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
