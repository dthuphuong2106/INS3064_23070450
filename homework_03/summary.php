<?php
session_start();

if (!isset($_SESSION['week03']['registration'], $_SESSION['week03']['survey'])) {
    header('Location: register.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'start_over') {
    session_unset();
    session_destroy();

    header('Location: register.php', true, 303);
    exit;
}

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$registration = $_SESSION['week03']['registration'];
$survey = $_SESSION['week03']['survey'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summary | Registration &amp; Survey</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="card">
        <p class="step">Step 3 of 3</p>
        <h1>Thank you, <?= escapeHtml($registration['full_name']) ?>!</h1>
        <p>Here are your registration details and survey answers.</p>

        <section>
            <h2>Registration Details</h2>
            <dl>
                <dt>Full Name</dt>
                <dd><?= escapeHtml($registration['full_name']) ?></dd>

                <dt>Email</dt>
                <dd><?= escapeHtml($registration['email']) ?></dd>

                <dt>Age</dt>
                <dd><?= escapeHtml((string) $registration['age']) ?></dd>

                <dt>Gender</dt>
                <dd><?= escapeHtml($registration['gender']) ?></dd>
            </dl>
        </section>

        <section>
            <h2>Survey Answers</h2>
            <dl>
                <dt>Favorite Programming Language</dt>
                <dd><?= escapeHtml($survey['language']) ?></dd>

                <dt>Experience Level</dt>
                <dd><?= escapeHtml($survey['experience']) ?></dd>

                <dt>Interests</dt>
                <dd><?= escapeHtml(implode(', ', $survey['interests'])) ?></dd>
            </dl>
        </section>

        <form method="post" action="summary.php">
            <button type="submit" name="action" value="start_over">Start Over</button>
        </form>
    </main>
</body>
</html>