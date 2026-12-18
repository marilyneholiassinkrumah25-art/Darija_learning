<?php
/**
 * Pied de page commun. Ferme le <main> ouvert dans header.php.
 */
?>
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand" href="index.php">
                <span class="brand-text">Darija<strong>Learning</strong></span>
            </a>
            <p>Apprenez le dialecte marocain avec des leçons courtes, du vocabulaire utile et des quiz interactifs.</p>
        </div>

        <div class="footer-col">
            <h3>Apprendre</h3>
            <a href="alphabet.php">Alphabet</a>
            <a href="lessons.php">Leçons</a>
            <a href="vocabulary.php">Vocabulaire</a>
            <a href="quiz.php">Quiz</a>
        </div>

        <div class="footer-col">
            <h3>Mon espace</h3>
            <?php if (is_logged_in()): ?>
                <a href="dashboard.php">Tableau de bord</a>
                <a href="profile.php">Mon profil</a>
                <a href="logout.php">Déconnexion</a>
            <?php else: ?>
                <a href="login.php">Connexion</a>
                <a href="register.php">Créer un compte</a>
            <?php endif; ?>
        </div>

        <div class="footer-col">
            <h3>Projet</h3>
            <p class="footer-note">Projet universitaire — Groupe 2</p>
            <p class="footer-note">PHP · MySQL · HTML/CSS · JavaScript</p>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>&copy; <?= date('Y') ?> Darija Learning — Apprendre le dialecte marocain.</p>
        <p class="footer-arabic" lang="ar" dir="rtl">الدارجة المغربية</p>
    </div>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>