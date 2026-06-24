<?php
// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer files from the zip version
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Database connection
$servername = "localhost";
$username   = "root";          // default for XAMPP
$password   = "";              // default for XAMPP
$dbname     = "beauty_blessed_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    // Insert into database
    $sql = "INSERT INTO contact_messages (name, email, message) 
            VALUES ('$name', '$email', '$message')";
    if ($conn->query($sql) === TRUE) {
        // Send Email
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'paulitomapagmahal9@gmail.com';   // your Gmail
            $mail->Password   = 'qnkr tpqm vdio kciz';              // Gmail App Password (not normal password)
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            // Recipients
            $mail->setFrom('paulitomapagmahal9@gmail.com', 'Website Contact Form');
            $mail->addAddress('sobremontejohnpaul7@gmail.com', 'John Paul'); // recipient

            // Content
            $mail->isHTML(true);
            $mail->Subject = "New Message from Contact Form";
            $mail->Body    = "<h3>New Message Received</h3>
                              <p><b>Name:</b> $name</p>
                              <p><b>Email:</b> $email</p>
                              <p><b>Message:</b><br>$message</p>";

            $mail->send();
            echo "<h2 style='color:green;'>Message sent & saved successfully!</h2>";
        } catch (Exception $e) {
            echo "<h2 style='color:orange;'>Message saved but email not sent. Error: {$mail->ErrorInfo}</h2>";
        }
    } else {
        echo "<h2 style='color:red;'>Database Error: " . $conn->error . "</h2>";
    }
}

$conn->close();
?>
