<?php
session_start();
require '../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { echo json_encode(['error' => 'Not logged in']); exit; }
$amount = (float) $_POST['amount'];
if ($amount <= 0) { echo json_encode(['error' => 'Invalid amount']); exit; }

try {
  $pdo->beginTransaction(); 
  $s = $pdo->prepare("SELECT id FROM accounts WHERE user_id=? AND status='active' FOR UPDATE");
  $s->execute([$_SESSION['user_id']]);
  $id = $s->fetchColumn();
  if (!$id) throw new Exception('Account unavailable');

  $pdo->prepare("UPDATE accounts SET balance=balance+? WHERE id=?")->execute([$amount, $id]);
  $pdo->prepare("INSERT INTO transactions (to_account,amount,type) VALUES (?,?,'deposit')")->execute([$id, $amount]);
  $pdo->commit();
  echo json_encode(['success' => true]);
} catch (Exception $e) {
  $pdo->rollBack();
  echo json_encode(['error' => $e->getMessage()]);
}
