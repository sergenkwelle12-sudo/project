<?php 
session_start(); 
require '../config/db.php'; 

$s = $pdo->prepare("SELECT * FROM users WHERE email=?"); 
$s->execute([$_POST['email']]); 
$user = $s->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($_POST['password'], $user['password'])){
    session_regenerate_id(true); 
    $_SESSION['user_id'] = $user['id']; 
    $_SESSION['role'] = $user['role'];
header('Location: ' . ($user['role'] === 'admin' ? '../pages/admin.php' : '../pages/dashboard.php'));} else {
    echo 'Wrong email or password';
}