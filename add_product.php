<?php
include 'database.php';

// --- Insert Category OR Product ---
if (isset($_POST['add_product'])) {
    $new_category = trim($_POST['new_category']);

    if (!empty($new_category)) {
        // Insert new category
        $stmt = $conn->prepare("INSERT INTO category (name) VALUES (?)");
        $stmt->bind_param("s", $new_category);
        $stmt->execute();
        $stmt->close();

        echo json_encode(["status" => "success", "action" => "category_added"]);
        exit;
    } else {
        // Normal product insert
        $category_id = $_POST['category_id'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $stocks = isset($_POST['stocks']) ? intval($_POST['stocks']) : 0;
        $image = "";

        if (!empty($_FILES['image']['name'])) {
            $targetDir = "pictures/";
            $image = basename($_FILES['image']['name']);
            $targetFilePath = $targetDir . $image;
            move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath);
        }

        // Insert product
        $stmt = $conn->prepare("INSERT INTO products (category_id, name, price, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isds", $category_id, $name, $price, $image);
        $stmt->execute();
        $product_id = $stmt->insert_id;
        $stmt->close();

        // Insert into inventory
        $stmt2 = $conn->prepare("INSERT INTO inventory (product_id, stocks, sold_count) VALUES (?, ?, 0)");
        $stmt2->bind_param("ii", $product_id, $stocks);
        $stmt2->execute();
        $stmt2->close();

        echo json_encode(["status" => "success", "action" => "product_added"]);
        exit;
    }
}

// --- Update Product ---
if (isset($_POST['update_product'])) {
    $product_id = $_POST['product_id'];
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stocks = isset($_POST['stocks']) ? intval($_POST['stocks']) : 0;
    $image = $_POST['existing_image'];

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "pictures/";
        $image = basename($_FILES['image']['name']);
        $targetFilePath = $targetDir . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath);
    }

    // Update product info
    $stmt = $conn->prepare("UPDATE products SET category_id=?, name=?, price=?, image=? WHERE product_id=?");
    $stmt->bind_param("isdsi", $category_id, $name, $price, $image, $product_id);
    $stmt->execute();
    $stmt->close();

    // Update stocks in inventory
    $check = $conn->prepare("SELECT inventory_id FROM inventory WHERE product_id=?");
    $check->bind_param("i", $product_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $stmt2 = $conn->prepare("UPDATE inventory SET stocks=? WHERE product_id=?");
        $stmt2->bind_param("ii", $stocks, $product_id);
        $stmt2->execute();
        $stmt2->close();
    } else {
        $stmt2 = $conn->prepare("INSERT INTO inventory (product_id, stocks, sold_count) VALUES (?, ?, 0)");
        $stmt2->bind_param("ii", $product_id, $stocks);
        $stmt2->execute();
        $stmt2->close();
    }

    echo json_encode(["status" => "success", "action" => "updated"]);
    exit;
}

// --- Delete Product ---
if (isset($_POST['delete_product'])) {
    $product_id = $_POST['product_id'];

    // Delete product
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->close();

    // Delete from inventory
    $stmt2 = $conn->prepare("DELETE FROM inventory WHERE product_id=?");
    $stmt2->bind_param("i", $product_id);
    $stmt2->execute();
    $stmt2->close();

    echo json_encode(["status" => "success", "action" => "deleted"]);
    exit;
}

// --- Get Categories ---
$categoryQuery = "SELECT * FROM category ORDER BY category_id ASC";
$categoryResult = $conn->query($categoryQuery);

// --- Get Products (with stock info) ---
$productQuery = "SELECT p.*, c.name as category_name, IFNULL(i.stocks, 0) as stocks 
                 FROM products p 
                 JOIN category c ON p.category_id = c.category_id 
                 LEFT JOIN inventory i ON p.product_id = i.product_id
                 ORDER BY p.product_id ASC";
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
    .custom-file-group { display: flex; align-items: center; }
    .custom-file-group input[type="file"] { flex: 1; }
    .custom-file-group .file-label {
      margin-left: 8px;
      font-size: 0.9rem;
      color: #666;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 150px;
    }
  </style>
