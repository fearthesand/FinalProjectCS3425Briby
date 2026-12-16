<?php
    require "db.php";
    require "common.php";
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION["Employee"])) {
        header("LOCATION: emp_main.php");
        exit;
    }
    if (isset($_POST["Login"])) {
        $_SESSION["Customer"]="Customer";
        header("LOCATION:login.php");
    }
    if (isset($_POST["Register"])) {
        header("LOCATION:reg.php");
    }
    if (isset($_POST["Orders"])) {
        displayOrders($_SESSION["username"]);
        ?>
        <br>
        <form method="post">
        <input type="submit" name="Back to Main Page" value="Back to Main Page">
        </form>

        <?php
        exit;
    }
    if (isset($_SESSION["username"]) ) {
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT firstName, lastName FROM Customer WHERE username = :username");
        $statement->bindValue(":username", $_SESSION["username"]);
        $statement->execute();
        $name = $statement->fetchAll();
        echo '<p> Welcome '. $name[0][0]. " ". $name[0][1].'</p>';
        $dbh = null;
    }
    if (isset($_POST["logout"])) {
        session_destroy();
    }
    //if (isset($_POST("Change Password"))) {
?>

<!DOCTYPE html>
<html>
<body>
    <span>Welcome to our shop!</span>
    <form method="post" style="display: inline;">
    <input type="submit" name="Shop" value="Shop">
    <input type="submit" name="Login" value="Login">
    <input type="submit" name="Register" value="Register">
    <?php
    if (isset($_SESSION["username"]) ) {
        ?>
        <input type="submit" name="Cart" value="Cart">
        <input type="submit" name="Orders" value="Orders">
        <input type="submit" name="Change Password" value="Change Password">
        <?php
    }
    ?>  
    </form>

    <h1>Shop by category</h1>
    <form method="post">
    <select name="category">
        <option value="Grocery">Grocery</option>
        <option value="Electronics">Electronics</option>
        <option value="Household">Household</option>
        <option value="Toys">Toys</option>
    </select>
    <input type="submit" name="Go" value="Go">
    </form> <br>

    <?php
    if (isset($_POST["Go"])) {
        $items = displayItems($_POST["category"]);
        echo "<pre> NAME \t\t DESCRIPTION \t\t PRICE\n"; 
        foreach ($items as $item) {
            echo $item[0] . "\t\t" . $item[2] ."\t\t$" . $item[1];
            echo "<br>";
        }
        echo "<br><br>";
    }

    if (!isset($_SESSION["username"])) {
        ?>
        <form method="post">
        <input type="submit" name="Login" value="Login"><span> to add items to your cart </span>
        </form>
        <?php
    }
    ?>
</body>
</html>

<?php
    if (isset($_SESSION["username"])) {
        ?>
        <form method="post" >
        <p align="right">
        <input type="submit" value="logout" name="logout">
        </p>
        <?php
    }
?>