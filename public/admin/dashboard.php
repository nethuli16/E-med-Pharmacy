<?php
// Example values (replace with DB queries)
$categories = 14;
$products = 0;
$pendingOrders = 2;
$packedOrders = 0;
$outForDelivery = 0;
$completedOrders = 1;

include __DIR__ . '/partials/admin_header.php';
?>

<!-- Main CSS File -->


<!-- Wrapper flex container -->
<div class="d-flex">
  
  <!-- Sidebar -->
  <?php include __DIR__ . '/partials/admin_sidebar.php'; ?>

  <!-- Main content -->
  <div class="flex-grow-1 p-4" style="background: #f8f9fa; min-height: 100vh;">
    <h2 class="mb-4">Welcome, Administrator Admin!</h2>

    <!-- Dashboard cards -->
    <div class="row g-4">
      <div class="col-md-4 col-lg-3">
        <div class="dashboard-card bg-primary text-white d-flex align-items-center p-3 rounded shadow">
          <i class="bi bi-grid fs-1 me-3"></i>
          <div>
            <h6 class="mb-0">Categories</h6>
            <p class="fs-4 fw-bold mb-0"><?= $categories ?></p>
          </div>
        </div>
      </div>
      
      <div class="col-md-4 col-lg-3">
        <div class="dashboard-card bg-dark text-white d-flex align-items-center p-3 rounded shadow">
          <i class="bi bi-box-seam fs-1 me-3"></i>
          <div>
            <h6 class="mb-0">Products</h6>
            <p class="fs-4 fw-bold mb-0"><?= $products ?></p>
          </div>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="dashboard-card bg-secondary text-white d-flex align-items-center p-3 rounded shadow">
          <i class="bi bi-hourglass-split fs-1 me-3"></i>
          <div>
            <h6 class="mb-0">Pending Orders</h6>
            <p class="fs-4 fw-bold mb-0"><?= $pendingOrders ?></p>
          </div>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="dashboard-card bg-warning text-dark d-flex align-items-center p-3 rounded shadow">
          <i class="bi bi-box-arrow-up fs-1 me-3"></i>
          <div>
            <h6 class="mb-0">Packed Orders</h6>
            <p class="fs-4 fw-bold mb-0"><?= $packedOrders ?></p>
          </div>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="dashboard-card bg-info text-white d-flex align-items-center p-3 rounded shadow">
          <i class="bi bi-truck fs-1 me-3"></i>
          <div>
            <h6 class="mb-0">Out for Delivery</h6>
            <p class="fs-4 fw-bold mb-0"><?= $outForDelivery ?></p>
          </div>
        </div>
      </div>

      <div class="col-md-4 col-lg-3">
        <div class="dashboard-card bg-success text-white d-flex align-items-center p-3 rounded shadow">
          <i class="bi bi-check2-circle fs-1 me-3"></i>
          <div>
            <h6 class="mb-0">Completed Orders</h6>
            <p class="fs-4 fw-bold mb-0"><?= $completedOrders ?></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Example chart -->
    <div class="mt-5">
      <h5 class="mb-3">Sales Overview</h5>
      <img src="../assets/img/logo.webp" alt="Sales Chart" class="img-fluid rounded shadow">
    </div>
  </div>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
