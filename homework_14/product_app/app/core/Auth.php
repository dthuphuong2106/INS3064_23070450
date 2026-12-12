<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\UserModel;

final class Auth
{
    private const COOKIE = 'remember_me';
    private const LIFETIME = 30 * 86400;
    private const SESSION_IDLE_LIMIT = 30 * 60;
    private ?array $currentUser = null;

    public function __construct(private UserModel $users, private RateLimiter $rateLimiter)
    {
        if (isset($_SESSION['user_id'], $_SESSION['password_version'])) {
            $user = $this->users->find((int) $_SESSION['user_id']);
            if ($user !== null && time() - (int) ($_SESSION['last_activity'] ?? 0) < self::SESSION_IDLE_LIMIT &&
                hash_equals(hash('sha256', $user['password']), (string) $_SESSION['password_version'])) {
                $this->currentUser = $user;
                $_SESSION['last_activity'] = time();
                return;
            }

            unset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['password_version'], $_SESSION['last_activity']);
            Csrf::reset();
        }

        $this->validateRememberMe();
    }

    public function verifyCredentials(string $identifier, string $password, string $ip): array
    {
        return $this->rateLimiter->attempt($ip, function () use ($identifier, $password): ?array {
            $user = null;
            if ($identifier !== '' && strlen($identifier) <= 100) {
                $user = str_contains($identifier, '@')
                    ? $this->users->findByEmail($identifier)
                    : $this->users->findByUsername($identifier);
            }

            $validPassword = strlen($password) <= 72 && !str_contains($password, "\0");
            // Use a dummy bcrypt hash so unknown users still take a password verification path.
            $hash = $user['password'] ?? '$2y$10$7sF0sPpTgUACbi5oRm3LuuByYcd1eX5GCV1T/oSVF9Yub78vBPRYe';
            $verified = password_verify($validPassword ? $password : '', $hash);

            return $user !== null && $validPassword && $verified ? $user : null;
        });
    }

    public function login(array $user): void
    {
        session_regenerate_id(true);
        Csrf::reset();
        $_SESSION['last_activity'] = time();
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['password_version'] = hash('sha256', $user['password']);
        $this->currentUser = $user;
    }

    public function logout(): void
    {
        if ($this->currentUser !== null) {
            $this->users->clearRememberToken((int) $this->currentUser['id']);
        }

        $this->forgetCookie();
        $this->currentUser = null;
        $_SESSION = [];
        session_destroy();

        $cookieName = session_name();
        $options = session_get_cookie_params();
        unset($options['lifetime']);
        setcookie($cookieName, '', ['expires' => time() - 3600] + $options);
        unset($_COOKIE[$cookieName]);
        session_id('');

        // A fresh anonymous session carries the one-time logout notice.
        session_start();
        flash('You have been logged out.');
    }

    public function check(): bool
    {
        return $this->currentUser !== null;
    }

    public function user(): ?array
    {
        return $this->currentUser;
    }

    public function rememberMe(): void
    {
        if ($this->currentUser === null) {
            return;
        }

        $token = bin2hex(random_bytes(32));
        $expires = time() + self::LIFETIME;
        $saved = $this->users->saveRememberToken(
            (int) $this->currentUser['id'],
            $this->currentUser['password'],
            hash('sha256', $token),
            $expires
        );

        if ($saved) {
            $this->writeCookie($token, $expires);
        }
    }

    public function validateRememberMe(): void
    {
        $token = $_COOKIE[self::COOKIE] ?? null;
        if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            return;
        }

        $now = time();
        $hash = hash('sha256', $token);
        $user = $this->users->findByRememberToken($hash, $now);
        if ($user === null || !hash_equals($user['remember_token'], $hash)) {
            $this->forgetCookie();
            return;
        }

        // Replace a used token without extending its original expiry.
        $replacement = bin2hex(random_bytes(32));
        if ($this->users->rotateRememberToken((int) $user['id'], $hash, hash('sha256', $replacement), $now)) {
            $this->login($user);
            $this->writeCookie($replacement, (int) $user['remember_expires_at']);
        }
    }

    public function forgetCookie(): void
    {
        $this->writeCookie('', time() - 3600);
        unset($_COOKIE[self::COOKIE]);
    }

    private function writeCookie(string $value, int $expires): void
    {
        $session = session_get_cookie_params();
        setcookie(self::COOKIE, $value, [
            'expires' => $expires,
            'path' => $session['path'],
            'secure' => $session['secure'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}
