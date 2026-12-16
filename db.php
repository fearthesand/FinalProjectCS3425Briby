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

function authenicatedEmployee($user, $passwd) {
    try {
        $dbh = connectDB();
        $hashed = hash('sha256', $passwd);
        $statement = $dbh->prepare("SELECT employeeID FROM Employee " .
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

?>
