<?php
session_start();
include "db.php";

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

$sql = "
    SELECT 
        b.ISBN,
        b.Title,
        b.Edition,
        b.Price,
        b.PublicationYear,
        b.StockQuantity,
        GROUP_CONCAT(DISTINCT CONCAT(a.FirstName, ' ', a.LastName) SEPARATOR ', ') AS Authors,
        GROUP_CONCAT(DISTINCT c.Name SEPARATOR ', ') AS Categories
    FROM Book b
    LEFT JOIN Book_Author ba ON b.ISBN = ba.ISBN
    LEFT JOIN Author a ON ba.AuthorID = a.AuthorID
    LEFT JOIN Book_Category bc ON b.ISBN = bc.ISBN
    LEFT JOIN Category c ON bc.CategoryID = c.CategoryID
    WHERE b.Title LIKE ? 
       OR CONCAT(a.FirstName, ' ', a.LastName) LIKE ?
       OR c.Name LIKE ?
    GROUP BY b.ISBN
";

$stmt = $conn->prepare($sql);
$like = "%" . $search . "%";
$stmt->bind_param("sss", $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bookstore Term Project</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 45px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #7e7e7e; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .search-bar { margin-bottom: 20px; }
        .search-bar input { padding: 8px; width: 280px; }
        .search-bar button { padding: 8px 14px; cursor: pointer; }
        .actions a { margin-right: 8px; text-decoration: none; font-weight: bold; }
        .edit-link { color: #2980b9; }
        .delete-link { color: #c0392b; }
    </style>
</head>
<body>
    <?php include "nav.php"; ?>
    <h1>Book Catalog</h1>

    <form method="GET" action="index.php" class="search-bar">
        <input type="text" name="search" placeholder="Search by title, author, or category..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
        <?php if ($search !== ""): ?>
            <a href="index.php" style="margin-left: 10px;">Clear</a>
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>ISBN</th>
            <th>Title</th>
            <th>Author(s)</th>
            <th>Category</th>
            <th>Edition</th>
            <th>Price</th>
            <th>Year</th>
            <th>Stock</th>
            <?php if (isset($_SESSION['admin_id'])): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['ISBN']); ?></td>
            <td><?php echo htmlspecialchars($row['Title']); ?></td>
            <td><?php echo htmlspecialchars($row['Authors'] ?? 'None'); ?></td>
            <td><?php echo htmlspecialchars($row['Categories'] ?? 'None'); ?></td>
            <td><?php echo htmlspecialchars($row['Edition']); ?></td>
            <td>$<?php echo htmlspecialchars($row['Price']); ?></td>
            <td><?php echo htmlspecialchars($row['PublicationYear']); ?></td>
            <td><?php echo htmlspecialchars($row['StockQuantity']); ?></td>
            <?php if (isset($_SESSION['admin_id'])): ?>
                <td class="actions">
                    <a class="edit-link" href="edit_book.php?isbn=<?php echo urlencode($row['ISBN']); ?>">Edit</a>
                    <a class="delete-link" href="delete_book.php?isbn=<?php echo urlencode($row['ISBN']); ?>" onclick="return confirm('Delete this book?');">Delete</a>
                </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>