<?php
require_once __DIR__ . '/Inc/config/database.php';

$search = trim((string)($_GET['q'] ?? ''));
$sql = "SELECT p.id AS post_id, p.user_id, p.name AS post_title, p.description, p.image,
               c.name AS category_name, u.name AS author_name
        FROM posts p
        LEFT JOIN category c ON p.category_id = c.id
        LEFT JOIN users u ON p.user_id = u.id";
$params = [];
if ($search !== '') {
    $sql .= " WHERE p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ? OR u.name LIKE ?";
    $term = '%' . $search . '%';
    $params = [$term, $term, $term, $term];
}
$sql .= " ORDER BY p.created_at DESC, p.id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

require __DIR__ . '/Inc/components/layout/head.php';
require __DIR__ . '/Inc/components/layout/header.php';
?>
<div class="page-content"><main class="container-fluid py-4"><div class="feed-container">
  <div class="feed-heading d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
    <div><h1 class="h2 fw-bold mb-1">Community Feed</h1><p class="text-secondary mb-0">Discover ideas, knowledge, and projects shared by the community.</p></div>
    <?php if (current_user()): ?><a href="/project/Inc/components/pages/posts.php" class="btn btn-primary px-4"><i class="bi bi-plus-lg me-1"></i>Create Post</a><?php else: ?><a href="/project/authorization/register.php" class="btn btn-primary px-4">Join the Community</a><?php endif; ?>
  </div>
  <?php foreach (['deleteSuccess'=>'success','deleteError'=>'danger'] as $key=>$type): if (!empty($_SESSION[$key])): ?>
    <div class="alert alert-<?= $type ?>"><?= e($_SESSION[$key]) ?></div><?php unset($_SESSION[$key]); endif; endforeach; ?>
  <?php if ($search !== ''): ?><p class="text-secondary">Search results for: <strong><?= e($search) ?></strong></p><?php endif; ?>
  <?php if ($posts): ?><div class="d-flex flex-column gap-4">
    <?php foreach ($posts as $post): ?><article class="card post-card bg-white"><div class="card-body p-3 p-md-4">
      <div class="d-flex justify-content-between align-items-center gap-2 mb-3"><div class="d-flex align-items-center gap-2"><div class="author-avatar"><?= e(strtoupper(substr($post['author_name'] ?? 'U',0,1))) ?></div><div><h2 class="h6 fw-semibold mb-0"><?= e($post['author_name'] ?? 'Community Member') ?></h2><small class="text-secondary">Community Member</small></div></div><span class="badge category-badge rounded-pill px-3 py-2"><?= e($post['category_name'] ?? 'Uncategorized') ?></span></div>
      <h3 class="h5 fw-bold mb-3"><?= e($post['post_title']) ?></h3>
      <?php if (!empty($post['image'])): ?><img src="/project/uploads/<?= rawurlencode(basename($post['image'])) ?>" alt="<?= e($post['post_title']) ?>" class="post-image rounded-3 mb-3" loading="lazy"><?php endif; ?>
      <p class="post-description mb-3"><?= e(mb_strimwidth((string)($post['description'] ?? ''),0,450,'…')) ?></p>
      <div class="border-top pt-3 d-flex justify-content-end"><a class="btn btn-outline-primary btn-sm" href="/project/Inc/components/crud/view.php?id=<?= (int)$post['post_id'] ?>">View Post <i class="bi bi-arrow-right ms-1"></i></a></div>
    </div></article><?php endforeach; ?>
  </div><?php else: ?><div class="empty-state"><i class="bi bi-journal-text text-secondary" style="font-size:3rem"></i><h2 class="h5 fw-bold mt-3"><?= $search !== '' ? 'No matching posts' : 'No posts yet' ?></h2><p class="text-secondary">Try another search or be the first to share something with the community.</p><?php if (current_user()): ?><a href="/project/Inc/components/pages/posts.php" class="btn btn-primary">Create a post</a><?php endif; ?></div><?php endif; ?>
</div></main><?php require __DIR__ . '/Inc/components/layout/footer.php'; ?></div>
