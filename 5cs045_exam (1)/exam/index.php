<?php
require 'connect.php';

// 1. Save the form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_books (title, pages) VALUES (?, ?)');
    $stmt->execute([$_POST['title'], $_POST['pages']]);
    header('Location: index.php');
    exit;
}

// 2. Read all rows
$rows = $pdo->query('SELECT * FROM exam_books')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>My Books</h1>

    <form method="post">
        Title: <input type="text" name="title" required>
        Pages: <input type="number" name="pages" required>
        <button type="submit">Add</button>
    </form>

    <div class="cards">
        <?php foreach ($rows as $row) { ?>
            <div class="card">
                <p>ID: <?= htmlspecialchars($row['bookID']) ?></p>
                <p>Title: <?= htmlspecialchars($row['title']) ?></p>
                <p>Pages: <?= htmlspecialchars($row['pages']) ?></p>
                <a href="edit.php?id=<?= htmlspecialchars($row['bookID']) ?>">Edit</a>
                <a href="delete.php?id=<?= htmlspecialchars($row['bookID']) ?>">Delete</a>
            </div>
        <?php } ?>
    </div>
</body>
</html>
