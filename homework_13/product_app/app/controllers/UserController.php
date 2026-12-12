<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\UserModel;
use PDOException;

final class UserController
{
    public function __construct(private Auth $auth, private UserModel $users)
    {
    }

    public function profile(): void
    {
        $user = $this->auth->user();
        $this->showProfile($user, $user['email']);
    }

    public function updateEmail(): void
    {
        $user = $this->auth->user();
        $email = textField($_POST, 'email');
        $error = null;

        if (!validAccountEmail($email)) {
            $error = 'Enter a valid email address of up to 100 characters.';
        } else {
            try {
                $this->users->updateEmail((int) $user['id'], $email);
                flash('Your email address was updated.');
                redirectTo('/profile');
            } catch (PDOException $exception) {
                if (!duplicateAccountValue($exception)) {
                    throw $exception;
                }
                $error = 'That email address belongs to another account.';
            }
        }

        http_response_code(422);
        $this->showProfile($user, $email, $error);
    }

    public function passwordForm(): void
    {
        $this->showPassword();
    }

    public function updatePassword(): void
    {
        $user = $this->auth->user();
        $current = passwordField('current_password');
        $password = passwordField('new_password');
        $confirmation = passwordField('confirm_password');
        $errors = [];

        if (strlen($current) > 72 || str_contains($current, "\0") ||
            !password_verify($current, $user['password'])) {
            $errors['current_password'] = 'The current password is incorrect.';
        }

        if (!validNewPassword($password)) {
            $errors['new_password'] = 'Use at least 8 characters and at most 72 bytes.';
        }

        if ($confirmation === '' || $password !== $confirmation) {
            $errors['confirm_password'] = 'The new passwords must match.';
        }

        if ($errors !== []) {
            http_response_code(422);
            $this->showPassword($errors);
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        if (!$this->users->updatePassword((int) $user['id'], $user['password'], $hash)) {
            flash('The account changed in another request. Please log in again.', 'error');
            redirectTo('/login');
        }

        $user['password'] = $hash;
        $this->auth->forgetCookie();
        $this->auth->login($user);
        flash('Your password was changed. Saved logins have been cleared.');
        redirectTo('/profile');
    }

    private function showProfile(array $user, string $email, ?string $error = null): void
    {
        view('user/profile', [
            'title' => 'Profile',
            'username' => $user['username'],
            'createdAt' => $user['created_at'],
            'email' => $email,
            'error' => $error,
        ]);
    }

    private function showPassword(array $errors = []): void
    {
        view('user/change-password', ['title' => 'Change password', 'errors' => $errors]);
    }
}
