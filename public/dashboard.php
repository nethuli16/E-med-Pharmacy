<?php
session_start();
if (isset($_SESSION['staff_id'])) {
    header('Location: admin/dashboard.php');
    exit;
}
header('Location: index.php');
exit;
?>
