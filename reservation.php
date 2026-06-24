<?php
include 'database.php'; 

$sql = "SELECT * FROM reservations";
$result = $conn->query($sql);
?>

<table class="table table-bordered table-striped w-100">
    <thead>
        <tr>
            <th>Reservation ID</th>
            <th>Product ID</th>
            <th>Customer Name</th>
            <th>Quantity</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Reservation Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $id = $row['reservation_id'];
                $customer = $row['customer_name'];
                
                echo "<tr>
                    <td>{$row['reservation_id']}</td>
                    <td>{$row['product_id']}</td>
                    <td>{$row['customer_name']}</td>
                    <td>{$row['quantity']}</td>
                    <td>{$row['amount']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['reservation_date']}</td>
                    <td class='text-center'>
                        <button class='btn btn-sm btn-pink'
                            data-bs-toggle='modal'
                            data-bs-target='#confirmModal'
                            data-id='{$id}'
                            data-customer='{$customer}'>
                            Confirm
                        </button>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No reservations found</td></tr>";
        }
        ?>
    </tbody>
</table>

<!-- Confirm Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered responsive-modal">
    <div class="modal-content" style="border-radius:12px;">
      <div class="modal-header" style="background:#fae6e7; color:#d6336c;">
        <h5 class="modal-title">Confirm Reservation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
          style="filter: invert(36%) sepia(58%) saturate(3342%) hue-rotate(315deg) brightness(90%) contrast(90%);"></button>
      </div>
      <div class="modal-body" id="modalMessage" style="color:#d6336c; font-weight:500;">
        <!-- dynamic content here -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" style="background:#fae6e7; color:#d6336c; font-weight:bold;" data-bs-dismiss="modal">No</button>
        <button type="button" class="btn" id="confirmBtn" style="background:#d6336c; color:#fff; font-weight:bold;">Yes</button>
      </div>
    </div>
  </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered responsive-modal">
    <div class="modal-content" style="border-radius:12px;">
      <div class="modal-header" style="background:#fae6e7; color:#d6336c;">
        <h5 class="modal-title">Reservation Confirmed</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
          style="filter: invert(36%) sepia(58%) saturate(3342%) hue-rotate(315deg) brightness(90%) contrast(90%);"></button>
      </div>
      <div class="modal-body" id="successMessage" style="color:#d6336c; font-weight:500;">
        <!-- dynamic content -->
      </div>
    </div>
  </div>
</div>

<script>
let currentId = null;
let currentCustomer = null;

const confirmModal = document.getElementById('confirmModal');
confirmModal.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget;
    currentId = button.getAttribute('data-id');
    currentCustomer = button.getAttribute('data-customer');
    
    const message = document.getElementById('modalMessage');
    message.textContent = "Do you really want to confirm reservation by " + currentCustomer + "?";
});

document.getElementById('confirmBtn').addEventListener('click', () => {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "deletereservation.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onload = function() {
        if(this.status == 200) {
            try {
                let res = JSON.parse(this.responseText);
                if(res.status === "success") {
                    let cm = bootstrap.Modal.getInstance(confirmModal);
                    cm.hide();

                    document.getElementById('successMessage').textContent =
                      "Reservation by " + currentCustomer + " already confirmed.";
                    let sm = new bootstrap.Modal(document.getElementById('successModal'));
                    sm.show();

                    document.getElementById('successModal').addEventListener('hidden.bs.modal', function () {
                        location.reload();
                    });
                } else {
                    alert("Error: " + res.message);
                }
            } catch(e) {
                alert("Unexpected response: " + this.responseText);
            }
        }
    }

    xhr.send("id=" + currentId);
});
</script>

<style>
.btn-pink {
    background:#fae6e7;
    color:#d6336c;
    font-weight:bold;
    border:none;
}
.btn-pink:hover {
    background:#f3c2cb;
    color:#d6336c;
}

/* Responsive modal size */
.responsive-modal {
    max-width: 500px;
    margin: auto;
}
@media (max-width: 576px) {
    .responsive-modal {
        max-width: 90% !important;
    }
}
@media (min-width: 577px) and (max-width: 768px) {
    .responsive-modal {
        max-width: 70% !important;
    }
}
@media (min-width: 769px) {
    .responsive-modal {
        max-width: 600px !important;
    }
}
</style>
