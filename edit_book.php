<?php 
include "admin_check.php";
ini_set('display_errors', 1);
include "db.php";
$message = "";

$isbn = $_GET['isbn'] ?? $_POST['isbn'] ?? '';

if ($isbn === ''){
    die("No book ISBN provided. <a href='index.php'>Back to Catalog</a>");


}

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $title = trim($_POST['title']);
    $edition = trim($_POST['edition']);
    $price = $_POST['price'];
    $year = $_POST['year'];
    $stock = $_POST['stock'];


    $stmt = $conn->prepare("UPDATE Book SET Title = ?, Edition = ?, Price = ?, PublicationYear = ?, StockQuantity = ? WHERE ISBN = ?");
    $stmt->bind_param("ssdiis", $title, $edition, $price, $year, $stock, $isbn);

    if ($stmt->execute()) {
        $message = "Book updated successfully!";
    } else {
        $message = "Error updating book: " . $stmt->error;
    }
}


$stmt = $conn->prepare("SELECT ISBN, Title, Edition, Price, PublicationYear, StockQuantity FROM Book WHERE ISBN = ?");
$stmt->bind_param("s", $isbn);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if (!$book) {
    die("Book not found. <a href='index.php'>Back to Catalog</a>");
}
    ?>


<!DOCTYPE html>
<html>
<head>
    <title>Edit Book - Online Bookstore</title>
    <style>
            body { font-family: Arial, sans-serif; margin: 45px; }
            form { max-width: 450px; display: flex; flex-direction: column; gap: 12px; }
            label { font-weight: bold; }
            input { padding: 8px; font-size: 14px; }
            button { padding: 10px; background-color: #2c3e50; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 15px; }
            button:hover { background-color: #34495e; }
            .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; background-color: #e8f5e9; color: #2e7d32; font-weight: bold; max-width: 430px; }
        </style>
</head>
<body>
<?php include "nav.php"; ?>
<h1>Edit Book</h1>
<?php if ($message !== ""): ?>
    <div class="message"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<form method="POST" action="edit_book.php?isbn=<?php echo urlencode($book['ISBN']); ?>">
        <label>ISBN (cannot be changed):</label>
        <input type="text" name="isbn" value="<?php echo htmlspecialchars($book['ISBN']); ?>" readonly>

        <label>Title:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($book['Title']); ?>" required>

        <label>Edition:</label>
        <input type="text" name="edition" value="<?php echo htmlspecialchars($book['Edition'] ?? ''); ?>">

        <label>Price ($):</label>
        <input type="number" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($book['Price']); ?>" required>

        <label>Publication Year:</label>
        <input type="number" name="year" min="1" value="<?php echo htmlspecialchars($book['PublicationYear']); ?>" required>

        <label>Stock Quantity:</label>
        <input type="number" name="stock" min="0" value="<?php echo htmlspecialchars($book['StockQuantity']); ?>" required>

        <button type="submit">Save Changes</button>
    </form>
</body>
</html>