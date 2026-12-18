<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$errors = [];
$name   = '';
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name     = trim((string) ($_POST['full_name'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['password_confirm'] ?? '');

    if (mb_strlen($name) < 2) {
        $errors[] = 'Votre nom doit contenir au moins 2 caractères.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Veuillez saisir une adresse e-mail valide.';
    }

    if (mb_strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if ($password !== $confirm) {
        $errors[] = 'Les deux mots de passe ne correspondent pas.';
    }

    if (!$errors) {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);

        if ($stmt->fetchColumn()) {
            $errors[] = 'Un compte existe déjà avec cette adresse e-mail.';
        }
    }

    if (!$errors) {
        $stmt = db()->prepare(
            'INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)'
        );
        $stmt->execute([
            $name,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
        ]);

        $userId = (int) db()->lastInsertId();
        login_user($userId);

        flash('success', 'Bienvenue ' . $name . ' ! Votre compte est créé.');
        redirect('dashboard.php');
    }
}

$active    = 'register';
$pageTitle = 'Créer un compte';

require __DIR__ . '/includes/header.php';
?>

<section class="auth-wrap">
    <div class="auth-card">
        <span class="eyebrow">C'est gratuit</span>
        <h1>Créer un compte</h1>
        <p class="auth-lead">Quelques secondes suffisent pour commencer votre parcours.</p>

        <?php if ($errors): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="register.php" class="auth-form">
            <?= csrf_field() ?>

            <div class="field">
                <label for="full_name">Nom complet</label>
                <input type="text" id="full_name" name="full_name" value="<?= e($name) ?>"
                       autocomplete="name" required autofocus
                       placeholder="Amina Diallo">
            </div>

            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>"
                       autocomplete="email" required
                       placeholder="vous@exemple.com">
            </div>

            <div class="field">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password"
                       autocomplete="new-password" required minlength="8"
                       placeholder="8 caractères minimum">
                <small>Utilisez au moins 8 caractères.</small>
            </div>

            <div class="field">
                <label for="password_confirm">Confirmer le mot de passe</label>
                <input type="password" id="password_confirm" name="password_confirm"
                       autocomplete="new-password" required minlength="8"
                       placeholder="Retapez le mot de passe">
                <small class="field-error" id="password-error" hidden>Les mots de passe ne correspondent pas.</small>
            </div>

            <button class="btn btn-primary btn-block btn-lg" type="submit">Créer mon compte</button>
        </form>

        <p class="auth-alt">
            Vous avez déjà un compte ? <a href="login.php">Se connecter</a>
        </p>
    </div>

    <aside class="auth-aside">
        <h2>Votre parcours</h2>
        <ol class="steps-list">
            <li><strong>L'alphabet</strong> — découvrez les 28 lettres.</li>
            <li><strong>Les leçons</strong> — apprenez les expressions utiles.</li>
            <li><strong>Le vocabulaire</strong> — enrichissez vos mots.</li>
            <li><strong>Les quiz</strong> — vérifiez vos acquis.</li>
        </ol>
        <div class="auth-quote">
            <p lang="ar" dir="rtl">شوية بشوية، كتوصل.</p>
            <p><em>Petit à petit, on y arrive.</em></p>
        </div>
    </aside>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
