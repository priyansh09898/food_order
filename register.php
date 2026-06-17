
<?php 
session_start(); 
include_once('includes/config.php');  

$message = [];  

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pass = mysqli_real_escape_string($conn, md5($_POST['password']));

    // check if email already exists
    $check = mysqli_query($conn, "SELECT id FROM user WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message[] = "User already registered! Please login.";
    } else {
        // insert new user
        $insert = mysqli_query($conn, "INSERT INTO user (name, email, password) VALUES ('$name', '$email', '$pass')");
        if ($insert) {
            echo "<script>alert('User registered successfully! Please login.');</script>";
            header("Location: login.php");
            exit;
        } else {
            $message[] = "Error: " . mysqli_error($conn);
        }
    }
}  

// show messages
if (!empty($message)) {
    foreach ($message as $msg) {
        echo "<script>alert('$msg');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
 <link rel="stylesheet" href="css/main.css">
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- register-page wrapper (center align ke liye) -->
<div class="register-page">

  <!-- register-box (form ka box) -->
  <div class="register-box">
    <h2>Register</h2>
    <form action="" method="post">
      
      <div class="input-group">
        <i class="fa fa-user"></i>
        <input type="text" name="name" placeholder="UserName" required>
      </div>

      <div class="input-group">
        <i class="fa fa-envelope"></i>
        <input type="email" name="email" placeholder="Email" required>
      </div>

      <div class="input-group">
        <i class="fa fa-lock"></i>
        <input type="password" name="password" placeholder="Password" required>
      </div>

      <button type="submit" name="submit">REGISTER</button><br><br>
      Having Account ? <a href="login.php">Login</a>
    </form>
  </div>
</div>

</body>
</html>
