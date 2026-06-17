<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit;
}

// Agar order_id query string me nahi hai to redirect karo
if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id = (int)$_GET['order_id'];

// Order details fetch karo
$sql = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$order_result = $stmt->get_result();

if ($order_result->num_rows == 0) {
    die("❌ Invalid Order ID");
}

$order = $order_result->fetch_assoc();

// Order items fetch karo
$item_sql = "SELECT oi.*, f.foodname, f.image 
             FROM order_items oi 
             JOIN foods f ON oi.food_id = f.id
             WHERE oi.order_id = ?";
$item_stmt = $conn->prepare($item_sql);
$item_stmt->bind_param("i", $order_id);
$item_stmt->execute();
$items = $item_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Success</title>
    <link rel="stylesheet" href="css/main.css">
</head>
<body class="bg-light">

<div class="container mt-5 order-success-page">
    <div class="card shadow-lg p-4">
        <h2 class="text-success">🎉 Thank You! Your Order Has Been Successfull</h2>
        <p><b>Order ID:</b> #<?php echo $order['id']; ?></p>
        <p><b>Total Amount:</b> ₹<?php echo number_format($order['total_amount'], 2); ?></p>
        <p><b>Delivery Address:</b> <?php echo htmlspecialchars($order['address']); ?></p>

        <h4 class="mt-4">Your Ordered Items:</h4><Br>
        <table class="table table-bordered mt-3">
            <thead class="thead-dark">
                <tr>
                    <th>Image</th>
                    <th>Food</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $items->fetch_assoc()) { ?>
                <tr>
                    <td><img src="images/foods/<?php echo $row['image']; ?>" width="60"></td>
                    <td><?php echo $row['foodname']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>₹<?php echo number_format($row['price'], 2); ?></td>
                    <td>₹<?php echo number_format($row['price'] * $row['quantity'], 2); ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

        <div class="text-center mt-4">
            <center><a href="index.php" class="btn btn-primary">🏠 Back to Home</a></center>
        </div>
    </div>
    </div>
</div>

</body>
</html>
