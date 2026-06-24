<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

// Check if success message exists
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // show only once
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
</head>
 <style>
    /* Global font and text */
    body {
      font-family: Arial, sans-serif;
      color: #d6336c;
      background-color: #fff;
      font-size: 18px;
    }

    /* Sidebar + Topbar background */
    #sidebar,
    #offcanvasSidebar,
    .topbar-custom {
      background-color: #fae6e7 !important;
      color: #d6336c;
    }

    /* Nav links */
    #sidebar .nav-link,
    #offcanvasSidebar .nav-link {
      color: #d6336c !important;
      font-weight: 500;
    }

    /* Hover */
    #sidebar .nav-link:hover,
    #offcanvasSidebar .nav-link:hover {
      background-color: rgba(214, 51, 108, 0.1);
      border-radius: 5px;
    }

    /* Active */
    #sidebar .nav-link.active,
    #offcanvasSidebar .nav-link.active {
      background-color: #d6336c !important;
      color: #fff !important;
      font-weight: bold;
      border-radius: 5px;
    }

    /* Profile card */
    .profile-card {
      border: none;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      color: #d6336c;
    }
    .profile-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    /* Buttons */
    .btn-outline-primary {
      border-color: #d6336c;
      color: #d6336c;
    }
    .btn-outline-primary:hover {
      background-color: #d6336c;
      color: #fff;
    }

    /* Wave animation */
    .wave {
      display: inline-block;
      animation: waveAnim 1.5s infinite;
    }
    @keyframes waveAnim {
      0% { transform: rotate(0deg); }
      20% { transform: rotate(20deg); }
      40% { transform: rotate(0deg); }
      60% { transform: rotate(-15deg); }
      80% { transform: rotate(0deg); }
      100% { transform: rotate(0deg); }
    }

    /* Table */
    .table {
      min-width: 600px;
    }
    .table thead {
      background-color: #fae6e7;
      color: #d6336c;
    }
    .table-responsive::-webkit-scrollbar-thumb {
      background-color: #ffffffcc;
      border-radius: 3px;
    }
    .table-responsive::-webkit-scrollbar-track {
      background: #f8f9fa;
    }
    @media (max-width: 576px) {
      .table { font-size: 12px; }
      .table th, .table td { padding: 6px; }
    }
  </style>
</head>
<body> 

<!-- ✅ Added Success Alert -->
<?php if (!empty($success_message)): ?>
  <div id="successAlert" class="alert alert-success alert-dismissible fade show text-center m-3" role="alert">
    <strong><?php echo htmlspecialchars($success_message); ?></strong>
  </div>
<?php endif; ?>

<div class="container-fluid">
  <div class="row flex-nowrap">
    <!-- your sidebar and content unchanged -->
    <!-- ... (rest of your existing HTML code remains the same) ... -->
  </div>
</div>

