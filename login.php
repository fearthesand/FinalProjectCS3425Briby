 <?php
require "db.php";
require_once "common.php";

if ( isset($_POST["login"]) ) {
    if (isset($_SESSION["Customer"])) {
        if (authenicatedCust($_POST["username"], $_POST["pwd"]) == 1) {
            $_SESSION["username"]=$_POST["username"];
            unset($_SESSION["Customer"]);
            header("LOCATION:cust_main.php");
            return;
        }   
    
        else {
            echo "<p style='color:red'>";
            echo "incorrect username and password</p>";
        }
    }    
    if (isset($_SESSION["Employee"]) || isset($_SESSION["Emp"])) {
        $emp = authenicatedEmployee($_POST["username"], $_POST["pwd"]);
        if (authenicatedCust($_POST["username"], $_POST["pwd"]) == 1) {
            $_SESSION["username"]=$_POST["username"];
            unset($_SESSION["Employee"]);
            header("LOCATION:emp_main.php");
            return;
        }   
    }
}
if ( isset($_POST["logout"])) {
    session_destroy();
}
?>

<!DOCTYPE html>
<html>
<body>
<form method="post" action ="login.php">
    <p>username:<input type="text" name="username"> <br> </p>
    <p>password:<input type="password" name="pwd"> <br> </p>
    <input type="submit" name="login" value="login"> <br>
</form>
</body>
</html>
