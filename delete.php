<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id !== false && $id !== null && $id > 0) {

        $stmt = $pdo->prepare("DELETE FROM books WHERE bookid = ?");
        $stmt->execute([$id]);

    }
}

header("Location: index.php");
exit;
?>