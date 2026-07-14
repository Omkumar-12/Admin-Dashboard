<?php

require "db.php";


$id = $_GET['id'];


$stmt = $pdo->prepare(
    "SELECT * FROM books WHERE id = ?"
);

$stmt->execute([$id]);

$book = $stmt->fetch(PDO::FETCH_ASSOC);



if($_SERVER["REQUEST_METHOD"] == "POST"){

    $stmt = $pdo->prepare(
        "UPDATE books 
         SET title=?, author=?, category=?, year=?
         WHERE id=?"
    );


    $stmt->execute([
        $_POST['title'],
        $_POST['author'],
        $_POST['category'],
        $_POST['year'],
        $id
    ]);


    header("Location:index.php");
    exit;

}

?>


<!DOCTYPE html>
<html>

<head>
<title>Edit Book</title>
<link rel="stylesheet" href="style.css">
</head>


<body>

<div class="container">

<h1>Edit Book</h1>


<form method="POST">


<input name="title"
value="<?= htmlspecialchars($book['title']) ?>">


<input name="author"
value="<?= htmlspecialchars($book['author']) ?>">


<input name="category"
value="<?= htmlspecialchars($book['category']) ?>">


<input name="year"
value="<?= htmlspecialchars($book['year']) ?>">


<button>
Update
</button>


</form>

</div>

</body>

</html>