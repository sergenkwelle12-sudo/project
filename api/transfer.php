<?php
session_start();
require '../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['error' => 'Not logged in']); exit;
}

$amount = (float) $_POST['amount'];
$toNumber = trim($_POST['to_number']);
if ($amount <= 0) { echo json_encode(['error' => 'Invalid amount']); exit; }

try {
  $pdo->beginTransaction();

  $s = $pdo->prepare("SELECT id, balance FROM accounts WHERE user_id=? AND status='active' FOR UPDATE");
  $s->execute([$_SESSION['user_id']]);
  $from = $s->fetch(PDO::FETCH_ASSOC);

  $d = $pdo->prepare("SELECT id FROM accounts WHERE account_number=? AND status='active'");
  $d->execute([$toNumber]);
  $toId = $d->fetchColumn();

  if (!$from)                    throw new Exception('Account unavailable');
  if (!$toId)                    throw new Exception('Destination account not found');
  if ($toId == $from['id'])      throw new Exception('Cannot send to yourself');
  if ($from['balance'] < $amount) throw new Exception('Insufficient funds');

  $pdo->prepare("UPDATE accounts SET balance=balance-? WHERE id=?")->execute([$amount, $from['id']]);
  $pdo->prepare("UPDATE accounts SET balance=balance+? WHERE id=?")->execute([$amount, $toId]);
  $pdo->prepare("INSERT INTO transactions (from_account,to_account,amount,type) VALUES (?,?,?,'transfer')")
      ->execute([$from['id'], $toId, $amount]);

  $pdo->commit();
  echo json_encode(['success' => true]);
} catch (Exception $e) {
  $pdo->rollBack();
  echo json_encode(['error' => $e->getMessage()]);
}