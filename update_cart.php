<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit;
}


if (isset($_POST['remove'])) {
    $cart_id = $_POST['remove'];

    $sql = "DELETE FROM cart WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $cart_id);
    $stmt->execute();
}

header("Location: cart.php");
exit;
