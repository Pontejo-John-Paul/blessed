<?php
include 'database.php';

// Message placeholders
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $code = $conn->real_escape_string($_POST['code']);
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($newPassword !== $confirmPassword) {
        $error = "Passwords do not match!";
    } else {
        $sql = "SELECT * FROM admin_forgot_tb WHERE email='$email' AND code='$code' ORDER BY id DESC LIMIT 1";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
            $date_time = date("Y-m-d H:i:s");

            $updateSql = "UPDATE admin_login_tb SET password='$hashedPassword' WHERE email='$email'";
            if ($conn->query($updateSql) === TRUE) {
                $updateForgot = "UPDATE admin_forgot_tb 
                                 SET password='$hashedPassword', date_time='$date_time' 
                                 WHERE email='$email' AND code='$code'";
                $conn->query($updateForgot);

                $success = "Password successfully updated! Please login.";
            } else {
                $error = "Error updating password. Please try again.";
            }
        } else {
            $error = "Invalid reset code or email.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- ✅ Responsive meta -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <style>
  .modal-top {
    margin-top: 50px; /* adjust mo kung gaano kataas */
  }
</style>

</head>
<body class="d-flex justify-content-center align-items-center" 
      style="background: linear-gradient(135deg, #6a11cb, #2575fc); min-height:100vh;">

<div class="container py-5"> <!-- ✅ Added padding top & bottom -->
  <div class="row justify-content-center">
    <div class="col-11 col-sm-9 col-md-6 col-lg-4">
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">

          <!-- ✅ Alerts -->
          <?php if (!empty($success)): ?>
            <div class="alert alert-success small py-2 text-center mb-3" id="successAlert">
              <i class="bi bi-check-circle-fill me-2"></i>
              <?= $success ?>
            </div>
            <script>
              setTimeout(() => {
                document.getElementById("successAlert").classList.add("d-none");
                window.location = "adminlogin.php";
              }, 2000);
            </script>
          <?php endif; ?>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger small py-2 text-center mb-3" id="errorAlert">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              <?= $error ?>
            </div>
            <script>
              setTimeout(() => {
                document.getElementById("errorAlert").classList.add("d-none");
              }, 2000);
            </script>
          <?php endif; ?>

          <!-- ✅ Title -->
          <h3 class="text-center mb-3">Reset Password</h3>
          <p class="text-muted text-center small">Enter your details to reset your password</p>

          <!-- ✅ Form -->
          <form id="resetForm" method="POST" action="">
            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" id="email" name="email" 
                     class="form-control form-control-lg"
                     value="<?php echo htmlspecialchars($_GET['email'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
              <label for="code" class="form-label">Reset Code</label>
              <input type="text" id="code" name="code" 
                     class="form-control form-control-lg"
                     value="<?php echo htmlspecialchars($_GET['code'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
              <label for="new_password" class="form-label">New Password</label>
              <div class="input-group">
                <input type="password" id="new_password" name="new_password" class="form-control form-control-lg" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('new_password', this)">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
              <!-- ✅ Single-line password requirement -->
              <small id="passwordHelp" class="text-danger d-block mt-1">
                <i class="bi bi-info-circle-fill"></i> Password must contain: At least 8 characters, 
                1 uppercase, 1 lowercase, 1 number, and 1 symbol (@$!%*?&)
              </small>
            </div>

            <div class="mb-3">
              <label for="confirm_password" class="form-label">Confirm Password</label>
              <div class="input-group">
                <input type="password" id="confirm_password" name="confirm_password" class="form-control form-control-lg" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('confirm_password', this)">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <!-- ✅ Confirmation modal trigger -->
            <button type="button" class="btn btn-primary w-100 btn-lg" data-bs-toggle="modal" data-bs-target="#confirmModal">
              Reset Password
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog" style="max-width: 400px; margin-top: 30px;"> <!-- 🔥 Added margin-top -->
    <div class="modal-content text-center rounded-4 shadow">
      <div class="modal-header border-0">
        <h5 class="modal-title">Confirm Reset</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to reset your password?
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
        <button type="button" class="btn btn-danger" id="confirmYes">Yes</button>
      </div>
    </div>
  </div>
</div>

<script>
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

// ✅ Single-line password validation
document.getElementById("new_password").addEventListener("input", function() {
  const password = this.value;
  const helpText = document.getElementById("passwordHelp");

  const rules = [
    /.{8,}/,      // 8+ characters
    /[A-Z]/,      // uppercase
    /[a-z]/,      // lowercase
    /[0-9]/,      // number
    /[^A-Za-z0-9]/ // special char
  ];

  const allPassed = rules.every(r => r.test(password));

  if (allPassed) {
    helpText.classList.remove("text-danger");
    helpText.classList.add("text-success");
    helpText.innerHTML = "<i class='bi bi-check-circle-fill'></i> Strong password";
  } else {
    helpText.classList.remove("text-success");
    helpText.classList.add("text-danger");
    helpText.innerHTML = "<i class='bi bi-info-circle-fill'></i> Password must contain: At least 8 characters, 1 uppercase, 1 lowercase, 1 number, and 1 symbol (@$!%*?&)";
  }
});

document.getElementById("confirmYes").addEventListener("click", function() {
  document.getElementById("resetForm").submit();
});
</script>

</body>
</html>
