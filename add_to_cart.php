<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    die("Not logged in");
}

$user_id = $_SESSION['user_id'];
$food_id = isset($_GET['food_id']) ? (int)$_GET['food_id'] : 0;

if ($food_id <= 0) die("Invalid food ID");

// 1️⃣ Check if food exists
$check = $conn->prepare("SELECT id FROM foods WHERE id = ?");
$check->bind_param("i", $food_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows == 0) die("Food item does not exist!");

// 2️⃣ Check if already in cart
$checkCart = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND food_id = ?");
$checkCart->bind_param("ii", $user_id, $food_id);
$checkCart->execute();
$cartRes = $checkCart->get_result();
echo "total is".$cartRes->num_rows;
if ($cartRes->num_rows > 0) {
    // Update quantity
    $row = $cartRes->fetch_assoc();
    $newQty = $row['quantity'] + 1;
    $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $update->bind_param("ii", $newQty, $row['id']);
    $update->execute();
    echo "Food updated to cart successfully!";

} else {
    // Insert new item
    $qry="INSERT INTO cart (user_id, food_id, quantity) VALUES ('".$user_id."', '".$food_id."', 1)";
    mysqli_query($conn,$qry) or die("error in insert".mysqli_error($conn));
    echo "Food added to cart successfully!";
       
}

header("location:cart.php");
?>

