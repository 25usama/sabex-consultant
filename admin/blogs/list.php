<?php
include '../../includes/db.php';

$data = $db->query("SELECT * FROM blogs ORDER BY id DESC");
?>

<table border="1">
  <tr>
    <th>Title</th>
    <th>Status</th>
    <th>Views</th>
  </tr>

  <?php while ($b = $data->fetch()): ?>
    <tr>
      <td><?= $b['title']; ?></td>
      <td><?= $b['status']; ?></td>
      <td><?= $b['views']; ?></td>
    </tr>
  <?php endwhile; ?>
</table>