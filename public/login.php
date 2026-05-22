<?php
ob_start(); // Start output buffering BEFORE anything else
session_start();
require_once 'backend/db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = $_POST['password'];

  // 🔍 Try login as staff
  $stmt = $conn->prepare("SELECT * FROM staff WHERE email = ?");
  $stmt->execute([$username]);
  $staff = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($staff && password_verify($password, $staff['password_hash'])) {
    $_SESSION['staff_id'] = $staff['staff_id'];
    $_SESSION['staff_role'] = $staff['role'];

    if ($staff['role'] === 'admin') {
      header("Location: admin/dashboard.php");
      exit;
    } elseif ($staff['role'] === 'pharmacist') {
      header("Location: admin/dashboard.php");
      exit;
    } else {
      $error = "Invalid staff role.";
    }
  }

  // 👤 Try login as customer
  $stmt = $conn->prepare("SELECT * FROM customers WHERE email = ?");
  $stmt->execute([$username]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['customer_id'] = $user['customer_id'];
    header("Location: index.php");
    exit;
  }

  // If login fails
  $error = "Invalid email or password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - e-Med Pharmacy</title>
  <link rel="stylesheet" href="assets/css/login-style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow p-4">
        <h3 class="text-center mb-4">Login to Your Account</h3>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label for="username" class="form-label">Email</label>
            <input type="text" name="username" id="username" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-primary w-100">Login</button>

          <p class="text-center mt-3">
            Don't have an account? <a href="register.php">Register here</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>
