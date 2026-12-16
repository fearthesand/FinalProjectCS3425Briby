<?php
require_once 'db.php';
require_once 'common.php';

if (isset($_SESSION["Customer"])) {
    header("LOCATION: cust_main.php");
    exit;
}

if (isset($_POST["Login"])) {
  $_SESSION["Employee"]="Employee";
  header("LOCATION:login.php");
}

if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();
    header("LOCATION: emp_main.php");
    exit;
}

$employeeId = isset($_SESSION["username"]) ? getEmployeeIdByUsername($_SESSION["username"]) : 0;
$isLoggedIn = ($employeeId > 0);
$msg = "";

if ($isLoggedIn && $_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["restock"])) {
        restockProduct((int)$_POST["product_id"], (int)$_POST["new_stock"], $employeeId);
        $msg = "Stock updated.";
    } elseif (isset($_POST["change_price"])) {
        changeProductPrice((int)$_POST["product_id"], (float)$_POST["new_price"], $employeeId);
        $msg = "Price updates.";
    }
    
}

$products = $isLoggedIn ? getAllProducts() : [];
$selectedProd = isset($_GET["history_product_id"]) ? (int)$_GET["history_product_id"] : ($products[0]["productID"] ?? 0);
$stockHistory = ($isLoggedIn && $selectedProd) ? getStockHistory($selectedProd) : [];
$priceHistory = ($isLoggedIn && $selectedProd) ? getPriceHistory($selectedProd) : [];

if (isset($_POST["Reset"])) {
  updatePasswordEmp($_SESSION["username"], $_POST["New_Password"]);
  echo "Thank you your password was updated sucessfully";
  ?>
  <form method="post">
  <input type="submit" name="Continue to Dashboard" value="Continue to Dashboard"> <br>
  </form> 
  <?php
  exit;
}

if (isset($_SESSION["username"])) {
    $dbh = connectDB();
    $statement = $dbh->prepare("SELECT firstLogin FROM Employee WHERE username = :username");
    $statement->bindValue(":username", $_SESSION["username"]);
    $statement->execute();
    $firstLogin = $statement->fetchAll();
    if ($firstLogin[0][0] == 1) {
      echo "This is your first login. You need to reset your password";
      ?>
        <form method="post">
        <p>New Password:<input type="text" name="New_Password"> <br> </p>
        <input type="submit" name="Reset" value="Reset"> <br>
        </form> 
      <?php
      exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <h1>Employee Dashboard</h1>
<head>
<body>

<?php if ($isLoggedIn): ?>
    <form method="post">
        <p align="right">
            Logged in as: <?= e($_SESSION["username"]) ?>
            <input type="submit" value="logout" name="logout">
        </p>
    </form>

    <?php if ($msg): ?><p><strong><?= e($msg) ?></strong></p><?php endif; ?>

    <h2>Restock Product</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Current Stock</th>
            <th>New Stock Quantity</th>
        </tr>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?= (int)$p["productID"] ?></td>
            <td><?= e($p["name"]) ?></td>
            <td><?= (int)$p["stockQuantity"] ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="product_id" value="<?= (int)$p["productID"] ?>">
                    <input type="number" name="new_stock" value="<?= (int)$p["stockQuantity"] ?>" min="0" required>
                    <input type="submit" name="restock" value="Update Stock">
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Change Product Price</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Current Price</th>
            <th>New Price</th>
        </tr>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?= (int)$p["productID"] ?></td>
            <td><?= e($p["name"]) ?></td>
            <td><?= number_format((float)$p["price"], 2) ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="product_id" value="<?= (int)$p["productID"] ?>">
                    <input type="number" step="0.01" name="new_price" value="<?= number_format((float)$p["price"], 2, '.', '') ?>" min="0" required>
                    <input type="submit" name="change_price" value="Update Price">
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <form method="get">
        <label><strong>Select Product for History Reports:</strong>
            <select name="history_product_id">
                <?php foreach ($products as $p): ?>
                    <option value="<?= (int)$p["productID"] ?>" <?= $selectedProd === (int)$p["productID"] ? "selected" : "" ?>>
                        #<?= (int)$p["productID"] ?> - <?= e($p["name"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <input type="submit" value="View History">
    </form>

    <h3>Stock History</h3>
    <table border="1">
        <tr>
            <th>Timestamp</th>
            <th>Action</th>
            <th>Old Stocks</th>
            <th>New Stock</th>
            <th>Employee / Customer</th>
            <th>Order ID</th>
        </tr>
        <?php foreach ($stockHistory as $sh): ?>
        <tr>
            <td><?= e($sh["timestamp"]) ?></td>
            <td><?= e($sh["action"]) ?></td>
            <td><?= $sh["oldStock"] !== null ? (int)$sh["oldStock"] : "-" ?></td>
            <td><?= $sh["newStock"] !== null ? (int)$sh["newStock"] : "-" ?></td>
            <td><?= $sh["employeeName"] ? "Employee: " . e($sh["employeeName"]) : ($sh["customerName"] ? "Customer: " . e($sh["customerName"]) : "-") ?></td>
            <td><?= $sh["orderID"] ? (int)$sh["orderID"] : "-" ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h4>Price History</h4>
    <table border="1">
        <tr>
            <th>Timestamp</th>
            <th>Action</th>
            <th>Old Price</th>
            <th>New Price</th>
            <th>Percent Change</th>
            <th>Employee</th>
        </tr>
        <?php foreach ($priceHistory as $ph): ?>
        <tr>
            <td><?= e($ph["timestamp"]) ?></td>
            <td><?= e($ph["action"]) ?></td>
            <td><?= $ph["oldPrice"] !== null ? "$" . number_format((float)$ph["oldPrice"], 2) : "-" ?></td>
            <td><?= $ph["newPrice"] !== null ? "$" . number_format((float)$ph["newPrice"], 2) : "-" ?></td>
            <td><?= $ph["pctChange"] !== null ? e($ph["pctChange"] . "%") : "-" ?></td>
            <td><?= $ph["employeeName"] ? e($ph["employeeName"]) : "-" ?></td>
        </tr>
    <?php endforeach; ?>
    </table>
    
<?php else: ?>
    <form method="post">
        <input type="submit" name="Login" value="Login">
    </form>
<?php endif; ?>

</body>
</html>
