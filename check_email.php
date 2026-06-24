<?php
include 'database.php';

if (isset($_GET['email'])) {
    $email = $conn->real_escape_string($_GET['email']);
    $result = $conn->query("SELECT * FROM register_tb WHERE email='$email'");

    if ($result->num_rows > 0) {
        echo "exists";
    } else {
        echo "available";
    }
}
?>
