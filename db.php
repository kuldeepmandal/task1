<?php
$conn = mysqli_connect("localhost", "np02cs4a240051", "19it0DoRkp", "np02cs4a240051");
echo "success";

if (!$conn) {
    die("Connection failed");
}
?>