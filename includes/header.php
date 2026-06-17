<html>
  <head>
    <link rel="stylesheet" href="css/main.css">
  </head>
<body>
<?php
include("includes/config.php");
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- Header -->
<header>
    <div class="wrap-menu-header gradient1 trans-0-4">
        <div class="container h-full">
            <div class="wrap_header trans-0-4 d-flex align-items-center justify-content-between">

                <!-- Logo -->
                <div class="logo">
                    <a href="index.php">
                        <img src="images/icons/logo2.jpg" alt="IMG-LOGO" width="70px" height="70px">
                    </a>
                </div>

                <!-- Menu -->
                <div class="wrap_menu p-l-0-xl">
                    <nav class="menu">
                        <ul class="main_menu d-flex align-items-center mb-0">

                            <li><a href="index.php">Home</a></li>

                            <!-- MENU DROPDOWN -->
                            <li class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">MENU</a>
                                <ul class="dropdown-menu megamenu p-3" role="menu">
                                    <li class="megamenu-container d-flex gap-4">
                                        <?php
                                        $catqry = "SELECT * FROM categories ORDER BY id DESC";
                                        $catresult = mysqli_query($conn, $catqry);
                                        while ($catrow = mysqli_fetch_array($catresult)) {
                                            $subcatqry = "SELECT * FROM subcategories WHERE catid='" . $catrow['id'] . "'";
                                            $subcatresult = mysqli_query($conn, $subcatqry);
                                        ?>
                                            <ul class="megamenu-col list-unstyled">
                                                <li class="megamenu-title"><?php echo $catrow['catname']; ?></li>
                                                <?php while ($subcatrow = mysqli_fetch_array($subcatresult)) { ?>
                                                    <li>
                                                        <a href="viewfood.php?catid=<?php echo $catrow['id']; ?>&subcatid=<?php echo $subcatrow['id']; ?>">
                                                            <?php echo $subcatrow['subcatname']; ?>
                                                        </a>
                                                    </li>
                                                <?php } ?>
                                            </ul>
                                        <?php } ?>
                                    </li>
                                </ul>
                            </li>

                            <li><a href="about.php">About</a></li>

                            <!-- CATEGORY DROPDOWN -->
                            <li class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Category</a>
                                <ul class="dropdown-menu">
                                    <?php
                                    $catqry = "SELECT * FROM categories ORDER BY id LIMIT 5";
                                    $catresult = mysqli_query($conn, $catqry) or exit("Category query failed: " . mysqli_error($conn));
                                    while ($catrow = mysqli_fetch_array($catresult)) {
                                    ?>
                                        <li>
                                            <a href="viewsubcatgories.php?id=<?php echo $catrow['id']; ?>">
                                                <?php echo $catrow['catname']; ?>
                                            </a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </li>

                            <li><a href="gallery.php">Gallery</a></li>
                            <li><a href="contact.php">Contact</a></li>

                            <!-- CART & LOGOUT -->
                           <?php
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];

    // Cart me jitni quantity he sab ka sum le rahe hai
    $cartCountQry = "SELECT SUM(quantity) as total FROM cart WHERE user_id = '$uid'";
    $cartCountRes = mysqli_query($conn, $cartCountQry);

    if ($row = mysqli_fetch_assoc($cartCountRes)) {
        $cart_count = $row['total'] ?? 0;
    }
}
?>
<li>
    <a href="cart.php" style="font-size:18px; text-decoration:none;">
        🛒 (<?php echo $cart_count; ?>)
    </a>
</li>

                            <li class="ml-3">
                                <a href="logout.php" title="Logout">
                                    <i class="fas fa-sign-out-alt"></i>
                                </a>
                            </li>

                        </ul>
                    </nav>
                </div>

            </div>
        </div>
    </div>
</header>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</body>
</html>