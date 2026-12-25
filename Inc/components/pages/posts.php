<?php
require_once '../../config/database.php';
require_login();
$userId = (int)current_user()['id'];
$categories = $conn->query('SELECT id, name FROM category ORDER BY name')->fetchAll();
$error = '';
$name = '';
$description = '';
$categoryId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid form request. Refresh and try again.';
    } else {
        $name = trim((string)($_POST['name'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $categoryId = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
        if ($name === '' || mb_strlen($name) > 255) {
            $error = 'Enter a post title (maximum 255 characters).';
        } elseif ($categoryId === false || $categoryId <= 0) {
            $error = 'Choose a valid category.';
        } else {
            $check = $conn->prepare('SELECT id FROM category WHERE id = ?');
            $check->execute([$categoryId]);
            if (!$check->fetch()) {
                $error = 'The selected category does not exist.';
            }
        }

        $imageName = null;
        if ($error === '' && isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['image'];
            if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 3 * 1024 * 1024) {
                $error = 'Image upload failed or exceeds the 3 MB limit.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);
                $allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
                if (!isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
                    $error = 'Only valid JPG, PNG, or WEBP images are allowed.';
                } else {
                    $uploadDir = dirname(__DIR__, 3) . '/uploads';
                    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                        $error = 'Upload folder is not available.';
                    } else {
                        $imageName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                        if (!move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $imageName)) {
                            $error = 'Could not save the uploaded image.';
                        }
                    }
                }
            }
        }

        if ($error === '') {
            $insert = $conn->prepare('INSERT INTO posts (name,user_id,category_id,description,image) VALUES (?,?,?,?,?)');
            $insert->execute([$name,$userId,$categoryId,$description,$imageName]);
            header('Location: /project/Inc/components/pages/my-posts.php?created=1');
            exit;
        }
    }
}
require '../layout/head.php';
require '../layout/header.php';
?>
<div class="page-content"><main class="container py-4"><div class="create-post-container"><div class="feed-heading"><h1 class="h2 fw-bold">Create a Post</h1><p class="text-secondary">Share an idea, project, or useful piece of knowledge.</p></div>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form class="post-form" method="post" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label class="form-label" for="name">Post title</label><input class="form-control mb-3" id="name" name="name" maxlength="255" required value="<?= e($name) ?>">
<label class="form-label" for="category_id">Category</label><select class="form-select mb-3" id="category_id" name="category_id" required><option value="">Choose category</option><?php foreach($categories as $category): ?><option value="<?= (int)$category['id'] ?>" <?= (string)$categoryId === (string)$category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select>
<label class="form-label" for="description">Description</label><textarea class="form-control mb-3" id="description" name="description" rows="7"><?= e($description) ?></textarea>
<label class="form-label" for="image">Image (optional, JPG/PNG/WEBP, max 3 MB)</label><input class="form-control mb-4" type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
<div class="d-flex justify-content-between gap-2"><a class="btn btn-light border" href="/project/index.php">Cancel</a><button class="btn btn-primary" type="submit">Publish Post</button></div>
</form></div></main><?php require '../layout/footer.php'; ?></div>
