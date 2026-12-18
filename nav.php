<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<style>
    .navbar {
        background-color: #2d3d4d;
        padding: 12px 20px;
        margin-bottom: 25px;
        border-radius: 5px;
        display: flex;
        gap: 20px;
        align-items: center;
    }
    .navbar a {
        color: white;
        text-decoration: none;
        font-weight: bold;
        font-size: 15px;
    }
    .navbar a:hover {
        text-decoration: underline;
        color: #fcc900;
    }
    .navbar .brand {
        margin-right: auto;
        font-size: 18px;
        color: #ffcc00;
    }
</style>

<div class="navbar">
    <span class="brand">Online Bookstore</span>
    <a href="index.php">Book Catalog</a>
<?php if (isset($_SESSION['admin_id'])): ?>
    <a href="add_book.php">Add Book</a>
    <a href="author_categories.php">Authors & Categories</a>
<?php endif; ?>
    <a href="orders.php">Orders</a>
    <a href="reviews.php">Reviews</a>
    <?php if (isset($_SESSION['admin_id'])): ?>
        <span style="color: #a3e4d7; font-size: 14px;">
            Hi, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
        </span>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Admin Login</a>
    <?php endif; ?></div>