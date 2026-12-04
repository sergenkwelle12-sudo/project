<?php
session_start();
require '../config/db.php';
if (($_SESSION['role'] ?? '') !== 'admin') { header('Location: login.html'); exit; }

$loans = $pdo->query(
  "SELECT l.*, u.name FROM loans l JOIN users u ON u.id = l.user_id
   ORDER BY (l.status='pending') DESC, l.created_at DESC"
)->fetchAll(PDO::FETCH_ASSOC);

$title = 'Loan requests';
include '../includes/header.php';
?>
<div class="container">
  <h2 class="welcome">Loan requests</h2>
  <div class="panel">
    <?php if (!$loans): ?>
      <p class="empty">No loan requests.</p>
    <?php else: ?>
    <div class="table-wrap">
      <table>
        <tr><th>Date</th><th>Customer</th><th>Amount</th><th>Reason</th><th>Status</th><th>Action</th></tr>
        <?php foreach ($loans as $l): ?>
        <tr>
          <td><?= date('d M Y', strtotime($l['created_at'])) ?></td>
          <td><?= htmlspecialchars($l['name']) ?></td>
          <td><?= number_format($l['amount'], 0, ',', ' ') ?> FCFA</td>
          <td><?= htmlspecialchars($l['reason']) ?></td>
          <td><span class="badge <?= $l['status'] ?>"><?= ucfirst($l['status']) ?></span></td>
          <td>
            <?php if ($l['status'] === 'pending'): ?>
            <div class="row-actions">
              <form class="ajax" action="../api/loan_decision.php" method="POST">
                <input type="hidden" name="loan_id" value="<?= $l['id'] ?>">
                <input type="hidden" name="decision" value="approve">
                <button class="small-btn">Approve</button>
              </form>
              <form class="ajax" action="../api/loan_decision.php" method="POST">
                <input type="hidden" name="loan_id" value="<?= $l['id'] ?>">
                <input type="hidden" name="decision" value="reject">
                <button class="small-btn">Reject</button>
              </form>
            </div>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php include '../includes/footer.php'; ?>