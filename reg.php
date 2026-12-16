<?php
 require "db.php";
 if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_POST['Cancel'])) {
        header("LOCATION:cust_main.php");
    }
    if (isset($_POST['Register'])) {
        try {
            $dbh = connectDB();
            $statement = $dbh->prepare("SELECT username, customerID FROM Customer ORDER BY customerID desc");
            $statement->execute();
            $currentUsers = $statement->fetchAll();
            $taken = false;
            foreach ($currentUsers as $user) {
                if ($user[0] === $_POST['username']) {
                    echo "That user name is already taken please try again";
                    $taken = true; 
                    echo $currentUsers[0][1] + 100;
                }
            }
            if ($taken == false) {
                $statement = $dbh->prepare("INSERT INTO Customer VALUES (:id, :username,
                    :pass, :firstname, :lastname, :email, :shipping)");
                 $statement->bindValue(":id", ($currentUsers[0][1] + 100));
                 $statement->bindParam(":username", $_POST['username']);
                 $statement->bindValue(":pass", hash('sha256', $_POST['password']));
                 $statement->bindParam(":firstname", $_POST['firstName']);
                 $statement->bindParam(":lastname", $_POST['lastName']);
                 $statement->bindParam(":email", $_POST['email']);
                 $statement->bindParam(":shipping", $_POST['address']);
                 $statement->execute();
                 $dbh=null;
                 $_SESSION["Customer"]="Customer";
                 header("LOCATION:login.php");
            }
            $dbh=null;
        }
        catch (Exception $e) {
            echo "Error!" . $e->getMessage();
            die();
        }  
    }  

?>
    <form method="post">
    <p>First Name:<input type="text" name="firstName"> <br> </p>
    <p>Last Name:<input type="text" name="lastName"> <br> </p>
    <p>Email: <input type="text" name="email"> <br> </p>
    <p>Shipping Address:<input type="text" name="address"> <br> </p>
    <p>Username:<input type="text" name="username"> <br> </p>
    <p>Password: <input type="text" name="password"> <br> </p>
    <input type="submit" name="Cancel" value="Cancel">
    <input type="submit" name="Register" value="Register"> <br>
    </form>