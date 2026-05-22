<?php
// inventory.php
require_once __DIR__ . '/partials/db.php';
include __DIR__ . '/partials/admin_header.php';
?>

<!-- Main CSS File -->


<div class="d-flex">
  <!-- Sidebar -->
  <?php include __DIR__ . '/partials/admin_sidebar.php'; ?>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4" style="background:#f8f9fa; min-height:100vh;">

    <?php
    // Handle Add Product
    if (isset($_POST['add_product'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $category = $_POST['category'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity_in_stock'];

        // Handle image upload
        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $targetDir = "assets/img/Products/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $image = $targetDir . basename($_FILES["image"]["name"]);
            move_uploaded_file($_FILES["image"]["tmp_name"], $image);
        }

        $sql = "INSERT INTO products (name, description, category, price, quantity_in_stock, image) 
                VALUES (:name, :description, :category, :price, :quantity_in_stock, :image)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':category' => $category,
            ':price' => $price,
            ':quantity_in_stock' => $quantity,
            ':image' => $image
        ]);
        header("Location: inventory.php?msg=added");
        exit;
    }

    // Handle Update Product
    if (isset($_POST['update_product'])) {
        $id = $_POST['product_id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $category = $_POST['category'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity_in_stock'];

        $sql = "UPDATE products SET name=:name, description=:description, category=:category, 
                price=:price, quantity_in_stock=:quantity WHERE product_id=:id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':category' => $category,
            ':price' => $price,
            ':quantity' => $quantity,
            ':id' => $id
        ]);
        header("Location: inventory.php?msg=updated");
        exit;
    }

    // Fetch all products
    $products = $conn->query("SELECT * FROM products ORDER BY product_id DESC")->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="container-fluid">
      <h2 class="mb-4">📦 Inventory Management</h2>

      <!-- Add New Product Form -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">Add New Product</div>
        <div class="card-body">
          <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control">
              </div>
              <div class="col-md-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2"></textarea>
              </div>
              <div class="col-md-4">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity_in_stock" class="form-control" required>
              </div>
              <div class="col-md-4">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">
              </div>
            </div>
            <button type="submit" name="add_product" class="btn btn-success mt-3">Add Product</button>
          </form>
        </div>
      </div>

      <!-- Product List -->
      <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">Manage Products</div>
        <div class="card-body">
          <table class="table table-bordered table-striped">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price (LKR)</th>
                <th>Stock</th>
                <th>Update</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $i => $product): ?>
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td>
                    <?php if ($product['image']): ?>
                      <img src="<?= $product['image'] ?>" width="60" height="60" style="object-fit:cover;">
                    <?php else: ?>
                      <span class="text-muted">No Image</span>
                    <?php endif; ?>
                  </td>
                  <td><?= htmlspecialchars($product['name']) ?></td>
                  <td><?= htmlspecialchars($product['category']) ?></td>
                  <td>LKR <?= number_format($product['price'], 2) ?></td>
                  <td><?= $product['quantity_in_stock'] ?></td>
                  <td>
                    <form method="POST" class="d-flex gap-2">
                      <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                      <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" class="form-control form-control-sm" required>
                      <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" class="form-control form-control-sm" required>
                      <input type="number" name="quantity_in_stock" value="<?= $product['quantity_in_stock'] ?>" class="form-control form-control-sm" required>
                      <input type="text" name="category" value="<?= htmlspecialchars($product['category']) ?>" class="form-control form-control-sm">
                      <input type="text" name="description" value="<?= htmlspecialchars($product['description']) ?>" class="form-control form-control-sm">
                      <button type="submit" name="update_product" class="btn btn-sm btn-primary">Update</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<?php include __DIR__ . '/partials/admin_footer.php'; ?>
