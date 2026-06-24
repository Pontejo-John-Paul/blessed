<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

include 'database.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);

    $sql = "SELECT * FROM admin_login_tb WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $oldPassword = $row['password'];

        $code = rand(1000, 9999);
        $date_time = date("Y-m-d H:i:s");

        $conn->query("INSERT INTO admin_forgot_tb (email, code, password, date_time) 
                      VALUES ('$email', '$code', '$oldPassword', '$date_time')");

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = "smtp.gmail.com";
            $mail->SMTPAuth = true;
            $mail->Username = "paulitomapagmahal9@gmail.com";
            $mail->Password = "qnkr tpqm vdio kciz"; 
            $mail->SMTPSecure = "ssl";
            $mail->Port = 465;

            $mail->setFrom("paulitomapagmahal9@gmail.com", "Admin Support");
            $mail->addAddress($email);

            $resetLink = "http://localhost/beauty_blessed_project/admin_resetpass.php?email=$email&code=$code";

            $mail->isHTML(true);
            $mail->Subject = "Admin Password Reset";
            $mail->Body = "
                <h3>Password Reset Request</h3>
                <p><b>Email:</b> $email</p>
                <p><b>Code:</b> $code</p>
                <p>Click the link below to reset your password:</p>
                <a href='$resetLink'>$resetLink</a>
            ";

            $mail->send();
            $success = "A reset code has been sent to your email.";

        } catch (Exception $e) {
            $error = "Email could not be sent. Please try again.";
        }
    } else {
        $error = "Email not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100" 
      style="background: linear-gradient(135deg, #6a11cb, #2575fc);">

<div class="container">
  <div class="row justify-content-center">
    <div class="col-11 col-sm-9 col-md-6 col-lg-4">
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">

          <!-- Error Message -->
          <?php if (!empty($error)): ?>
            <div id="errorAlert" class="alert alert-danger alert-dismissible fade show small" role="alert">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              <?= $error ?>
            </div>
          <?php endif; ?>

          <!-- Success Message -->
          <?php if (!empty($success)): ?>
            <div id="successAlert" class="alert alert-success alert-dismissible fade show small" role="alert">
              <i class="bi bi-check-circle-fill me-2"></i>
              <?= $success ?>
            </div>
          <?php endif; ?>

          <h3 class="text-center mb-3">Forgot Password</h3>
          <p class="text-muted text-center small">Enter your registered email to reset your password</p>

          <form action="" method="POST">
            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" id="email" name="email" 
                     class="form-control form-control-lg" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-lg">Send Reset Code</button>
          </form>

          <div class="text-center mt-3">
            <a href="adminlogin.php" class="small">Back to Login</a>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Auto-hide alerts after 3 seconds
document.addEventListener("DOMContentLoaded", () => {
  ["errorAlert", "successAlert"].forEach(id => {
    const alertBox = document.getElementById(id);
    if (alertBox) {
      setTimeout(() => {
        const bsAlert = new bootstrap.Alert(alertBox);
        bsAlert.close();
      }, 3000);
    }
  });
});
</script>
</body>
</html>
