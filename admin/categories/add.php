<?php
include '../../includes/db.php';
include '../../includes/functions.php';

if (isset($_POST['save'])) {
  $name = $_POST['name'];
  $slug = slugify($name);

  $stmt = $db->prepare("INSERT INTO categories (name, slug) VALUES (?,?)");
  $stmt->execute([$name, $slug]);

  echo "Category added successfully!";
}
?>

<form method="POST">
  <input name="name" placeholder="Category Name" required>
  <button name="save">Add Category</button>
</form>