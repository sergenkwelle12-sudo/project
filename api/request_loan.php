<?php
session_start();
require '../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { echo json_encode(['error' => 'Not logged in']); exit; }

$amount = (float) $_POST['amount'];
$reason = trim($_POST['reason']);
if ($amount <= 0 || $amount > 1000000) {
  echo json_encode(['error' => 'Amount must be between 1 and 1 000 000']); exit;
}

$pdo->prepare("INSERT INTO loans (user_id, amount, reason) VALUES (?,?,?)")
    ->execute([$_SESSION['user_id'], $amount, $reason]);
echo json_encode(['success' => true]);