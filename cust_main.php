<?php
    if (isset($_POST["Go"])) {
        echo $_POST["category"];
        exit;
    }
    if (isset($_POST["Login"])) {
        header("LOCATION:login.php");
    }
    if (isset($_POST["Register"])) {
        header("LOCATION:reg.php");
    }
?>

<!DOCTYPE html>
<html>
<body>
    <span>Welcome to our shop!</span>
    <form method="post" style="display: inline;">
    <input type="submit" name="Shop" value="Shop">
    <input type="submit" name="Login" value="Login">
    <input type="submit" name="Register" value="Register">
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

    <form method="post">
    <input type="submit" name="Login" value="Login"><span> to add items to your cart </span>
    </form>
</body>
</html>