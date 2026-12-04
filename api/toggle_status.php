<?php
session_start();
require '../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  echo json_encode(['error' => 'Not allowed']); exit;
}

$id = (int) $_POST['account_id'];
$pdo->prepare("UPDATE accounts SET status = IF(status='active','blocked','active') WHERE id=?")
    ->execute([$id]);

echo json_encode(['success' => true]);