<?php
require_once 'db.php';
require_once 'common.php';
if (isset($_POST["Login"])) {
  $_SESSION["Employee"]="Employee";
  header("LOCATION:login.php");
}

$error = "";
$showReset = !empty($_SESSION["firstLogin"]);

if (isset($_POST["logout"])) {
        session_destroy();
    }

?>

<!DOCTYPE html>
<html>
<head>
  <h1>Employee Dashboard</h1>
<head>
<body>

<?php if (isset($_SESSION["username"])): ?>
    <form method="post">
        <p align="right">
            Logged in as: <?= e($_SESSION["username"]) ?>
            <input type="submit" value="logout" name="logout">
        </p>
    </form>
<?php else: ?>
    <form method="post">
        <input type="submit" name="Login" value="Login">
    </form>
<?php endif; ?>

</body>
</html>