</head>
<body class="bg-light">

<div class="container mt-4">
  <div class="card">
    <div class="card-header bg-lightpink text-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Manage Products</h5>

      <form class="d-flex align-items-center" id="filterForm" onsubmit="return false;">
        <label class="me-2 text-white">Filter by Category:</label>
        <select id="filterSelect" class="form-select me-2">
          <option value="0">All Products</option>
          <?php
            $categoryResult->data_seek(0);
            while ($row = $categoryResult->fetch_assoc()):
          ?>
            <option value="<?php echo $row['category_id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
          <?php endwhile; ?>
        </select>
      </form>
    </div>

    <div class="card-body row">
      <div class="col-md-7">
        <div class="table-container">
          <table class="table table-striped table-bordered align-middle text-center" id="productTable">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stocks</th>
                <th>Image</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($productResult->num_rows > 0): ?>
                <?php while ($prod = $productResult->fetch_assoc()): ?>
                  <?php
                    $imgPath = $prod['image'];
                    if (strpos($imgPath, 'pictures/') !== 0) $imgPath = 'pictures/' . $imgPath;
                    if (!file_exists($imgPath)) $imgPath = 'pictures/noimage.png';
                  ?>
                  <tr data-id="<?php echo $prod['product_id']; ?>"
                      data-category="<?php echo $prod['category_id']; ?>"
                      data-name="<?php echo htmlspecialchars($prod['name']); ?>"
                      data-price="<?php echo $prod['price']; ?>"
                      data-stocks="<?php echo $prod['stocks']; ?>"
                      data-image="<?php echo $prod['image']; ?>">
                    <td><?php echo $prod['product_id']; ?></td>
                    <td><?php echo htmlspecialchars($prod['category_name']); ?></td>
                    <td><?php echo htmlspecialchars($prod['name']); ?></td>
                    <td><?php echo number_format($prod['price'], 2); ?> PHP</td>
                    <td><?php echo $prod['stocks']; ?></td>
                    <td><img src="<?php echo htmlspecialchars($imgPath); ?>" alt="Product" width="50" height="50" class="product-img"></td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr id="noProductsRow"><td colspan="6" class="text-center">No products found</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="col-md-5">
        <h6 class="mb-3">Add / Update Product</h6>
        <form method="POST" enctype="multipart/form-data" id="productForm">
          <div class="mb-2">
            <label>Category</label>
            <select name="category_id" id="category_id" class="form-select">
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
            <label>New Category</label>
            <input type="text" name="new_category" id="new_category" class="form-control" placeholder="Enter new category name">
          </div>

          <div class="mb-2">
            <label>Product Name</label>
            <input type="text" name="name" id="name" class="form-control">
          </div>

          <div class="mb-2">
            <label>Price</label>
            <input type="number" step="0.01" name="price" id="price" class="form-control">
          </div>

          <div class="mb-2">
            <label>Stocks</label>
            <input type="number" name="stocks" id="stocks" class="form-control" placeholder="Enter stock quantity">
          </div>

          <div class="mb-2">
            <label>Image</label>
            <div class="custom-file-group">
              <input type="file" name="image" class="form-control" id="imageInput">
              <span class="file-label" id="fileLabel">No file chosen</span>
            </div>
          </div>

          <input type="hidden" name="product_id" id="product_id">
          <input type="hidden" name="existing_image" id="existing_image">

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
const fileLabel = document.getElementById("fileLabel");
const fileInput = document.getElementById("imageInput");
const filterSelect = document.getElementById("filterSelect");

