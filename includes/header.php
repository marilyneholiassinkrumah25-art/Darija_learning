<?php
/**
 * En-tête commun à toutes les pages.
 * Variables attendues (facultatives) : $pageTitle, $active.
 */

$pageTitle = $pageTitle ?? 'Darija Learning';
$active    = $active ?? '';
$user      = current_user();
$flashes   = flash_messages();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Apprenez le darija marocain : alphabet, leçons, vocabulaire et quiz. Application pédagogique pour francophones.">
    <title><?= e($pageTitle) ?> · Darija Learning</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Naskh+Arabic:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<a class="skip-link" href="#contenu">Aller au contenu</a>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php" aria-label="Darija Learning, accueil">
            <span class="brand-text">Darija<strong>Learning</strong></span>
        </a>

        <button class="nav-toggle" type="button" aria-label="Ouvrir le menu"
                aria-controls="main-nav" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" id="main-nav" aria-label="Navigation principale">
            <a href="index.php" class="<?= $active === 'home' ? 'active' : '' ?>">Accueil</a>
            <a href="alphabet.php" class="<?= $active === 'alphabet' ? 'active' : '' ?>">Alphabet</a>
            <a href="lessons.php" class="<?= $active === 'lessons' ? 'active' : '' ?>">Leçons</a>
            <a href="vocabulary.php" class="<?= $active === 'vocabulary' ? 'active' : '' ?>">Vocabulaire</a>
            <a href="quiz.php" class="<?= $active === 'quiz' ? 'active' : '' ?>">Quiz</a>

            <?php if ($user): ?>
                <a href="dashboard.php" class="<?= $active === 'dashboard' ? 'active' : '' ?>">Tableau de bord</a>
                <a href="profile.php" class="nav-profile <?= $active === 'profile' ? 'active' : '' ?>">
                    <span class="avatar avatar-sm"><?= e(initials($user['full_name'])) ?></span>
                    <?= e($user['full_name']) ?>
                </a>
                <a class="btn btn-ghost btn-sm" href="logout.php">Déconnexion</a>
            <?php else: ?>
                <a href="login.php" class="<?= $active === 'login' ? 'active' : '' ?>">Connexion</a>
                <a class="btn btn-primary btn-sm" href="register.php">S'inscrire</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main id="contenu" class="container page">
    <?php foreach ($flashes as $message): ?>
        <?php $type = in_array($message['type'], ['success', 'danger', 'info'], true) ? $message['type'] : 'info'; ?>
        <div class="alert alert-<?= e($type) ?>" role="status">
            <?= e($message['message']) ?>
        </div>
    <?php endforeach; ?>