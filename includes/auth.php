<?php
// includes/auth.php — session handling and login / role checks.
// Every page that needs the logged-in user includes this file first.

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    if (isset($pdo) && $pdo instanceof PDO) {
        $handler = new class($pdo) implements SessionHandlerInterface {
            private PDO $pdo;

            public function __construct(PDO $pdo)
            {
                $this->pdo = $pdo;
            }

            public function open(string $path, string $name): bool
            {
                return true;
            }

            public function close(): bool
            {
                return true;
            }

            public function read(string $id): string|false
            {
                $stmt = $this->pdo->prepare('SELECT data FROM sessions WHERE id = :id LIMIT 1');
                $stmt->execute([':id' => $id]);
                $row = $stmt->fetch();
                return $row !== false ? (string) $row['data'] : '';
            }

            public function write(string $id, string $data): bool
            {
                $stmt = $this->pdo->prepare(
                    'INSERT INTO sessions (id, data, last_access) VALUES (:id, :data, :ts)
                     ON DUPLICATE KEY UPDATE data = VALUES(data), last_access = VALUES(last_access)'
                );
                return $stmt->execute([':id' => $id, ':data' => $data, ':ts' => time()]);
            }

            public function destroy(string $id): bool
            {
                $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE id = :id');
                return $stmt->execute([':id' => $id]);
            }

            public function gc(int $max_lifetime): int|false
            {
                $stmt = $this->pdo->prepare('DELETE FROM sessions WHERE last_access < :cutoff');
                $stmt->execute([':cutoff' => time() - $max_lifetime]);
                return $stmt->rowCount();
            }
        };
        session_set_save_handler($handler, true);
    }
    session_start();
}

/** The currently logged-in user row, or null for guests. */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/** True when a user is logged in. */
function is_logged_in(): bool
{
    return current_user() !== null;
}

/** True when the logged-in user is an admin. */
function is_admin(): bool
{
    $user = current_user();
    return $user !== null && $user['role'] === 'admin';
}

/** Send guests to the login page. Call at the top of protected pages. */
function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please log in to continue.');
        header('Location: ' . login_url());
        exit;
    }
}

/**
 * Admin-only guard. Guests and customers are sent to the login page
 * with a message; direct POST attempts from a non-admin receive a
 * 403-style message and nothing is changed.
 */
function require_admin(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please log in as an administrator to continue.');
        header('Location: ' . login_url());
        exit;
    }
    if (!is_admin()) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            http_response_code(403);
            die('Forbidden: administrator access is required for this action.');
        }
        flash('error', 'Administrator access is required.');
        header('Location: ' . login_url());
        exit;
    }
}

/** Login URL relative to the current folder (root pages vs admin/ pages). */
function login_url(): string
{
    // Admin pages live one folder deeper, so their login link needs ../
    $inAdmin = str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/');
    return $inAdmin ? '../login.php' : 'login.php';
}

/** Store the user in the session after a successful login. */
function login_user(array $user): void
{
    // Regenerate the session id on login to prevent session fixation.
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'        => (int) $user['id'],
        'full_name' => $user['full_name'],
        'email'     => $user['email'],
        'phone'     => $user['phone'],
        'address'   => $user['address'],
        'role'      => $user['role'],
    ];
}

/** Log the user out and destroy the session. */
function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
