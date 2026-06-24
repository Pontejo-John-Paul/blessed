<?php
include 'database.php';

// --- Insert Product ---
if (isset($_POST['add_product'])) {
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = "";

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "pictures/";
        $image = basename($_FILES['image']['name']);
        $targetFilePath = $targetDir . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath);
    }

    $stmt = $conn->prepare("INSERT INTO product_tb (category_id, name, price, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isds", $category_id, $name, $price, $image);
    $stmt->execute();
    $stmt->close();
    header("Location: add_product.php?status=added");
    exit;
}

// --- Update Product ---
if (isset($_POST['update_product'])) {
    $product_id = $_POST['product_id'];
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['existing_image'];

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "pictures/";
        $image = basename($_FILES['image']['name']);
        $targetFilePath = $targetDir . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath);
    }

    $stmt = $conn->prepare("UPDATE product_tb SET category_id=?, name=?, price=?, image=? WHERE product_id=?");
    $stmt->bind_param("isdsi", $category_id, $name, $price, $image, $product_id);
    $stmt->execute();
    $stmt->close();
    header("Location: add_product.php?status=updated");
    exit;
}

// --- Delete Product ---
if (isset($_POST['delete_product'])) {
    $product_id = $_POST['product_id'];

    $stmt = $conn->prepare("DELETE FROM product_tb WHERE product_id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->close();
    header("Location: add_product.php?status=deleted");
    exit;
}

// --- Get Categories ---
$categoryQuery = "SELECT * FROM category ORDER BY category_id ASC";
$categoryResult = $conn->query($categoryQuery);

// --- Filter by Category ---
$selectedCategory = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

if ($selectedCategory > 0) {
    $productQuery = "SELECT p.*, c.name as category_name 
                     FROM product_tb p 
                     JOIN category c ON p.category_id = c.category_id 
                     WHERE p.category_id = $selectedCategory 
                     ORDER BY p.product_id ASC";
} else {
    $productQuery = "SELECT p.*, c.name as category_name 
                     FROM product_tb p 
                     JOIN category c ON p.category_id = c.category_id 
                     ORDER BY p.product_id ASC";
}
$productResult = $conn->query($productQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    .table-container { max-height: 300px; overflow-y: auto; }
    .card { margin: 20px auto; max-width: 95%; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    img.product-img { border-radius: 8px; object-fit: cover; }
    tr.selected { background-color: #f8d7da !important; }
    .bg-lightpink { background-color: #f8c8dc !important; }
  </style>
</head>
<body class="bg-light">

<div class="container mt-4">

  <!-- SINGLE CARD (Merged Product List + Form) -->
  <div class="card">
    <div class="card-header bg-lightpink text-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Manage Products</h5>
      <form method="GET" action="add_product.php" class="d-flex align-items-center" id="filterForm">
        <label class="me-2 text-white">Filter by Category:</label>
        <select name="category_id" id="filterSelect" class="form-select me-2">
          <option value="0" <?php if($selectedCategory==0) echo 'selected'; ?>>All Products</option>
          <?php
            $categoryResult->data_seek(0);
            while ($row = $categoryResult->fetch_assoc()):
          ?>
            <option value="<?php echo $row['category_id']; ?>" <?php if($selectedCategory==$row['category_id']) echo 'selected'; ?>>
              <?php echo htmlspecialchars($row['name']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </form>
    </div>

    <div class="card-body row">
      <!-- PRODUCT LIST -->
      <div class="col-md-7">
        <div class="table-container">
          <table class="table table-striped table-bordered align-middle text-center" id="productTable">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Name</th>
                <th>Price</th>
                <th>Image</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($productResult->num_rows > 0): ?>
                <?php while ($prod = $productResult->fetch_assoc()): ?>
                  <?php
                    $imgPath = $prod['image'];
                    if (strpos($imgPath, 'pictures/') !== 0) {
                        $imgPath = 'pictures/' . $imgPath;
                    }
                    if (!file_exists($imgPath)) {
                        $imgPath = 'pictures/noimage.png';
                    }
                  ?>
                  <tr data-id="<?php echo $prod['product_id']; ?>"
                      data-category="<?php echo $prod['category_id']; ?>"
                      data-name="<?php echo htmlspecialchars($prod['name']); ?>"
                      data-price="<?php echo $prod['price']; ?>"
                      data-image="<?php echo $prod['image']; ?>">
                    <td><?php echo $prod['product_id']; ?></td>
                    <td><?php echo htmlspecialchars($prod['category_name']); ?></td>
                    <td><?php echo htmlspecialchars($prod['name']); ?></td>
                    <td><?php echo number_format($prod['price'], 2); ?> PHP</td>
                    <td><img src="<?php echo htmlspecialchars($imgPath); ?>" alt="Product" width="50" height="50" class="product-img"></td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr id="noProductsRow"><td colspan="5" class="text-center">No products found</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ADD / UPDATE / DELETE FORM -->
      <div class="col-md-5">
        <h6 class="mb-3">Add / Update Product</h6>
        <form method="POST" enctype="multipart/form-data" id="productForm">
          <div class="mb-2">
            <label>Category</label>
            <select name="category_id" id="category_id" class="form-select" required>
              <option value="">Select Category</option>
              <?php
              $categoryResult2 = $conn->query("SELECT * FROM category ORDER BY category_id ASC");
              while ($cat = $categoryResult2->fetch_assoc()):
              ?>
                <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="mb-2">
            <label>Product Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
          </div>
          <div class="mb-2">
            <label>Price</label>
            <input type="number" step="0.01" name="price" id="price" class="form-control" required>
          </div>
          <div class="mb-2">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
          </div>

          <!-- Hidden Fields -->
          <input type="hidden" name="product_id" id="product_id">
          <input type="hidden" name="existing_image" id="existing_image">

          <!-- Buttons -->
          <div class="d-flex gap-2 mt-2">
            <button type="button" class="btn btn-success" id="addBtn">Add</button>
            <button type="button" class="btn btn-primary d-none" id="updateBtn">Update</button>
            <button type="button" class="btn btn-danger d-none" id="deleteBtn">Delete</button>
            <button type="button" class="btn btn-secondary d-none" id="cancelBtn">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const rows = document.querySelectorAll("#productTable tbody tr");
  const form = document.getElementById("productForm");
  const addBtn = document.getElementById("addBtn");
  const updateBtn = document.getElementById("updateBtn");
  const deleteBtn = document.getElementById("deleteBtn");
  const cancelBtn = document.getElementById("cancelBtn");

  rows.forEach(row => {
    if (row.id === 'noProductsRow') return;
    row.addEventListener("click", () => {
      rows.forEach(r => r.classList.remove("selected"));
      row.classList.add("selected");

      document.getElementById("product_id").value = row.dataset.id;
      document.getElementById("category_id").value = row.dataset.category;
      document.getElementById("name").value = row.dataset.name;
      document.getElementById("price").value = row.dataset.price;
      document.getElementById("existing_image").value = row.dataset.image;

      addBtn.classList.add("d-none");
      updateBtn.classList.remove("d-none");
      deleteBtn.classList.remove("d-none");
      cancelBtn.classList.remove("d-none");
    });
  });

  cancelBtn.addEventListener("click", () => {
    form.reset();
    document.getElementById("product_id").value = "";
    document.getElementById("existing_image").value = "";
    rows.forEach(r => r.classList.remove("selected"));

    addBtn.classList.remove("d-none");
    updateBtn.classList.add("d-none");
    deleteBtn.classList.add("d-none");
    cancelBtn.classList.add("d-none");
  });

  // CLIENT-SIDE FILTER
  const filterForm = document.getElementById('filterForm');
  const filterSelect = document.getElementById('filterSelect');
  filterForm.addEventListener('submit', function(e){ e.preventDefault(); });

  filterSelect.addEventListener('change', function() {
    const cat = this.value;
    rows.forEach(r => {
      if (r.id === 'noProductsRow') return;
      if (cat === '0' || r.dataset.category === cat) {
        r.style.display = '';
      } else {
        r.style.display = 'none';
      }
    });

    form.reset();
    document.getElementById("product_id").value = "";
    document.getElementById("existing_image").value = "";
    rows.forEach(r => r.classList.remove("selected"));

    addBtn.classList.remove("d-none");
    updateBtn.classList.add("d-none");
    deleteBtn.classList.add("d-none");
    cancelBtn.classList.add("d-none");
  });

  // --- SWEETALERT FOR ADD ---
  addBtn.addEventListener("click", (e) => {
    e.preventDefault();
    Swal.fire({
      title: 'Add Product?',
      text: "Are you sure you want to add this product?",
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#28a745',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, Add it!'
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({
          title: 'Adding Product...',
          allowOutsideClick: false,
          didOpen: () => Swal.showLoading()
        });
        setTimeout(() => {
          let hidden = document.createElement("input");
          hidden.type = "hidden";
          hidden.name = "add_product";
          hidden.value = "1";
          form.appendChild(hidden);
          form.submit();
        }, 1000);
      }
    });
  });

  // --- SWEETALERT FOR UPDATE ---
  updateBtn.addEventListener("click", (e) => {
    e.preventDefault();
    Swal.fire({
      title: 'Update Product?',
      text: "Do you want to save the changes?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#007bff',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, Update'
    }).then((result) => {
      if (result.isConfirmed) {
        let hidden = document.createElement("input");
        hidden.type = "hidden";
        hidden.name = "update_product";
        hidden.value = "1";
        form.appendChild(hidden);
        form.submit();
      }
    });
  });

  // --- SWEETALERT FOR DELETE ---
  deleteBtn.addEventListener("click", (e) => {
    e.preventDefault();
    Swal.fire({
      title: 'Delete Product?',
      text: "This action cannot be undone!",
      icon: 'error',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Yes, Delete it'
    }).then((result) => {
      if (result.isConfirmed) {
        let hidden = document.createElement("input");
        hidden.type = "hidden";
        hidden.name = "delete_product";
        hidden.value = "1";
        form.appendChild(hidden);
        form.submit();
      }
    });
  });

  // --- SHOW SUCCESS ALERT AFTER REDIRECT ---
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.has('status')) {
    const status = urlParams.get('status');
    let msg = "";
    let icon = "success";

    if (status === "added") {
      msg = "Product Added Successfully!";
    } else if (status === "updated") {
      msg = "Product Updated Successfully!";
    } else if (status === "deleted") {
      msg = "Product Deleted Successfully!";
      icon = "info";
    }

    if (msg !== "") {
      Swal.fire({
        title: msg,
        icon: icon,
        confirmButtonColor: '#28a745',
        confirmButtonText: 'OK'
      }).then(() => {
        // alisin yung ?status sa URL
        window.history.replaceState(null, null, window.location.pathname);
      });
    }
  }
</script>

</body>
</html>
