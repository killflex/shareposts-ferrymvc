<?php

declare(strict_types=1);

session_start();

function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrf(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function flash(string $name = '', string $message = '', string $class = 'alert theme-success'): void
{
    if (!empty($name)) {
        // Set flash message
        if (!empty($message) && empty($_SESSION[$name])) {
            $_SESSION[$name] = $message;
            $_SESSION[$name . '_class'] = $class;
        }
        // Display and clear flash message
        elseif (!empty($_SESSION[$name])) {
            $class = $_SESSION[$name . '_class'] ?? $class;
            echo '
                <div class="' . htmlspecialchars($class) . '" role="alert"> 
                    <p>' . htmlspecialchars($_SESSION[$name]) . '</p> 
                </div>
                ';
            unset($_SESSION[$name], $_SESSION[$name . '_class']);
        }
    }
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function loginUser(int $id, string $name, string $email): void
{
    $_SESSION['user_id'] = $id;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;
}

function logoutUser(): void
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
