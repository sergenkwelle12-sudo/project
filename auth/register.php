<?php
require '../config/db.php';

$name  = trim($_POST['name']);
$email = trim($_POST['email']);
$pass  = $_POST['password'];

if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
  die('Invalid data');
}

$check = $pdo->prepare("SELECT id FROM users WHERE email=?");
$check->execute([$email]);
if ($check->fetch()) die('Email already used');

$hash = password_hash($pass, PASSWORD_DEFAULT);
$pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)")
    ->execute([$name, $email, $hash]);

$number = 'CM' . random_int(10000000, 99999999);
$pdo->prepare("INSERT INTO accounts (user_id, account_number) VALUES (?,?)")
    ->execute([$pdo->lastInsertId(), $number]);

header('Location: ../pages/login.html');
