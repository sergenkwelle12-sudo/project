<?php $isAdmin = ($_SESSION['role'] ?? '') === 'admin'; ?>
<div class="topbar">
  <div class="brand">
    <svg viewBox="0 0 64 64" fill="none" stroke="#c9a24b" stroke-width="3" stroke-linejoin="round" stroke-linecap="round">
      <path d="M32 6 6 22h52L32 6Z"/><path d="M12 28v22M24 28v22M40 28v22M52 28v22"/><path d="M6 56h52M10 50h44"/>
    </svg>
    MiniBank
  </div>
  <div class="nav">
    <?php if ($isAdmin): ?>
      <a href="admin.php">Dashboard</a>
      <a href="admin_loans.php">Loans</a>
    <?php else: ?>
      <a href="dashboard.php">Home</a>
      <a href="loans.php">Loans</a>
    <?php endif; ?> 
    <a href="../auth/logout.php">Log out</a>
  </div>
</div>