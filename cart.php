
<html>
    <head>
        <link rel="stylesheet" type="text/css" href="css/main.css">
    </head>
</html>
<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$cartSql = "SELECT * FROM cart WHERE user_id =$user_id";
$cartResult = mysqli_query($conn, $cartSql);
?>

<div class="cart-container">
    <h2>Your Order</h2>

    <?php if (mysqli_num_rows($cartResult) > 0): ?>
        <form action="update_cart.php" method="post">
            <table>
                <tr>
                    <th>Food</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>

                <?php
                $grandTotal = 0;
                while ($cartRow = mysqli_fetch_assoc($cartResult)) {
                    $food_id = $cartRow['food_id'];
                    $quantity = $cartRow['quantity'];

                    $foodSql = "SELECT * FROM foods WHERE id = $food_id";
                    $foodResult = mysqli_query($conn, $foodSql);
                    $food = mysqli_fetch_assoc($foodResult);

                    if ($food) {
                        $total = $food['foodprice'] * $quantity;
                        $grandTotal += $total;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($food['foodname']); ?></td>
                            <td><img src="images/foods/<?php echo $food['image']; ?>" width="60"></td>
                            <td><?php echo number_format($food['foodprice'], 2); ?></td>
                            <td>
                                <input type="number" name="quantities[<?php echo $cartRow['id']; ?>]" 
                                       value="<?php echo $quantity; ?>" min="1">
                            </td>
                            <td><?php echo number_format($total, 2); ?></td>
                            <td>
                                <button type="submit" name="remove" value="<?php echo $cartRow['id']; ?>" class="btn remove">Remove</button>
                            </td>
                        </tr>
                        <?php
                    }
                }
                ?>
                <tr>
                    <td colspan="4" style="text-align:right;"><strong>Grand Total:</strong></td>
                    <td colspan="2"><?php echo number_format($grandTotal, 2); ?></td>
                </tr>
              

            </table>
        </form>
          <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>

    <?php else: ?>
        <p style="text-align:center;">Your cart is empty.</p>
    <?php endif; ?>
</div>
