<?php
require 'connect.php';
$stmt = $pdo->query("SELECT * FROM exam_books");
$exam_books = $stmt->fetchAll();
?>
<html>
<head>
    <title>Exam books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Exam books</h1>
    <a href="add.php">Add Book</a>
    <br><br>
    <?php foreach ($exam_books as $exam_book): ?>
        <div class = "card">
             title:<?= htmlspecialchars($exam_book['title']) ?><br>
            pages:<?= htmlspecialchars($exam_book['pages']) ?><br>
          
        </div>
        <br>
    <?php endforeach; ?>
</body>
</html>
