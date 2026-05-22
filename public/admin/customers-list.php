<?php
session_start();
require_once __DIR__ . '/partials/db.php';

// ✅ Check if admin is logged in
if (!isset($_SESSION['staff_id']) || $_SESSION['staff_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// ✅ Handle customer deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Prevent admin from deleting themselves accidentally (optional safety check)
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM customers WHERE customer_id = ?");
        $stmt->execute([$id]);
        header("Location: customers-list.php?msg=deleted");
        exit;
    }
}

// ✅ Fetch all customers
$stmt = $conn->query("SELECT customer_id, first_name, last_name, email, phone_number, created_at 
                      FROM customers ORDER BY created_at DESC");
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/partials/admin_header.php';
?>

<!-- Main CSS File -->


<div class="d-flex">
    <!-- Sidebar -->
    <div>
        <?php include __DIR__ . '/partials/admin_sidebar.php'; ?>
    </div>

    <!-- Content -->
    <div class="content flex-grow-1 p-4">
        <h2 class="mb-4">👥 Customers List</h2>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
            <div class="alert alert-success">Customer removed successfully!</div>
        <?php endif; ?>

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Registered At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($customers)): ?>
                <?php foreach ($customers as $index => $customer): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']) ?></td>
                        <td><?= htmlspecialchars($customer['email']) ?></td>
                        <td><?= htmlspecialchars($customer['phone_number'] ?? '-') ?></td>
                        <td><?= $customer['created_at'] ?></td>
                        <td>
                            <a href="customers-list.php?delete=<?= $customer['customer_id'] ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Are you sure you want to remove this customer?');">
                               ❌ Remove
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center text-muted">No customers found</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
