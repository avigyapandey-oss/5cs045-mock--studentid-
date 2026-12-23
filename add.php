<?php
require 'connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $pages = trim($_POST['pages']);

    $stmt = $pdo->prepare(
        "INSERT INTO exam_books
        (title, pages)
        VALUES (?, ?)"
    );
    $stmt->execute([
        $title,
        $pages
    ]);
    header("Location: index.php");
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
<h1>Add New book</h1>
<form action="add.php" method="post">
    <label>title:</label>
    <input type="text" name="title" required>
    <label>pages:</label>
    <input type="text" name="pages" required>
    <button type="submit">Add Book</button>
</form>
<a href="index.php">Back to Home</a>
</body>
</html>
