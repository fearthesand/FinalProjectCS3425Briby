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

function authenicatedEmployee(string $username, string $password): int {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT employeeID FROM Employee WHERE username = ? AND password_hash = ?");
    $stmt->execute([$username, hash('sha256', $password)]);
    $emp = $stmt->fetch();
    
    if ($emp) {
        $_SESSION['role'] = 'employee';
        $_SESSION['user_id'] = (int)$emp['employeeID'];
        return 1;
    }
    return 0;
}

function resetEmployeePassword($employeeId, $newPassword) {
    $stmt = getDB()->prepare("UPDATE Employee SET password_hash = ?, firstLogin = FALSE WHERE employeeID = ?");
    return $stmt->execute([hash('sha256', $newPassword, $employeeId]);
}

?>
