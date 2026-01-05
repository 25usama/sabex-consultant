<?php
include '../includes/db.php';

// 1. Validate slug
if (!isset($_GET['slug']) || empty($_GET['slug'])) {
  die("Invalid Blog Request");
}

$slug = $_GET['slug'];

// 2. Fetch blog
$stmt = $db->prepare("SELECT * FROM blogs WHERE slug = ? AND status='published'");
$stmt->execute([$slug]);
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

// 3. If blog not found
if (!$blog) {
  die("Blog not found");
}

// 4. Update views
$update = $db->prepare("UPDATE blogs SET views = views + 1 WHERE id = ?");
$update->execute([$blog['id']]);
?>

<!DOCTYPE html>
<html>

<head>
  <title><?= htmlspecialchars($blog['title']); ?></title>
</head>

<body>

  <h1><?= htmlspecialchars($blog['title']); ?></h1>

  <div>
    <?= $blog['content']; ?>
  </div>

  <p><strong>Views:</strong> <?= $blog['views'] + 1; ?></p>

</body>

</html>