<div class="container-fluid">
  <div class="row flex-nowrap">
    
    <!-- Sidebar (Desktop) -->
    <div class="col-md-3 col-lg-2 d-flex flex-column p-3 min-vh-100 d-none d-md-flex" id="sidebar">
      
      <!-- Profile Card -->
      <div class="card text-center mx-auto mb-4 w-100 profile-card">
        <div class="card-body p-3">
          <div class="rounded-circle bg-white mx-auto d-flex align-items-center justify-content-center mb-2" 
               style="width:70px; height:70px; border:3px solid #fae6e7; cursor:pointer;"
               data-bs-toggle="offcanvas" data-bs-target="#profileOffcanvas">
            <i class="fa-solid fa-user fa-2x text-dark"></i>
          </div>
          <p class="m-0">Hello, <b>Customer!</b> <span class="wave">👋</span></p>
          <p class="small">Welcome back to your dashboard</p>
        </div>
      </div>

      <!-- Sidebar Links -->
      <ul class="nav flex-column" role="tablist">
        <li class="nav-item mb-2"><a class="nav-link active" data-bs-toggle="tab" href="#content-home" role="tab"><i class="fa-solid fa-house me-2"></i> Home</a></li>
        <li class="nav-item mb-2"><a class="nav-link" data-bs-toggle="tab" href="#content-orders" role="tab"><i class="fa-solid fa-box-archive me-2"></i> Order History</a></li>
        <li class="nav-item mb-2"><a class="nav-link" data-bs-toggle="tab" href="#content-cart" role="tab"><i class="fa-solid fa-cart-shopping me-2"></i> Cart</a></li>
        <li class="nav-item mb-2"><a class="nav-link" data-bs-toggle="tab" href="#content-reservation" role="tab"><i class="fa-solid fa-calendar-days me-2"></i> Reservations</a></li>
      </ul>

      <!-- Log Out -->
      <div class="mt-auto">
        <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#logoutModal"><i class="fa-solid fa-right-from-bracket me-2"></i> Log Out</a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-9 col-lg-10 p-4">
      <!-- Topbar -->
      <div class="shadow-sm d-flex justify-content-between align-items-center p-3 mb-4 topbar-custom">
        <button class="btn btn-light btn-sm d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar"><i class="fa-solid fa-bars"></i></button>
        <h5 class="m-0">Customer Dashboard!</h5>
        <div class="d-flex align-items-center">
          <button class="btn btn-light position-relative me-2">
            <i class="fa-solid fa-bell"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
          </button>
        </div>
      </div>

      <!-- Tab Content -->
      <div class="tab-content p-3">
        <div class="tab-pane fade show active" id="content-home" role="tabpanel">
          <h4>Welcome Home!</h4>
          <p>This is your dashboard overview.</p>
        </div>

        <div class="tab-pane fade" id="content-orders" role="tabpanel">
          <h4>Order History</h4>
          <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
              <thead>
                <tr>
                  <th>Order ID</th>
                  <th>Product</th>
                  <th>Order Date</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  include 'database.php';
                  $sql = "SELECT * FROM orders WHERE user_id=1";
                  $result = $conn->query($sql);

                  if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                      echo "<tr>
                              <td>".$row["id"]."</td>
                              <td>".$row["product_name"]."</td>
                              <td>".$row["order_date"]."</td>
                            </tr>";
                    }
                  } else {
                    echo "<tr><td colspan='3'>No orders found.</td></tr>";
                  }
                  $conn->close();
                ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="tab-pane fade" id="content-cart" role="tabpanel">
          <h4>Your Cart</h4>
          <p>Items you added to your cart will appear here.</p>
        </div>

        <div class="tab-pane fade" id="content-reservation" role="tabpanel">
          <h4>Reservation</h4>
          <p>Your reservations will show up here.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Log Out Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Confirm Log Out</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">Are you sure you want to log out?</div>
      <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><a href="logout.php" class="btn btn-danger">Log Out</a></div>
    </div>
  </div>
</div>

<!-- Mobile Sidebar -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasSidebar" style="background-color:#fae6e7; color:#d6336c;">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Customer Menu</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body d-flex flex-column">
    <!-- Mobile Profile -->
    <div class="card text-center mx-auto mb-3 w-100 profile-card">
      <div class="card-body p-2">
        <div class="rounded-circle bg-white mx-auto d-flex align-items-center justify-content-center mb-2" 
             style="width:60px; height:60px; border:2px solid #fae6e7; cursor:pointer;"
             data-bs-toggle="offcanvas" data-bs-target="#profileOffcanvas">
          <i class="fa-solid fa-user text-dark"></i>
        </div>
        <p class="m-0 small">Hello, <b>Customer!</b> <span class="wave">👋</span></p>
      </div>
    </div>

    <ul class="nav flex-column mb-auto" role="tablist">
      <li class="nav-item mb-2"><a class="nav-link active" data-bs-toggle="tab" href="#content-home" role="tab">🏠 Home</a></li>
      <li class="nav-item mb-2"><a class="nav-link" data-bs-toggle="tab" href="#content-orders" role="tab">📦 Order History</a></li>
      <li class="nav-item mb-2"><a class="nav-link" data-bs-toggle="tab" href="#content-cart" role="tab">🛒 Cart</a></li>
      <li class="nav-item mb-2"><a class="nav-link" data-bs-toggle="tab" href="#content-reservation" role="tab">📅 Reservations</a></li>
    </ul>
    <div class="mt-auto">
      <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#logoutModal">🚪 Log Out</a>
    </div>
  </div>
