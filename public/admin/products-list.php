<?php
include __DIR__ . '/partials/admin_header.php';
require_once __DIR__ . '/partials/db.php'; // or wherever your db_connect file is
?>

<!-- Main CSS File -->


<div class="d-flex">
    <!-- Sidebar -->
    <?php include __DIR__ . '/partials/admin_sidebar.php'; ?>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4" style="background:#f8f9fa; min-height:100vh;">
        <h2 class="mb-4">Product List</h2>

        <?php
        // Handle product deletion
        if (isset($_GET['delete'])) {
            $id = intval($_GET['delete']);
            $stmt = $conn->prepare("DELETE FROM products WHERE product_id = :id");
            $stmt->execute([':id' => $id]);
            header("Location: products-list.php?msg=deleted");
            exit;
        }

        // Fetch products
        $stmt = $conn->query("SELECT product_id, name, price, quantity_in_stock, image FROM products");
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
            <div class="alert alert-success">Product deleted successfully!</div>
        <?php endif; ?>

        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity in Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($products): ?>
                    <?php foreach ($products as $index => $product): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td>Rs.<?= number_format($product['price'], 2) ?></td>
                            <td><?= htmlspecialchars($product['quantity_in_stock']) ?></td>
                            <td>
                                <a href="products-list.php?delete=<?= $product['product_id'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Are you sure you want to delete this product?');">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">No products found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
