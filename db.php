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

        if ($row) {
            $_SESSION["employeeID"] = (int)$row[0];
            return 1;
        }
        return 0;
    }
    catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }

function resetEmployeePassword($employeeId, $newPassword) {
    $stmt = getDB()->prepare("UPDATE Employee SET password_hash = ?, firstLogin = FALSE WHERE employeeID = ?");
    return $stmt->execute([hash('sha256', $newPassword, $employeeId)]);
}

?>
