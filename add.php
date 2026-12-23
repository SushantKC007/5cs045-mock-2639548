<?php
require "db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title'] ?? '');
    $pages = trim($_POST['pages'] ?? '');

    if ($title == '' || $pages == '') {
        $error = "All fields are required.";
    }
    elseif (strlen($title) > 100) {
        $error = "Title must be less than 100 characters.";
    }
    elseif (filter_var($pages, FILTER_VALIDATE_INT) === false || (int)$pages <= 0) {
        $error = "Pages must be a positive whole number.";
    }
    else {
        $stmt = $pdo->prepare(
            "INSERT INTO books (title, pages) VALUES (?, ?)"
        );

        $stmt->execute([$title, (int)$pages]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Add Book</h1>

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
           required
           value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">

    <br><br>

    <label>Pages:</label>
    <input type="number"
           name="pages"
           min="1"
           step="1"
           required
           value="<?= htmlspecialchars($_POST['pages'] ?? '') ?>">

    <br><br>

    <button type="submit">Add Book</button>

</form>

</body>
</html>