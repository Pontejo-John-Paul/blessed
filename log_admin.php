<?php
session_start();
include 'database.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin_login_tb WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_email'] = $row['email'];

            // ✅ Save to log_history_tb (status = Login)
            $stmt_log = $conn->prepare("INSERT INTO log_history_tb (email, password, status) VALUES (?, ?, 'Login')");
            $stmt_log->bind_param("ss", $row['email'], $row['password']);
            $stmt_log->execute();

            header("Location: admindashboard.php?success=Welcome admin, you are successfully logged in!");
            exit();
        } else {
            $error = "Incorrect Password!";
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
  <div class="row justify-content-center w-100">
    <div class="col-11 col-sm-8 col-md-5 col-lg-4">
      <div class="card shadow-lg rounded-4">
        <div class="card-body p-4">

          <!-- ✅ Alert Message -->
          <?php if (!empty($error)): ?>
            <div id="errorAlert" class="alert alert-danger alert-dismissible fade show text-center small" role="alert">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              <?= $error ?>
            </div>
          <?php endif; ?>

          <h3 class="mb-4 text-center">Admin Login</h3>

          <form method="POST" action="">
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" id="log_email" name="email" placeholder="Enter your email" class="form-control"
                     value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <div class="input-group">
                <input type="password" id="log_password" name="password" placeholder="Enter your password" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('log_password', this)">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
          </form>

          <div class="text-center mt-3">
            <p><a href="admin_forgot.php">Forgot Password?</a></p>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ✅ Toggle Password Visibility
function togglePassword(id, el) {
  const input = document.getElementById(id);
  if (input.type === "password") {
    input.type = "text";
    el.innerHTML = '<i class="bi bi-eye-slash"></i>';
  } else {
    input.type = "password";
    el.innerHTML = '<i class="bi bi-eye"></i>';
  }
}

// ✅ Auto-hide Error Alert
document.addEventListener("DOMContentLoaded", () => {
  const alertBox = document.getElementById("errorAlert");
  if (alertBox) {
    setTimeout(() => {
      const bsAlert = new bootstrap.Alert(alertBox);
      bsAlert.close();
    }, 2500);
  }
});
</script>

</body>
</html>
