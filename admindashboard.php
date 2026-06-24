<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

$titles = [
    "dashboard" => "Welcome to Your Dashboard",
    "customers" => "Customer Records",
    "inventory" => "Inventory List",
    "addproducts" => "Add New Products",
    "sales" => "Sales Transactions",
    "reservations" => "Reservation Management",
    "walkin" => "Walk-in Orders",
    "audit" => "System Logs",
    "logout" => "You have logged out"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  
<style>
  body { font-family: Arial, sans-serif; background-color: #fff; margin: 0; overflow-x: hidden; }
  #sidebar { min-width: 250px; max-width: 250px; background: #fae6e7; color: #d6336c; min-height: 100vh; display: flex; flex-direction: column; transition: transform 0.3s ease-in-out; }
  #sidebar .nav-link { color: #d6336c; font-weight: 500; padding: 12px 20px; border-radius: 5px; margin: 4px 10px; display: flex; align-items: center; gap: 10px; }
  #sidebar .nav-link.active { background: #d6336c; color: #fff; font-weight: bold; }
  #sidebar .nav-link:hover { background: #f3c2cb; color: #d6336c; }
  #sidebar .admin-header { text-align: center; padding: 20px 10px; border-bottom: 1px solid rgba(214, 51, 108, 0.3); }
  #sidebar .admin-header i { font-size: 40px; display: block; margin-bottom: 5px; color: #d6336c; }
  #topbar { display: none; background: #fae6e7; color: #d6336c; padding: 12px 15px; align-items: center; justify-content: flex-start; position: relative; }
  #topbar h5 { position: absolute; left: 50%; transform: translateX(-50%); margin: 0; font-weight: bold; color: #d6336c; }
  #topbar button { background: none; border: none; color: #d6336c; font-size: 24px; }
  #content { width: 100%; padding: 20px; }
  #main-header { background: #fae6e7; color: #d6336c; padding: clamp(6px, 2vw, 13px); border-radius: 8px; margin-bottom: 20px; text-align: center; }
  #main-header h4 { font-size: clamp(14px, 2vw, 22px); margin: 0; }
  #main-display { min-height: 300px; padding: 0; background: #fff; border: 2px dashed #f3a9be; border-radius: 10px; }
  .table { border: 1px solid #f3a9be !important; border-collapse: collapse !important; font-size: 14px; text-align: left; }
  .table thead { background-color: #fae6e7 !important; color: #d6336c !important; }
  .table thead th { padding: 12px 10px !important; font-weight: bold !important; border: 1px solid #f3a9be !important; }
  .table tbody td { background-color: #fff !important; padding: 10px !important; border: 1px solid #f3a9be !important; }
  .table tbody tr:hover { background-color: #fff0f6 !important; }
  .modal-dialog { margin: 1.5rem auto; }
  .modal.fade .modal-dialog { transform: translate(0, 0); }
</style>
</head>

<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog" style="margin: 1.5rem auto; max-width: 400px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">Are you sure you want to logout?</div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
        <a href="admin_logout.php" class="btn btn-danger">Yes</a>
      </div>
    </div>
  </div>
</div>

<body>
<div id="overlay"></div>

<!-- Topbar (mobile only) -->
<div id="topbar" class="d-md-none">
  <button id="menu-toggle"><i class="bi bi-list"></i></button>
  <h5 class="mb-0">Admin Dashboard</h5>
</div>

<div class="d-flex" id="wrapper">

  <!-- Sidebar -->
  <nav id="sidebar">
    <div class="admin-header">
      <i class="bi bi-person-circle"></i>
      <h5>ADMINISTRATOR</h5>
    </div>
    <div class="list-group list-group-flush flex-grow-1">
      <a href="admindashboard.php?page=dashboard" class="nav-link <?php if($page=='dashboard') echo 'active'; ?>"><i class="bi bi-speedometer2"></i> Dashboards</a>
      <a href="admindashboard.php?page=audit" class="nav-link <?php if($page=='audit') echo 'active'; ?>"><i class="bi bi-clipboard-data"></i> Audit Logs</a>
      <a href="admindashboard.php?page=customers" class="nav-link <?php if($page=='customers') echo 'active'; ?>"><i class="bi bi-people"></i> Customers</a>
      <a href="admindashboard.php?page=inventory" class="nav-link <?php if($page=='inventory') echo 'active'; ?>"><i class="bi bi-box-seam"></i> Inventory</a>
      <a href="admindashboard.php?page=addproducts" class="nav-link <?php if($page=='addproducts') echo 'active'; ?>"><i class="bi bi-plus-square"></i> Add Products</a>
      <a href="admindashboard.php?page=sales" class="nav-link <?php if($page=='sales') echo 'active'; ?>"><i class="bi bi-cash-stack"></i> Sales Record</a>
      <a href="admindashboard.php?page=reservations" class="nav-link <?php if($page=='reservations') echo 'active'; ?>"><i class="bi bi-calendar-check"></i> Reservations</a>
      <a href="admindashboard.php?page=walkin" class="nav-link <?php if($page=='walkin') echo 'active'; ?>"><i class="bi bi-bag-plus"></i> Fill Walk-in Orders</a>
    </div>
    <div class="mt-auto mb-3 px-2">
      <a href="#" class="nav-link text-white" data-bs-toggle="modal" data-bs-target="#logoutModal"><i class="bi bi-box-arrow-right"></i> Log Out</a>
    </div>
  </nav>

  <!-- Page Content -->
  <div id="content" class="flex-grow-1">
    <?php if(isset($_GET['success'])): ?>
      <div class="alert alert-success d-flex align-items-center fade show" role="alert" id="successAlert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <div><?php echo htmlspecialchars($_GET['success']); ?></div>
      </div>
    <?php endif; ?>

    <div id="main-header">
      <h4><?php echo isset($titles[$page]) ? $titles[$page] : ucfirst($page); ?></h4>
    </div>

    <div id="main-display" class="p-3">
      <?php
        switch($page) {
          case 'dashboard':
            echo "<p>This is your dashboard overview.</p>";
            break;
          case 'audit':
            echo "<p>Here you can view system logs and track activities.</p>";
            break;
          case 'customers':
            echo '<div class="table-responsive">';
            include("customers.php");
            echo '</div>';
            break;
          case 'inventory':
            echo "<p>Track and update your product inventory.</p>";
            break;
          case 'addproducts':
            include("add_product.php"); // ✅ Integrated add product page
            break;
          case 'sales':
            echo "<p>View and analyze your sales transactions.</p>";
            break;
          case 'reservations':
            echo '<div class="table-responsive">';
            include("reservation.php");
            break;
          case 'walkin':
            echo "<p>Process walk-in orders directly from here.</p>";
            break;
          case 'logout':
            echo "<p>You have successfully logged out.</p>";
            break;
          default:
            echo "<p>No content yet.</p>";
        }
      ?>
    </div>
  </div>
</div>

<script>
  const sidebar = document.getElementById("sidebar");
  const toggleBtn = document.getElementById("menu-toggle");
  const navLinks = document.querySelectorAll("#sidebar .nav-link");
  const overlay = document.getElementById("overlay");

  if(toggleBtn){
    toggleBtn.addEventListener("click", () => {
      sidebar.classList.toggle("active");
      overlay.style.display = sidebar.classList.contains("active") ? "block" : "none";
    });
  }
  navLinks.forEach(link => {
    link.addEventListener("click", () => {
      if(window.innerWidth <= 768){
        sidebar.classList.remove("active");
        overlay.style.display = "none";
      }
    });
  });
  overlay.addEventListener("click", () => {
    sidebar.classList.remove("active");
    overlay.style.display = "none";
  });

  document.addEventListener("DOMContentLoaded", function () {
      let alertBox = document.getElementById("successAlert");
      if (alertBox) {
          setTimeout(() => {
            let bsAlert = new bootstrap.Alert(alertBox);
            bsAlert.close();
        }, 5000);
      }
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
