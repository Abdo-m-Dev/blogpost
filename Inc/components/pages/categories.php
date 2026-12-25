<?php
require_once '../../config/database.php';
require_admin();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) { $error = 'Invalid request token.'; }
    else {
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '' || mb_strlen($name) > 255) { $error = 'Enter a category name (maximum 255 characters).'; }
        else {
            $check = $conn->prepare('SELECT id FROM category WHERE name=?'); $check->execute([$name]);
            if ($check->fetch()) { $error = 'This category already exists.'; }
            else { $insert = $conn->prepare('INSERT INTO category (name) VALUES (?)'); $insert->execute([$name]); header('Location: categories.php?created=1'); exit; }
        }
    }
}
$categories = $conn->query('SELECT c.id,c.name,COUNT(p.id) AS post_count FROM category c LEFT JOIN posts p ON p.category_id=c.id GROUP BY c.id,c.name ORDER BY c.name')->fetchAll();
require '../layout/head.php'; require '../layout/header.php';
?>
<div class="page-content"><main class="container py-4"><div class="categories-container"><h1 class="h2 fw-bold">Manage Categories</h1><p class="text-secondary mb-4">Only administrators can create and manage categories.</p><?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><?php if (isset($_GET['created'])): ?><div class="alert alert-success">Category created successfully.</div><?php endif; ?><section class="category-card mb-4"><h2 class="h5 fw-bold mb-3">Create New Category</h2><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label class="form-label" for="name">Category name</label><div class="d-flex gap-2"><input class="form-control" id="name" name="name" maxlength="255" required><button class="btn btn-primary text-nowrap" type="submit">Add Category</button></div></form></section><section class="card border-0 shadow-sm"><div class="card-header bg-white fw-bold">Existing Categories</div><ul class="list-group list-group-flush"><?php foreach($categories as $c): ?><li class="list-group-item d-flex justify-content-between"><span><?= e($c['name']) ?></span><span class="badge text-bg-light"><?= (int)$c['post_count'] ?> posts</span></li><?php endforeach; ?><?php if (!$categories): ?><li class="list-group-item text-secondary">No categories yet.</li><?php endif; ?></ul></section></div></main><?php require '../layout/footer.php'; ?></div>
