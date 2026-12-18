<?php
declare(strict_types=1);

/**
 * Fonctions communes : session, sécurité, authentification, progression.
 * Ce fichier est inclus au début de chaque page.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => false, // à passer à true si le site est servi en HTTPS
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/../config/database.php';

/* ------------------------------------------------------------------
 *  Échappement et navigation
 * ------------------------------------------------------------------ */

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

/* ------------------------------------------------------------------
 *  Protection CSRF
 * ------------------------------------------------------------------ */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Session expirée. Rechargez la page puis réessayez.');
    }
}

/* ------------------------------------------------------------------
 *  Messages flash (affichés une seule fois)
 * ------------------------------------------------------------------ */

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flash_messages(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);

    return $messages;
}

/* ------------------------------------------------------------------
 *  Authentification
 * ------------------------------------------------------------------ */

function current_user(): ?array
{
    static $user = false;

    if ($user !== false) {
        return $user;
    }

    $id = (int) ($_SESSION['user_id'] ?? 0);

    if ($id <= 0) {
        return $user = null;
    }

    $stmt = db()->prepare(
        'SELECT id, full_name, email, created_at, last_login_at
         FROM users WHERE id = ? LIMIT 1'
    );
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    if (!$row) {
        unset($_SESSION['user_id']);
        return $user = null;
    }

    return $user = $row;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function require_login(): array
{
    $user = current_user();

    if (!$user) {
        flash('info', 'Connectez-vous pour accéder à cette page.');
        redirect('login.php');
    }

    return $user;
}

function login_user(int $userId): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

/* ------------------------------------------------------------------
 *  Affichage
 * ------------------------------------------------------------------ */

function initials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    $out = '';

    foreach (array_slice($parts, 0, 2) as $part) {
        if ($part !== '') {
            $out .= mb_strtoupper(mb_substr($part, 0, 1));
        }
    }

    return $out !== '' ? $out : '?';
}

function level_label(string $level): string
{
    return match ($level) {
        'intermediaire' => 'Intermédiaire',
        'avance'        => 'Avancé',
        default         => 'Débutant',
    };
}

function level_class(string $level): string
{
    return match ($level) {
        'intermediaire' => 'level-inter',
        'avance'        => 'level-advanced',
        default         => 'level-beginner',
    };
}

function format_date(?string $date): string
{
    if ($date === null || $date === '') {
        return '—';
    }

    $timestamp = strtotime($date);

    return $timestamp ? date('d/m/Y', $timestamp) : '—';
}

function format_percentage(float|int $value): string
{
    return rtrim(rtrim(number_format((float) $value, 1, ',', ''), '0'), ',') . ' %';
}

/* ------------------------------------------------------------------
 *  Progression et statistiques
 * ------------------------------------------------------------------ */

function completed_lesson_ids(int $userId): array
{
    $stmt = db()->prepare('SELECT lesson_id FROM progress WHERE user_id = ?');
    $stmt->execute([$userId]);

    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}

function mark_lesson_completed(int $userId, int $lessonId): void
{
    $stmt = db()->prepare(
        'INSERT INTO progress (user_id, lesson_id, completed_at)
         VALUES (?, ?, NOW())
         ON DUPLICATE KEY UPDATE completed_at = VALUES(completed_at)'
    );
    $stmt->execute([$userId, $lessonId]);
}

function user_stats(int $userId): array
{
    $totalLessons = (int) db()->query('SELECT COUNT(*) FROM lessons')->fetchColumn();

    $stmt = db()->prepare('SELECT COUNT(*) FROM progress WHERE user_id = ?');
    $stmt->execute([$userId]);
    $completed = (int) $stmt->fetchColumn();

    $stmt = db()->prepare('SELECT COUNT(*) FROM quiz_results WHERE user_id = ?');
    $stmt->execute([$userId]);
    $quizCount = (int) $stmt->fetchColumn();

    $stmt = db()->prepare('SELECT COALESCE(AVG(percentage), 0) FROM quiz_results WHERE user_id = ?');
    $stmt->execute([$userId]);
    $average = (float) $stmt->fetchColumn();

    return [
        'total_lessons' => $totalLessons,
        'completed'     => $completed,
        'quiz_count'    => $quizCount,
        'average'       => $average,
        'percent'       => $totalLessons > 0
            ? (int) round($completed / $totalLessons * 100)
            : 0,
    ];
}

function best_score(int $userId, int $quizId): ?float
{
    $stmt = db()->prepare(
        'SELECT MAX(percentage) FROM quiz_results WHERE user_id = ? AND quiz_id = ?'
    );
    $stmt->execute([$userId, $quizId]);
    $score = $stmt->fetchColumn();

    return $score === null || $score === false ? null : (float) $score;
}
