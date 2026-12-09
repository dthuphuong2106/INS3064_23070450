<?php
// Each student has a name and an indexed array of test scores.
$students = [
    ['name' => 'Alice Nguyen', 'scores' => [85, 92, 78, 90]],
    ['name' => 'Bob Tran', 'scores' => [70, 65, 80, 72]],
    ['name' => 'Chi Le', 'scores' => [100, 100, 100, 100]],
    ['name' => 'Duy Pham', 'scores' => [0, 65, 70, 80]],
    ['name' => 'Ha Vu', 'scores' => [75, 75, 75, 75]],
    ['name' => 'Linh Hoang', 'scores' => [88, 90, 92, 90]],
    ['name' => 'Minh Dao', 'scores' => [60, 65, 70, 65]],
];

// Add the scores with a for loop and round the average to one decimal place.
function calculateAverage(array $scores): float
{
    $total = 0;
    $scoreCount = count($scores);

    for ($index = 0; $index < $scoreCount; $index++) {
        $total += $scores[$index];
    }

    return round($total / $scoreCount, 1);
}

// Check grade thresholds from highest to lowest.
function assignGrade(float $average): string
{
    if ($average >= 90) {
        return 'A';
    } elseif ($average >= 80) {
        return 'B';
    } elseif ($average >= 70) {
        return 'C';
    } elseif ($average >= 60) {
        return 'D';
    } else {
        return 'F';
    }
}

// Calculate the statistics for each student.
$results = [];

foreach ($students as $student) {
    $scores = $student['scores'];
    $average = calculateAverage($scores);

    $results[] = [
        'name' => $student['name'],
        'scores' => $scores,
        'average' => $average,
        'highest' => max($scores),
        'lowest' => min($scores),
        'grade' => assignGrade($average),
    ];
}

// Sort by descending average. Use the name to order students with equal averages.
usort($results, function (array $first, array $second): int {
    $averageOrder = $second['average'] <=> $first['average'];

    if ($averageOrder === 0) {
        return strcmp($first['name'], $second['name']);
    }

    return $averageOrder;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #eef3f8;
            color: #183049;
            font-family: system-ui, "Segoe UI", sans-serif;
            line-height: 1.5;
        }

        main {
            max-width: 960px;
            margin: 40px auto;
            padding: 0 16px;
        }

        h1 {
            margin: 0 0 6px;
            color: #173b64;
            font-size: clamp(1.7rem, 5vw, 2.5rem);
        }

        .summary {
            margin: 0 0 20px;
            color: #475c70;
        }

        .table-container {
            overflow-x: auto;
            border: 1px solid #dbe5ef;
            border-radius: 14px;
            background: white;
        }

        table {
            width: 100%;
            min-width: 660px;
            border-collapse: collapse;
            font-variant-numeric: tabular-nums;
        }

        th, td {
            padding: 12px 14px;
            border-bottom: 1px solid #e3ebf3;
            text-align: center;
        }

        .name {
            text-align: left;
        }

        thead {
            background: #173b64;
            color: white;
        }

        tbody tr:nth-child(even) {
            background: #f5f8fc;
        }

        tbody tr:last-child > * {
            border-bottom: 0;
        }

        .grade {
            display: inline-block;
            min-width: 2.2rem;
            padding: 3px 9px;
            border-radius: 999px;
            font-weight: 700;
        }

        .grade-a { background: #def4e6; color: #145c37; }
        .grade-b { background: #dfeeff; color: #164e83; }
        .grade-c { background: #fff0c8; color: #6e4c00; }
        .grade-d { background: #ffe4cd; color: #854012; }
        .grade-f { background: #fde1e5; color: #8a2438; }
    </style>
</head>
<body>
    <main>
        <h1>Student Grade Calculator</h1>
        <p class="summary"><?= count($results) ?> students ranked by average score.</p>

        <div class="table-container">
            <table aria-label="Student grade results">
                <thead>
                    <tr>
                        <th scope="col">Rank</th>
                        <th scope="col" class="name">Name</th>
                        <th scope="col">Scores</th>
                        <th scope="col">Average</th>
                        <th scope="col">Highest</th>
                        <th scope="col">Lowest</th>
                        <th scope="col">Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $index => $result): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <th scope="row" class="name">
                                <?= htmlspecialchars($result['name'], ENT_QUOTES, 'UTF-8') ?>
                            </th>
                            <td><?= implode(', ', $result['scores']) ?></td>
                            <td><?= number_format($result['average'], 1) ?></td>
                            <td><?= $result['highest'] ?></td>
                            <td><?= $result['lowest'] ?></td>
                            <td>
                                <span class="grade grade-<?= strtolower($result['grade']) ?>">
                                    <?= $result['grade'] ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>