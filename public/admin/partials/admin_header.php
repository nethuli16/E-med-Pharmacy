<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MediTrust Pharmacy</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom main CSS -->
    <link rel="stylesheet" href="../assets/css/main.css">

    <!-- Admin Custom Styles -->
    <style>
        body {
            background-color: #f8f9fa;
        }
        .admin-header {
            background-color: #049ebb;
            color: white;
            padding: 10px 20px;
        }
        .admin-header h2 {
            margin: 0;
            font-size: 1.5rem;
        }
    </style>

</head>
<body>

    <!-- Admin Top Navbar -->
    <div class="admin-header d-flex justify-content-between align-items-center">
        <h2>e-Med Pharmacy Admin Panel</h2>
        <div>
            <span class="me-3">👋 Hello, Admin</span>
            <a href="../Admin_login.php" class="btn btn-light btn-sm">Logout</a>
        </div>
    </div>
