<?php
include "db.php";

if (isset($_GET['id'])) {

    $stmt = mysqli_prepare($conn, "DELETE FROM books WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $_GET['id']);

    if (mysqli_stmt_execute($stmt)) {
        echo "Book deleted successfully!";
        echo "<br><a href='search.php'>Go Back</a>";
    } else {
        echo "Delete failed!";
    }
}
?>
