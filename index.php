<?php
require "db.php";

$stmt = $pdo->query("SELECT * FROM books");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>Book Dashboard</h1>

<a class="button" href="add.php">Add Book</a>

<table>

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Category</th>
    <th>Year</th>
    <th>Actions</th>
</tr>


<?php foreach($books as $book): ?>

<tr>

<td><?= htmlspecialchars($book['id']) ?></td>

<td><?= htmlspecialchars($book['title']) ?></td>

<td><?= htmlspecialchars($book['author']) ?></td>

<td><?= htmlspecialchars($book['category']) ?></td>

<td><?= htmlspecialchars($book['year']) ?></td>

<td>

<a href="edit.php?id=<?= htmlspecialchars($book['id']) ?>">
Edit
</a>

|

<a href="delete.php?id=<?= htmlspecialchars($book['id']) ?>"
onclick="return confirm('Delete this book?')">
Delete
</a>

</td>

</tr>

<?php endforeach; ?>


</table>

</div>

</body>
</html>