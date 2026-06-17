<?php
session_start();
include("includes/config.php");
// Check login status
$loggedIn = isset($_SESSION['user_id']);
$user_id = $loggedIn ? $_SESSION['user_id'] : null;

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    if (!$loggedIn) {
        header("Location: register.php");
        exit;
    }

    $food_name = mysqli_real_escape_string($conn, $_POST['food_name']);
    $food_description = mysqli_real_escape_string($conn, $_POST['food_description']);
    $food_price = (float) $_POST['food_price'];
    $food_image = mysqli_real_escape_string($conn, $_POST['food_image']);
    $food_quantity = (int) $_POST['food_quantity'];

    // Check if already in cart
    $stmt = $conn->prepare("SELECT * FROM cart WHERE foodname = ? AND user_id = ?");
    $stmt->bind_param("si", $food_name, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['message'] = 'food already in cart!';
    } else {
        $stmt = $conn->prepare("INSERT INTO cart(user_id, foodname,fooddescription, foodprice, image, quantity) VALUES(?, ?,?, ?, ?, ?)");
        $stmt->bind_param("issdsi", $user_id, $food_name, $food_description, $food_price, $food_image, $food_quantity);

        $stmt->execute();

        $_SESSION['message'] = 'food added to cart!';
    }

    header("Location: ordercart.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include_once('includes/style.php'); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="animsition">

<?php include_once('includes/header.php'); ?>

<?php
$catid = isset($_REQUEST['catid']) ? intval($_REQUEST['catid']) : 0;
$subcatid = isset($_REQUEST['subcatid']) ? intval($_REQUEST['subcatid']) : 0;

$food_subcatqry = "SELECT * FROM subcategories WHERE id = $subcatid";
$food_subcatresult = mysqli_query($conn, $food_subcatqry) or exit("Category query failed: " . mysqli_error($conn));
$food_subcatrow = mysqli_fetch_array($food_subcatresult);
?>

<section class="section-ourmenu bg2-pattern p-t-115 p-b-120">
    <div class="container">
        <div class="food-subcat-heading t-center m-b-22">
            <?php if ($food_subcatrow): ?>
                <h2 class="tit2 t-center"><?php echo htmlspecialchars($food_subcatrow['subcatname']); ?></h2>
                <h6 class="tit5 t-center m-t-2"><?php echo htmlspecialchars($food_subcatrow['subcatdescription']); ?></h6>
            <?php else: ?>
                <h4 class="tit2 t-center">Subcategory Not Found</h4>
            <?php endif; ?>
        </div>
    </div>
</section>

<div class="container">
    <div class="row justify-content-center special-list">
        <?php
        $foodqry = "SELECT * FROM foods WHERE catid='$catid' AND subcatid='$subcatid' ORDER BY id DESC";
        $foodresult = mysqli_query($conn, $foodqry) or die("Query failed: " . mysqli_error($conn));

        while ($foodrow = mysqli_fetch_assoc($foodresult)) {
        ?>
        <div class="col-md-3 col-md-3 col-sm-4 col-6 mb-4">
            <div class="card h-100 text-center shadow-sm">
                <div class="card-header bg-white font-weight-bold">
                    <?php echo htmlspecialchars($foodrow['foodname']); ?>
                </div>
                <img src="images/foods/<?php echo htmlspecialchars($foodrow['image']); ?>" class="card-img-top" alt="Food Image">
                <div class="card-body p-2">
                    <h5 class="text-danger font-weight-bold">Rs. <?php echo htmlspecialchars($foodrow['foodprice']); ?></h5>
                </div>
                
                <div class="card-footer p-2 bg-light">

   <?php if (!isset($_SESSION['user_id'])) { ?>
    <!-- Agar login nahi hai to register page -->
    <a href="cart.php" class="btn btn-success">🍴 Take Order</a>
<?php } else { ?>
    <!-- Agar login hai to Add to Cart page -->
    <a href="add_to_cart.php?food_id=<?php echo $foodrow['id']; ?>" class="btn btn-success">🍴 Take Order</a>
<?php } ?>
                </div>
            </div>
        </div>
        <?php
     } 
     ?>
    </div>
</div>
<br>
<br>


<br>
<?php include_once('includes/footer.php'); ?>
<?php include_once("includes/script.php"); ?>

</body>
</html>
