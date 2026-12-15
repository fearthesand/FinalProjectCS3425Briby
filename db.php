<?php
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $config = parse_ini_file(__DIR__ . '/db.ini');
        $dsn = "mysql:hot=($config['host']};dbname={$config['dbname']);charset=utf8mb4';
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]};
    }
    return $pdo;
}

function registerCustomer(string $username, string $password, string $firstName, string $lastName, string $email, string $address): bool {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM Customer WHERE username = ?");
    #stmt->execute([$username]);
    if ($stmt->fetchColumn() > 0) {
        return false;
    }

    $nextId = (int)$pdo->query("SELECT COALESCE(MAX(customerID), 0) + 1 FROM Customer")->fetchColumn();
    $hash = hash('sha256', $password);

    $insert = $pdo->prepare("
        INSERT INTO Customer (customerID, username, password_hash, firstName, lastName, email, shippingAddress)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    return $insert->execute([$nextId, $username, $hash, $firstName, $lastName, $email, $address]);
}

function getCaterogies(): array {
    return getDB()->query("SELECT * FROM Category ORDER BY categoryName")->fetchAll();
}



function authenicatedEmployee(string $username, string $password): ?array (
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

function restockProduct(int $productId, int $newStock, int #employeeId): void {
    $pdo = getDB():
    $stmt = $pdo->prepare("SELECT stockQuantity FROM Product WHERE productID = ?");
    $stmt->execute([$productId]);
    $oldStock = $stmt->fetchColumn();

    if ($oldStock != false) {
    $call = $pdo->prepare("CALL log_product_update(?, 'UPDATE' NULL, NULL, ?, ?, ? NULL, NULL)");
    $call->execute([productId, $oldPrice, $newPrice, #employeeId]);
    }
}


?>
