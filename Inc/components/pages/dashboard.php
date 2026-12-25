<?php
require_once '../../config/database.php';
require_admin();
$posts = $conn->query("SELECT p.id,p.name,p.user_id,u.name AS author_name,c.name AS category_name FROM posts p LEFT JOIN users u ON u.id=p.user_id LEFT JOIN category c ON c.id=p.category_id ORDER BY p.id DESC")->fetchAll();
$stats = [
  'posts' => (int)$conn->query('SELECT COUNT(*) FROM posts')->fetchColumn(),
  'users' => (int)$conn->query('SELECT COUNT(*) FROM users')->fetchColumn(),
  'categories' => (int)$conn->query('SELECT COUNT(*) FROM category')->fetchColumn(),
];
require '../layout/head.php'; require '../layout/header.php';
?>
<div class="page-content"><main class="container-fluid py-4"><div class="mb-4"><h1 class="h2 fw-bold">Admin Dashboard</h1><p class="text-secondary">Manage community content and categories.</p></div><div class="row g-3 mb-4"><?php foreach(['Posts'=>'posts','Users'=>'users','Categories'=>'categories'] as $label=>$key): ?><div class="col-12 col-md-4"><div class="card border-0 shadow-sm p-4"><div class="text-secondary"><?= e($label) ?></div><div class="display-6 fw-bold"><?= $stats[$key] ?></div></div></div><?php endforeach; ?></div><div class="card border-0 shadow-sm"><div class="card-header bg-white p-3 fw-bold">All Community Posts</div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="px-3">Title</th><th>Author</th><th>Category</th><th>Actions</th></tr></thead><tbody><?php foreach($posts as $p): ?><tr><td class="px-3 fw-semibold"><?= e($p['name']) ?></td><td><?= e($p['author_name'] ?? 'Unknown') ?></td><td><?= e($p['category_name'] ?? 'Uncategorized') ?></td><td class="d-flex gap-2 flex-wrap"><a class="btn btn-sm btn-outline-primary" href="../crud/view.php?id=<?= (int)$p['id'] ?>">View</a><a class="btn btn-sm btn-outline-warning" href="../crud/edit.php?id=<?= (int)$p['id'] ?>">Edit</a><a class="btn btn-sm btn-outline-danger" href="../crud/delete.php?id=<?= (int)$p['id'] ?>">Delete</a></td></tr><?php endforeach; ?><?php if (!$posts): ?><tr><td colspan="4" class="text-center py-4">No posts yet.</td></tr><?php endif; ?></tbody></table></div></div></main><?php require '../layout/footer.php'; ?></div>
