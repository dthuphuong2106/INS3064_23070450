<?php
session_start();

function postText(string $field): string
{
    $value = $_POST[$field] ?? '';
    return is_string($value) ? $value : '';
}

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$fullName = '';
$email = '';
$age = '';
$gender = '';
$errors = [];
$genderOptions = ['Male', 'Female', 'Other'];

// Validate the registration before storing the profile in the session.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim(postText('full_name'));
    $email = trim(postText('email'));
    $age = trim(postText('age'));
    $gender = postText('gender');
    $password = postText('password');
    $confirmPassword = postText('confirm_password');

    if ($fullName === '') {
        $errors['full_name'] = 'Enter your full name.';
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if (strlen($password) < 6) {
        $errors['password'] = 'Use at least 6 characters.';
    }

    if ($confirmPassword === '') {
        $errors['confirm_password'] = 'Confirm your password.';
    } elseif ($confirmPassword !== $password) {
        $errors['confirm_password'] = 'The passwords do not match.';
    }

    $validAge = filter_var($age, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 10, 'max_range' => 100],
    ]);

    if ($validAge === false) {
        $errors['age'] = 'Enter a whole number between 10 and 100.';
    }

    if (!in_array($gender, $genderOptions, true)) {
        $errors['gender'] = 'Select a gender.';
    }

    if ($errors === []) {
        // Start a new registration and clear any previous survey answers.
        $_SESSION['week03'] = [
            'registration' => [
                'full_name' => $fullName,
                'email' => $email,
                'age' => $validAge,
                'gender' => $gender,
            ],
        ];

        header('Location: survey.php', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | Registration &amp; Survey</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <p class="step">Step 1 of 3</p>
        <h1>Registration</h1>

        <form method="post" action="register.php">
            <div class="field">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name"
                       value="<?= escapeHtml($fullName) ?>" autocomplete="name" required>
                <?php if (isset($errors['full_name'])): ?>
                    <p class="error"><?= escapeHtml($errors['full_name']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="<?= escapeHtml($email) ?>" autocomplete="email" required>
                <?php if (isset($errors['email'])): ?>
                    <p class="error"><?= escapeHtml($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       minlength="6" autocomplete="new-password" required>
                <?php if (isset($errors['password'])): ?>
                    <p class="error"><?= escapeHtml($errors['password']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password"
                       autocomplete="new-password" required>
                <?php if (isset($errors['confirm_password'])): ?>
                    <p class="error"><?= escapeHtml($errors['confirm_password']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="age">Age</label>
                <input type="number" id="age" name="age" min="10" max="100" step="1"
                       value="<?= escapeHtml($age) ?>" required>
                <?php if (isset($errors['age'])): ?>
                    <p class="error"><?= escapeHtml($errors['age']) ?></p>
                <?php endif; ?>
            </div>

            <fieldset>
                <legend>Gender</legend>
                <div class="choices">
                    <?php foreach ($genderOptions as $option): ?>
                        <label>
                            <input type="radio" name="gender" value="<?= escapeHtml($option) ?>"
                                   <?= $gender === $option ? 'checked' : '' ?> required>
                            <?= escapeHtml($option) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['gender'])): ?>
                    <p class="error"><?= escapeHtml($errors['gender']) ?></p>
                <?php endif; ?>
            </fieldset>

            <button type="submit">Continue to Survey</button>
        </form>
    </main>
</body>
</html>