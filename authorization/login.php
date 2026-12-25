<?php
require_once __DIR__ . '/../Inc/config/database.php';

if (current_user()) {
    header('Location: /project/index.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid form request. Refresh the page and try again.';
    } else {
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        $stmt = $conn->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['userInfo'] = [
                'id' => (int)$user['id'],
                'name' => $user['name'],
                'role' => ($user['role'] === 'admin') ? 'admin' : 'user',
            ];
            header('Location: /project/index.php');
            exit;
        }
        $error = 'Invalid email or password.';
    }
}
require __DIR__ . '/../Inc/components/layout/head.php';
?>
<main class="container py-5">
  <div class="auth-card mx-auto">
    <h1 class="h3 fw-bold mb-2">Welcome back</h1>
    <p class="text-secondary mb-4">Log in to your Project Community account.</p>
    <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label class="form-label" for="email">Email</label>
      <input class="form-control mb-3" type="email" id="email" name="email" required autocomplete="username">
      <label class="form-label" for="password">Password</label>
      <input class="form-control mb-4" type="password" id="password" name="password" required autocomplete="current-password">
      <button class="btn btn-primary w-100" type="submit">Log in</button>
    </form>
    <p class="text-center mt-3 mb-0">New here? <a href="/project/authorization/register.php">Create an account</a></p>
  </div>
</main>
<?php require __DIR__ . '/../Inc/components/layout/footer.php'; ?>
