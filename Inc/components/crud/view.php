<?php
require_once '../../config/database.php';
$postId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$postId || $postId < 1) { http_response_code(404); exit('Post not found.'); }
$stmt = $conn->prepare("SELECT p.id,p.user_id,p.name AS post_title,p.description,p.image,c.name AS category_name,u.name AS author_name FROM posts p LEFT JOIN category c ON p.category_id=c.id LEFT JOIN users u ON p.user_id=u.id WHERE p.id=?");
$stmt->execute([$postId]);
$post = $stmt->fetch();
if (!$post) { http_response_code(404); }
require '../layout/head.php';
require '../layout/header.php';
?>
<div class="page-content"><main class="container py-4"><div class="view-post-container"><a href="/project/index.php" class="btn btn-outline-secondary btn-sm mb-4"><i class="bi bi-arrow-left me-1"></i>Back to Community</a>
<?php if ($post): ?><article class="view-post-card"><div class="view-post-header"><div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3"><div><strong><?= e($post['author_name'] ?? 'Community Member') ?></strong><div class="small text-secondary">Community Member</div></div><span class="badge view-post-category rounded-pill px-3 py-2"><?= e($post['category_name'] ?? 'Uncategorized') ?></span></div><h1 class="view-post-title"><?= e($post['post_title']) ?></h1></div><div class="view-post-body"><?php if ($post['image']): ?><img class="view-post-image mb-4" src="/project/uploads/<?= rawurlencode(basename($post['image'])) ?>" alt="<?= e($post['post_title']) ?>"><?php endif; ?><p class="view-post-description"><?= e($post['description']) ?></p></div><?php if (current_user() && can_manage_post($post)): ?><div class="view-post-footer d-flex gap-2"><a class="btn btn-outline-warning" href="edit.php?id=<?= (int)$post['id'] ?>">Edit</a><a class="btn btn-outline-danger" href="delete.php?id=<?= (int)$post['id'] ?>">Delete</a></div><?php endif; ?></article><?php else: ?><div class="empty-state"><h2 class="h4">Post not found</h2><a href="/project/index.php" class="btn btn-primary">Return to feed</a></div><?php endif; ?></div></main><?php require '../layout/footer.php'; ?></div>
