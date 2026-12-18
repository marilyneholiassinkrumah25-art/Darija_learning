<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'first' => time()];
    $blocked  = $attempts['count'] >= 5 && (time() - (int) $attempts['first']) < 600;

    if ($blocked) {
        $errors[] = 'Trop de tentatives. Réessayez dans quelques minutes.';
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Veuillez saisir une adresse e-mail valide.';
        }

        if ($password === '') {
            $errors[] = 'Veuillez saisir votre mot de passe.';
        }

        if (!$errors) {
            $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                login_user((int) $user['id']);

                $stmt = db()->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?');
                $stmt->execute([$user['id']]);

                unset($_SESSION['login_attempts']);

                flash('success', 'Bon retour, ' . $user['full_name'] . ' !');
                redirect('dashboard.php');
            }

            $attempts['count'] = (int) $attempts['count'] + 1;
            if ($attempts['count'] === 1) {
                $attempts['first'] = time();
            }
            $_SESSION['login_attempts'] = $attempts;

            $errors[] = 'E-mail ou mot de passe incorrect.';
        }
    }
}

$active    = 'login';
$pageTitle = 'Connexion';

require __DIR__ . '/includes/header.php';
?>

<section class="auth-wrap">
    <div class="auth-card">
        <span class="eyebrow">Content de vous revoir</span>
        <h1>Connexion</h1>
        <p class="auth-lead">Retrouvez vos leçons, votre progression et vos résultats.</p>

        <?php if ($errors): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php" class="auth-form">
            <?= csrf_field() ?>

            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>"
                       autocomplete="email" required autofocus
                       placeholder="vous@exemple.com">
            </div>

            <div class="field">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password"
                       autocomplete="current-password" required
                       placeholder="Votre mot de passe">
            </div>

            <button class="btn btn-primary btn-block btn-lg" type="submit">Se connecter</button>
        </form>

        <p class="auth-alt">
            Pas encore de compte ? <a href="register.php">Créer un compte gratuit</a>
        </p>

        <div class="demo-box">
            <strong>Compte de démonstration</strong>
            <p>E-mail : <code>demo@darija.ma</code></p>
            <p>Mot de passe : <code>Demo1234!</code></p>
        </div>
    </div>

    <aside class="auth-aside">
        <h2>Pourquoi créer un compte ?</h2>
        <ul class="check-list">
            <li>Suivre votre progression leçon par leçon</li>
            <li>Enregistrer vos scores aux quiz</li>
            <li>Retrouver votre historique dans votre profil</li>
            <li>Apprendre à votre rythme, sur mobile ou ordinateur</li>
        </ul>
        <div class="auth-quote">
            <p lang="ar" dir="rtl">اللي بغا يتعلم، ما يخافش من الغلط.</p>
            <p><em>Celui qui veut apprendre ne doit pas avoir peur de se tromper.</em></p>
        </div>
    </aside>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
