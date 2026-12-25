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
        $name = trim((string)($_POST['name'] ?? ''));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['confirmPassword'] ?? '');

        if ($name === '' || mb_strlen($name) > 255) {
            $error = 'Enter a valid name (maximum 255 characters).';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
            $error = 'Enter a valid email address.';
        } elseif (strlen($password) < 8) {
            $error = 'Password must contain at least 8 characters.';
        } elseif ($password !== $confirm) {
            $error = 'The passwords do not match.';
        } else {
            $check = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $check->execute([$email]);
            if ($check->fetch()) {
                $error = 'This email is already registered.';
            } else {
                // Role is intentionally not read from the request. New accounts are always regular users.
                $insert = $conn->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
                $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
                $id = (int)$conn->lastInsertId();
                session_regenerate_id(true);
                $_SESSION['userInfo'] = ['id' => $id, 'name' => $name, 'role' => 'user'];
                header('Location: /project/index.php');
                exit;
            }
        }
    }
}
require __DIR__ . '/../Inc/components/layout/head.php';
?>
<main class="container py-5">
  <div class="auth-card mx-auto">
    <h1 class="h3 fw-bold mb-2">Create your account</h1>
    <p class="text-secondary mb-4">Join Project Community and share your ideas.</p>
    <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label class="form-label" for="name">Full name</label>
      <input class="form-control mb-3" id="name" name="name" maxlength="255" required value="<?= e($_POST['name'] ?? '') ?>">
      <label class="form-label" for="email">Email</label>
      <input class="form-control mb-3" type="email" id="email" name="email" maxlength="255" required value="<?= e($_POST['email'] ?? '') ?>">
      <label class="form-label" for="password">Password</label>
      <input class="form-control mb-3" type="password" id="password" name="password" minlength="8" required>
      <label class="form-label" for="confirmPassword">Confirm password</label>
      <input class="form-control mb-4" type="password" id="confirmPassword" name="confirmPassword" minlength="8" required>
      <button class="btn btn-primary w-100" type="submit">Create account</button>
    </form>
    <p class="text-center mt-3 mb-0">Already registered? <a href="/project/authorization/login.php">Log in</a></p>
  </div>
</main>
<?php require __DIR__ . '/../Inc/components/layout/footer.php'; ?>
