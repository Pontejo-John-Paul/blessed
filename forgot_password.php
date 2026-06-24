<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

include 'database.php';

$alert = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);

    // ✅ Check if email exists in register_tb
    $result = $conn->query("SELECT id, firstname, lastname FROM register_tb WHERE email='$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_id = $user['id'];
        $name = $user['firstname'] . " " . $user['lastname'];

        // ✅ Generate secure token + 4-digit code
        $token = bin2hex(random_bytes(32));
        $code = rand(1000, 9999);
        $expires_at = date("Y-m-d H:i:s", strtotime("+2 hours"));

        // ✅ Insert reset request
        $conn->query("INSERT INTO forgot_password_tb (user_id, email, token, code, expires_at) 
                      VALUES ('$user_id', '$email', '$token', '$code', '$expires_at')");

        // ✅ Reset link
        $resetLink = "http://localhost/beauty_blessed_project/reset_password.php?token=$token";

        // ✅ Setup PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = "smtp.gmail.com";
            $mail->SMTPAuth = true;
            $mail->Username = "paulitomapagmahal9@gmail.com"; 
            $mail->Password = "qnkr tpqm vdio kciz"; // Gmail App Password
            $mail->SMTPSecure = "tls";
            $mail->Port = 587;

            $mail->setFrom("paulitomapagmahal9@gmail.com", "Beauty and Blessed Support");
            $mail->addAddress($email, $name);

            $mail->isHTML(true);
            $mail->Subject = "Password Reset Request";
            $mail->Body = "
                <h2>Hello $name,</h2>
                <p>We received a request to reset your password.</p>
                <p><b>Your reset code:</b> $code</p>
                <p>Or click here to reset: <a href='$resetLink'>$resetLink</a></p>
                <br>
                <p>If this wasn’t you, please ignore this email or change your password immediately.</p>
            ";

            $mail->send();

            $alert = '
            <div class="alert alert-success d-flex align-items-center text-center" role="alert">
              <i class="bi bi-check-circle-fill me-2"></i>
              Reset instructions have been sent to your email.
            </div>';
        } catch (Exception $e) {
            $alert = '
            <div class="alert alert-warning d-flex align-items-center text-center" role="alert">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              Mailer Error: '.$mail->ErrorInfo.'
            </div>';
        }
    } else {
        // ❌ Email not found
        $alert = '
        <div class="alert alert-danger d-flex align-items-center text-center" role="alert">
          <i class="bi bi-x-circle-fill me-2"></i>
          No account found with that email.
        </div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #ffafbd, #ffc3a0);
    }
    .card {
      border-radius: 1.5rem;
      border: none;
    }
    .btn-warning {
      border-radius: 1rem;
    }
  </style>
</head>
<body>

<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
  <div class="row justify-content-center w-100">
    <div class="col-11 col-sm-9 col-md-6 col-lg-4">
      <div class="card shadow-lg">
        <div class="card-body p-4 p-md-5">

          <!-- ✅ Alerts -->
          <?php if (!empty($alert)) echo $alert; ?>

          <!-- ✅ Form Section -->
          <h3 class="mb-3 text-center fw-bold text-warning">Forgot Password</h3>
          <p class="text-muted text-center mb-4">
            Enter your registered email and we’ll send you a link to reset your password.
          </p>

          <form method="POST" action="">
            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input type="email" id="forgot_email" name="email" class="form-control form-control-lg" placeholder="Enter your email" required>
            </div>
            <button type="submit" class="btn btn-warning w-100 py-2">Send Reset Link</button>
          </form>

          <div class="text-center mt-3">
            <a href="login.php" class="fw-semibold text-decoration-none">Back to Login</a>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const alerts = document.querySelectorAll(".alert");
    if (alerts.length > 0) {
      setTimeout(() => {
        alerts.forEach(alertBox => {
          const bsAlert = new bootstrap.Alert(alertBox);
          bsAlert.close();
        });
      }, 2000);
    }
  });
</script>

</body>
</html>
