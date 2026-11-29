<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$userName = $_SESSION['user_name'] ?? 'Administrator';
?>
<header class="admin-topbar">
  <button class="admin-menu-toggle" type="button" aria-controls="adminSidebar" aria-expanded="false" aria-label="Toggle navigation">
    <i class="bi bi-list"></i>
  </button>
  <a class="admin-brand" href="index.php">
    <img src="../client/assets/images/logo/logo.png" alt="ZACK">
    <span>ZACK <b>Admin</b></span>
  </a>
  <div class="admin-topbar-actions">
    <a class="admin-store-link" href="../client/index.php">
      <i class="bi bi-box-arrow-up-right"></i>
      <span>View store</span>
    </a>
    <div class="admin-user">
      <span class="admin-user-avatar"><?= htmlspecialchars(strtoupper(substr(trim($userName), 0, 1))) ?></span>
      <span class="admin-user-name"><?= htmlspecialchars($userName) ?></span>
    </div>
  </div>
</header>
