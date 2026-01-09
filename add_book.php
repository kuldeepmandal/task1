<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO books (title, author, category, quantity)
            VALUES ('$title', '$author', '$category', '$quantity')";

    if (mysqli_query($conn, $sql)) {
        echo "Book added successfully!";
        echo "<br><a href='index.html'>Go Back</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
