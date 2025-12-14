<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$name = trim($_POST["name"]);
$email = trim($_POST["email"]);
$password = trim($_POST["password"]);
$confirmPassword = trim($_POST["confirm_password"]);

if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
    header("Location: index.php?error=All fields are required");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.php?error=Invalid email format");
    exit;
}

if (strlen($password) < 6) {
    header("Location: index.php?error=Password must be at least 6 characters");
    exit;
}

if ($password !== $confirmPassword) {
    header("Location: index.php?error=Passwords do not match");
    exit;
}

$file = __DIR__ . "/users.json";

if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

$users = json_decode(file_get_contents($file), true);
if (!is_array($users)) {
    $users = [];
}

foreach ($users as $u) {
    if (strtolower($u["email"]) === strtolower($email)) {
        header("Location: index.php?error=Email already registered");
        exit;
    }
}

$users[] = [
    "name" => $name,
    "email" => $email,
    "password" => password_hash($password, PASSWORD_DEFAULT)
];

file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

header("Location: index.php?success=Registration successful!");
exit;
