/* ============================================================
   DARIJA LEARNING — Base de données simplifiée
   MySQL / MariaDB — phpMyAdmin ou ligne de commande
   ============================================================ */

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS darija_learning_simple
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE darija_learning_simple;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS progress;
DROP TABLE IF EXISTS quiz_results;
DROP TABLE IF EXISTS questions;
DROP TABLE IF EXISTS quizzes;
DROP TABLE IF EXISTS vocabulary;
DROP TABLE IF EXISTS lesson_items;
DROP TABLE IF EXISTS lessons;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

/* ------------------------------------------------------------
   Utilisateurs
   ------------------------------------------------------------ */
CREATE TABLE users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name     VARCHAR(120) NOT NULL,
    email         VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_login_at DATETIME DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* ------------------------------------------------------------
   Catégories (thèmes)
   ------------------------------------------------------------ */
CREATE TABLE categories (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug        VARCHAR(60) NOT NULL,
    name        VARCHAR(120) NOT NULL,
    description VARCHAR(255) NOT NULL,
    emoji       VARCHAR(16) NOT NULL DEFAULT '📚',
    sort_order  TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* ------------------------------------------------------------
   Leçons
   ------------------------------------------------------------ */
CREATE TABLE lessons (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    category_id  INT UNSIGNED NOT NULL,
    title        VARCHAR(150) NOT NULL,
    description  VARCHAR(400) NOT NULL,
    level        ENUM('debutant', 'intermediaire', 'avance') NOT NULL DEFAULT 'debutant',
    duration_min TINYINT UNSIGNED NOT NULL DEFAULT 10,
    sort_order   TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY idx_lessons_category (category_id),
    CONSTRAINT fk_lessons_category
        FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* ------------------------------------------------------------
   Expressions d'une leçon
   ------------------------------------------------------------ */
CREATE TABLE lesson_items (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    lesson_id  INT UNSIGNED NOT NULL,
    arabic     VARCHAR(190) NOT NULL,
    latin      VARCHAR(190) NOT NULL,
    french     VARCHAR(255) NOT NULL,
    example_fr VARCHAR(255) DEFAULT NULL,
    note       VARCHAR(400) DEFAULT NULL,
    sort_order TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY idx_items_lesson (lesson_id),
    CONSTRAINT fk_items_lesson
        FOREIGN KEY (lesson_id) REFERENCES lessons (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* ------------------------------------------------------------
   Vocabulaire
   ------------------------------------------------------------ */
CREATE TABLE vocabulary (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    category_id INT UNSIGNED NOT NULL,
    arabic      VARCHAR(190) NOT NULL,
    latin       VARCHAR(190) NOT NULL,
    french      VARCHAR(255) NOT NULL,
    example_ar  VARCHAR(255) DEFAULT NULL,
    example_fr  VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (id),
    KEY idx_vocabulary_category (category_id),
    CONSTRAINT fk_vocabulary_category
        FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* ------------------------------------------------------------
   Quiz et questions
   ------------------------------------------------------------ */
CREATE TABLE quizzes (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    category_id INT UNSIGNED NOT NULL,
    title       VARCHAR(150) NOT NULL,
    description VARCHAR(400) NOT NULL,
    level       ENUM('debutant', 'intermediaire', 'avance') NOT NULL DEFAULT 'debutant',
    sort_order  TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY idx_quizzes_category (category_id),
    CONSTRAINT fk_quizzes_category
        FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE questions (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    quiz_id        INT UNSIGNED NOT NULL,
    question       VARCHAR(500) NOT NULL,
    option_a       VARCHAR(255) NOT NULL,
    option_b       VARCHAR(255) NOT NULL,
    option_c       VARCHAR(255) NOT NULL,
    option_d       VARCHAR(255) NOT NULL,
    correct_option ENUM('a', 'b', 'c', 'd') NOT NULL,
    explanation    VARCHAR(600) DEFAULT NULL,
    sort_order     TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY idx_questions_quiz (quiz_id),
    CONSTRAINT fk_questions_quiz
        FOREIGN KEY (quiz_id) REFERENCES quizzes (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* ------------------------------------------------------------
   Résultats de quiz
   ------------------------------------------------------------ */
CREATE TABLE quiz_results (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED NOT NULL,
    quiz_id    INT UNSIGNED NOT NULL,
    score      TINYINT UNSIGNED NOT NULL DEFAULT 0,
    total      TINYINT UNSIGNED NOT NULL DEFAULT 0,
    percentage DECIMAL(5, 2) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_results_user (user_id),
    KEY idx_results_quiz (quiz_id),
    CONSTRAINT fk_results_user
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_results_quiz
        FOREIGN KEY (quiz_id) REFERENCES quizzes (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* ------------------------------------------------------------
   Progression
   ------------------------------------------------------------ */
CREATE TABLE progress (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id      INT UNSIGNED NOT NULL,
    lesson_id    INT UNSIGNED NOT NULL,
    completed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_progress_user_lesson (user_id, lesson_id),
    KEY idx_progress_lesson (lesson_id),
    CONSTRAINT fk_progress_user
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_progress_lesson
        FOREIGN KEY (lesson_id) REFERENCES lessons (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* ============================================================
   DONNÉES DE DÉMONSTRATION
   ============================================================ */

/* Compte de démonstration : demo@darija.ma / Demo1234! */
INSERT INTO users (full_name, email, password_hash) VALUES
('Amina Demo', 'demo@darija.ma', '$2y$10$zbSXyaAvXjvCYvSkEG11vueEPC30DUJlNZaXMeOnhiNjeiNxaDcGS');

INSERT INTO categories (id, slug, name, description, emoji, sort_order) VALUES
(1, 'salutations',      'Salutations & politesse',    'Saluer, remercier et se présenter avec naturel.',                 '👋', 1),
(2, 'vie-quotidienne',  'Vie quotidienne',            'La famille, la maison, les repas et le rythme de la journée.',    '🏠', 2),
(3, 'transport',        'Transport & orientation',    'Se déplacer, demander son chemin et prendre les transports.',     '🚕', 3),
(4, 'achats',           'Achats & argent',            'Au souk, au café et au restaurant : négocier et payer.',          '🛒', 4),
(5, 'sante',            'Santé & urgences',           'Expliquer un symptôme et trouver de l''aide rapidement.',         '🩺', 5),
(6, 'etudes',           'Études & administration',    'L''université, les démarches et la vie étudiante.',                '🎓', 6);

/* ------------------------------------------------------------
   Leçons (18)
   ------------------------------------------------------------ */
INSERT INTO lessons (id, category_id, title, description, level, duration_min, sort_order) VALUES
(1,  1, 'Dire bonjour et bonsoir',      'Les salutations indispensables pour ouvrir une conversation avec respect.', 'debutant',      8,  1),
(2,  1, 'Se présenter',                 'Donner son prénom, son origine et parler de ses études.',                   'debutant',      10, 2),
(3,  1, 'Politesse au quotidien',       'Remercier, s''excuser et demander poliment.',                               'intermediaire', 9,  3),
(4,  2, 'La famille et la maison',      'Parler des membres de sa famille et de son logement.',                      'debutant',      10, 1),
(5,  2, 'Manger et boire',              'Commander à boire, parler des plats et du pain.',                           'debutant',      9,  2),
(6,  2, 'Le temps et la journée',       'Situer une action dans le temps : aujourd''hui, hier, demain.',             'debutant',      8,  3),
(7,  3, 'Demander son chemin',          'Comprendre les indications et situer un lieu.',                             'debutant',      9,  1),
(8,  3, 'Prendre le taxi et le bus',    'Héler un taxi, demander le prix et reconnaître les arrêts.',                 'debutant',      10, 2),
(9,  3, 'À la gare et à l''aéroport',   'Acheter un billet et parler d''un voyage.',                                 'intermediaire', 10, 3),
(10, 4, 'Au souk et au marché',         'Demander un prix, comparer et acheter au poids.',                           'debutant',      10, 1),
(11, 4, 'Négocier et payer',            'Marchander avec le sourire et régler ses achats.',                          'intermediaire', 10, 2),
(12, 4, 'Au café et au restaurant',     'Commander, demander l''addition et remercier.',                             'debutant',      9,  3),
(13, 5, 'Chez le médecin',              'Expliquer où l''on a mal et demander un médicament.',                       'debutant',      10, 1),
(14, 5, 'Urgences et pharmacie',        'Trouver rapidement de l''aide en cas de besoin.',                           'intermediaire', 9,  2),
(15, 5, 'Décrire ses symptômes',        'Dire ce que l''on ressent avec des mots simples.',                          'intermediaire', 9,  3),
(16, 6, 'À l''université',              'Parler de sa filière, de ses cours et de la bibliothèque.',                 'debutant',      10, 1),
(17, 6, 'Administration et papiers',    'Comprendre les démarches et poser les bonnes questions.',                   'avance',        12, 2),
(18, 6, 'Communiquer avec les camarades', 'Demander de répéter, vérifier la compréhension et encourager.',           'intermediaire', 9,  3);

/* ------------------------------------------------------------
   Expressions des leçons
   ------------------------------------------------------------ */
INSERT INTO lesson_items (lesson_id, arabic, latin, french, example_fr, note, sort_order) VALUES
(1, 'السلام عليكم', 'salam 3likom', 'Bonjour / Paix sur vous', 'Bonjour, comment vas-tu ?', 'On répond : وعليكم السلام (wa 3likom salam).', 1),
(1, 'صباح الخير', 'sbah lkhir', 'Bonjour (le matin)', 'Bonjour, ça va ?', 'S''utilise jusqu''en fin de matinée.', 2),
(1, 'مسا الخير', 'msa lkhir', 'Bonsoir', 'Bonsoir, au revoir.', 'À partir de l''après-midi.', 3),
(1, 'أهلا وسهلا', 'ahlan wa sahlan', 'Bienvenue', 'Bienvenue au Maroc.', 'Très chaleureux, à utiliser sans hésiter.', 4),
(1, 'بسلامة', 'bslama', 'Au revoir', 'Au revoir, à demain.', 'Littéralement « avec sécurité ».', 5),

(2, 'سميتي', 'smiti', 'Je m''appelle', 'Je m''appelle Amine.', '', 1),
(2, 'أنا من', 'ana men', 'Je viens de', 'Je viens du Sénégal.', '', 2),
(2, 'كنسكن في', 'kanuskun fi', 'J''habite à', 'J''habite à Casablanca.', '', 3),
(2, 'أنا طالب', 'ana talib', 'Je suis étudiant', 'Je suis étudiant à l''université.', 'Féminin : طالبة (taliba).', 4),
(2, 'تشرفنا', 'tcharrafna', 'Enchanté(e)', 'Enchanté de faire ta connaissance.', 'Très poli.', 5),

(3, 'عافاك', '3afak', 'S''il te plaît', 'S''il te plaît, donne-moi l''eau.', '', 1),
(3, 'شكرا', 'chokran', 'Merci', 'Merci beaucoup pour l''aide.', '', 2),
(3, 'سمح ليا', 'smeh liya', 'Pardon / excuse-moi', 'Pardon, je n''ai pas compris.', '', 3),
(3, 'لا شكرا', 'la chokran', 'Non merci', 'Non merci, je suis rassasié.', '', 4),
(3, 'مرحبا', 'marhba', 'Bienvenue / entrez', 'Bienvenue, entre.', '', 5),

(4, 'الدار', 'dar', 'Maison', 'Ma maison est proche.', '', 1),
(4, 'الوالدة', 'lwalida', 'La mère', 'Ma mère est gentille.', '', 2),
(4, 'الوالد', 'lwalid', 'Le père', 'Mon père travaille.', '', 3),
(4, 'خويا', 'khouya', 'Mon frère', 'Mon frère est plus âgé que moi.', '', 4),
(4, 'ختي', 'khti', 'Ma sœur', 'Ma sœur étudie.', '', 5),

(5, 'ماكلة', 'makla', 'Nourriture', 'La cuisine marocaine est délicieuse.', '', 1),
(5, 'أتاي', 'atay', 'Thé', 'Je veux un thé à la menthe.', '', 2),
(5, 'الماء', 'lma', 'Eau', 'Donne-moi l''eau s''il te plaît.', '', 3),
(5, 'خبز', 'khobz', 'Pain', 'Je mange du pain avec le tajine.', '', 4),
(5, 'طاجين', 'tajine', 'Tajine', 'Le tajine est prêt.', 'Plat mijoté emblématique.', 5),

(6, 'اليوم', 'lyoum', 'Aujourd''hui', 'Aujourd''hui j''ai un cours.', '', 1),
(6, 'غدا', 'ghedda', 'Demain', 'Demain j''irai au marché.', '', 2),
(6, 'البارح', 'lbarah', 'Hier', 'Hier j''étais fatigué.', '', 3),
(6, 'الصباح', 'sbah', 'Le matin', 'Le matin je prends le petit-déjeuner.', '', 4),
(6, 'الليل', 'lil', 'La nuit', 'La nuit je veille.', '', 5),

(7, 'فين كاين', 'fin kayn', 'Où se trouve', 'Où se trouve l''université ?', 'Féminin : فين كاينة (fin kayna).', 1),
(7, 'على اليمين', '3la limen', 'À droite', 'Tourne à droite.', '', 2),
(7, 'على اليسار', '3la lissar', 'À gauche', 'L''université est à gauche.', '', 3),
(7, 'نيشان', 'nichan', 'Tout droit', 'Va tout droit.', '', 4),
(7, 'قريب', 'qrib', 'Près', 'Le marché est près d''ici.', '', 5),

(8, 'طاكسي', 'taxi', 'Taxi', 'Je veux un taxi.', 'Petit taxi pour la ville, grand taxi entre villes.', 1),
(8, 'طوبيس', 'tobi', 'Bus', 'Le bus arrive vite.', '', 2),
(8, 'محطة', 'mahatta', 'Station / arrêt', 'La station est devant nous.', '', 3),
(8, 'الثمن', 'thaman', 'Prix', 'Le prix, c''est combien ?', '', 4),
(8, 'واصل', 'wasel', 'Arrivé', 'Nous sommes arrivés à la station.', '', 5),

(9, 'مطار', 'mtar', 'Aéroport', 'L''aéroport est loin.', '', 1),
(9, 'محطة القطار', 'mahatt lqtar', 'Gare ferroviaire', 'La gare est au centre-ville.', '', 2),
(9, 'تذكرة', 'tadhkira', 'Billet', 'Je veux un billet pour une personne.', '', 3),
(9, 'مشيت', 'mchit', 'Je suis allé', 'Je suis allé à l''aéroport.', '', 4),
(9, 'وصلت', 'wselt', 'Je suis arrivé', 'Je suis arrivé en retard.', '', 5),

(10, 'سوق', 'souq', 'Marché', 'Je vais au marché.', '', 1),
(10, 'شحال', 'chhal', 'Combien', 'Combien coûte ceci ?', '', 2),
(10, 'غالي', 'ghali', 'Cher', 'C''est trop cher.', '', 3),
(10, 'رخيص', 'rkhis', 'Pas cher', 'C''est pas cher.', '', 4),
(10, 'كيلو', 'kilo', 'Kilo', 'Je veux un kilo de tomates.', '', 5),

(11, 'نقص', 'naqes', 'Baisse (le prix)', 'Baisse un peu.', '', 1),
(11, 'آخر ثمن', 'akher thaman', 'Dernier prix', 'Quel est ton dernier prix ?', '', 2),
(11, 'خلص', 'khalles', 'Payer', 'J''ai payé l''addition.', '', 3),
(11, 'الفلوس', 'lflous', 'Argent', 'Je n''ai pas d''argent.', '', 4),
(11, 'صرف', 'sref', 'Monnaie', 'Tu as de la monnaie ?', '', 5),

(12, 'قهوة', 'qahwa', 'Café', 'Je veux un café noir.', '', 1),
(12, 'منيو', 'menu', 'Menu', 'Donne-moi le menu.', '', 2),
(12, 'الحساب', 'lhisab', 'L''addition', 'L''addition s''il te plaît.', '', 3),
(12, 'بصحة', 'bsa7a', 'Bon appétit / santé', 'Bon appétit.', 'Se dit aussi après un achat ou un bain.', 4),
(12, 'مع السلامة', 'm3a salama', 'Au revoir', 'Au revoir, merci.', '', 5),

(13, 'طبيب', 'tbib', 'Médecin', 'Je veux aller chez le médecin.', '', 1),
(13, 'مريض', 'mrid', 'Malade', 'Je suis malade.', 'Féminin : مريضة (mrida).', 2),
(13, 'راسي كيوحعني', 'rasi kaywja3ni', 'J''ai mal à la tête', 'J''ai très mal à la tête.', '', 3),
(13, 'كرشي', 'kerchi', 'Mon ventre', 'J''ai mal au ventre.', '', 4),
(13, 'دوا', 'dwa', 'Médicament', 'J''ai besoin d''un médicament.', '', 5),

(14, 'عوتاني', '3awtani', 'Ambulance', 'Appelez l''ambulance.', '', 1),
(14, 'مستشفى', 'spitar', 'Hôpital', 'L''hôpital est proche.', '', 2),
(14, 'فرماسيان', 'farmasyan', 'Pharmacie', 'La pharmacie est ouverte.', '', 3),
(14, 'مساعدة', 'msa3ada', 'Aide', 'J''ai besoin d''aide.', '', 4),
(14, 'بسرعة', 'bser3a', 'Vite', 'Allez vite.', '', 5),

(15, 'سخانة', 'skhana', 'Fièvre', 'J''ai de la fièvre.', '', 1),
(15, 'كحة', 'k7a', 'Toux', 'J''ai de la toux.', '', 2),
(15, 'وجع الراس', 'wja3 ras', 'Mal de tête', 'J''ai mal à la tête.', '', 3),
(15, 'عيان', '3yan', 'Fatigué', 'Je suis très fatigué.', 'Féminin : عيانة (3yana).', 4),
(15, 'مشكل', 'mochkil', 'Problème', 'Il n''y a pas de problème.', '', 5),

(16, 'جامعة', 'jami3a', 'Université', 'J''habite près de l''université.', '', 1),
(16, 'قسم', 'qism', 'Département / classe', 'Je suis au département d''économie.', '', 2),
(16, 'أستاذ', 'ostad', 'Professeur', 'Notre professeur est bien.', '', 3),
(16, 'محاضرة', 'mahadara', 'Cours magistral', 'Le cours passe vite.', '', 4),
(16, 'مكتبة', 'maktaba', 'Bibliothèque', 'J''emprunte des livres à la bibliothèque.', '', 5),

(17, 'ورقة', 'waraqa', 'Papier / document', 'J''ai besoin de papiers pour la légalisation.', 'Pluriel : ورق (waraq).', 1),
(17, 'تصديق', 'tasdiq', 'Légalisation', 'Où se trouve la légalisation ?', '', 2),
(17, 'إدارة', 'idara', 'Administration', 'L''administration est ouverte le matin.', '', 3),
(17, 'تسجيل', 'tasjil', 'Inscription', 'Quand est l''inscription ?', '', 4),
(17, 'معاملة', 'mo3amala', 'Démarche administrative', 'Cette démarche prend du temps.', '', 5),

(18, 'صاحبي', 'sa7bi', 'Mon ami', 'Mon ami étudie avec moi.', 'Féminin : صحبتي (sa7bti).', 1),
(18, 'نقرا', 'nqra', 'J''étudie / je lis', 'J''étudie tous les jours.', '', 2),
(18, 'واش فهمتي؟', 'wach fhemti?', 'Tu as compris ?', 'Tu as compris la leçon ?', '', 3),
(18, 'عاود', '3awed', 'Répète', 'Répète depuis le début.', '', 4),
(18, 'مزيان', 'mzyan', 'Bien', 'C''est très bien.', '', 5);

/* ------------------------------------------------------------
   Vocabulaire (36 mots)
   ------------------------------------------------------------ */
INSERT INTO vocabulary (category_id, arabic, latin, french, example_ar, example_fr) VALUES
(1, 'السلام عليكم', 'salam 3likom', 'Bonjour / Paix sur vous', 'السلام عليكم، كيف داير؟', 'Bonjour, comment vas-tu ?'),
(1, 'صباح الخير', 'sbah lkhir', 'Bonjour (le matin)', 'صباح الخير، لاباس؟', 'Bonjour, ça va ?'),
(1, 'بسلامة', 'bslama', 'Au revoir', 'بسلامة، نشوفك غدا', 'Au revoir, à demain.'),
(1, 'سميتي', 'smiti', 'Je m''appelle', 'سميتي أمين', 'Je m''appelle Amine.'),
(1, 'عافاك', '3afak', 'S''il te plaît', 'عافاك عطيني الماء', 'S''il te plaît, donne-moi l''eau.'),
(1, 'شكرا', 'chokran', 'Merci', 'شكرا بزاف على المساعدة', 'Merci beaucoup pour l''aide.'),

(2, 'الدار', 'dar', 'Maison', 'الدار ديالي قريبة', 'Ma maison est proche.'),
(2, 'الوالدة', 'lwalida', 'La mère', 'الوالدة ديالي طيبة', 'Ma mère est gentille.'),
(2, 'ماكلة', 'makla', 'Nourriture', 'الماكلة المغربية بنينة', 'La cuisine marocaine est délicieuse.'),
(2, 'أتاي', 'atay', 'Thé', 'بغيت أتاي بالنعناع', 'Je veux un thé à la menthe.'),
(2, 'الماء', 'lma', 'Eau', 'عطيني الماء عافاك', 'Donne-moi l''eau s''il te plaît.'),
(2, 'اليوم', 'lyoum', 'Aujourd''hui', 'اليوم عندي محاضرة', 'Aujourd''hui j''ai un cours.'),

(3, 'فين كاين', 'fin kayn', 'Où se trouve', 'فين كاين الجامعة؟', 'Où se trouve l''université ?'),
(3, 'على اليمين', '3la limen', 'À droite', 'دوز على اليمين', 'Tourne à droite.'),
(3, 'طاكسي', 'taxi', 'Taxi', 'بغيت طاكسي', 'Je veux un taxi.'),
(3, 'محطة', 'mahatta', 'Station / arrêt', 'المحطة قدامنا', 'La station est devant nous.'),
(3, 'الثمن', 'thaman', 'Prix', 'الثمن شحال؟', 'Le prix, c''est combien ?'),
(3, 'مطار', 'mtar', 'Aéroport', 'المطار بعيد', 'L''aéroport est loin.'),

(4, 'سوق', 'souq', 'Marché', 'نمشي للسوق', 'Je vais au marché.'),
(4, 'شحال', 'chhal', 'Combien', 'شحال هذا؟', 'Combien coûte ceci ?'),
(4, 'غالي', 'ghali', 'Cher', 'هذا غالي بزاف', 'C''est trop cher.'),
(4, 'رخيص', 'rkhis', 'Pas cher', 'هذا رخيص', 'C''est pas cher.'),
(4, 'خلص', 'khalles', 'Payer', 'خلصت الحساب', 'J''ai payé l''addition.'),
(4, 'الفلوس', 'lflous', 'Argent', 'ما عنديش الفلوس', 'Je n''ai pas d''argent.'),

(5, 'طبيب', 'tbib', 'Médecin', 'بغيت نمشي للطبيب', 'Je veux aller chez le médecin.'),
(5, 'مريض', 'mrid', 'Malade', 'أنا مريض', 'Je suis malade.'),
(5, 'راسي كيوحعني', 'rasi kaywja3ni', 'J''ai mal à la tête', 'راسي كيوحعني بزاف', 'J''ai très mal à la tête.'),
(5, 'دوا', 'dwa', 'Médicament', 'خاصني دوا', 'J''ai besoin d''un médicament.'),
(5, 'مستشفى', 'spitar', 'Hôpital', 'المستشفى قريب', 'L''hôpital est proche.'),
(5, 'مساعدة', 'msa3ada', 'Aide', 'بغيت مساعدة', 'J''ai besoin d''aide.'),

(6, 'جامعة', 'jami3a', 'Université', 'كنسكن قريب من الجامعة', 'J''habite près de l''université.'),
(6, 'قسم', 'qism', 'Département / classe', 'أنا في قسم الاقتصاد', 'Je suis au département d''économie.'),
(6, 'أستاذ', 'ostad', 'Professeur', 'الأستاذ ديالنا مزيان', 'Notre professeur est bien.'),
(6, 'مكتبة', 'maktaba', 'Bibliothèque', 'كنسلف كتب من المكتبة', 'J''emprunte des livres à la bibliothèque.'),
(6, 'ورقة', 'waraqa', 'Papier / document', 'خاصني ورق للتصديق', 'J''ai besoin de papiers pour la légalisation.'),
(6, 'مزيان', 'mzyan', 'Bien', 'هذا مزيان بزاف', 'C''est très bien.');

/* ------------------------------------------------------------
   Quiz (6)
   ------------------------------------------------------------ */
INSERT INTO quizzes (id, category_id, title, description, level, sort_order) VALUES
(1, 1, 'Quiz — Salutations',          'Vérifiez les bases pour saluer et remercier avec naturel.',      'debutant',      1),
(2, 2, 'Quiz — Vie quotidienne',      'La famille, les repas et les moments de la journée.',            'debutant',      2),
(3, 3, 'Quiz — Transport & orientation', 'Se repérer et se déplacer en ville.',                         'debutant',      3),
(4, 4, 'Quiz — Achats & argent',      'Au marché et au café : demander le prix et payer.',              'intermediaire', 4),
(5, 5, 'Quiz — Santé & urgences',     'Décrire un symptôme et demander de l''aide.',                    'debutant',      5),
(6, 6, 'Quiz — Études & administration', 'L''université, les papiers et la vie étudiante.',             'intermediaire', 6);

/* Questions du quiz 1 — Salutations */
INSERT INTO questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_option, explanation, sort_order) VALUES
(1, 'Comment dit-on « bonjour » en darija ?', 'Salam 3likom', 'Bslama', 'Chokran', '3afak', 'a', 'La formule complète est « salam 3likom » ; on répond « wa 3likom salam ».', 1),
(1, 'Que répond-on à « salam 3likom » ?', 'Wa 3likom salam', 'Sbah lkhir', 'Bslama', 'Smiti', 'a', '« Wa 3likom salam » est la réponse traditionnelle à la salutation.', 2),
(1, 'Que signifie « chokran » ?', 'Merci', 'S''il te plaît', 'Au revoir', 'Bonjour', 'a', '« Chokran » signifie merci ; « chokran bezzaf » = merci beaucoup.', 3),
(1, 'Comment dit-on « au revoir » ?', 'Bslama', 'Ahlan', '3afak', 'Sbah lkhir', 'a', '« Bslama » signifie au revoir, littéralement « avec sécurité ».', 4),
(1, 'Que signifie « smiti » ?', 'Je m''appelle', 'J''habite à', 'Je viens de', 'Enchanté', 'a', '« Smiti » introduit son prénom : « smiti Amine » = je m''appelle Amine.', 5);

/* Questions du quiz 2 — Vie quotidienne */
INSERT INTO questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_option, explanation, sort_order) VALUES
(2, '« Dar » signifie…', 'Maison', 'Voiture', 'École', 'Marché', 'a', '« Dar » désigne la maison ; « dar dyali » = ma maison.', 1),
(2, 'Comment dit-on « eau » ?', 'Lma', 'Atay', 'Khobz', 'Qahwa', 'a', '« Lma » est l''eau. « Bghit lma » = je veux de l''eau.', 2),
(2, '« Makla » désigne…', 'La nourriture', 'La boisson', 'L''argent', 'La maison', 'a', '« Makla » vient de la racine « manger » et désigne la nourriture.', 3),
(2, '« Ghedda » signifie…', 'Demain', 'Hier', 'Aujourd''hui', 'Le matin', 'a', '« Ghedda » = demain ; « lyoum » = aujourd''hui ; « lbarah » = hier.', 4),
(2, '« Atay » est…', 'Le thé', 'L''eau', 'Le pain', 'Le tajine', 'a', '« Atay » est le thé, souvent servi à la menthe.', 5);

/* Questions du quiz 3 — Transport */
INSERT INTO questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_option, explanation, sort_order) VALUES
(3, '« Fin kayn… ? » signifie…', 'Où se trouve… ?', 'Combien ça coûte ?', 'Quand ?', 'Pourquoi ?', 'a', 'C''est la question indispensable pour demander son chemin.', 1),
(3, '« 3la limen » signifie…', 'À droite', 'À gauche', 'Tout droit', 'Près', 'a', '« 3la limen » = à droite ; « 3la lissar » = à gauche.', 2),
(3, '« Taxi » se traduit par…', 'Taxi', 'Bus', 'Train', 'Vélo', 'a', 'Le petit taxi circule en ville, le grand taxi relie les villes.', 3),
(3, '« Mahatta » désigne…', 'La station / l''arrêt', 'L''aéroport', 'Le billet', 'La route', 'a', '« Mahatta » peut être un arrêt de bus, une station ou une gare.', 4),
(3, '« Nichan » signifie…', 'Tout droit', 'À droite', 'À gauche', 'Loin', 'a', '« Nichan » = tout droit. « Mchi nichan » = va tout droit.', 5);

/* Questions du quiz 4 — Achats */
INSERT INTO questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_option, explanation, sort_order) VALUES
(4, '« Chhal ? » signifie…', 'Combien ?', 'Où ?', 'Quand ?', 'Comment ?', 'a', '« Chhal » sert à demander le prix ou la quantité.', 1),
(4, '« Ghali » veut dire…', 'Cher', 'Pas cher', 'Bon', 'Mauvais', 'a', '« Ghali » = cher. On entend souvent « ghali bezzaf » au souk.', 2),
(4, '« Rkhis » veut dire…', 'Pas cher', 'Cher', 'Grand', 'Petit', 'a', '« Rkhis » est le contraire de « ghali » : pas cher.', 3),
(4, '« Lflous » désigne…', 'L''argent', 'Le marché', 'Le prix', 'La monnaie', 'a', '« Lflous » est le mot courant pour l''argent.', 4),
(4, '« Khalles » signifie…', 'Payer', 'Vendre', 'Acheter', 'Donner', 'a', '« Khalles » = payer. « Khellest lhisab » = j''ai payé l''addition.', 5);

/* Questions du quiz 5 — Santé */
INSERT INTO questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_option, explanation, sort_order) VALUES
(5, '« Tbib » signifie…', 'Médecin', 'Pharmacie', 'Hôpital', 'Ambulance', 'a', '« Tbib » = médecin. « Bghit nmchi ltbib » = je veux aller chez le médecin.', 1),
(5, '« Ana mrid » signifie…', 'Je suis malade', 'Je suis fatigué', 'J''ai mal à la tête', 'Ça va', 'a', '« Mrid » = malade ; au féminin « mrida ».', 2),
(5, '« Rasi kaywja3ni » signifie…', 'J''ai mal à la tête', 'J''ai mal au ventre', 'J''ai de la fièvre', 'J''ai de la toux', 'a', '« Ras » = tête, « kaywja3ni » = me fait mal.', 3),
(5, '« Dwa » signifie…', 'Médicament', 'Eau', 'Repos', 'Douleur', 'a', '« Dwa » = médicament. « Khasni dwa » = j''ai besoin d''un médicament.', 4),
(5, '« Spitar » désigne…', 'L''hôpital', 'Le médecin', 'La pharmacie', 'L''ambulance', 'a', '« Spitar » vient de l''arabe « mustashfa » : l''hôpital.', 5);

/* Questions du quiz 6 — Études */
INSERT INTO questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_option, explanation, sort_order) VALUES
(6, '« Jami3a » signifie…', 'Université', 'École', 'Bibliothèque', 'Département', 'a', '« Jami3a » = université. « Ana talib fi jami3a » = je suis étudiant à l''université.', 1),
(6, '« Ostad » signifie…', 'Professeur', 'Étudiant', 'Ami', 'Livre', 'a', '« Ostad » = professeur. « Ostad dyelna mzyan » = notre professeur est bien.', 2),
(6, '« Maktaba » désigne…', 'La bibliothèque', 'L''université', 'Le papier', 'Le cours', 'a', '« Maktaba » = bibliothèque, lieu des livres.', 3),
(6, '« Waraqa » signifie…', 'Papier / document', 'Livre', 'Inscription', 'Administration', 'a', '« Waraqa » = papier ou document ; le pluriel est « waraq ».', 4),
(6, '« Mzyan » signifie…', 'Bien', 'Mal', 'Cher', 'Rapide', 'a', '« Mzyan » = bien. « Hada mzyan bezzaf » = c''est très bien.', 5);

/* ============================================================
   FIN DU FICHIER
   ============================================================ */
