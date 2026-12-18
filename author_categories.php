<?php
include "admin_check.php";
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "db.php";

$message = "";

// Handle Add Author 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_author'])) {
    $first_name  = trim($_POST['first_name']);
    $last_name   = trim($_POST['last_name']);
    $nationality = trim($_POST['nationality']);
    $biography   = trim($_POST['biography']);

    $stmt = $conn->prepare("INSERT INTO Author (FirstName, LastName, Nationality, Biography) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $first_name, $last_name, $nationality, $biography);

    if ($stmt->execute()) {
        $message = "Author added successfully!";
    } else {
        $message = "Error adding author: " . $stmt->error;
    }
}

// Handle Add Category 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_category'])) {
    $cat_name = trim($_POST['category_name']);

    $stmt = $conn->prepare("INSERT INTO Category (Name) VALUES (?)");
    $stmt->bind_param("s", $cat_name);

    if ($stmt->execute()) {
        $message = "Category added successfully!";
    } else {
        $message = "Error adding category: " . $stmt->error;
    }
}

// Updates lists to display below the forms
$authors    = $conn->query("SELECT AuthorID, FirstName, LastName, Nationality FROM Author ORDER BY AuthorID");
$categories = $conn->query("SELECT CategoryID, Name FROM Category ORDER BY CategoryID");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Authors & Categories - Online Bookstore</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 45px; }
        .grid { display: flex; gap: 40px; flex-wrap: wrap; }
        .card { flex: 1; min-width: 300px; }
        form { display: flex; flex-direction: column; gap: 10px; margin-bottom: 25px; }
        label { font-weight: bold; }
        input, textarea { padding: 8px; font-size: 14px; }
        button { padding: 10px; background-color: #2c3e50; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background-color: #34495e; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #7e7e7e; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; background-color: #e8f5e9; color: #2e7d32; font-weight: bold; }
    </style>
</head>
<body>
    <?php include "nav.php"; ?>
    <h1>Manage Authors & Categories</h1>

    <?php if ($message !== ""): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="grid">

        <div class="card">
            <h2>Add Author</h2>
            <form method="POST" action="author_categories.php">
                <label>First Name:</label>
                <input type="text" name="first_name" required>

                <label>Last Name:</label>
                <input type="text" name="last_name" required>

                <label>Nationality:</label>
                <input type="text" name="nationality" placeholder="e.g., American">

                <label>Biography:</label>
                <textarea name="biography" rows="3" placeholder="Short bio..."></textarea>

                <button type="submit" name="add_author">Add Author</button>
            </form>

            <h3>Existing Authors</h3>
            <table>
                <tr><th>ID</th><th>Name</th><th>Nationality</th></tr>
                <?php while ($a = $authors->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $a['AuthorID']; ?></td>
                    <td><?php echo htmlspecialchars($a['FirstName'] . " " . $a['LastName']); ?></td>
                    <td><?php echo htmlspecialchars($a['Nationality'] ?? ''); ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <!-- Category Section -->
        <div class="card">
            <h2>Add Category</h2>
            <form method="POST" action="author_categories.php">
                <label>Category Name:</label>
                <input type="text" name="category_name" placeholder="e.g., Science Fiction" required>

                <button type="submit" name="add_category">Add Category</button>
            </form>

            <h3>Existing Categories</h3>
            <table>
                <tr><th>ID</th><th>Category Name</th></tr>
                <?php while ($c = $categories->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $c['CategoryID']; ?></td>
                    <td><?php echo htmlspecialchars($c['Name']); ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>