</div>  

<!-- Shared Customer Profile Offcanvas (desktop + mobile) -->
<div class="offcanvas offcanvas-start h-50" tabindex="-1" id="profileOffcanvas">
  <div class="offcanvas-header" style="background-color:#fae6e7; color:#d6336c;">
    <h5 class="offcanvas-title">Customer Profile</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body"> 
    <div class="text-center mb-3"> 
      <div class="rounded-circle bg-light mx-auto d-flex align-items-center justify-content-center"
           style="width:70px; height:70px; border:3px solid #fae6e7;"> 
        <i class="fa-solid fa-user fa-2x text-dark"></i>
      </div> 
      <h5 class="mb-0">John Doe Maranan</h5> 
      <p class="text-muted mb-3">Customer Name</p> 
      <hr>
      <div class="mb-2">
        <i class="fa-solid fa-envelope me-2"></i> john@example.com 
      </div> 
      <div class="mb-3"> 
        <i class="fa-solid fa-phone me-2"></i> +63 912 345 6789 
      </div>
    </div> 
    <div class="d-grid mt-4"> 
      <button class="btn btn-outline-primary"> 
        <i class="fa-solid fa-pen me-2"></i> Edit Profile
      </button>
    </div> 
  </div>
</div>

<script>
  // Sync active state between desktop and mobile nav-links
  document.querySelectorAll('.nav-link[data-bs-toggle="tab"]').forEach(link => {
    link.addEventListener('shown.bs.tab', function (e) {
      const target = e.target.getAttribute('href'); 

      document.querySelectorAll('.nav-link[data-bs-toggle="tab"]').forEach(l => l.classList.remove('active'));
      document.querySelectorAll(`.nav-link[href="${target}"]`).forEach(l => l.classList.add('active'));

      // kung nasa mobile (offcanvas), auto-close pag nag click
      const offcanvasEl = document.getElementById('offcanvasSidebar');
      if (offcanvasEl.classList.contains('show')) {
        bootstrap.Offcanvas.getInstance(offcanvasEl).hide();
      }
    });
  });

  // kapag pinindot profile sa mobile, auto-close sidebar
  document.querySelectorAll('[data-bs-target="#profileOffcanvas"]').forEach(el => {
    el.addEventListener('click', () => {
      const offcanvasSidebar = document.getElementById('offcanvasSidebar');
      if (offcanvasSidebar && offcanvasSidebar.classList.contains('show')) {
        bootstrap.Offcanvas.getInstance(offcanvasSidebar).hide();
      }
    });
  });
</script>

<script>
  // Sync active state between desktop and mobile nav-links
  document.querySelectorAll('.nav-link[data-bs-toggle="tab"]').forEach(link => {
    link.addEventListener('shown.bs.tab', function (e) {
      const target = e.target.getAttribute('href'); // ex: #content-cart

      // alisin lahat ng active sa parehong desktop at mobile navs
      document.querySelectorAll('.nav-link[data-bs-toggle="tab"]').forEach(l => l.classList.remove('active'));

      // i-set active yung parehong link (desktop at mobile) na may parehong target
      document.querySelectorAll(`.nav-link[href="${target}"]`).forEach(l => l.classList.add('active'));

      // kung nasa mobile (offcanvas), auto-close pag nag click
      const offcanvasEl = document.getElementById('offcanvasSidebar');
      if (offcanvasEl.classList.contains('show')) {
        bootstrap.Offcanvas.getInstance(offcanvasEl).hide();
      }
    });
  });

  document.addEventListener("DOMContentLoaded", function () {
    let alertBox = document.getElementById("successAlert");
    if (alertBox) {
        // Auto close after 5 sec
        setTimeout(() => {
            let bsAlert = new bootstrap.Alert(alertBox);
            bsAlert.close();
        }, 5000);

        // Remove space when closed
        alertBox.addEventListener('closed.bs.alert', function () {
            alertBox.remove();
        });
    }
});
</script>

<script src="https://kit.fontawesome.com/6430335d41.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
