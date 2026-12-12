<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\UserModel;

final class Auth
{
    private const COOKIE = 'remember_me';
    private const LIFETIME = 30 * 86400;
    private ?array $currentUser = null;

    public function __construct(private UserModel $users)
    {
        if (isset($_SESSION['user_id'], $_SESSION['password_version'])) {
            $user = $this->users->find((int) $_SESSION['user_id']);
            if ($user !== null &&
                hash_equals(hash('sha256', $user['password']), (string) $_SESSION['password_version'])) {
                $this->currentUser = $user;
                return;
            }

            unset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['password_version']);
        }

        $this->validateRememberMe();
    }

    public function login(array $user): void
    {
        session_regenerate_id(true);
        unset($_SESSION['product_app_csrf']);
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
        if ($user === null) {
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
