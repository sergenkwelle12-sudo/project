<?php
session_start();
require '../config/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.html'); exit; }

$u = $pdo->prepare("SELECT name FROM users WHERE id=?");
$u->execute([$_SESSION['user_id']]);
$name = $u->fetchColumn();

$s = $pdo->prepare("SELECT * FROM accounts WHERE user_id=?");
$s->execute([$_SESSION['user_id']]);
$acc = $s->fetch(PDO::FETCH_ASSOC);

$h = $pdo->prepare("SELECT * FROM transactions WHERE from_account=? OR to_account=? ORDER BY created_at DESC LIMIT 10");
$h->execute([$acc['id'], $acc['id']]);
$history = $h->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - MiniBank</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Playfair+Display:wght@600&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <?php include '../includes/nav.php'; ?>

  <div class="container">
    <h2 class="welcome">Hello, <?= htmlspecialchars($name) ?></h2>

    <div class="balance-card">
      <small>Available balance</small>
      <div class="amount"><?= number_format($acc['balance'], 0, ',', ' ') ?> FCFA</div>
      <div class="number">Account No. <?= htmlspecialchars($acc['account_number']) ?></div>
    </div>

    <div class="actions">
      <div class="action">
        <h3>Deposit</h3>
        <form class="ajax" action="../api/deposit.php" method="POST">
          <input type="number" name="amount" min="1" step="0.01" placeholder="Amount" required>
          <button>Deposit</button>
        </form>
      </div>
      <div class="action">
        <h3>Withdraw</h3>
        <form class="ajax" action="../api/withdraw.php" method="POST">
          <input type="number" name="amount" min="1" step="0.01" placeholder="Amount" required>
          <button>Withdraw</button>
        </form>
      </div>
      <div class="action">
        <h3>Transfer</h3>
        <form class="ajax" action="../api/transfer.php" method="POST">
          <input type="text" name="to_number" placeholder="Destination account number" required>
          <input type="number" name="amount" min="1" step="0.01" placeholder="Amount" required>
          <button>Send</button>
        </form>
      </div>
    </div>

    <div class="panel">
      <h3>Recent transactions</h3>
      <?php if (!$history): ?>
        <p class="empty">No transactions yet.</p>
      <?php else: ?>
      <div class="table-wrap">
        <table>
          <tr><th>Date</th><th>Type</th><th>Amount</th></tr>
          <?php foreach ($history as $t): $in = ($t['to_account'] == $acc['id']); ?>
          <tr>
            <td><?= date('d M Y, H:i', strtotime($t['created_at'])) ?></td>
            <td><?= ucfirst($t['type']) ?></td>
            <td class="<?= $in ? 'in' : 'out' ?>"><?= $in ? '+' : '−' ?> <?= number_format($t['amount'], 0, ',', ' ') ?> FCFA</td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>
  <script src="../js/app.js"></script> 
</body>
</html>

