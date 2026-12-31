<?php
require 'connect.php';
$id = $_GET['id'];

// 1. Save the changes
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare('UPDATE exam_books SET title = ?, pages = ? WHERE bookID = ?');
    $stmt->execute([$_POST['title'], $_POST['pages'], $id]);
    header('Location: index.php');
    exit;
}

// 2. Get the old values
$stmt = $pdo->prepare('SELECT * FROM exam_books WHERE bookID = ?');
$stmt->execute([$id]);
$row = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Book</h1>

    <form method="post">
        Title: <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>
        Pages: <input type="number" name="pages" value="<?= htmlspecialchars($row['pages']) ?>" required>
        <button type="submit">Update</button>
    </form>
</body>
</html>
