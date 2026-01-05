<?php
include '../../includes/db.php';
include '../../includes/functions.php';

if (isset($_POST['publish'])) {
  $title = $_POST['title'];
  $slug = slugify($title);
  $content = $_POST['content'];
  $category = $_POST['category'];
  $status = $_POST['status'];

  $stmt = $db->prepare("
      INSERT INTO blogs 
      (title, slug, content, category_id, status) 
      VALUES (?,?,?,?,?)
    ");
  $stmt->execute([$title, $slug, $content, $category, $status]);

  echo "Blog saved successfully!";
}
?>

<form method="POST">
  <input name="title" placeholder="Blog Title" required>

  <select name="category">
    <?php
    $c = $db->query("SELECT * FROM categories");
    while ($cat = $c->fetch(PDO::FETCH_ASSOC)) {
      echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
    }
    ?>
  </select>

  <textarea name="content" rows="10"></textarea>

  <select name="status">
    <option value="draft">Draft</option>
    <option value="published">Publish</option>
  </select>

  <button name="publish">Save</button>
</form>