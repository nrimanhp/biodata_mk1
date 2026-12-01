<?php
session_start();

$formData = $_SESSION['form_data'] ?? [];
$errors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_data'], $_SESSION['form_errors']);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ms">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <head>
    <title>Student Biodat Fprm</title>
    <link href ="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #eef4ff, #f9fbff);
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <main class="container-py5">
        <div class="card shadow-sm mx-auto p-4" style="max-width: 680px;">
            <header class="text-center mb-4">
                <h1>Student Biodata Form</h1>
                <p>Fill out the form below to submit your biodata.</p>
                </header>
                <?php if ($errors): ?>
                    <div class="alert alert-danger mt-3">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= escape($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form method="post" action="proses.php">
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" name="name" id="name" class="form-control" maxlength="100" required
                           value="<?= escape($formData['name'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" required
                           value="<?= escape($formData['date_of_birth'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" name="email" id="email" class="form-control" maxlength="254" required
                           value="<?= escape($formData['email'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" name="phone" id="phone" class="form-control" maxlength="30" required
                           value="<?= escape($formData['phone'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="course" class="form-label">Course / Program</label>
                    <input type="text" name="course" id="course" class="form-control" maxlength="100" required
                           value="<?= escape($formData['course'] ?? '') ?>">
                </div>
                <button type="submit" class="btn btn-primary w-100">Submit</button>
            </form>
            
        </div>
    </main>
</body>
