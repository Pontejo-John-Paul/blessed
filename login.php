<?php
session_start();
include 'database.php';

// Handle login form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM login_tb WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            // ✅ Login success
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['success_message'] = "Successful login";
            header("Location: index.php");
            exit();
        } else {
            // ❌ Wrong password
            header("Location: login.php?error=1");
            exit();
        }
    } else {
        // ❌ Email does not exist
        header("Location: login.php?error=2");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #ff53a3ff 0%, #ebb3cfff 100%);
    }
    .login-card {
      border: none;
      border-radius: 1.5rem;
      background: #fff;
    }
  </style>
</head>
<body>
  
<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
  <div class="row justify-content-center w-100">
    <div class="col-11 col-sm-9 col-md-6 col-lg-4">
      <div class="card login-card shadow-lg">
        <div class="card-body p-4 p-md-5">
          
          <!-- ✅ Alert Messages (nasa taas ng Login) -->
          <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
            <div id="alertBox" class="alert alert-danger alert-dismissible fade show text-center rounded-3" role="alert">
              <i class="bi bi-exclamation-circle"></i> Password or Email is incorrect!
            </div>
          <?php elseif (isset($_GET['error']) && $_GET['error'] == 2): ?>
            <div id="alertBox" class="alert alert-warning alert-dismissible fade show text-center rounded-3" role="alert">
              <i class="bi bi-info-circle"></i> This email is not registered in our system.
            </div>
          <?php endif; ?>

          <h3 class="mb-4 text-center fw-bold text-primary">Login</h3>

          <form method="POST" action="login.php" onsubmit="return validateLoginForm()">
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" id="login_email" name="email" class="form-control form-control-lg" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <div class="input-group">
                <input type="password" id="login_password" name="password" class="form-control form-control-lg" placeholder="Enter your password" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('login_password', this)">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 mt-2">Login</button>
          </form>
          
          <div class="text-end mt-3">
            <a href="forgot_password.php" class="text-decoration-none">Forgot Password?</a>
          </div>
          <div class="text-center mt-3">
            <p class="mb-0">Don't have an account? <a href="register.php" class="fw-semibold text-primary">Register here</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ Auto-hide alert after 2s -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const alertBox = document.getElementById("alertBox");
    if (alertBox) {
      setTimeout(() => {
        let alert = new bootstrap.Alert(alertBox);
        alert.close();
        window.history.replaceState(null, "", window.location.pathname);
      }, 2000);
    }
  });

  // ✅ Toggle show/hide password
  function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const icon = btn.querySelector("i");
    if (input.type === "password") {
      input.type = "text";
      icon.classList.replace("bi-eye", "bi-eye-slash");
    } else {
      input.type = "password";
      icon.classList.replace("bi-eye-slash", "bi-eye");
    }
  }
</script>

</body>
</html>
