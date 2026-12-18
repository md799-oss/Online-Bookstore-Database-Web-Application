<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include "db.php";

$error = "";

// If already logged in, go to  catalog
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT AdminID, Username, PasswordHash, FirstName, LastName FROM Administrator WHERE Username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    // Password stuff
    if ($admin && (password_verify($password, $admin['PasswordHash']) || $password === $admin['PasswordHash'])) {
        $_SESSION['admin_id']   = $admin['AdminID'];
        $_SESSION['admin_name'] = $admin['FirstName'] . " " . $admin['LastName'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Online Bookstore</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 45px; }
        form { max-width: 350px; display: flex; flex-direction: column; gap: 12px; }
        label { font-weight: bold; }
        input { padding: 8px; font-size: 14px; }
        button { padding: 10px; background-color: #2c3e50; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background-color: #34495e; }
        .error { padding: 10px; margin-bottom: 15px; border-radius: 4px; background-color: #ffebee; color: #c62828; font-weight: bold; max-width: 330px; }
    </style>
</head>
<body>
    <?php include "nav.php"; ?>
    <h1>Admin Login</h1>

    <?php if ($error !== ""): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Log In</button>
    </form>
</body>
</html>