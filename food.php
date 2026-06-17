<?php
include_once('includes/config.php');
session_start();

// Fetch all foods
$sql = "SELECT * FROM food";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Food Menu</title>
</head>
<body>

<h2>Available Foods</h2>

<table border="1" cellpadding="8" cellspacing="0" width="80%">
    <tr>
        <th>Image</th>
        <th>Food Name</th>
        <th>Price</th>
        <th>Description</th>
        <th>Action</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><img src="images/<?php echo $row['food_image']; ?>" width="80" height="80"></td>
                <td><?php echo $row['food_name']; ?></td>
                <td><?php echo $row['food_price']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td>
                    <form method="post" action="add_to_cart.php">
                        <input type="hidden" name="food_id" value="<?php echo $row['id']; ?>">
                        <input type="number" name="quantity" value="1" min="1">
                        <input type="submit" name="add_to_cart" value="Add to Cart">
                    </form>
                </td>
            </tr>
            <?php
        }
    } else {
        echo "<tr><td colspan='5'>No foods available</td></tr>";
    }
    ?>
</table>

</body>
</html>
