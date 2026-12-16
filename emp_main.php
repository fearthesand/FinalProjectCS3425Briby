<?php
require_once 'db.php';
require_once 'common.php';
  if (isset($_POST["Login"])) {
    $_SESSION["Employee"]="Employee";
    header("LOCATION:login.php");
  }
?>

<!DOCTYPE html>
<html>
<head>
  <h1>Employee Dashboard</h1>
<head>
<body>
  <form method="post">
  <input type="submit" name="Login" value="Login">
  </form>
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
