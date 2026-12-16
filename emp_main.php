<?php
require_once 'db.php';
require_once 'common.php';


?>

<!DOCTYPE html>
<html>
<head>
  <title>Employee Dashboard</title>
<head>
<body>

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
