<?php

require "db.php";


if($_SERVER["REQUEST_METHOD"] == "POST"){

    $stmt = $pdo->prepare(
        "INSERT INTO books(title, author, category, year)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([
        $_POST['title'],
        $_POST['author'],
        $_POST['category'],
        $_POST['year']
    ]);

    header("Location:index.php");
    exit;
}

?>


<!DOCTYPE html>
<html>
<head>
<title>Add Book</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>Add Book</h1>


<form method="POST">

<input name="title" placeholder="Book title" required>

<input name="author" placeholder="Author" required>

<input name="category" placeholder="Category" required>

<input name="year" type="number" placeholder="Year" required>


<button type="submit">
Save
</button>

</form>


</div>

</body>
</html>