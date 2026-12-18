<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include "db.php";

$message = "";
$error   = "";

// Add Review form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_review'])) {
    $customer_id = (int)$_POST['customer_id'];
    $isbn        = $_POST['isbn'];
    $rating      = (int)$_POST['rating'];
    $comment     = trim($_POST['review_comment']);

    if ($rating < 1 || $rating > 5) {
        $error = "Rating must be between 1 and 5.";
    } else {
        // Verify this customer purchased this book
        $check = $conn->prepare("
            SELECT 1
            FROM Orders o
            JOIN OrderItem oi ON o.OrderID = oi.OrderID
            WHERE o.CustomerID = ? AND oi.ISBN = ?
            LIMIT 1
        ");
        $check->bind_param("is", $customer_id, $isbn);
        $check->execute();

        if ($check->get_result()->num_rows === 0) {
            $error = "This customer can only review books they have purchased.";
        } else {
            try {
                $stmt = $conn->prepare("INSERT INTO Review (Rating, ReviewComment, ReviewDate, CustomerID, ISBN) VALUES (?, ?, CURDATE(), ?, ?)");
                $stmt->bind_param("isis", $rating, $comment, $customer_id, $isbn);
                $stmt->execute();
                $message = "Review added successfully!";
            } catch (mysqli_sql_exception $e) {
                if ($e->getCode() == 1062) {
                    $error = "This customer has already reviewed this book.";
                } else {
                    $error = "Error adding review: " . $e->getMessage();
                }
            }
        }
    }
}

//  Delete Review (Admin only)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_review'])) {
    if (!isset($_SESSION['admin_id'])) {
        $error = "Only logged-in admins can delete reviews.";
    } else {
        $review_id = (int)$_POST['review_id'];

        $stmt = $conn->prepare("DELETE FROM Review WHERE ReviewID = ?");
        $stmt->bind_param("i", $review_id);
        if ($stmt->execute()) {
            $message = "Review #$review_id deleted.";
        } else {
            $error = "Error deleting review: " . $stmt->error;
        }
    }
}

// Fetch dropdown data
$customers = $conn->query("SELECT CustomerID, FirstName, LastName FROM Customer ORDER BY LastName, FirstName");
$books     = $conn->query("SELECT ISBN, Title FROM Book ORDER BY Title");

// Fetch existing reviews with book title and customer name
$reviews_sql = "
    SELECT 
        r.ReviewID,
        r.Rating,
        r.ReviewComment,
        r.ReviewDate,
        CONCAT(c.FirstName, ' ', c.LastName) AS CustomerName,
        b.Title AS BookTitle
    FROM Review r
    JOIN Customer c ON r.CustomerID = c.CustomerID
    JOIN Book b ON r.ISBN = b.ISBN
    ORDER BY r.ReviewDate DESC, r.ReviewID DESC
";
$reviews = $conn->query($reviews_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reviews - Online Bookstore</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 45px; }
        form.review-form { max-width: 500px; display: flex; flex-direction: column; gap: 10px; margin-bottom: 35px; }
        label { font-weight: bold; }
        input, select, textarea { padding: 8px; font-size: 14px; }
        button { padding: 10px; background-color: #2c3e50; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        button:hover { background-color: #34495e; }
        .delete-btn { background-color: #c0392b; padding: 5px 10px; font-size: 13px; }
        .delete-btn:hover { background-color: #a93226; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #7e7e7e; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; background-color: #e8f5e9; color: #2e7d32; font-weight: bold; }
        .error { padding: 10px; margin-bottom: 15px; border-radius: 4px; background-color: #ffebee; color: #c62828; font-weight: bold; }
    </style>
</head>
<body>
    <?php include "nav.php"; ?>
    <h1>Book Reviews</h1>

    <?php if ($message !== ""): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <h2>Leave a Review</h2>
    <form class="review-form" method="POST" action="reviews.php">
        <label>Customer:</label>
        <select name="customer_id" required>
            <option value="">-- Select Customer --</option>
            <?php while ($c = $customers->fetch_assoc()): ?>
                <option value="<?php echo $c['CustomerID']; ?>">
                    <?php echo htmlspecialchars($c['FirstName'] . " " . $c['LastName']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Book:</label>
        <select name="isbn" required>
            <option value="">-- Select Book --</option>
            <?php while ($b = $books->fetch_assoc()): ?>
                <option value="<?php echo htmlspecialchars($b['ISBN']); ?>">
                    <?php echo htmlspecialchars($b['Title']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Rating (1–5):</label>
        <select name="rating" required>
            <option value="5">5 - Excellent</option>
            <option value="4">4 - Good</option>
            <option value="3">3 - Average</option>
            <option value="2">2 - Poor</option>
            <option value="1">1 - Terrible</option>
        </select>

        <label>Comment:</label>
        <textarea name="review_comment" rows="3" placeholder="Write your review..."></textarea>

        <button type="submit" name="add_review">Submit Review</button>
    </form>

    <h2>All Reviews</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Book</th>
            <th>Customer</th>
            <th>Rating</th>
            <th>Comment</th>
            <?php if (isset($_SESSION['admin_id'])): ?>
                <th>Action</th>
            <?php endif; ?>
        </tr>
        <?php while ($r = $reviews->fetch_assoc()): ?>
        <tr>
            <td><?php echo $r['ReviewID']; ?></td>
            <td><?php echo htmlspecialchars($r['ReviewDate']); ?></td>
            <td><?php echo htmlspecialchars($r['BookTitle']); ?></td>
            <td><?php echo htmlspecialchars($r['CustomerName']); ?></td>
            <td><?php echo $r['Rating']; ?> / 5</td>
            <td><?php echo htmlspecialchars($r['ReviewComment'] ?? ''); ?></td>
            <?php if (isset($_SESSION['admin_id'])): ?>
                <td>
                    <form method="POST" action="reviews.php" onsubmit="return confirm('Delete this review?');">
                        <input type="hidden" name="review_id" value="<?php echo $r['ReviewID']; ?>">
                        <button type="submit" name="delete_review" class="delete-btn">Delete</button>
                    </form>
                </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>