// ✅ Filter
filterSelect.addEventListener("change", function() {
  const selectedCat = this.value;
  const rows = document.querySelectorAll("#productTable tbody tr");
  let hasVisible = false;

  rows.forEach(r => {
    if (r.id === 'noProductsRow') return;
    if (selectedCat === '0' || r.dataset.category === selectedCat) {
      r.style.display = '';
      hasVisible = true;
    } else {
      r.style.display = 'none';
    }
  });

  const existing = document.getElementById('noProductsRow');
  if (existing) existing.remove();

  if (!hasVisible) {
    const tbody = document.querySelector("#productTable tbody");
    const noRow = document.createElement("tr");
    noRow.id = "noProductsRow";
    noRow.innerHTML = `<td colspan="6" class="text-center">No products found</td>`;
    tbody.appendChild(noRow);
  }

  form.reset();
  document.getElementById("product_id").value = "";
  document.getElementById("existing_image").value = "";
  rows.forEach(r => r.classList.remove("selected"));
  fileLabel.textContent = "No file chosen";
  addBtn.classList.remove("d-none");
  updateBtn.classList.add("d-none");
  deleteBtn.classList.add("d-none");
  cancelBtn.classList.add("d-none");
});

// ✅ Select Row
rows.forEach(row => {
  if (row.id === 'noProductsRow') return;
  row.addEventListener("click", () => {
    rows.forEach(r => r.classList.remove("selected"));
    row.classList.add("selected");

    document.getElementById("product_id").value = row.dataset.id;
    document.getElementById("category_id").value = row.dataset.category;
    document.getElementById("name").value = row.dataset.name;
    document.getElementById("price").value = row.dataset.price;
    document.getElementById("stocks").value = row.dataset.stocks;
    document.getElementById("existing_image").value = row.dataset.image;
    fileLabel.textContent = row.dataset.image || "No file chosen";

    addBtn.classList.add("d-none");
    updateBtn.classList.remove("d-none");
    deleteBtn.classList.remove("d-none");
    cancelBtn.classList.remove("d-none");
  });
});

// ✅ Cancel
cancelBtn.addEventListener("click", () => {
  form.reset();
  document.getElementById("product_id").value = "";
  document.getElementById("existing_image").value = "";
  rows.forEach(r => r.classList.remove("selected"));
  fileLabel.textContent = "No file chosen";
  addBtn.classList.remove("d-none");
  updateBtn.classList.add("d-none");
  deleteBtn.classList.add("d-none");
  cancelBtn.classList.add("d-none");
});

// ✅ File Label
fileInput.addEventListener("change", function() {
  fileLabel.textContent = this.files.length ? this.files[0].name : "No file chosen";
});

// ✅ Submit Form
function submitForm(action) {
  let formData = new FormData(form);
  formData.append(action, "1");

  fetch("add_product.php", { method: "POST", body: formData })
  .then(res => res.json())
  .then(data => {
    if (data.status === "success") {
      let msg = "";
      if (data.action === "category_added") msg = "Category added successfully!";
      if (data.action === "product_added") msg = "Product added successfully!";
      if (data.action === "updated") msg = "Product updated successfully!";
      if (data.action === "deleted") msg = "Product deleted successfully!";

      Swal.fire({ title: msg, icon: "success", confirmButtonText: "OK" })
      .then(() => window.location.reload());
    }
  })
  .catch(() => Swal.fire("Error", "Something went wrong.", "error"));
}

addBtn.addEventListener("click", e => {
  e.preventDefault();
  Swal.fire({
    title: 'Add Entry?',
    text: "Do you want to add this?",
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#28a745',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, Add it!'
  }).then(result => { if (result.isConfirmed) submitForm("add_product"); });
});

updateBtn.addEventListener("click", e => {
  e.preventDefault();
  Swal.fire({
    title: 'Update Product?',
    text: "Do you want to save the changes?",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#007bff',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, Update'
  }).then(result => { if (result.isConfirmed) submitForm("update_product"); });
});

deleteBtn.addEventListener("click", e => {
  e.preventDefault();
  Swal.fire({
    title: 'Delete Product?',
    text: "This action cannot be undone!",
    icon: 'error',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'Yes, Delete it'
  }).then(result => { if (result.isConfirmed) submitForm("delete_product"); });
});
</script>

</body>
</html>
