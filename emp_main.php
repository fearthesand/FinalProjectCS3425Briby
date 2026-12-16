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

</body>
</html>
