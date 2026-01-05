<?php
include '../includes/db.php';
include '../includes/functions.php';

$blogs = $db->query("SELECT * FROM blogs WHERE status='published' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>

<head>
  <title>SABEX Blog</title>
</head>

<body>

  <h1>All Blogs</h1>

  <?php while ($b = $blogs->fetch(PDO::FETCH_ASSOC)): ?>
    <h2>
      <a href="view.php?slug=<?= $b['slug']; ?>">
        <?= htmlspecialchars($b['title']); ?>
      </a>
    </h2>
    <p><?= htmlspecialchars(excerpt($b['content'])); ?></p>
  <?php endwhile; ?>

</body>

</html>