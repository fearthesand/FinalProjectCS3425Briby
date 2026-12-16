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
    if (isset($_POST["logout"])) {
        session_destroy();
    }
    if (isset($_POST["Change_Password"]) or isset($_POST["Retry"])) {
        
        ?>
        <form method="post">
        <p>Old Password:<input type="text" name="Old_Password"> <br> </p>
        <p>New Password:<input type="text" name="New_Password"> <br> </p>
        <input type="submit" name="Reset" value="Reset"> <br>
        </form> 
        <form method="post">
        <input type="submit" name="Back to Main Page" value="Back to Main Page">
        </form>
        <?php
        exit;
    }
    if (isset($_POST["Old_Password"])) {
        if (authenicatedCust($_SESSION["username"], $_POST["Old_Password"]) == 1) {
            updatePasswordCust($_SESSION["username"], $_POST["New_Password"]);
            echo "Password Reset Sucessfullly!";
            ?>
            <form method="post">
            <input type="submit" name="Back to Main Page" value="Back to Main Page">
            </form>
            <?php
            exit;
        }
        else {
            echo "Incorrect Password :(<br><br>";
            ?>
            <form method="post">
            <input type="submit" name="Back to Main Page" value="Back to Main Page">
            <input type="submit" name="Retry" value="Retry">
            </form>
            <?php
            exit;
        }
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

    $cartMessage = "";
    if (isset($_POST["add_to_cart"]) && isset($_SESSION["username"])) {
        $customerId = getCustomerIdByUsername($_SESSION["username"]);
        addToCart($customerId, (int)$_POST["product_id"], (int)$_POST["quantity"]);
        $cartMessage = "Added to cart!";
    }
        
?>

<!DOCTYPE html>
<html>
<body>
    <span>Welcome to HYBER NATION!</span>
    <form method="post" style="display: inline;">
    <input type="submit" name="Shop" value="Shop">
    <input type="submit" name="Login" value="Login">
    <input type="submit" name="Register" value="Register">
    <?php
    if (isset($_SESSION["username"]) ) {
        ?>
        <input type="submit" name="Cart" value="Cart">
        <input type="submit" name="Orders" value="Orders">
        <input type="submit" name="Change_Password" value="Change_Password">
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

    
    <?php if ($cartMessage): ?>
        <p><strong><?= e($cartMessage) ?></strong></p>
    <?php endif; ?>

    <?php if (isset($_POST["Go"]) || isset($_POST["add_to_cart"])): ?>
        <?php
        $selectedCategory = $_POST["category"];
        $items = displayItems($selectedCategory);
        ?>
        <table border="1">
            <tr>
                <th>NAME</th>
                <th>DESCRIPTION</th>
                <th>PRICE</th>
                <?php if (isset($_SESSION["username"])): ?>
                    <th>ADD TO CART</th>
                <?php endif; ?>
            </tr>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= e($item[0]) ?></td>
                <td><?= e($item[2]) ?></td>
                <td>$<?= number_format((float)$item[1], 2) ?></td>
                <?php if (isset($_SESSION["username"])): ?>
                <td>
                    <form method="post">
                        <input type="hidden" name="category" value="<?= e($selectedCategory) ?>">
                        <input type="hidden" name="product_id" value="<?= (int)$item[3] ?>">
                        <input type="number" name="quantity" value="1" min="1" required>
                        <input type="submit" name="add_to_cart" value="Add to Cart">
                    </form>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </table>
        <br>
    <?php endif; ?>
        
    <?php
     if ((isset($_POST["Cart"]) || isset($_POST["remove_cart"]) || isset($_POST["update_cart"]) || isset($_POST["checkout"])) && isset($_SESSION["username"])) {
        $customerId = getCustomerIdByUsername($_SESSION["username"]);
        $checkoutMsg = "";

        if (isset($_POST["remove_cart"])) {
            removeFromCart($customerId, (int)$_POST["product_id"]);
        } elseif (isset($_POST["update_cart"])) {
            updateCartQuantity($customerId, (int)$_POST["product_id"], (int)$_POST["quantity"]);
        } elseif (isset($_POST["checkout"])) {
            $res = checkoutCart($customerId);
            if ($res["success"]) {
                $checkoutMsg = "Checkout successful! Your order number is #" . $res["order_id"] . ".";
            } else {
                $pName = $res["product"]["name"] ?? "Item";
                $avail = (int)$res["product"]["stockQuantity"] ?? 0;
                $disc = !empty($res["product"]["inDiscontinued"]);
                $reason = $disc ? "has been discontinued" : "only has {$avail} available in stock";
                $checkoutMsg = "Checkout aborted: '{$pName}' {$reason}. Please update the quantity or remove this item from your cart.";
            }
        }
        
        $cartItems = getCartItems($customerId);
        ?>
        <h1>Your Shopping Cart</h1>

        <?php if ($checkoutMsg): ?>
            <p><strong><?= e($checkoutMsg) ?></strong></p>
        <?php endif; ?>
         
        <?php if (empty($cartItems)): ?>
            <p>Your cart is empty.</p>
        <?php else: ?>
            <table border="1">
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Remove</th>
                </tr>
                <?php $total = 0; ?>
                <?php foreach ($cartItems as $item): ?>
                    <?php $total += (float)$item["subtotal"]; ?>
                    <tr>
                        <td><?= e($item["name"]) ?><?= $item["inDiscontinued"] ? " (Discontinued)" : "" ?></td>
                        <td>$<?= number_format((float)$item["price"], 2) ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="product_id" value="<?= (int)$item["productID"] ?>">
                                <input type="number" name="quantity" value="<?= (int)$item["quantity"] ?>" min="0" required>
                                <input type="submit" name="update_cart" value="Update">
                            </form>
                        </td>
                        <td>$<?= number_format((float)$item["subtotal"], 2) ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="product_id" value="<?= (int)$item["productID"] ?>">
                                <input type="submit" name="remove_cart" value="Remove">
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <h3>Total: $<?= number_format($total, 2) ?></h3>
            <form method="post">
                <input type="submit" name="checkout" value="Checkout">
            </form>
        <?php endif; ?>
        <br>
        <form method="post">
            <input type="submit" name="Back to Main Page" value="Back to Main Page">
        </form>
        <?php
        exit;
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
