<?php
require 'connect.php';

$stmt = $pdo->prepare('DELETE FROM exam_books WHERE bookID = ?');
$stmt->execute([$_GET['id']]);

header('Location: index.php');
exit;
