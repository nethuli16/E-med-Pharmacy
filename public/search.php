<?php
require_once 'backend/db.php'; // db connection

$query = $_GET['query'] ?? '';
$sort = $_GET['sort'] ?? '';
$results = [];

$sortSql = '';

if (!isset($conn)) {
    die("DB connection not established. Check db.php or include path."); // To verify the $conn
}

switch ($sort) {
  case 'price_asc':
    $sortSql = ' ORDER BY price ASC';
    break;
  case 'price_desc':
    $sortSql = ' ORDER BY price DESC';
    break;
  case 'name_asc':
    $sortSql = ' ORDER BY name ASC';
    break;
  case 'name_desc':
    $sortSql = ' ORDER BY name DESC';
    break;
}

if (!empty($query)) {
    $sql = "SELECT * FROM products WHERE name LIKE :term OR category LIKE :term" . $sortSql;
    $stmt = $conn->prepare($sql);
    $term = '%' . $query . '%';
    $stmt->bindParam(':term', $term, PDO::PARAM_STR);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Search Results</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>

  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="m-0">Search Results for "<?= htmlspecialchars($query) ?>"</h2>

  <!-- Sorting Dropdown -->
  <form method="GET" class="d-flex align-items-center">
    <input type="hidden" name="query" value="<?= htmlspecialchars($query) ?>">
    <label class="me-2">Sort by:</label>
    <select name="sort" class="form-select w-auto" onchange="this.form.submit()">
      <option value="">-- Select --</option>
      <option value="price_asc" <?= ($_GET['sort'] ?? '') === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
      <option value="price_desc" <?= ($_GET['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
      <option value="name_asc" <?= ($_GET['sort'] ?? '') === 'name_asc' ? 'selected' : '' ?>>Name: A–Z</option>
      <option value="name_desc" <?= ($_GET['sort'] ?? '') === 'name_desc' ? 'selected' : '' ?>>Name: Z–A</option>
    </select>
  </form>
</div>


    <div class="row">
      <?php if (!empty($results)): ?>
        <?php foreach ($results as $product): ?>
          <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
              <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>" onerror="this.src='assets/img/logo.webp'">
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                <p class="card-text"><?= htmlspecialchars(substr($product['description'], 0, 100)) ?>...</p>
                <p class="fw-bold text-success">Rs. <?= number_format($product['price'], 2) ?></p>
                <a href="product-details.php?id=<?= $product['product_id'] ?>" class="btn btn-primary">View Details</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <p class="text-muted">No products found for your search. Try something else!</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

</body>
</html>
