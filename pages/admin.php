<?php
session_start();
require '../config/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header('Location: login.html'); exit;
}

$users = $pdo->query(
  "SELECT u.name, u.email, u.role, a.id AS account_id, a.account_number, a.balance, a.status
   FROM users u LEFT JOIN accounts a ON a.user_id = u.id ORDER BY u.id"
)->fetchAll(PDO::FETCH_ASSOC);

$totalUsers = count($users);
$totalMoney = $pdo->query("SELECT COALESCE(SUM(balance),0) FROM accounts")->fetchColumn();
$totalTx    = $pdo->query("SELECT COUNT(*) FROM transactions")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - MiniBank</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <?php include '../includes/nav.php'; ?>

  <div class="container">
    <h2 class="welcome">Administration</h2>

    <div class="stats">
      <div class="stat"><small>Users</small><strong><?= $totalUsers ?></strong></div>
      <div class="stat"><small>Total money held</small><strong><?= number_format($totalMoney, 0, ',', ' ') ?> FCFA</strong></div>
      <div class="stat"><small>Transactions</small><strong><?= $totalTx ?></strong></div>
    </div>

    <div class="panel">
      <h3>Users and accounts</h3>
      <div class="table-wrap">
        <table>
          <tr><th>Name</th><th>Email</th><th>Account</th><th>Balance</th><th>Status</th><th>Action</th></tr>
          <?php foreach ($users as $u): ?>
          <tr>
            <td><?= htmlspecialchars($u['name']) ?><?= $u['role'] === 'admin' ? ' (admin)' : '' ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['account_number'] ?? '-') ?></td>
            <td><?= number_format($u['balance'] ?? 0, 0, ',', ' ') ?> FCFA</td>
            <td><span class="badge <?= $u['status'] ?>"><?= ucfirst($u['status'] ?? 'none') ?></span></td>
            <td>
              <?php if ($u['account_id']): ?>
              <form class="ajax" action="../api/toggle_status.php" method="POST">
                <input type="hidden" name="account_id" value="<?= $u['account_id'] ?>">
                <button class="small-btn"><?= $u['status'] === 'active' ? 'Block' : 'Unblock' ?></button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>
  </div>
  <script src="../js/app.js"></script>
</body>
</html>