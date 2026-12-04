<?php
session_start();
require '../config/db.php';
header('Content-Type: application/json');

if (($_SESSION['role'] ?? '') !== 'admin') { echo json_encode(['error' => 'Not allowed']); exit; }

$id = (int) $_POST['loan_id'];
$decision = $_POST['decision'];

try {
  $pdo->beginTransaction();
  $s = $pdo->prepare("SELECT * FROM loans WHERE id=? AND status='pending' FOR UPDATE");
  $s->execute([$id]);
  $loan = $s->fetch(PDO::FETCH_ASSOC);
  if (!$loan) throw new Exception('Loan already processed');

  if ($decision === 'approve') {
    $a = $pdo->prepare("SELECT id FROM accounts WHERE user_id=? AND status='active'");
    $a->execute([$loan['user_id']]);
    $accId = $a->fetchColumn();
    if (!$accId) throw new Exception('Account unavailable');

    $pdo->prepare("UPDATE accounts SET balance=balance+? WHERE id=?")->execute([$loan['amount'], $accId]);
    $pdo->prepare("INSERT INTO transactions (to_account,amount,type) VALUES (?,?,'loan')")->execute([$accId, $loan['amount']]);
    $pdo->prepare("UPDATE loans SET status='approved' WHERE id=?")->execute([$id]);
  } else {
    $pdo->prepare("UPDATE loans SET status='rejected' WHERE id=?")->execute([$id]);
  }

  $pdo->commit();
  echo json_encode(['success' => true]);
} catch (Exception $e) {
  $pdo->rollBack();
  echo json_encode(['error' => $e->getMessage()]);
}