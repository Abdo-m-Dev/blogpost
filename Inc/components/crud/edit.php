<?php
require_once '../../config/database.php'; require_login();
$postId=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if (!$postId || $postId<1) { http_response_code(404); exit('Post not found.'); }
$get=$conn->prepare('SELECT * FROM posts WHERE id=?'); $get->execute([$postId]); $post=$get->fetch();
if (!$post) { http_response_code(404); exit('Post not found.'); }
if (!can_manage_post($post)) { http_response_code(403); exit('You cannot edit this post.'); }
$categories=$conn->query('SELECT id,name FROM category ORDER BY name')->fetchAll();
$error=''; $name=$post['name']; $description=$post['description']??''; $categoryId=(int)$post['category_id']; $status=$post['status']??'published';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 if (!verify_csrf()) $error='Invalid request token.';
 else { $name=trim((string)($_POST['name']??'')); $description=trim((string)($_POST['description']??'')); $categoryId=filter_var($_POST['category_id']??'',FILTER_VALIDATE_INT); $status=(string)($_POST['status']??'');
  if ($name==='' || mb_strlen($name)>255) $error='Enter a valid title.';
  elseif (!$categoryId || $categoryId<1) $error='Choose a valid category.';
  elseif (!in_array($status,['draft','published'],true)) $error='Choose a valid post status.';
  else { $cat=$conn->prepare('SELECT id FROM category WHERE id=?'); $cat->execute([$categoryId]); if (!$cat->fetch()) $error='Category not found.';
   else { if (is_admin()) { $update=$conn->prepare('UPDATE posts SET name=?,description=?,category_id=?,status=? WHERE id=?'); $update->execute([$name,$description,$categoryId,$status,$postId]); }
    else { $update=$conn->prepare('UPDATE posts SET name=?,description=?,category_id=?,status=? WHERE id=? AND user_id=?'); $update->execute([$name,$description,$categoryId,$status,$postId,(int)current_user()['id']]); }
    header('Location: /project/Inc/components/crud/edit.php?id='.$postId.'&updated=1'); exit;
   }
  }
 }
}
require '../layout/head.php'; require '../layout/header.php';
?>
<div class="page-content"><main class="container py-4"><div class="edit-container"><h1 class="h2 fw-bold mb-3">Edit Post</h1><?php if(isset($_GET['updated'])): ?><div class="alert alert-success">Post updated successfully.</div><?php endif; ?><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form class="post-form" method="post"><input type="hidden" name="id" value="<?= (int)$postId ?>"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label class="form-label" for="name">Title</label><input class="form-control mb-3" id="name" name="name" maxlength="255" value="<?= e($name) ?>" required>
<label class="form-label" for="category_id">Category</label><select class="form-select mb-3" id="category_id" name="category_id" required><?php foreach($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$categoryId===(int)$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select>
<label class="form-label" for="description">Description</label><textarea class="form-control mb-3" id="description" name="description" rows="7"><?= e($description) ?></textarea><label class="form-label" for="status">Post status</label><select class="form-select mb-4" id="status" name="status" required><option value="published" <?= $status==='published'?'selected':'' ?>>Published</option><option value="draft" <?= $status==='draft'?'selected':'' ?>>Draft</option></select>
<div class="d-flex justify-content-between"><a class="btn btn-light border" href="/project/Inc/components/pages/my-posts.php">Cancel</a><button class="btn btn-primary">Save Changes</button></div></form></div></main><?php require '../layout/footer.php'; ?></div>
