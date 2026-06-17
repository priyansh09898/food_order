<?php
session_start();
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout</title>
  <link rel="stylesheet" href="css/main.css">
</head>
<body>
  <div class="checkout-wrapper">
  <div class="checkout-container">

    <h2>Checkout</h2>
    <br>
    <form action="place_order.php" method="POST">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="fullname" placeholder="Enter your name" required>
      </div>

      <div class="form-group">
        <label>Mobile Number </label>
        <input type="text" name="phone" placeholder="Enter mobile number" maxlength="10" pattern="\d{10}" required>
      </div>

      <div class="form-group">
        <label>Address <span>*</span></label>
        <textarea name="address" rows="3" placeholder="Enter delivery address" required></textarea>
      </div>

      <button type="submit" class="place-order-btn">Place Order</button>
    </form>
  </div>
</div>

</body>
</html>
