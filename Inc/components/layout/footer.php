<footer class="app-footer mt-5 container">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
    <div><div class="fw-semibold small"><i class="bi bi-layers text-primary me-1"></i>Project Community</div><p class="text-secondary small mb-0 mt-1">A place to share knowledge, ideas, and projects.</p></div>
    <div class="d-flex align-items-center gap-3"><a href="/project/index.php">Home</a><?php if (current_user()): ?><a href="/project/Inc/components/pages/posts.php">Create Post</a><?php endif; ?></div>
    <span class="text-secondary small">&copy; <?= date('Y') ?> Project Community</span>
  </div>
</footer>
<script src="/project/Inc/Bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
