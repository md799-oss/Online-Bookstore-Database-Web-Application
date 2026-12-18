<?php

include "admin_check.php";
include "db.php";

if (!isset($_GET['isbn'])) {
    header("Location: index.php");
    exit();
}

$isbn = $_GET['isbn'];

$conn->begin_transaction();
try {
    // Delete junction table links
    $stmt1 = $conn->prepare("DELETE FROM Book_Author WHERE ISBN = ?");
    $stmt1->bind_param("s", $isbn);
    $stmt1->execute();

    $stmt2 = $conn->prepare("DELETE FROM Book_Category WHERE ISBN = ?");
    $stmt2->bind_param("s", $isbn);
    $stmt2->execute();

    $stmt3 = $conn->prepare("DELETE FROM Admin_Book WHERE ISBN = ?");
    $stmt3->bind_param("s", $isbn);
    $stmt3->execute();

    // Delete the book itself
    $stmt4 = $conn->prepare("DELETE FROM Book WHERE ISBN = ?");
    $stmt4->bind_param("s", $isbn);
    $stmt4->execute();

    $conn->commit();
    header("Location: index.php");
    exit();
} catch (mysqli_sql_exception $e) {
    $conn->rollback();
    echo "<p style='font-family: Arial; color: #c62828; margin: 45px;'>
            <strong>Cannot delete this book:</strong> It is linked to existing orders or reviews. 
            Its author and category links were kept intact.
          </p>
          <p style='font-family: Arial; margin-left: 45px;'>
            <a href='index.php'>&larr; Back to Book Catalog</a>
          </p>";
}
?>