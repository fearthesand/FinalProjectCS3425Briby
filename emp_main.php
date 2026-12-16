<?php
require_once 'db.php';
require_once 'common.php';
if (isset($_POST["Login"])) {
        $_SESSION["Customer"]="Customer";
        header("LOCATION:login.php");
    }

?>

<!DOCTYPE html>
<html>
<head>
  <title>Employee Dashboard</title>
<head>
<body>
<input type="submit" name="Login" value="Login">
</body>
</html>

<?php
    if (isset($_SESSION["username"])): ?> 
        <form method="post" action="login.php">
        <p align="right">
          <input type="submit" value="Logout" name="logout">
        </p>
        </form>
<?php endif; ?>
