<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$fields = ['name', 'date_of_birth', 'email', 'phone', 'course'];
$biodata = [];

foreach ($fields as $field) {
    $value = $_POST[$field] ?? '';
    $biodata[$field] = is_string($value) ? trim($value) : '';
}

$labels = [
    'name' => 'Full Name',
    'date_of_birth' => 'Date of Birth',
    'email' => 'Email',
    'phone' => 'Phone Number',
    'course' => 'Course / Program',
];
$errors = [];

foreach ($labels as $field => $label) {
    if ($biodata[$field] === '') {
        $errors[] = $label . ' is required.';
    }
}

if ($biodata['email'] !== '' && !filter_var($biodata['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

$date = DateTime::createFromFormat('Y-m-d', $biodata['date_of_birth']);
if ($biodata['date_of_birth'] !== '' && (!$date || $date->format('Y-m-d') !== $biodata['date_of_birth'])) {
    $errors[] = 'Please enter a valid date of birth.';
}

if ($errors) {
    $_SESSION['form_data'] = $biodata;
    $_SESSION['form_errors'] = $errors;
    header('Location: index.php');
    exit;
}

$_SESSION['biodata'] = $biodata;
header('Location: papar.php');
exit;