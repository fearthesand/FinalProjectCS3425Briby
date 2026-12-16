<?php
require_once 'db.php';
require_once 'common.php';

if (isset($_SESSION["Customer"])) {
    header("LOCATION: cust_main.php");
    exit;
}

if (isset($_POST["Login"])) {
  $_SESSION["Employee"]="Employee";
  header("LOCATION:login.php");
}

if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();
    header("LOCATION: emp_main.php");
    exit;
}

$employeeId = isset($_SESSION["username"]) ? getEmployeeIdByUsername($_SESSION["username"]) : 0;
$isLoggedIn = ($employeeId > 0);
?>

<!DOCTYPE html>
<html>
<head>
  <h1>Employee Dashboard</h1>
<head>
<body>

<?php if ($isLoggedIn): ?>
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
