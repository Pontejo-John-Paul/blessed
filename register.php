<?php
include 'database.php'; 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$alert = ""; // para sa alert message

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $conn->real_escape_string($_POST['firstname']);
    $lastname  = $conn->real_escape_string($_POST['lastname']);
    $email     = $conn->real_escape_string($_POST['email']);
    $phone     = $conn->real_escape_string($_POST['phone']);
    $password  = $conn->real_escape_string($_POST['password']);
    $confirm   = $conn->real_escape_string($_POST['confirm_password']);

    // ✅ Check kung pareho ang password
    if ($password !== $confirm) {
        $alert = "<div class='alert alert-danger text-center'>⚠️ Passwords do not match!</div>";
    } else {
        // ✅ Check kung existing na ang Full Name
        $checkName = $conn->query("SELECT * FROM register_tb WHERE firstname='$firstname' AND lastname='$lastname'");
        if ($checkName->num_rows > 0) {
            $alert = "<div class='alert alert-warning text-center'>⚠️ This name is already registered. Please use a different name.</div>";
        }
        // ✅ Check kung email ay existing
        elseif ($conn->query("SELECT * FROM register_tb WHERE email = '$email'")->num_rows > 0) {
            $alert = "<div class='alert alert-warning text-center'>⚠️ Email already exists. Please use another email address.</div>";
            $_POST['email'] = ""; // clear lang yung email
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert into register_tb
            $sql1 = "INSERT INTO register_tb (firstname, lastname, email, phone, password, created_at) 
                     VALUES ('$firstname', '$lastname', '$email', '$phone', '$hashedPassword', NOW())";

            if ($conn->query($sql1) === TRUE) {
                // Insert into login_tb
                $sql2 = "INSERT INTO login_tb (email, password) VALUES ('$email', '$hashedPassword')";
                
                if ($conn->query($sql2) === TRUE) {
                    // ✅ Send welcome email
                    $mail = new PHPMailer(true);
                    try {
                        $mail->isSMTP();
                        $mail->Host       = 'smtp.gmail.com';
                        $mail->SMTPAuth   = true;
                        $mail->Username   = 'paulitomapagmahal9@gmail.com';   // Gmail
                        $mail->Password   = 'qnkr tpqm vdio kciz';            // Gmail App Password
                        $mail->SMTPSecure = 'tls';
                        $mail->Port       = 587;

                        $mail->setFrom('paulitomapagmahal9@gmail.com', 'Beauty and Blessed Shop');
                        $mail->addAddress($email, $firstname . " " . $lastname);

                        $mail->isHTML(true);
                        $mail->Subject = "Welcome to Beauty and Blessed Shop!";
                        $mail->Body    = "
                            <h2>Thank you for registering, $firstname!</h2>
                            <p>We’re happy to have you in our shop.</p>
                            <p><b>Here is the link to sign in:</b></p>
                            <p><a href='http://localhost/beauty_blessed_project/login.php' 
                                  style='padding:10px 15px; background:#dc3545; color:#fff; text-decoration:none; border-radius:5px;'>
                                  Click here to Login
                                </a></p>
                            <br>
                            <p>Best regards,<br>Beauty Blessed Shop Team</p>
                        ";

                        $mail->send();
                    } catch (Exception $e) {
                        $alert = "<div class='alert alert-warning text-center'>
                                    ⚠️ User registered but email not sent. Error: {$mail->ErrorInfo}
                                  </div>";
                    }

                    header("Location: login.php?success=1");
                    exit();

                } else {
                    $alert = "<div class='alert alert-danger text-center'>
                                ⚠️ Registered in register_tb, but failed to save in login_tb: " . $conn->error . "
                              </div>";
                }
            } else {
                $alert = "<div class='alert alert-danger text-center'>
                            ❌ Error saving registration: " . $conn->error . "
                          </div>";
            }
        }
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- ✅ important for responsiveness -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" crossorigin="anonymous" />

  <style>
    .card {
        width: 100%;
        max-width: 500px; /* ✅ keeps it narrow on desktops but full on phones */
        margin: 30px auto;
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
    /* ✅ Modal responsive fix */
    @media (max-width: 576px) {
      .modal-dialog {
        margin: 10px;
        width: 95%;
      }
    }
  </style>
</head>
<body class="bg-light">

<div class="container">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
      <div class="card shadow">
        <div class="card-body">
          <h3 class="card-title text-center mb-3">Register</h3>

          <?php if (!empty($alert)) echo $alert; ?>

          <form id="registerForm" method="POST" action="">
            <div class="mb-3">
              <label class="form-label">First Name</label>
              <input type="text" name="firstname" class="form-control" 
                     value="<?php echo isset($_POST['firstname']) ? htmlspecialchars($_POST['firstname']) : ''; ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Last Name</label>
              <input type="text" name="lastname" class="form-control" 
                     value="<?php echo isset($_POST['lastname']) ? htmlspecialchars($_POST['lastname']) : ''; ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" 
                     value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control" 
                     value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <div class="input-group">
                <input type="password" id="password" name="password" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password', this)">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
              <div id="passwordRequirement" class="requirement invalid">
                <i class="fa-solid fa-circle-info"></i> Password must contain: At least 8 characters, 1 uppercase, 1 lowercase, 1 number, and 1 symbol (@$!%*?&)
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Confirm Password</label>
              <div class="input-group">
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('confirm_password', this)">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <!-- ✅ Privacy Check -->
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" id="privacyCheck" required>
              <label class="form-check-label" for="privacyCheck">
                I agree to the <a href="privacy.php" target="_blank">Privacy Policy</a>
              </label>
            </div>

            <button type="button" id="registerBtn" class="btn btn-danger w-100">Register</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"> <!-- ✅ centered modal -->
    <div class="modal-content shadow">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Registration</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <p>Are you sure you want to register?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
        <button type="button" id="confirmYes" class="btn btn-danger" disabled>Yes</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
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

  // ✅ Auto-hide alert after 2 sec
  setTimeout(() => {
      let alert = document.querySelector('.alert');
      if (alert) {
          alert.remove();
          window.history.replaceState(null, "", window.location.pathname);
      }
  }, 2000);

  // ✅ Password validation
  const password = document.getElementById("password");
  const passwordRequirement = document.getElementById("passwordRequirement");

  password.addEventListener("input", () => {
    const value = password.value;
    const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;

    if (regex.test(value)) {
      passwordRequirement.classList.remove("invalid");
      passwordRequirement.classList.add("valid");
      passwordRequirement.innerHTML = '<i class="fa-solid fa-circle-check"></i> Password meets all requirements.';
    } else {
      passwordRequirement.classList.remove("valid");
      passwordRequirement.classList.add("invalid");
      passwordRequirement.innerHTML = '<i class="fa-solid fa-circle-info"></i> Password must contain: At least 8 characters, 1 uppercase, 1 lowercase, 1 number, and 1 symbol (@$!%*?&)';
    }
  });

  // ✅ Modal logic with validation + privacy check
  const registerBtn = document.getElementById("registerBtn");
  const registerForm = document.getElementById("registerForm");
  const confirmYes = document.getElementById("confirmYes");
  const confirmModalElement = document.getElementById("confirmModal");
  const confirmModal = new bootstrap.Modal(confirmModalElement);

  function validateForm() {
    const firstname = document.querySelector("[name='firstname']").value.trim();
    const lastname = document.querySelector("[name='lastname']").value.trim();
    const email = document.querySelector("[name='email']").value.trim();
    const phone = document.querySelector("[name='phone']").value.trim();
    const pass = document.getElementById("password").value;
    const confirmPass = document.getElementById("confirm_password").value;
    const privacyChecked = document.getElementById("privacyCheck").checked;

    const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;

    if (
      firstname !== "" &&
      lastname !== "" &&
      email !== "" &&
      phone !== "" &&
      regex.test(pass) &&
      pass === confirmPass &&
      privacyChecked
    ) {
      confirmYes.disabled = false;
    } else {
      confirmYes.disabled = true;
    }
  }

  document.querySelectorAll("#registerForm input").forEach(input => {
    input.addEventListener("input", validateForm);
  });

  registerBtn.addEventListener("click", () => {
    validateForm(); // check bago ipakita
    confirmModal.show();
  });

  confirmYes.addEventListener("click", () => {
    registerForm.submit();
  });
</script>

</body>
</html>
