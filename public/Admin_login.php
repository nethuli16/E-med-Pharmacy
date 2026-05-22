<?php
session_start();

// 🔑 Hardcoded admin credentials
$admins = [
    [
        "id" => 1,
        "email" => "admin1@example.com",
        "password" => "Admin@123" // plain text for demo (you can hash if needed)
    ],
    [
        "id" => 2,
        "email" => "admin2@example.com",
        "password" => "Admin@456"
    ]
];

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $isValid = false;

    foreach ($admins as $admin) {
        if ($email === $admin["email"] && $password === $admin["password"]) {
            // ✅ Valid admin login
            $_SESSION['staff_id'] = $admin["id"];
            $_SESSION['staff_role'] = 'admin';
            $_SESSION['staff_email'] = $admin["email"];

            header("Location: admin/dashboard.php");
            exit;
        }
    }

    // ❌ Invalid
    $error = "Invalid email or password!";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-4 bg-white p-4 rounded shadow-sm">
        <h3 class="text-center mb-4">Admin Login</h3>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
      </div>
    </div>
  </div>

</body>
</html>
