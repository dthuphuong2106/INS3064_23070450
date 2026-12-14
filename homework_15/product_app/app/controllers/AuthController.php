<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\UserModel;
use PDOException;

final class AuthController
{
    public function __construct(private Auth $auth, private UserModel $users)
    {
    }

    public function loginForm(): void
    {
        $this->showLogin('', false);
    }

    public function login(): void
    {
        $identifier = textField($_POST, 'identifier');
        $password = passwordField('password');
        $remember = textField($_POST, 'remember_me') === '1';
        $result = $this->auth->verifyCredentials($identifier, $password, $_SERVER['REMOTE_ADDR'] ?? '');

        if ($result['retry_after'] > 0) {
            $seconds = $result['retry_after'];
            $minutes = (int) ceil($seconds / 60);
            header('Retry-After: ' . $seconds);
            http_response_code(429);
            $this->showLogin($identifier, $remember, "Too many login attempts. Please try again in {$minutes} minute(s).");
            return;
        }

        $user = $result['user'];
        if ($user === null) {
            http_response_code(422);
            $this->showLogin($identifier, $remember, 'The username, email, or password is incorrect.');
            return;
        }

        $this->auth->login($user);
        if ($remember) {
            $this->auth->rememberMe();
        } else {
            $this->auth->forgetCookie();
        }

        flash('You are logged in.');
        redirectTo('/products');
    }

    public function registerForm(): void
    {
        $this->showRegister('', '');
    }

    public function register(): void
    {
        $username = textField($_POST, 'username');
        $email = textField($_POST, 'email');
        $password = passwordField('password');
        $confirmation = passwordField('confirm_password');
        $errors = [];

        if (!preg_match('/\A[a-zA-Z0-9_.-]{1,50}\z/', $username)) {
            $errors['username'] = 'Use 1 to 50 letters, numbers, underscores, periods, or hyphens.';
        } elseif ($this->users->findByUsername($username) !== null) {
            $errors['username'] = 'That username is already in use.';
        }

        if (!validAccountEmail($email)) {
            $errors['email'] = 'Enter a valid email address of up to 100 characters.';
        } elseif ($this->users->findByEmail($email) !== null) {
            $errors['email'] = 'That email address is already registered.';
        }

        if (!validNewPassword($password)) {
            $errors['password'] = 'Use at least 8 characters and at most 72 bytes.';
        }

        if ($confirmation === '' || $password !== $confirmation) {
            $errors['confirm_password'] = 'The passwords must match.';
        }

        if ($errors === []) {
            try {
                $this->users->create($username, $email, password_hash($password, PASSWORD_DEFAULT));
                flash('Your account was created. You can now log in.');
                redirectTo('/login');
            } catch (PDOException $error) {
                if (!duplicateAccountValue($error)) {
                    throw $error;
                }
                $errors['account'] = 'The username or email is already registered.';
            }
        }

        http_response_code(422);
        $this->showRegister($username, $email, $errors);
    }

    public function logout(): void
    {
        $this->auth->logout();
        redirectTo('/login');
    }

    private function showLogin(string $identifier, bool $remember, ?string $error = null): void
    {
        view('auth/login', compact('identifier', 'remember', 'error') + ['title' => 'Log in']);
    }

    private function showRegister(string $username, string $email, array $errors = []): void
    {
        view('auth/register', compact('username', 'email', 'errors') + ['title' => 'Register']);
    }
}
