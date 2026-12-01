<?php
session_start();

$biodata = $_SESSION['biodata'] ?? null;

if (!is_array($biodata)) {
    header('Location: index.php');
    exit;
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$labels = [
    'name' => 'Full Name',
    'date_of_birth' => 'Date of Birth',
    'email' => 'E-mail',
    'phone' => 'Phone Number',
    'course' => 'Course / Program',
];
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Biodata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #eef4ff, #f9fbff);
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <main class="container py-5">
        <div class="card shadow-sm mx-auto p-4" style="max-width: 680px;">
            <h1 class="h2 fw-bold text-primary text-center mb-4">Student Biodata</h1>
            <dl class="row mb-4">
                <?php foreach ($labels as $field => $label): ?>
                    <dt class="col-sm-4"><?= escape($label) ?></dt>
                    <dd class="col-sm-8"><?= escape($biodata[$field] ?? '') ?></dd>
                <?php endforeach; ?>
            </dl>
            <a href="index.php" class="btn btn-outline-primary">Enter new biodata</a>
        </div>
    </main>
</body>
</html>