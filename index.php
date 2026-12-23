<?php
require 'connect.php';

$rows = $pdo->query("SELECT * FROM exam_book")->fetchAll(PDO::FETCH_ASSOC);
?>
<link rel="stylesheet" href="style.css">
<h1 class = h1>Books</h1>
<a href="add.php">Add book</a>
<table border="1">
  <tr><th>ID</th><th>title</th><th>pages</th><th>Actions</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= htmlspecialchars($r['bookID']) ?></td>
    <td><?= htmlspecialchars($r['title']) ?></td>
    <td><?= htmlspecialchars($r['pages']) ?></td>
    <td>
      <a href="edi?id=<?= (int)$r['bookID'] ?>">Edit</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>