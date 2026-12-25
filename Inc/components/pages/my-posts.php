<?php
require_once '../../config/database.php'; require_login();
$userId=(int)current_user()['id'];
$stmt=$conn->prepare("SELECT p.id,p.name,p.status,p.created_at,c.name AS category_name FROM posts p LEFT JOIN category c ON c.id=p.category_id WHERE p.user_id=? ORDER BY p.id DESC");
$stmt->execute([$userId]); $posts=$stmt->fetchAll();
require '../layout/head.php'; require '../layout/header.php';
?>
<div class="page-content"><main class="container py-4"><div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"><div><h1 class="h2 fw-bold">My Posts</h1><p class="text-secondary mb-0">Manage your posts and their publication status.</p></div><a class="btn btn-primary" href="posts.php">Create Post</a></div>
<?php if(isset($_GET['created'])): ?><div class="alert alert-success">Your post was saved successfully.</div><?php endif; ?>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="px-3">Title</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($posts as $post): ?><tr><td class="px-3 fw-semibold"><?= e($post['name']) ?></td><td><?= e($post['category_name']??'Uncategorized') ?></td><td><span class="badge <?= ($post['status']??'published')==='draft'?'bg-warning text-dark':'bg-success' ?>"><?= e(ucfirst($post['status']??'published')) ?></span></td><td class="d-flex gap-2 flex-wrap"><a class="btn btn-sm btn-outline-primary" href="../crud/view.php?id=<?= (int)$post['id'] ?>">View</a><a class="btn btn-sm btn-outline-warning" href="../crud/edit.php?id=<?= (int)$post['id'] ?>">Edit</a><a class="btn btn-sm btn-outline-danger" href="../crud/delete.php?id=<?= (int)$post['id'] ?>">Delete</a></td></tr><?php endforeach; ?>
<?php if(!$posts): ?><tr><td colspan="4" class="text-center text-secondary py-5">You have not created any posts yet.</td></tr><?php endif; ?></tbody></table></div></div></main><?php require '../layout/footer.php'; ?></div>
