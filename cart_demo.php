<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT c.id, c.quantity, f.food_name, f.food_price, f.food_image
        FROM cart c
        JOIN food_items f ON c.food_id = f.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2 style="text-align:center;">Your Cart</h2>
<?php if ($result->num_rows > 0): ?>
    <table border="1" cellpadding="8" cellspacing="0" style="margin:auto;">
        <tr>
            <th>Food</th>
            <th>Image</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
        </tr>
        <?php
        $grandTotal = 0;
        while ($row = $result->fetch_assoc()):
            $total = $row['food_price'] * $row['quantity'];
            $grandTotal += $total;
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row['food_name']); ?></td>
            <td><img src="images/foods/<?php echo $row['food_image']; ?>" width="60"></td>
            <td><?php echo number_format($row['food_price'],2); ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo number_format($total,2); ?></td>
        </tr>
        <?php endwhile; ?>
        <tr>
            <td colspan="4" style="text-align:right;"><strong>Grand Total:</strong></td>
            <td><?php echo number_format($grandTotal,2); ?></td>
        </tr>
    </table>
<?php else: ?>
    <!-- <p style="text-align:center;">Your cart is empty.</p> -->
<?php endif; ?>
