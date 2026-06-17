<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get form data
$fullname = $_POST['fullname'];
$phone  = $_POST['phone'];
$address  = $_POST['address'];

// 1️⃣ Fetch cart items
$sql = "SELECT c.id as cart_id, f.id as food_id, f.foodprice, c.quantity 
        FROM cart c 
        JOIN foods f ON c.food_id = f.id 
        WHERE c.user_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result();

if ($cart_items->num_rows == 0) {
    die("Your cart is empty!");
}

// 2️⃣ Calculate total
$total = 0;
while ($row = $cart_items->fetch_assoc()) {
    $total += $row['foodprice'] * $row['quantity'];
}
$cart_items->data_seek(0); // reset pointer

// 3️⃣ Insert into orders
$order_sql = "INSERT INTO orders (user_id, fullname, phone, address, total_amount, created_at)
              VALUES (?, ?, ?, ?, ?, NOW())";
$order_stmt = $conn->prepare($order_sql);
$order_stmt->bind_param("isssd", $user_id, $fullname, $phone, $address, $total);
$order_stmt->execute();
$order_id = $order_stmt->insert_id;

// 4️⃣ Insert order items
$item_sql = "INSERT INTO order_items (order_id, food_id, quantity, price) VALUES (?, ?, ?, ?)";
$item_stmt = $conn->prepare($item_sql);
while ($row = $cart_items->fetch_assoc()) {
    $price = $row['foodprice'];
    $item_stmt->bind_param("iiid", $order_id, $row['food_id'], $row['quantity'], $price);
    $item_stmt->execute();
}

// 5️⃣ Clear cart
$conn->query("DELETE FROM cart WHERE user_id=$user_id");

// 6️⃣ Redirect
header("Location: order_success.php?order_id=".$order_id);
exit;
?>
