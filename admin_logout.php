<?php
session_start();
include 'database.php';

if (isset($_SESSION['admin_email'])) {
    $email = $_SESSION['admin_email'];

    // Kunin ang hashed password mula sa admin_login_tb
    $stmt = $conn->prepare("SELECT password FROM admin_login_tb WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $password = $row['password'];

        // ✅ Save to log_history_tb (status = Logout)
        $stmt_log = $conn->prepare("INSERT INTO log_history_tb (email, password, status) VALUES (?, ?, 'Logout')");
        $stmt_log->bind_param("ss", $email, $password);
        $stmt_log->execute();
    }

    // Clear session
    session_unset();
    session_destroy();
}

// Redirect back to login page
header("Location: log_admin.php");
exit();


