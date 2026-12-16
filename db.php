<?php
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $config = parse_ini_file("/local/my_web_files/asaarela/db.ini");
        //$dsn = "mysql:hot=($config['host']};dbname={$config['dbname']);charset=utf8mb4;
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

function connectDB() {
    $config = parse_ini_file("/local/my_web_files/asaarela/db.ini");
    $dbh = new PDO($config['dsn'], $config['username'], $config['password']);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $dbh;
}

function authenicatedCust($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd); //Use PHP's hash function, same as sha2()
        $statement = $dbh->prepare("SELECT count(*) FROM Customer ".
                    "where username = :username and password_hash = :password");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $result = $statement->execute();
        $row=$statement->fetch();
        $dbh=null;
        return $row[0];
    }
    catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
<<<<<<< Updated upstream

function getCategories(): array {
    return getDB()->query("SELECT * FROM Category ORDER BY categoryName")->fetchAll();
}

function getAllProducts(): array {
    return getDB()->query("
        SELECT p.*, c.categoryName
        FROM Product p
        JOIN Category c ON p.categoryID = c.categoryID
        ORDER BY p.productID
    ")->fetchALL();
}



function authenicateEmployee(string $username, string $password): ?array (
=======
function authenicatedEmployee(string $username, string $password): array {
>>>>>>> Stashed changes
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM Employee WHERE username = ? AND password_hash = ?");
    $stmt->execute([username, hash('sha256', $password)]);
    $emp = $stmt->fetch();
    return $emp?: null;
}

function resetEmployeePassword(int $employeeId, string $newPassword): bool {
    $pdo = getDB();
    $stmt = $pdo->prepare("UPDATE Employee SET password_hash = ?, must_reset_password = FALSE WHERE employeeID = ?");
    return $stmt->execute([hash('sha256', $newPassword), $employeeId]);
}

function restockProduct(int $productId, int $newStock, int $employeeId): void {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT stockQuantity FROM Product WHERE productID = ?");
    $stmt->execute([$productId]);
    $oldStock = $stmt->fetchColumn();

    if ($oldStock != false) {
    $call = $pdo->prepare("CALL log_product_update(?, 'UPDATE' NULL, NULL, ?, ?, ? NULL, NULL)");
    $call->execute([productId, $oldPrice, $newPrice, $employeeId]);
    }
}

function changeProductPrice(int $productId, float $newPrice, int $employeeId): void {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT price FROM Product WHERE productID = ?");
    $stmt->execute([$productId]);
    $oldPrice = $stmt->fetchColumn();

    if ($oldPrice !== false) {
        $call = $pdo->prepare("CALL log_product_update(?, 'UPDATE', ?, ?, NULL, NULL, ?, NULL, NULL)");
        $call->execute([$productId, $oldPrice, $newPrice, $employeeId]);
    }
}

function insertNewProduct(string $name, string $desc, float $price, int $stock, int $categoryId, int $employeeId): void {
    $pdo = getDB();
    $nextProdId = (int)$pdo->query("SELECT COALESCE(MAX(productID), 0) + 1 FROM Product")->fetchColumn();
    $nextHistId = (int)$pdo->query("SELECT COALESCE(MAX(historyID), 0) + 1 FROM ProductHistory")->fetchColumn();

    $call = $pdo->prepare("CALL insert_product(?, ?, ?, ?, ?, ?, NULL, FALSE, ?, ?, ?)");
    $call->execute([$nextProdId, $name, $desc, $price, $stock, $stock, $categoryId, $employeeId, $nextHistId]);
}

function getStockHistory(int $productID): array {
    $stmt = getDB()->prepare("
        SELECT ph,historyID, ph,action, ph.timestamp, ph.oldStock, ph.newStock, e.username AS employeename, c.username AS customerName, ph.orderID
        FROM ProductHistory ph
        LEFT JOIN Employee e ON ph.employeeID = e.employeeID
        LEFT JOIN Customer c ON ph,customerID = c.customerID
        WHERE ph,productID = ? AND (ph.oldStock IS NOT NULL OR ph.newStock IS NOT NULL)
        ORDER BY ph.timestamp DESC, ph.historyID DESC
    ");
    $stmt->execute([$productId]);
    return $stmt->fetchAll();
}

function getPriceHistory(int $productId): array {
    $stmt = getDB()->prepare("
        SELECT ph.historyID, ph.action, ph.timestamp, ph.oldPrice, ph.newPrice,
            CASE
                WHEN ph.oldPrice IS NOT NULL AND ph.oldPrice > 0 AND ph.newPrice IS NOT NULL
                THEN ROUND(((ph.newPrice - ph.oldPrice) / ph.oldPrice) * 100, 2)
                ELSE NULL
            END AS pctChange,
            e.username AS employeeNAME
        FROM ProductHistory ph
        LEFT JOIN Employee e ON ph.employeeID = e.employeeID
        WHERE ph.productID = ? AND (ph.oldPrice IS NOT NULL OR ph.newPrice IS NOT NULL)
        ORDER BY ph.timestamp DESC, ph.historyID DESC
    ");
    $stmt->execute([$productId]);
    return $stmt->fetchAll();
}
?>
