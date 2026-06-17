<?php
session_start();
include_once('includes/config.php');

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    $query = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' AND password='$password'");
    $row = mysqli_fetch_assoc($query);

    if ($row) {
        // ✅ Login successful
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['name'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Form</title>
  <link rel="stylesheet" href="css/main.css">
</head>
<body>

 <body class="login-page">
  <div class="login-container">
    <div class="login-box">
      <h2>Login Form</h2>
      <form method="post" action="">
        <div class="input-group">
          <label>Email</label>
          <input type="text" name="email" placeholder="Enter email" required>
        </div>

        <div class="input-group">
          <label>Password</label>
          <input type="password" name="password" placeholder="Enter password" required>
        </div>

        <button type="submit" name="login">Login</button><br><br>
         Having Account ? <a href="register.php">register</a>
      </form>
    </div>
  </div>
</body>
</html>

