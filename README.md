# Darija Learning 

Darija Learning est une application web pédagogique destinée principalement aux étudiants subsahariens francophones vivant au Maroc.

Elle permet d'apprendre progressivement le darija marocain afin de faciliter les échanges quotidiens, la communication avec les habitants et l'intégration dans l'environnement universitaire et social.

L'application propose plusieurs outils d'apprentissage : alphabet arabe, leçons thématiques, vocabulaire, quiz et suivi de progression.
---
## Application en ligne

Accéder à Darija Learning :
https://darija-learning.ethiodeploy.xyz/

---

## 1. Fonctionnalités

- **Accueil** : présentation, statistiques et mots aléatoires.
- **Alphabet** : les 28 lettres arabes avec nom, son, exemple et note.
- **Leçons** : 6 thèmes, 18 leçons, 5 expressions par leçon, progression utilisateur.
- **Vocabulaire** : 36 mots classés par thème, recherche et filtres.
- **Quiz** : 6 quiz de 5 questions, correction détaillée et historique des scores.
- **Compte** : inscription, connexion, déconnexion, profil, changement de mot de passe.
- **Tableau de bord** : progression, prochaine leçon, dernières activités.
---
## Déploiement

L'application est hébergée sur EthioDeploy.

- Hébergement : EthioDeploy
- Langage : PHP
- Base de données : MySQL
- URL : https://darija-learning.ethiodeploy.xyz/
---

## 2. Prérequis

- PHP **8.1+** (testé avec PHP 8.2 de XAMPP)
- MySQL / MariaDB (XAMPP)
- Un serveur web (Apache de XAMPP) ou `php -S localhost:8000`

Extensions PHP nécessaires : `pdo_mysql`, `mbstring`.

---

## 3.Créer et importer la base de données :

 
   - Ouvrir <http://localhost/phpmyadmin>
   - Cliquer sur **Nouvelle base de données**.
   - Saisir `darija_learning_simple`.
   - Choisir la collation `utf8mb4_unicode_ci`.
   - Cliquer sur **Créer**.
   - Sélectionner la base créée.
   - Aller dans **Importer**, choisir `database/darija_learning.sql`, puis cliquer sur **Exécuter**.

---

## 4. Compte de démonstration

| E-mail            | Mot de passe |
| ----------------- | ------------ |
| `demo@darija.ma`  | `Demo1234!`  |

Le compte est créé par le script SQL. Vous pouvez aussi créer un compte via `register.php`.

---

## 5. Structure du projet

```text
darija-learning-simple/
├── index.php               # Page d'accueil
├── login.php               # Connexion
├── register.php            # Inscription
├── logout.php              # Déconnexion
├── dashboard.php           # Tableau de bord
├── alphabet.php            # Les 28 lettres
├── lessons.php             # Liste + détail des leçons
├── vocabulary.php          # Vocabulaire avec recherche
├── quiz.php                # Liste, passage et correction des quiz
├── profile.php             # Profil et mot de passe
├── config/
│   └── database.php        # Connexion PDO
├── includes/
│   ├── functions.php       # Session, sécurité, auth, progression
│   ├── header.php          # En-tête + navigation
│   └── footer.php          # Pied de page
├── assets/
│   ├── css/style.css       # Styles (palette violette, responsive)
│   ├── js/script.js        # Menu mobile, synthèse vocale, formulaires
│   └── images/             # dossier vide (aucun fichier ajouté)
├── database/
│   └── darija_learning.sql # Structure + données de démonstration
├── .gitignore
└── README.md
```

---

## 6. Base de données

Tables créées par `database/darija_learning.sql` :

| Table          | Rôle                                         |
| -------------- | -------------------------------------------- |
| `users`        | Comptes utilisateurs                         |
| `categories`   | Thèmes (salutations, transport, santé, …)    |
| `lessons`      | Leçons rattachées à un thème                 |
| `lesson_items` | Expressions d'une leçon                      |
| `vocabulary`   | Mots classés par thème                       |
| `quizzes`      | Quiz rattachés à un thème                    |
| `questions`    | Questions à 4 options                        |
| `quiz_results` | Résultats des quiz par utilisateur           |
| `progress`     | Leçons terminées par utilisateur             |

Le script est **idempotent** : il supprime puis recrée les tables (les données existantes
sont donc perdues à chaque import).

---

## 7. Sécurité

- Mots de passe hachés avec `password_hash()` / vérifiés avec `password_verify()`.
- Requêtes préparées PDO (protection contre l'injection SQL).
- Échappement systématique des sorties avec `htmlspecialchars()` (`e()`).
- Jeton **CSRF** sur tous les formulaires en POST.
- Cookie de session `HttpOnly` + `SameSite=Lax`, régénération d'ID à la connexion.
- Limitation simple des tentatives de connexion (5 essais / 10 minutes).

> En production : servir le site en **HTTPS** et passer `secure` à `true`
> dans `session_set_cookie_params()` (`includes/functions.php`).

---

## 8. Répartition du travail (binôme)

| Membre | Fichiers |
| ------ | -------- |
| **Membre 1** | `index.php`, `alphabet.php`, `lessons.php`, `vocabulary.php`, `assets/css/style.css`, `includes/header.php`, `includes/footer.php`, `README.md` |
| **Membre 2** | `login.php`, `register.php`, `logout.php`, `dashboard.php`, `quiz.php`, `profile.php`, `config/database.php`, `database/darija_learning.sql`, `includes/functions.php`, `assets/js/script.js` |
| **En commun** | Données des leçons et du vocabulaire, design du tableau de bord, README, tests |

---

## 9. Personnalisation rapide

- **Couleurs** : variables CSS `--violet-*` et `--lilac-*` dans `assets/css/style.css`.
- **Leçons / vocabulaire / quiz** : tableaux correspondants dans `database/darija_learning.sql`.
- **Polices** : Google Fonts (`Inter`, `Noto Naskh Arabic`) chargées dans `includes/header.php`.

---

## 10. Remarques

- La prononciation utilise la **synthèse vocale du navigateur** (`SpeechSynthesis`, `ar-MA`).
  Le rendu dépend des voix arabes installées sur le système.
- Le projet est volontairement simple : pas de routeur, pas de framework, pas de Composer.
- Pensez à sauvegarder la base avant tout nouvel import du fichier SQL.
---
## Améliorations futures

Plusieurs évolutions peuvent être envisagées pour enrichir l'application :

- Ajouter de nouvelles leçons et expressions.
- Enrichir le vocabulaire avec davantage de thèmes.
- Améliorer le suivi des progrès des apprenants.
- Ajouter de nouveaux quiz et exercices interactifs.
- Proposer davantage de fonctionnalités pour faciliter l'apprentissage du darija.

Bon apprentissage — **شوية بشوية، كتوصل** (petit à petit, on y arrive).