<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header("Location: log_admin.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- ✅ makes it responsive -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
  <div class="row justify-content-center w-100">
    <div class="col-11 col-sm-8 col-md-6 col-lg-5">

      <?php if (isset($_SESSION['success_message'])): ?>
        <div id="successAlert" class="alert alert-success d-flex align-items-center" role="alert">
          <i class="bi bi-check-circle-fill me-2"></i>
          <?php echo $_SESSION['success_message']; ?>
        </div>
        <?php unset($_SESSION['success_message']); ?>
      <?php endif; ?>

      <div class="card shadow-lg rounded-4">
        <div class="card-body p-4 text-center">
          <h2 class="mb-3">Welcome!</h2>
          <p>You are logged in as <b><?php echo $_SESSION['user_email']; ?></b></p>
          <a href="logout.php" class="btn btn-danger mt-3 w-100">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </a>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  // Auto-hide alert after 3 seconds
  setTimeout(() => {
    const alertBox = document.getElementById('successAlert');
    if (alertBox) {
      alertBox.style.transition = "opacity 0.5s ease";
      alertBox.style.opacity = "0";
      setTimeout(() => alertBox.remove(), 500);
    }
  }, 3000);
</script>

</body>
</html>
