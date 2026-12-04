<?php
session_start();
require '../config/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.html'); exit; }

$s = $pdo->prepare("SELECT * FROM loans WHERE user_id=? ORDER BY created_at DESC");
$s->execute([$_SESSION['user_id']]);
$loans = $s->fetchAll(PDO::FETCH_ASSOC);

$title = 'Loans';
include '../includes/header.php';
?>
<div class="container">
  <h2 class="welcome">Loans</h2>

  <div class="action">
    <h3>Request a loan</h3>
    <form class="ajax" action="../api/request_loan.php" method="POST">
      <input type="number" name="amount" min="1" placeholder="Amount (FCFA)" required>
      <input type="text" name="reason" placeholder="Reason for the loan" required>
      <button>Send request</button>
    </form>
  </div>

  <div class="panel">
    <h3>My requests</h3>
    <?php if (!$loans): ?>
      <p class="empty">No loan requests yet.</p>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <tr><th>Date</th><th>Amount</th><th>Reason</th><th>Status</th></tr>
        <?php foreach ($loans as $l): ?>
        <tr>
          <td><?= date('d M Y', strtotime($l['created_at'])) ?></td>
          <td><?= number_format($l['amount'], 0, ',', ' ') ?> FCFA</td>
          <td><?= htmlspecialchars($l['reason']) ?></td>
          <td><span class="badge <?= $l['status'] ?>"><?= ucfirst($l['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php include '../includes/footer.php'; ?>