<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Personal information displayed in the profile section.
$fullName = 'Duong Thu Phuong';
$studentId = '23070450';
$major = 'Management Information Systems';
$profileInitials = 'DTP';

$bio = "I am a $major student at the International School, Vietnam National University, Hanoi. "
    . 'I enjoy turning business requirements into practical information systems and using data to understand how those systems perform.';

$pageTitle = "$fullName | Student Portfolio";
$studentLabel = 'Student ID: ' . $studentId;

// Portfolio content displayed in the education, skills, and interests sections.
$education = [
    [
        'school' => 'International School, Vietnam National University, Hanoi',
        'program' => 'Bachelor’s studies in Management Information Systems',
        'period' => 'Current',
    ],
    [
        'school' => '[SONG CONG HIGH SCHOOL]',
        'program' => 'Upper secondary education',
        'period' => 'Completed',
    ],
];

$skills = [
    ['name' => 'SQL and MySQL', 'level' => 'Intermediate'],
    ['name' => 'PHP Web Development', 'level' => 'Intermediate'],
    ['name' => 'Database Design', 'level' => 'Intermediate'],
    ['name' => 'Python for Data Analysis', 'level' => 'Beginner'],
];

$interests = [
    'Learning languages',
    'Designing databases for practical projects',
    'Exploring data visualization',
];

// Escape text before displaying it in HTML.
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapeHtml($pageTitle) ?></title>
    <style>
        :root {
            color-scheme: light;
            --page: #f1f5f3;
            --surface: #ffffff;
            --ink: #172b25;
            --muted: #496058;
            --accent: #15634f;
            --soft: #e7f3ec;
            --border: #d5e3dc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--page);
            color: var(--ink);
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            line-height: 1.6;
        }

        .container {
            max-width: 980px;
            margin: 0 auto;
            padding: 40px 20px 24px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 28px;
            padding: clamp(24px, 5vw, 48px);
            background: #103d32;
            color: #fff;
            border-radius: 20px;
        }

        .avatar {
            display: grid;
            flex: 0 0 96px;
            width: 96px;
            height: 96px;
            place-items: center;
            border-radius: 50%;
            background: #cdebd8;
            color: #103d32;
            font-size: 1.6rem;
            font-weight: 750;
        }

        h1, h2, h3, p {
            margin-top: 0;
        }

        h1 {
            margin-bottom: 4px;
            font-size: clamp(1.9rem, 5vw, 3rem);
            line-height: 1.15;
        }

        .profile-meta {
            margin-bottom: 14px;
            color: #cdebd8;
            font-weight: 600;
        }

        .bio {
            max-width: 65ch;
            margin-bottom: 0;
        }

        .sections {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-top: 20px;
        }

        .card {
            padding: 24px;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: var(--surface);
        }

        .card h2 {
            margin-bottom: 16px;
            color: var(--accent);
            font-size: 1.3rem;
        }

        .education-list,
        .skill-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .education-list li + li,
        .skill-list li + li {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
        }

        .education-list h3 {
            margin-bottom: 4px;
            font-size: 1rem;
        }

        .education-list p {
            margin-bottom: 0;
            color: var(--muted);
        }

        .skill-list li {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 6px 12px;
        }

        .skill-level {
            padding: 2px 10px;
            border-radius: 999px;
            background: var(--soft);
            color: var(--accent);
            font-size: 0.86rem;
            font-weight: 650;
        }

        .interests-card {
            grid-column: 1 / -1;
        }

        .interest-list {
            margin: 0;
            padding-left: 1.25rem;
        }

        footer {
            margin-top: 20px;
            color: var(--muted);
            font-size: 0.9rem;
            text-align: center;
        }

        @media (max-width: 640px) {
            .container {
                padding-top: 20px;
            }

            .profile {
                flex-direction: column;
                align-items: flex-start;
            }

            .sections {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Profile introduction and photo placeholder. -->
        <header class="profile">
            <div class="avatar" role="img" aria-label="Profile photo placeholder">
                <?= escapeHtml($profileInitials) ?>
            </div>
            <div>
                <h1><?= escapeHtml($fullName) ?></h1>
                <p class="profile-meta">
                    <?= escapeHtml($studentLabel) ?> · <?= escapeHtml($major) ?>
                </p>
                <p class="bio"><?= escapeHtml($bio) ?></p>
            </div>
        </header>

        <!-- Education, skills, and interests are rendered from PHP arrays. -->
        <main class="sections">
            <section class="card">
                <h2>Education</h2>
                <ul class="education-list">
                    <?php foreach ($education as $entry): ?>
                        <li>
                            <h3><?= escapeHtml($entry['school']) ?></h3>
                            <p><?= escapeHtml($entry['program']) ?></p>
                            <p><?= escapeHtml($entry['period']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="card">
                <h2>Technical Skills</h2>
                <ul class="skill-list">
                    <?php foreach ($skills as $skill): ?>
                        <li>
                            <span><?= escapeHtml($skill['name']) ?></span>
                            <span class="skill-level"><?= escapeHtml($skill['level']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="card interests-card">
                <h2>Interests</h2>
                <ul class="interest-list">
                    <?php foreach ($interests as $interest): ?>
                        <li><?= escapeHtml($interest) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </main>

        <footer>
            Last updated: <?= date('d M Y, H:i') ?>
        </footer>
    </div>
</body>
</html>