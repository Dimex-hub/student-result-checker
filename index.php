<?php

$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?: '';
$matric = filter_input(INPUT_POST, 'matric', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?: '';
$department = filter_input(INPUT_POST, 'department', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?: '';
$score = filter_input(INPUT_POST, 'score', FILTER_VALIDATE_INT, [
    'options' => [
        'min_range' => 0,
        'max_range' => 100,
    ],
]);

$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$errors = [];

if ($submitted) {
    if ($name === '') {
        $errors[] = 'Student name is required.';
    }
    if ($matric === '') {
        $errors[] = 'Matric number is required.';
    }
    if ($department === '') {
        $errors[] = 'Department is required.';
    }
    if ($score === false || $score === null) {
        $errors[] = 'Score must be an integer between 0 and 100.';
    }
}

if ($submitted && empty($errors)) {
    if ($score >= 70) {
        $grade = 'A';
    } elseif ($score >= 60) {
        $grade = 'B';
    } elseif ($score >= 50) {
        $grade = 'C';
    } elseif ($score >= 45) {
        $grade = 'D';
    } elseif ($score >= 40) {
        $grade = 'E';
    } else {
        $grade = 'F';
    }

    $status = ($score >= 40) ? 'PASS' : 'FAIL';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Student Result</h2>

        <?php if (!$submitted): ?>
            <p>No result submitted yet. <a href="index.html">Go back to the form.</a></p>
        <?php elseif (!empty($errors)): ?>
            <div class="error-list">
                <p>Please fix the following errors:</p>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
                <p><a href="index.html">Return to the form.</a></p>
            </div>
        <?php else: ?>
            <div class="result-grid">
                <p><strong>Name:</strong> <?php echo $name; ?></p>
                <p><strong>Matric Number:</strong> <?php echo $matric; ?></p>
                <p><strong>Department:</strong> <?php echo $department; ?></p>
                <p><strong>Score:</strong> <?php echo $score; ?></p>
                <p><strong>Grade:</strong> <?php echo $grade; ?></p>
                <p><strong>Status:</strong> <?php echo $status; ?></p>
            </div>
            <p><a href="index.html">Check another result</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
