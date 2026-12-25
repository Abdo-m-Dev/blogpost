<?php
require_once '../../config/database.php';
require_login();
$user = current_user();
$stmt = $conn->prepare('SELECT name,email,role FROM users WHERE id=?'); $stmt->execute([(int)$user['id']]); $profile = $stmt->fetch();
require '../layout/head.php'; require '../layout/header.php';
?>
<div class="page-content"><main class="container py-4"><div class="settings-card"><h1 class="h2 fw-bold">Account Settings</h1><p class="text-secondary">Your account information.</p><dl class="row mb-0"><dt class="col-sm-3">Name</dt><dd class="col-sm-9"><?= e($profile['name'] ?? '') ?></dd><dt class="col-sm-3">Email</dt><dd class="col-sm-9"><?= e($profile['email'] ?? '') ?></dd><dt class="col-sm-3">Role</dt><dd class="col-sm-9"><?= e(ucfirst($profile['role'] ?? 'user')) ?></dd></dl></div></main><?php require '../layout/footer.php'; ?></div>
