<?php
require_once '../../config/database.php';
require_login();
$postId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$postId || $postId < 1) { http_response_code(404); exit('Post not found.'); }
$get = $conn->prepare('SELECT id,user_id,name FROM posts WHERE id=?'); $get->execute([$postId]); $post = $get->fetch();
if (!$post) { http_response_code(404); exit('Post not found.'); }
if (!can_manage_post($post)) { http_response_code(403); exit('You cannot delete this post.'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) { http_response_code(400); exit('Invalid request token.'); }
    if (is_admin()) { $del = $conn->prepare('DELETE FROM posts WHERE id=?'); $del->execute([$postId]); }
    else { $del = $conn->prepare('DELETE FROM posts WHERE id=? AND user_id=?'); $del->execute([$postId,(int)current_user()['id']]); }
    $_SESSION['deleteSuccess'] = $del->rowCount() ? 'Post deleted successfully.' : 'The post could not be deleted.';
    header('Location: /project/index.php'); exit;
}
require '../layout/head.php'; require '../layout/header.php';
?>
<div class="page-content"><main class="container py-5"><div class="delete-card mx-auto"><div class="delete-icon"><i class="bi bi-trash3"></i></div><h1 class="h3 fw-bold">Delete Post?</h1><p class="text-secondary">Confirm that you want to delete this post:</p><h2 class="h5 mb-4"><?= e($post['name']) ?></h2><form method="post"><input type="hidden" name="id" value="<?= (int)$postId ?>"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><a class="btn btn-light border" href="/project/Inc/components/pages/my-posts.php">Cancel</a> <button class="btn btn-danger" type="submit">Delete Post</button></form></div></main><?php require '../layout/footer.php'; ?></div>
