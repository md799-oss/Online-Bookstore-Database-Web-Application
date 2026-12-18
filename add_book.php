<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include "admin_check.php";
include "db.php";

$message = "";
$error   = "";

$authors    = $conn->query("SELECT AuthorID, FirstName, LastName FROM Author ORDER BY LastName");
$categories = $conn->query("SELECT CategoryID, Name FROM Category ORDER BY Name");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isbn        = trim($_POST['isbn']);
    $title       = trim($_POST['title']);
    $edition     = trim($_POST['edition']);
    $price       = $_POST['price'];
    $year        = $_POST['year'];
    $stock       = $_POST['stock'];
    $author_id   = $_POST['author_id'];
    $category_id = $_POST['category_id'];

    $conn->begin_transaction();
    try {
        // Insert into Book
        $stmt = $conn->prepare("INSERT INTO Book (ISBN, Title, Edition, Price, PublicationYear, StockQuantity) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdii", $isbn, $title, $edition, $price, $year, $stock);
        $stmt->execute();

        // Link Book to its Author
        $stmt2 = $conn->prepare("INSERT INTO Book_Author (ISBN, AuthorID) VALUES (?, ?)");
        $stmt2->bind_param("si", $isbn, $author_id);
        $stmt2->execute();

        // Link Book to its Category
        $stmt3 = $conn->prepare("INSERT INTO Book_Category (ISBN, CategoryID) VALUES (?, ?)");
        $stmt3->bind_param("si", $isbn, $category_id);
        $stmt3->execute();

        $conn->commit();
        $message = "Book added successfully!";
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        if ($e->getCode() == 1062) {
            $error = "A book with ISBN '$isbn' already exists.";
        } else {
            $error = "Error adding book: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book - Online Bookstore</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        form { max-width: 500px; display: flex; flex-direction: column; gap: 12px; }
        label { font-weight: bold; }
        input, select { padding: 8px; font-size: 14px; }
        button { padding: 10px; background-color: #2f3e4c; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background-color: #384a5b; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; background-color: #f2fff3; color: #027d08; font-weight: bold; max-width: 480px; }
        .error { padding: 10px; margin-bottom: 15px; border-radius: 4px; background-color: #ffebee; color: #c62828; font-weight: bold; max-width: 480px; }
    </style>
</head>
<body>
    <?php include "nav.php"; ?>
    <h1>Add a New Book</h1>

    <?php if ($message !== ""): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="add_book.php">
        <label>ISBN (13 characters max):</label>
        <input type="text" name="isbn" maxlength="13" required>

        <label>Title:</label>
        <input type="text" name="title" required>

        <label>Edition:</label>
        <input type="text" name="edition" placeholder="e.g., 1st">

        <label>Price ($):</label>
        <input type="number" name="price" step="0.01" min="0" required>

        <label>Publication Year:</label>
        <input type="number" name="year" min="1" required>

        <label>Stock Quantity:</label>
        <input type="number" name="stock" min="0" required>

        <label>Author:</label>
        <select name="author_id" required>
            <option value="">-- Select Author --</option>
            <?php while ($a = $authors->fetch_assoc()): ?>
                <option value="<?php echo $a['AuthorID']; ?>">
                    <?php echo htmlspecialchars($a['FirstName'] . " " . $a['LastName']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Category:</label>
        <select name="category_id" required>
            <option value="">-- Select Category --</option>
            <?php while ($c = $categories->fetch_assoc()): ?>
                <option value="<?php echo $c['CategoryID']; ?>">
                    <?php echo htmlspecialchars($c['Name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Add Book</button>
    </form>
</body>
</html>