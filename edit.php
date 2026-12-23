<?php
require "db.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid Book ID.");
}

// Fetch existing book
$stmt = $pdo->prepare("SELECT * FROM books WHERE bookid = ?");
$stmt->execute([$id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    die("Book not found.");
}

$error = "";
$title = $book['title'];
$pages = $book['pages'];

// Update book
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title'] ?? '');
    $pages = trim($_POST['pages'] ?? '');

    if ($title == '' || $pages == '') {
        $error = "All fields are required.";
    }
    elseif (strlen($title) > 100) {
        $error = "Title must not exceed 100 characters.";
    }
    elseif (filter_var($pages, FILTER_VALIDATE_INT) === false || (int)$pages <= 0) {
        $error = "Pages must be a positive whole number.";
    }
    else {
        $stmt = $pdo->prepare(
            "UPDATE books SET title = ?, pages = ? WHERE bookid = ?"
        );

        $stmt->execute([$title, (int)$pages, $id]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Book</h1>

<a href="index.php">Back to Books</a>

<br><br>

<?php if ($error): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Book Title:</label>
    <input type="text"
           name="title"
           maxlength="100"
           value="<?= htmlspecialchars($title) ?>"
           required>

    <br><br>

    <label>Pages:</label>
    <input type="number"
           name="pages"
           min="1"
           step="1"
           value="<?= htmlspecialchars($pages) ?>"
           required>

    <br><br>

    <button type="submit">Update Book</button>

</form>

</body>
</html>
