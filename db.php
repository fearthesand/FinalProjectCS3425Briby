<?php
function connectDB() {
    $config = parse_ini_file("/local/my_web_files/asaarela/db.ini");
    $dbh = new PDO($config['dsn'], $config['username'], $config['password']);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $dbh;
}

function getDB(): PDO {
    static $dbh = null;
    if ($dbh === null) {
        $dbh = connectDB();
    }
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

function getCustomerIdByUsername($username) {
    $stmt = connectDB()->prepare("SELECT customerID FROM Customer WHERE username = ?");
    $stmt->execute([$username]);
    $id = $stmt->fetchColumn();
    return $id ? (int)$id : 0;
}

function getCartItems($customerId) {
    $stmt = connectDB()->prepare("
        SELECT c.productID, c.quantity, p.name, p.price, p.stockQuantity, p.inDiscontinued, (c.quantity * p.price) AS subtotal
        FROM has_in_cart c
        JOIN Product p ON c.productID = p.productID
        WHERE c.customerID = ?
        ORDER BY p.productID
    ");
    $stmt->execute([$customerId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function removeFromCart($customerId, $productId) {
    $stmt = connectDB()->prepare("DELETE FROM has_in_cart WHERE customerID = ? AND productID = ?");
    $stmt->execute([$customerId, $productId]);
}

function updateCartQuantity($customerId, $productId, $qty) {
    if ($qty <= 0) {
        removeFromCart($customerId, $productId);
        return;
    }
    $stmt = connectDB()->prepare("UPDATE has_in_cart SET quantity = ? WHERE customerID = ? AND productID = ?");
    $stmt->execute([$qty, $customerId, $productId]);
}

function addToCart($customerId, $productId, $qty) {
    if ($qty <= 0) return;
    $stmt = connectDB()->prepare("
        INSERT INTO has_in_cart (productID, customerID, quantity)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)
    ");
    $stmt->execute([$productId, $customerId, $qty]);
}

function checkoutCart($customerId) {
    $pdo = connectDB();
    $stmt = $pdo->prepare("CALL checkout(?, @out_order_id, @out_oos_product)");
    $stmt->execute([$customerId]);
    $stmt->closerCursor();

    $res = $pdo->query("SELECT @out_order_id AS order_id, @out_oos_product AS oos_product")->fetch(PDO::FETCH_ASSOC);

    if (!empty($res["oos_product"])) {
        $pStmt = $pdo->prepare("SELECT name, stockQuantity, inDiscontinued FROM Product WHERE productID = ?");
        $pStmt->execute([$res["oos_product"]]);
        $prod = $pStmt->fetch(PDO::FETCH_ASSOC);
        return [
            "success" => false,
            "product" => $prod
        ];
    }

    return [
        "success" => true,
        "order_id" => $res["order_id"]
        ];
}

function authenicatedEmployee($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd);
        $statement = $dbh->prepare("SELECT count(*) FROM Employee " .
                    "WHERE username = :username AND password_hash = :password");
        $statement->bindParam(":username", $user);
        $statement->bindParam(":password", $hashed);
        $statement->execute();
        $row = $statement->fetch();
        $dbh = null;
        return $row[0];
    }
    catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function getEmployeeIdByUsername($username) {
    $stmt = connectDB()->prepare("SELECT employeeID FROM Employee WHERE username = ?");
    $stmt->execute([$username]);
    $id = $stmt->fetchColumn();
    return $id ? (int)$id : 0;
}

function getAllProducts() {
    return connectDB()->query("SELECT productID, name, price, stockQuantity FROM Product ORDER BY productID")->fetchAll(PDO::FETCH_ASSOC);
}

function restockProduct($productId, $newStock, $employeeId) {
    $pdo = connectDB();
    $stmt = $pdo->prepare("SELECT stockQuantity FROM Product WHERE productID = ?");
    $stmt->execute([$productId]);
    $oldStock = $stmt->fetchColumn();

    if ($oldStock !== false) {
        $call = $pdo->prepare("CALL log_product_update(?, 'UPDATE', NULL, NULL, ?, ?, ?, NULL, NULL)");
        $call->execute([$productId, $oldStock, $newStock, $employeeId]);
    }
}

function changeProductPrice($productId, $newPrice, $employeeId) {
    $pdo = connectDB();
    $stmt = $pdo->prepare("SELECT price FROM Product WHERE productID = ?");
    $stmt->execute([$productId]);
    $oldPrice = $stmt->fetchColumn();

    if ($oldPrice !== false) {
        $call = $pdo->prepare("CALL log_product_update(?, 'UPDATE', ?, ?, NULL, NULL, ?, NULL, NULL)");
        $call->execute([$productId, $oldPrice, $newPrice, $employeeId]);
    }
}

function getStockHistory($productId) {
    $stmt = connectDB()->prepare("
        SELECT ph.historyID, ph.action, ph.timestamp, ph.oldStock, ph.newStock, e.username AS employeeName, c.username AS customerName, ph.orderID
        FROM ProductHistory ph
        LEFT JOIN Employee e ON ph.employeeID = e.employeeID
        LEFT JOIN Customer c ON ph.customerID = c.customerID
        WHERE ph.productID = ? AND (ph.oldSTOCK IS NOT NULL OR ph.newStock IS NOT NULL)
        ORDER BY ph.timestamp DESC, ph.historyID DESC
    ");
    $stmt->execute([$productId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getPriceHistory($productId) {
    $stmt = connectDB()->prepare("
        SELECT ph.historyID, ph.action, ph.timestamp, ph.oldPrice, ph.newPrice,
            CASE
                WHEN ph.oldPrice IS NOT NULL AND ph.oldPrice > 0 AND ph.newPrice IS NOT NULL
                THEN ROUND(((ph.newPrice - ph.oldPrice) / ph.oldPrice) * 100, 2)
                ELSE NULL
            END AS pctChange,
            e.username AS employeeName
        FROM ProductHistory ph
        LEFT JOIN Employee e ON ph.employeeID = e.employeeID
        WHERE ph.productID = ? AND (ph.oldPrice IS NOT NULL OR ph.newPrice IS NOT NULL)
        ORDER BY ph.timestamp DESC, ph.historyID DESC
    ");
    $stmt->execute([$productId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
