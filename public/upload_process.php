<?php
session_start();
require_once __DIR__ . '/backend/db.php';

if (!isset($_SESSION['customer_id'])) {
    header('Location: login.php');
    exit;
}

$customerId = (int) $_SESSION['customer_id'];
$notes = trim($_POST['notes'] ?? '');
$uploadDir = __DIR__ . '/uploads/prescriptions/';
$publicUploadPath = 'uploads/prescriptions/';
$allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0775, true);
}

if (!isset($_FILES['prescription_file']) || $_FILES['prescription_file']['error'] !== UPLOAD_ERR_OK) {
    die('File upload failed.');
}

$fileTmp = $_FILES['prescription_file']['tmp_name'];
$fileType = mime_content_type($fileTmp);
$originalName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES['prescription_file']['name']));
$fileName = uniqid('pres_', true) . '_' . $originalName;
$filePath = $uploadDir . $fileName;
$dbPath = $publicUploadPath . $fileName;

if (!in_array($fileType, $allowedTypes, true)) {
    die('Invalid file type. Only PDF, JPG, and PNG files are allowed.');
}

if (!move_uploaded_file($fileTmp, $filePath)) {
    die('Failed to save file.');
}

$stmt = $conn->prepare('INSERT INTO prescriptions (customer_id, file_path, notes) VALUES (?, ?, ?)');
$success = $stmt->execute([$customerId, $dbPath, $notes]);

if ($success) {
    echo "<script>alert('Prescription uploaded successfully!'); window.location.href='upload_prescription.php';</script>";
} else {
    echo 'Database error.';
}
?>
