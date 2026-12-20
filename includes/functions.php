<?php
/** Shared helpers used throughout BMDS. */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Escape dynamic values before rendering them in HTML. */
function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Redirect visitors who do not have the required role. */
function require_role(string $role): void
{
    $currentPath = str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? '');
    $isNestedPage = preg_match('~/(admin|donor|user)/~', $currentPath) === 1;
    $loginPath = $isNestedPage ? '../login.php' : 'login.php';

    if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== $role) {
        header('Location: ' . $loginPath);
        exit;
    }
}

/** Create or return the session CSRF token. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/** Reject POST requests without a valid CSRF token. */
function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    if (!is_string($submittedToken) || !is_string($sessionToken) || $sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
        http_response_code(403);
        exit('Invalid form token. Please reload the page and try again.');
    }
}

/** Store a one-time message for the next page. */
function flash(string $message, string $type = 'info'): void
{
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type,
    ];
}

/** Render and clear the one-time message. */
function show_flash(): void
{
    if (empty($_SESSION['flash'])) {
        return;
    }

    $message = $_SESSION['flash'];
    unset($_SESSION['flash']);

    $allowedTypes = ['success', 'danger', 'warning', 'info'];
    $type = in_array($message['type'] ?? 'info', $allowedTypes, true)
        ? $message['type']
        : 'info';

    echo '<div class="alert alert-' . h($type) . '">' . h($message['message'] ?? '') . '</div>';
}
