<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$navItems = [
  'index.php' => ['bi-grid', 'Dashboard'],
  'products.php' => ['bi-box-seam', 'Products'],
  'edit-product.php' => ['bi-pencil-square', 'Edit product'],
  'orders.php' => ['bi-bag-check', 'Orders'],
  'users.php' => ['bi-people', 'Users'],
];
?>
<aside class="admin-sidebar" id="adminSidebar">
  <nav class="admin-sidebar-nav" aria-label="Admin navigation">
    <?php foreach ($navItems as $file => $item): ?>
      <?php if ($file === 'edit-product.php') continue; ?>
      <a href="<?= $file ?>" class="admin-nav-link <?= $currentPage === $file ? 'active' : '' ?>">
        <i class="bi <?= $item[0] ?>"></i>
        <span><?= $item[1] ?></span>
      </a>
    <?php endforeach; ?>
  </nav>
  <a href="logout.php" class="admin-logout">
    <i class="bi bi-box-arrow-right"></i>
    <span>Log out</span>
  </a>
</aside>
