<?php
require "db.php";

$search = $_GET['search'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 5;

// Search books
$sql = "FROM books WHERE title LIKE ?";
$params = ["%$search%"];

// Count total books
$count = $pdo->prepare("SELECT COUNT(*) $sql");
$count->execute($params);

$total = $count->fetchColumn();
$pages = max(1, ceil($total / $limit));

$page = min($page, $pages);
$offset = ($page - 1) * $limit;

// Fetch books
$stmt = $pdo->prepare("SELECT * $sql ORDER BY bookid DESC LIMIT $limit OFFSET $offset");
$stmt->execute($params);

$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Book Management</h1>

<a href="add.php">Add Book</a>

<br><br>

<!-- Search Form -->
<form method="GET">
    <input type="text"
           name="search"
           placeholder="Search Book Title"
           value="<?= htmlspecialchars($search) ?>">

    <button type="submit">Search</button>
</form>

<br>

<!-- Books Table -->
<table border="1">
<tr>
    <th>Book ID</th>
    <th>Title</th>
    <th>Pages</th>
    <th>Action</th>
</tr>

<?php foreach ($books as $b): ?>
<tr>
    <td><?= $b['bookid'] ?></td>

    <td><?= htmlspecialchars($b['title']) ?></td>

    <td><?= $b['pages'] ?></td>

    <td>
        <a href="edit.php?id=<?= $b['bookid'] ?>">Edit</a>

        <form action="delete.php"
              method="POST"
              style="display:inline"
              onsubmit="return confirm('Delete this book?')">

            <input type="hidden"
                   name="id"
                   value="<?= $b['bookid'] ?>">

            <button type="submit">Delete</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>

<?php if (!$books): ?>
<tr>
    <td colspan="4">No records found.</td>
</tr>
<?php endif; ?>

</table>

<!-- Pagination -->
<p>
<?php for ($i = 1; $i <= $pages; $i++): ?>

    <a href="?<?= http_build_query([
        'page' => $i,
        'search' => $search
    ]) ?>">
        <?= $i ?>
    </a>

<?php endfor; ?>
</p>

</body>
</html>
