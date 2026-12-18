<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$active = 'alphabet';
$pageTitle = "L'alphabet arabe";

/**
 * Les 28 lettres : [lettre, nom, son, description, exemple arabe, exemple latin, exemple français, note]
 */
$letters = [
    ['ا', 'alif', 'a', 'Un « a » long et ouvert.', 'أنا', 'ana', 'Moi', 'Souvent muet en fin de mot.'],
    ['ب', 'ba', 'b', 'Comme le « b » français.', 'باب', 'bab', 'Porte', ''],
    ['ت', 'ta', 't', 'Comme le « t » français.', 'تاجين', 'tajin', 'Tajine', ''],
    ['ث', 'tha', 'th', 'Comme le « th » de « think » en anglais.', 'ثمن', 'thaman', 'Prix', 'Rare dans les mots d’origine darija.'],
    ['ج', 'jim', 'j', '« dj » comme dans « Djibouti ».', 'جمل', 'jmel', 'Chameau', ''],
    ['ح', 'ha', '7', 'Un « h » soufflé, très expiré.', 'حوت', '7out', 'Poisson', 'Souvent noté « 7 » en chat.'],
    ['خ', 'kha', 'kh', 'Un « r » français grasseyé, proche du « j » espagnol.', 'خبز', 'khobz', 'Pain', ''],
    ['د', 'dal', 'd', 'Comme le « d » français.', 'دار', 'dar', 'Maison', ''],
    ['ذ', 'dhal', 'dh', '« th » sonore de « this » en anglais.', 'ذهب', 'dhab', 'Or', ''],
    ['ر', 'ra', 'r', 'Un « r » roulé, une seule vibration.', 'راس', 'ras', 'Tête', ''],
    ['ز', 'zay', 'z', 'Comme le « z » français.', 'زيت', 'zit', 'Huile', ''],
    ['س', 'sin', 's', 'Comme le « s » de « sel ».', 'سلام', 'salam', 'Paix / bonjour', ''],
    ['ش', 'shin', 'sh', '« ch » comme dans « chat ».', 'شمس', 'shems', 'Soleil', ''],
    ['ص', 'sad', 's', 'Un « s » emphatique, plus grave.', 'صحة', 'saha', 'Santé', ''],
    ['ض', 'dad', 'd', 'Un « d » emphatique, profond.', 'ضو', 'dou', 'Lumière', 'Lettre emblématique de l’arabe.'],
    ['ط', 'ta', 't', 'Un « t » emphatique, plus grave.', 'طريق', 'triq', 'Route', ''],
    ['ظ', 'za', 'z', 'Un « z » emphatique, profond.', 'ظل', 'dell', 'Ombre', ''],
    ['ع', 'ayn', '3', 'Un son guttural, sans équivalent français : noté « 3 ».', 'عين', '3in', 'Œil', 'Le son le plus marocain de l’alphabet.'],
    ['غ', 'ghayn', 'gh', 'Un « r » grasseyé, proche du « g » arabe.', 'غالي', 'ghali', 'Cher', ''],
    ['ف', 'fa', 'f', 'Comme le « f » français.', 'فين', 'fin', 'Où', ''],
    ['ق', 'qaf', 'q', 'Un « k » venu du fond de la gorge.', 'قلب', 'qalb', 'Cœur', 'Souvent prononcé « g » en ville.'],
    ['ك', 'kaf', 'k', 'Comme le « k » français.', 'كتاب', 'ktab', 'Livre', ''],
    ['ل', 'lam', 'l', 'Comme le « l » français.', 'ليل', 'lil', 'Nuit', ''],
    ['م', 'mim', 'm', 'Comme le « m » français.', 'ما', 'ma', 'Eau', ''],
    ['ن', 'nun', 'n', 'Comme le « n » français.', 'نار', 'nar', 'Feu', ''],
    ['ه', 'ha', 'h', 'Un « h » léger, comme soufflé.', 'هنا', 'hna', 'Ici', ''],
    ['و', 'waw', 'w / ou', '« w » ou « ou » selon le contexte.', 'واحد', 'wahed', 'Un / quelqu’un', ''],
    ['ي', 'ya', 'y / i', '« y » ou « i » selon le contexte.', 'يد', 'yed', 'Main', ''],
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-intro">
    <span class="eyebrow">Étape 1</span>
    <h1>L'alphabet arabe</h1>
    <p>
        Le darija s'écrit avec l'alphabet arabe, mais se prononce souvent comme le français.
        Voici les 28 lettres, leur nom et un exemple à écouter. Cliquez sur 🔊 pour entendre la prononciation.
    </p>
</section>

<div class="info-strip">
    <span>💡</span>
    <p>
        Les chiffres <strong>3</strong> (ع), <strong>7</strong> (ح), <strong>9</strong> (ق) et <strong>kh</strong> (خ)
        servent à noter les sons qui n'existent pas en français. C'est ce qu'on appelle la <em>translittération</em>.
    </p>
</div>

<section class="alphabet-grid" aria-label="Les 28 lettres de l'alphabet arabe">
    <?php foreach ($letters as $index => $letter): ?>
        <?php [$char, $name, $sound, $description, $exampleAr, $exampleLatin, $exampleFr, $note] = $letter; ?>
        <article class="letter-card">
            <span class="letter-number"><?= $index + 1 ?></span>
            <p class="letter-arabic" lang="ar" dir="rtl"><?= e($char) ?></p>
            <p class="letter-name"><?= e($name) ?> <span>/<?= e($sound) ?>/</span></p>
            <p class="letter-description"><?= e($description) ?></p>

            <div class="letter-example">
                <span lang="ar" dir="rtl"><?= e($exampleAr) ?></span>
                <span class="letter-example-latin"><?= e($exampleLatin) ?></span>
                <span class="letter-example-fr"><?= e($exampleFr) ?></span>
            </div>

            <?php if ($note !== ''): ?>
                <p class="letter-note"><?= e($note) ?></p>
            <?php endif; ?>

            <button class="icon-btn" type="button" data-speak="<?= e($exampleAr) ?>"
                    aria-label="Écouter <?= e($exampleLatin) ?>">🔊</button>
        </article>
    <?php endforeach; ?>
</section>

<section class="cta-band cta-soft">
    <div>
        <h2>L'alphabet, c'est fait ?</h2>
        <p>Passez aux leçons pour apprendre vos premières expressions.</p>
    </div>
    <a class="btn btn-primary btn-lg" href="lessons.php">Continuer vers les leçons</a>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>