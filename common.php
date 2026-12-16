<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    function e(?string $str): string {
        return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
    }

    function requireCustomer(): void {
        if (($_SESSION['role'] ?? '') !== 'customer' || empty($_SESSION['user_id'])) {
            header('Location: login.php?role=customer');
            exit;
        }
    }

    function requireEmployee(): void {
        if (($_SESSION['role'] ?? '') !== 'employee' || empty($_SESSION['user_id'])) {
            $_SESSION["Emp"]="Emp";
            header('Location: login.php?role=employee');
            exit;
        }
        if (!empty($_SESSION['must_reset'])) {
            header('Location: login.php?action=reset_emp');
            exit;
        }
    }

    function displayItems($category): array{
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT categoryID FROM Category WHERE categoryName = :catName");
        $statement->bindValue(":catName", $category);
        $statement->execute();
        $categoryID = $statement->fetchAll();
        
        $statement = $dbh->prepare("SELECT `name`, price, `description` FROM Product WHERE categoryID = :categoryID
                                        AND inDiscontinued = false");
        $statement->bindValue(":categoryID", $categoryID[0][0]);
        $statement->execute();
        $items = $statement->fetchAll();
        return $items;
        $dbh = null;
    }

    function displayOrders($username): void{
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT customerID FROM Customer WHERE username = :username");
        $statement->bindValue(":username", $username);
        $statement->execute();
        $customerID = $statement->fetchAll();

        $statement = $statement = $dbh->prepare("SELECT DISTINCT orderID, `timestamp`, orderStatus, totalAmount FROM `Order` AS o JOIN ProductHistory USING (orderID) where o.customerId = :customerID");
        $statement->bindValue(":customerID", $customerID[0][0]);
        $statement->execute();
        $orders = $statement->fetchAll();
        foreach ($orders as $order) {
            echo "<pre>Order number: " . $order[0] . "<br>";
            echo "\tTimestamp: " . $order[1] . "<br>";
            echo "\tOrder Status: " . $order[2] . "<br>";
            echo "\tTotal Amount: $" . $order[3] . "<br>";
        
            $statement = $statement = $dbh->prepare("SELECT * FROM order_items WHERE orderID = :orderID");
            $statement->bindValue(":orderID", $orders[0][0]);
            $statement->execute();
            $items = $statement->fetchAll();
            echo "\tProduct Information: <br>";
            foreach ($items as $item) {
                echo "\t\tProductID: ". $item[0] . "<br>";
                echo "\t\tPrice: $". $item[2] . "<br>";
                echo "\t\tAmount: ". $item[3] . "<br>";
            }
        }    
    }

    function updatePasswordCust($username, $password): void {
        $dbh = connectDB();
        $statement = $dbh->prepare("UPDATE Customer SET password_hash = :pass WHERE username = :username");
        $statement->bindValue(":username", $username);
        $statement->bindValue(":pass", hash('sha256', $password));
        $statement->execute();
    }

    function updatePasswordEmp($username, $password): void {
        $dbh = connectDB();
        $statement = $dbh->prepare("UPDATE Employee SET password_hash = :pass WHERE username = :username");
        $statement->bindValue(":username", $username);
        $statement->bindValue(":pass", hash('sha256', $password));
        $statement->execute();
        $statement = $dbh->prepare("UPDATE Employee SET firstLogin = false WHERE username = :username");
        $statement->bindValue(":username", $username);
        $statement->execute();
    }
?>
