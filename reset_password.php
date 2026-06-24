<?php
session_start();
include 'database.php';

$message = ""; 
$alertType = ""; // success, danger, warning

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reset_code     = $conn->real_escape_string($_POST['reset_code']);
    $new_password   = $conn->real_escape_string($_POST['new_password']);
    $confirm_pass   = $conn->real_escape_string($_POST['confirm_password']);

    if ($new_password !== $confirm_pass) {
        $alertType = "danger";
        $message = "Passwords do not match!";
    } else {
        $sql = "SELECT * FROM forgot_password_tb WHERE code='$reset_code' LIMIT 1";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $email = $row['email'];
            $expires_at = $row['expires_at'];

            if (strtotime($expires_at) < time()) {
                $alertType = "warning";
                $message = "Reset code expired. Please request again.";
            } else {
                $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);

                $conn->query("UPDATE register_tb SET password='$hashedPassword' WHERE email='$email'");
                $conn->query("UPDATE login_tb SET password='$hashedPassword' WHERE email='$email'");
                $conn->query("DELETE FROM forgot_password_tb WHERE code='$reset_code'");

                $alertType = "success";
                $message = "Password has been reset successfully! Redirecting to login...";
            }
        } else {
            $alertType = "danger";
            $message = "❌ Invalid reset code!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #ff4d4d, #ff9999);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border-radius: 1.25rem;
    }
    h3 {
      font-size: clamp(1.3rem, 2.5vw, 1.75rem);
      font-weight: 600;
    }
    .requirement {
      font-size: 12px;
      margin-top: 5px;
      font-weight: normal;
    }
    .valid {
      color: green;
    }
    .invalid {
      color: red;
    }
    .modal.top-center .modal-dialog {
      position: absolute;
      top: 3%;
      left: 50%;
      transform: translateX(-50%);
      margin: 0;
      width: 95%;
      max-width: 420px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-11 col-sm-9 col-md-6 col-lg-5">
      <div class="card shadow-lg">
        <div class="card-body p-4">

          <?php if (!empty($message)) : ?>
            <div id="alertBox" class="alert alert-<?= $alertType ?> d-flex align-items-center" role="alert">
              <div><?= $message ?></div>
            </div>
          <?php endif; ?>

          <h3 class="mb-4 text-center">Reset Password</h3>
          <form id="resetForm" action="reset_password.php" method="POST">
            <div class="mb-3">
              <label class="form-label">Reset Code</label>
              <input type="text" name="reset_code" class="form-control form-control-lg" required>
            </div>

            <div class="mb-3">
              <label class="form-label">New Password</label>
              <div class="input-group">
                <input type="password" name="new_password" id="new_password" class="form-control form-control-lg" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('new_password', this)">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
              <!-- ✅ Password requirement indicator -->
              <div id="passwordRequirement" class="requirement invalid">
                <i class="bi bi-info-circle"></i> Password must contain: At least 8 characters, 1 uppercase, 1 lowercase, 1 number, and 1 symbol (@$!%*?&)
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Confirm New Password</label>
              <div class="input-group">
                <input type="password" name="confirm_password" id="confirm_password" class="form-control form-control-lg" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('confirm_password', this)">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <button type="button" id="resetBtn" class="btn btn-danger btn-lg w-100" disabled>Reset Password</button>
          </form>

          <div class="text-center mt-3">
            <a href="login.php" class="text-white fw-bold">Back to Login</a>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Confirmation Modal -->
<div class="modal fade top-center" id="confirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content shadow-lg rounded-4">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Reset</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <p>Are you sure you want to reset your password?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
        <button type="button" id="confirmYes" class="btn btn-danger">Yes</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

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

// ✅ Password strength check
const password = document.getElementById("new_password");
const confirmPass = document.getElementById("confirm_password");
const passwordRequirement = document.getElementById("passwordRequirement");
const resetBtn = document.getElementById("resetBtn");

function validatePassword() {
  const value = password.value;
  const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;

  if (regex.test(value)) {
    passwordRequirement.classList.remove("invalid");
    passwordRequirement.classList.add("valid");
    passwordRequirement.innerHTML = '<i class="bi bi-check-circle"></i> Password meets all requirements.';
  } else {
    passwordRequirement.classList.remove("valid");
    passwordRequirement.classList.add("invalid");
    passwordRequirement.innerHTML = '<i class="bi bi-info-circle"></i> Password must contain: At least 8 characters, 1 uppercase, 1 lowercase, 1 number, and 1 symbol (@$!%*?&)';
  }

  // ✅ Enable reset button only if password is strong and matches confirm
  if (regex.test(value) && value === confirmPass.value) {
    resetBtn.disabled = false;
  } else {
    resetBtn.disabled = true;
  }
}

password.addEventListener("input", validatePassword);
confirmPass.addEventListener("input", validatePassword);

// ✅ Auto-hide alerts
document.addEventListener("DOMContentLoaded", () => {
  const alertBox = document.getElementById("alertBox");
  if (alertBox) {
    setTimeout(() => {
      const bsAlert = new bootstrap.Alert(alertBox);
      bsAlert.close();
      <?php if ($alertType === "success") : ?>
        window.location = "login.php";
      <?php endif; ?>
    }, 2500);
  }
});

// ✅ Modal Logic
const resetForm = document.getElementById("resetForm");
const confirmYes = document.getElementById("confirmYes");
const confirmModal = new bootstrap.Modal(document.getElementById("confirmModal"));

resetBtn.addEventListener("click", () => {
  confirmModal.show();
});

confirmYes.addEventListener("click", () => {
  resetForm.submit();
});
</script>

</body>
</html>
