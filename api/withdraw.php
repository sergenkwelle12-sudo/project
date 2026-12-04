<?php
session_start();
require '../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { echo json_encode(['error' => 'Not logged in']); exit; }
$amount = (float) $_POST['amount'];
if ($amount <= 0) { echo json_encode(['error' => 'Invalid amount']); exit; }

try {
  $pdo->beginTransaction(); 
  $s = $pdo->prepare("SELECT id, balance FROM accounts WHERE user_id=? AND status='active' FOR UPDATE");
  $s->execute([$_SESSION['user_id']]); 
  $acc = $s->fetch(PDO::FETCH_ASSOC); 
  if (!$acc) throw new Exception('Account unavailable'); 
  if (!$acc['balance'] < $amount) throw new Exception('Insufficient funds'); 
    $pdo->prepare("UPDATE accounts SET balance=balance-? WHERE id=?")->execute([$amount, $acc['id']]); 
      $pdo->prepare("INSERT INTO transactions (from_account,amount,type) VALUES (?,?,'withdraw')")->execute([$acc['id'], $amount]); 
      $pdo->commit();
  echo json_encode(['success' => true]);
} catch (Exception $e) {
  $pdo->rollBack();
  echo json_encode(['error' => $e->getMessage()]);
}

