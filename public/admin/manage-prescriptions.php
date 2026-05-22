<?php
session_start();
require_once __DIR__ . '/partials/db.php';

// Check if admin is logged in (adjust to your session logic)
if (!isset($_SESSION['staff_id']) || $_SESSION['staff_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Handle approve/reject actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prescription_id = intval($_POST['prescription_id']);
    $action = $_POST['action']; // approve/reject
    $notes = $_POST['notes'] ?? null;
    $admin_id = $_SESSION['staff_id'];

    if (in_array($action, ['approved', 'rejected'])) {
        $stmt = $conn->prepare("UPDATE prescriptions 
                                SET status = ?, reviewed_by = ?, notes = ? 
                                WHERE prescription_id = ?");
        $stmt->execute([$action, $admin_id, $notes, $prescription_id]);
    }
}

// Fetch prescriptions and join with customers table
$stmt = $conn->query("
    SELECT p.*, 
           CONCAT(c.first_name, ' ', c.last_name) AS customer_name
    FROM prescriptions p
    LEFT JOIN customers c ON p.customer_id = c.customer_id
    ORDER BY p.uploaded_at DESC
");
$prescriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/partials/admin_header.php';
?>

<!-- Main CSS File -->


<!-- Layout wrapper -->
<div class="d-flex">
    <!-- Sidebar -->
    <div>
        <?php include __DIR__ . '/partials/admin_sidebar.php'; ?>
    </div>

    <!-- Content -->
    <div class="content flex-grow-1 p-4">
        <h2 class="mb-4">📋 Manage Prescriptions</h2>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Prescription File</th>
                    <th>Status</th>
                    <th>Uploaded At</th>
                    <th>Reviewed By</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($prescriptions)): ?>
                <?php foreach ($prescriptions as $prescription): ?>
                    <tr>
                        <td><?= $prescription['prescription_id'] ?></td>
                        <td><?= htmlspecialchars($prescription['customer_name'] ?? 'Unknown') ?></td>
                        <td>
                            <?php if (!empty($prescription['file_path'])): ?>
                                <a href="../<?= htmlspecialchars($prescription['file_path']) ?>" 
                                   target="_blank" 
                                   class="btn btn-sm btn-primary">View</a>
                            <?php else: ?>
                                <span class="text-muted">No File</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-<?= $prescription['status'] === 'approved' ? 'success' : ($prescription['status'] === 'rejected' ? 'danger' : 'warning') ?>">
                                <?= ucfirst($prescription['status']) ?>
                            </span>
                        </td>
                        <td><?= $prescription['uploaded_at'] ?></td>
                        <td><?= $prescription['reviewed_by'] ?? '-' ?></td>
                        <td><?= nl2br(htmlspecialchars($prescription['notes'] ?? '')) ?></td>
                        <td>
                            <form method="POST" class="d-flex flex-column gap-2">
                                <input type="hidden" name="prescription_id" value="<?= $prescription['prescription_id'] ?>">
                                <textarea name="notes" class="form-control form-control-sm" placeholder="Notes (optional)"></textarea>
                                <button type="submit" name="action" value="approved" class="btn btn-success btn-sm">✅ Approve</button>
                                <button type="submit" name="action" value="rejected" class="btn btn-danger btn-sm">❌ Reject</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center text-muted">No prescriptions found</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
