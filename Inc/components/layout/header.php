<?php $viewer = current_user(); ?>
<header class="app-header">
<nav class="navbar app-navbar navbar-expand bg-white">
  <div class="container-fluid px-3 px-lg-4">
    <div class="d-flex align-items-center gap-2">
      <button class="btn menu-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-label="Open navigation"><i class="bi bi-list fs-4"></i></button>
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2 mb-0" href="/project/index.php"><span class="brand-icon"><i class="bi bi-layers"></i></span><span>Project Community</span></a>
    </div>
    <form class="app-search mx-3" method="get" action="/project/index.php" role="search">
      <i class="bi bi-search search-icon"></i>
      <input type="search" name="q" placeholder="Search posts..." value="<?= e($_GET['q'] ?? '') ?>" aria-label="Search posts">
      <button type="submit">Search</button>
    </form>
    <div class="dropdown">
      <button class="user-menu dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="user-avatar"><i class="bi bi-person"></i></span>
        <span class="d-none d-md-block text-start"><strong class="d-block small"><?= e($viewer['name'] ?? 'Guest') ?></strong><small class="text-secondary"><?= $viewer ? e(ucfirst($viewer['role'] ?? 'user')) : 'Public visitor' ?></small></span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
        <?php if ($viewer): ?>
          <li><a class="dropdown-item" href="/project/Inc/components/pages/my-posts.php">My Posts</a></li>
          <li><a class="dropdown-item" href="/project/Inc/components/pages/setting.php">Settings</a></li>
          <?php if (is_admin()): ?><li><a class="dropdown-item" href="/project/Inc/components/pages/dashboard.php">Admin Dashboard</a></li><?php endif; ?>
          <li><hr class="dropdown-divider"></li>
          <li><form method="post" action="/project/authorization/logout.php" class="px-3"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button class="btn btn-link text-danger p-0 text-decoration-none" type="submit">Log out</button></form></li>
        <?php else: ?>
          <li><a class="dropdown-item" href="/project/authorization/login.php">Log in</a></li>
          <li><a class="dropdown-item" href="/project/authorization/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<aside class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="appSidebar" aria-label="Main navigation">
  <div class="offcanvas-header sidebar-mobile-header"><h5 class="offcanvas-title fw-bold">Project Community</h5><button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button></div>
  <div class="offcanvas-body d-flex flex-column p-3">
    <div class="sidebar-section-label">COMMUNITY</div>
    <nav class="sidebar-nav">
      <a href="/project/index.php" class="sidebar-link"><i class="bi bi-house-door"></i><span>Community Feed</span></a>
      <?php if ($viewer): ?>
        <a href="/project/Inc/components/pages/posts.php" class="sidebar-link"><i class="bi bi-plus-square"></i><span>Create Post</span></a>
        <a href="/project/Inc/components/pages/my-posts.php" class="sidebar-link"><i class="bi bi-file-earmark-person"></i><span>My Posts</span></a>
      <?php endif; ?>
      <?php if (is_admin()): ?>
        <a href="/project/Inc/components/pages/dashboard.php" class="sidebar-link"><i class="bi bi-grid-1x2"></i><span>Admin Dashboard</span></a>
        <a href="/project/Inc/components/pages/categories.php" class="sidebar-link"><i class="bi bi-tags"></i><span>Manage Categories</span></a>
      <?php endif; ?>
    </nav>
    <?php if (!$viewer): ?><div class="sidebar-promo mt-auto"><h6>Join the community</h6><p>Create an account to publish your own posts.</p><a href="/project/authorization/register.php">Register now <i class="bi bi-arrow-right"></i></a></div><?php endif; ?>
  </div>
</aside>
</header>
