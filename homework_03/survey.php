<?php
session_start();

if (!isset($_SESSION['week03']['registration'])) {
    header('Location: register.php');
    exit;
}

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$languages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$experienceLevels = ['Beginner', 'Intermediate', 'Advanced'];
$interestOptions = [
    'Web Development',
    'Mobile Apps',
    'Data Science',
    'Cybersecurity',
    'AI/ML',
];

$previousSurvey = $_SESSION['week03']['survey'] ?? [];
$language = $previousSurvey['language'] ?? '';
$experience = $previousSurvey['experience'] ?? '';
$interests = $previousSurvey['interests'] ?? [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedLanguage = $_POST['language'] ?? '';
    $postedExperience = $_POST['experience'] ?? '';
    $postedInterests = $_POST['interests'] ?? [];

    $language = in_array($postedLanguage, $languages, true) ? $postedLanguage : '';
    $experience = in_array($postedExperience, $experienceLevels, true)
        ? $postedExperience
        : '';

    // Keep only choices offered by the form.
    $interests = [];

    if (is_array($postedInterests)) {
        foreach ($interestOptions as $option) {
            if (in_array($option, $postedInterests, true)) {
                $interests[] = $option;
            }
        }
    }

    if ($language === '') {
        $errors['language'] = 'Select a programming language.';
    }

    if ($experience === '') {
        $errors['experience'] = 'Select your experience level.';
    }

    if ($interests === []) {
        $errors['interests'] = 'Select at least one interest.';
    }

    if ($errors === []) {
        $_SESSION['week03']['survey'] = [
            'language' => $language,
            'experience' => $experience,
            'interests' => $interests,
        ];

        header('Location: summary.php', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey | Registration &amp; Survey</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <p class="step">Step 2 of 3</p>
        <h1>Programming Survey</h1>

        <form method="post" action="survey.php">
            <div class="field">
                <label for="language">Favorite Programming Language</label>
                <select id="language" name="language" required>
                    <option value="" <?= $language === '' ? 'selected' : '' ?>>
                        Select a language
                    </option>
                    <?php foreach ($languages as $option): ?>
                        <option value="<?= escapeHtml($option) ?>"
                                <?= $language === $option ? 'selected' : '' ?>>
                            <?= escapeHtml($option) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['language'])): ?>
                    <p class="error"><?= escapeHtml($errors['language']) ?></p>
                <?php endif; ?>
            </div>

            <fieldset>
                <legend>Experience Level</legend>
                <div class="choices">
                    <?php foreach ($experienceLevels as $option): ?>
                        <label>
                            <input type="radio" name="experience" value="<?= escapeHtml($option) ?>"
                                   <?= $experience === $option ? 'checked' : '' ?> required>
                            <?= escapeHtml($option) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['experience'])): ?>
                    <p class="error"><?= escapeHtml($errors['experience']) ?></p>
                <?php endif; ?>
            </fieldset>

            <fieldset>
                <legend>Interests</legend>
                <p class="hint">Select at least one.</p>
                <div class="choices">
                    <?php foreach ($interestOptions as $option): ?>
                        <label>
                            <input type="checkbox" name="interests[]" value="<?= escapeHtml($option) ?>"
                                   <?= in_array($option, $interests, true) ? 'checked' : '' ?>>
                            <?= escapeHtml($option) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['interests'])): ?>
                    <p class="error"><?= escapeHtml($errors['interests']) ?></p>
                <?php endif; ?>
            </fieldset>

            <button type="submit">View Summary</button>
        </form>
    </main>
</body>
</html>