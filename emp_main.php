<?php
require_once 'db.php';
require_once 'common.php';
session_start();

$employeeId = (int)$_SESSION['user_id'];
requireEmployee();

$flashSuccess = '';
$flashError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';

  if ($action === 'restock') {
    $prodId = (int)($_POST['product_id'] ?? 0);
    $newStock = (int)($_POST['new_stock'] ?? -1);
    if ($prodId > 0 && $newStock >= 0) {
      restockProduct($prodId, $newStock, $employeeId);
      $flashSuccess = "Stock updated for Product #{$prodId}.";
    } else {
      $flashError = 'Invalid stock quantity.';
    }

  } elseif ($action === 'change_price') {
    $prodId = (int)($_POST['product_id'] ?? 0);
    $newPrice = (float)($_POST['new_price'] ?? -1);
    if ($prodId > 0 && $newPrice >= 0) {
      changeProductPrice($prodId, $newPrice, $employeeId);
      $flashSuccess = "Price updates for Product #{$prodId}.";
    } else {
      $flashError = 'Invalid price.';
    }
  } elseif ($action === 'insert_product') {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $catId = (int)($_POST['category_id'] ?? 0);

    if ($name && $catId > 0 && $price >= 0 && $stock >= 0) {
      insertNewProduct($name, $desc, $price, $stock, $catId, $employeeId);
      $flashSuccess = "New product '{$name}' added.";
    } else {
      $flashError = 'Please complete all required product fields.';
    }
  }
}

$products = getAllProducts();
$categories = getCategories();

$selectedHistoryProd = isset($_GET['history_product_id']) ? (int)$_GET['history_product_id'] : ($products[0]['productID'] ?? 0);
$stockHistory = $selectedHistoryProd ? getStockHistory($selectedHistoryProd) : [];
$priceHistory = $selectedHistoryProd ? getPriceHistory($selectedHistoryProd) : [];

?>

<!DOCTYPE html>
<html>
<head>
  <title>Employee Dashboard</title>
<head>
<body>
<h2>Inventory and Price Management</h2>
<table border="1">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Category</th>
      <th>Status</th>
      <th>Current Stock</th>
      <th>Restock (New Quantity)</th>
      <th>Current Price</th>
      <th>Change Price ($)</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($products as $p): ?>
    <tr>
      <td><?= (int)$p['productID'] ?></td>
      <td><?= e($p['name']) ?></td>
      <td><?= e($p['categoryName']) ?></td>
      <td><?= $p['inDiscontinued'] ? 'Discontinued' : 'Active' ?></td>
      <td><?= (int)$p['productID'] ?></td>
      <td><?= (int)$p['stockQuantity'] ?></td>
      <td>
        <form method="POST">
          <input type="hidden" name="action" value="restock">
          <input type="hidden" name="product_id" value="<?= (int)$p['productID'] ?>">
          <input type="number" step="0.01" name="new_price" value="<?= number_format((float)$p['price'], 2, '.', '') ?>" min="0" required>
          <button type="submit">Save Price</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</body>
</html>
