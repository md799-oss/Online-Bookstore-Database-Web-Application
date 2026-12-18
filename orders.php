<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include "db.php";

$message = "";
$error   = "";

// Handle Place Order form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['place_order'])) {
    $customer_id    = (int)$_POST['customer_id'];
    $isbn           = $_POST['isbn'];
    $quantity       = (int)$_POST['quantity'];
    $payment_method = trim($_POST['payment_method']);

    // Check book price and stock
    $stmt = $conn->prepare("SELECT Price, StockQuantity FROM Book WHERE ISBN = ?");
    $stmt->bind_param("s", $isbn);
    $stmt->execute();
    $book = $stmt->get_result()->fetch_assoc();

    if (!$book) {
        $error = "Selected book not found.";
    } elseif ($quantity <= 0) {
        $error = "Quantity must be at least 1.";
    } elseif ($book['StockQuantity'] < $quantity) {
        $error = "Not enough stock! Only " . $book['StockQuantity'] . " left.";
    } else {
        $unit_price = $book['Price'];
        $total      = $unit_price * $quantity;

        $conn->begin_transaction();
        try {
            // Insert into Orders
            $stmt1 = $conn->prepare("INSERT INTO Orders (OrderDate, ShippingStatus, TotalAmount, CustomerID) VALUES (CURDATE(), 'Processing', ?, ?)");
            $stmt1->bind_param("di", $total, $customer_id);
            $stmt1->execute();
            $order_id = $conn->insert_id;

            // Insert into OrderItem
            $stmt2 = $conn->prepare("INSERT INTO OrderItem (Quantity, UnitPrice, OrderID, ISBN) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("idis", $quantity, $unit_price, $order_id, $isbn);
            $stmt2->execute();

            // Insert into Payment
            $stmt3 = $conn->prepare("INSERT INTO Payment (OrderID, Amount, PaymentMethod, PaymentDate) VALUES (?, ?, ?, CURDATE())");
            $stmt3->bind_param("ids", $order_id, $total, $payment_method);
            $stmt3->execute();

            // Deduct from Book stock
            $stmt4 = $conn->prepare("UPDATE Book SET StockQuantity = StockQuantity - ? WHERE ISBN = ?");
            $stmt4->bind_param("is", $quantity, $isbn);
            $stmt4->execute();

            $conn->commit();
            $message = "Order #$order_id placed successfully! Total: $" . number_format($total, 2);
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Error placing order: " . $e->getMessage();
        }
    }
}

// Handle Update Shipping Status form (Admin only)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    if (!isset($_SESSION['admin_id'])) {
        $error = "Only logged-in admins can update shipping status.";
    } else {
        $order_id = (int)$_POST['order_id'];
        $status   = $_POST['shipping_status'];
        $admin_id = $_SESSION['admin_id'];

        $stmt = $conn->prepare("UPDATE Orders SET ShippingStatus = ?, AdminID = ? WHERE OrderID = ?");
        $stmt->bind_param("sii", $status, $admin_id, $order_id);
        if ($stmt->execute()) {
            $message = "Order #$order_id status updated to '$status'.";
        } else {
            $error = "Error updating status: " . $stmt->error;
        }
    }
}

// Fetch dropdown data
$customers = $conn->query("SELECT CustomerID, FirstName, LastName FROM Customer ORDER BY LastName, FirstName");
$books     = $conn->query("SELECT ISBN, Title, Price, StockQuantity FROM Book ORDER BY Title");

// Fetch existing orders with customer, payment, and item details
$orders_sql = "
    SELECT 
        o.OrderID,
        o.OrderDate,
        o.ShippingStatus,
        o.TotalAmount,
        CONCAT(c.FirstName, ' ', c.LastName) AS CustomerName,
        p.PaymentMethod,
        GROUP_CONCAT(CONCAT(b.Title, ' (x', oi.Quantity, ')') SEPARATOR ', ') AS Items
    FROM Orders o
    JOIN Customer c ON o.CustomerID = c.CustomerID
    LEFT JOIN Payment p ON o.OrderID = p.OrderID
    LEFT JOIN OrderItem oi ON o.OrderID = oi.OrderID
    LEFT JOIN Book b ON oi.ISBN = b.ISBN
    GROUP BY o.OrderID
    ORDER BY o.OrderID DESC
";
$orders = $conn->query($orders_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders - Online Bookstore</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 45px; }
        form.order-form { max-width: 500px; display: flex; flex-direction: column; gap: 10px; margin-bottom: 35px; }
        label { font-weight: bold; }
        input, select { padding: 8px; font-size: 14px; }
        button { padding: 10px; background-color: #2c3e50; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        button:hover { background-color: #34495e; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #7e7e7e; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 4px; background-color: #e8f5e9; color: #2e7d32; font-weight: bold; }
        .error { padding: 10px; margin-bottom: 15px; border-radius: 4px; background-color: #ffebee; color: #c62828; font-weight: bold; }
        .status-form { display: flex; gap: 6px; align-items: center; }
        .status-form select { padding: 4px; font-size: 13px; }
        .status-form button { padding: 5px 10px; font-size: 13px; }
    </style>
</head>
<body>
    <?php include "nav.php"; ?>
    <h1>Manage Orders</h1>

    <?php if ($message !== ""): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <h2>Place New Order</h2>
    <form class="order-form" method="POST" action="orders.php">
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
                    <?php echo htmlspecialchars($b['Title'] . " ($" . $b['Price'] . " — Stock: " . $b['StockQuantity'] . ")"); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Quantity:</label>
        <input type="number" name="quantity" min="1" value="1" required>

        <label>Payment Method:</label>
        <select name="payment_method" required>
            <option value="Credit Card">Credit Card</option>
            <option value="Debit Card">Debit Card</option>
            <option value="PayPal">PayPal</option>
            <option value="Wallet">Wallet</option>
        </select>

        <button type="submit" name="place_order">Place Order</button>
    </form>

    <h2>Order History</h2>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Date</th>
            <th>Customer</th>
            <th>Items</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Shipping Status</th>
        </tr>
        <?php while ($o = $orders->fetch_assoc()): ?>
        <tr>
            <td><?php echo $o['OrderID']; ?></td>
            <td><?php echo htmlspecialchars($o['OrderDate']); ?></td>
            <td><?php echo htmlspecialchars($o['CustomerName']); ?></td>
            <td><?php echo htmlspecialchars($o['Items'] ?? 'None'); ?></td>
            <td>$<?php echo number_format($o['TotalAmount'], 2); ?></td>
            <td><?php echo htmlspecialchars($o['PaymentMethod'] ?? 'N/A'); ?></td>
            <td>
                <?php if (isset($_SESSION['admin_id'])): ?>
                    <form class="status-form" method="POST" action="orders.php">
                        <input type="hidden" name="order_id" value="<?php echo $o['OrderID']; ?>">
                        <select name="shipping_status">
                            <?php
                            $statuses = ['Processing', 'Shipped', 'Delivered', 'Cancelled'];
                            foreach ($statuses as $s) {
                                $selected = ($o['ShippingStatus'] === $s) ? 'selected' : '';
                                echo "<option value='$s' $selected>$s</option>";
                            }
                            ?>
                        </select>
                        <button type="submit" name="update_status">Update</button>
                    </form>
                <?php else: ?>
                    <?php echo htmlspecialchars($o['ShippingStatus']); ?>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>