<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');

    $id = $_POST['id'];
    $catname = mysqli_real_escape_string($conn, $_POST['catname']);
    $catdescription = mysqli_real_escape_string($conn, $_POST['catdescription']);
    $old_image = $_POST['old_image'];

    $new_image_name = $old_image; // default: keep old image

    // ✅ Check if new image uploaded
    if (isset($_FILES['new_image']) && $_FILES['new_image']['error'] == 0) {
        $filename = time() . "_" . $_FILES['new_image']['name'];
        $path = "../images/categories/" . $filename;

        if (move_uploaded_file($_FILES['new_image']['tmp_name'], $path)) {
            $new_image_name = $filename;

            // Optional: delete old image
            if (!empty($old_image) && file_exists("../images/categories/" . $old_image)) {
                unlink("../images/categories/" . $old_image);
            }
        } else {
            $_SESSION['error'] = "File upload failed";
            header("location:category.php");
            exit;
        }
    }

    // ✅ Update query
    $qry = "UPDATE categories 
            SET catname='$catname', catdescription='$catdescription', image='$new_image_name' 
            WHERE id=$id";

    if (mysqli_query($conn, $qry)) {
        $_SESSION['success'] = "Category updated successfully";
        header("location:category.php");
    } else {
        $_SESSION['error'] = "Update failed: " . mysqli_error($conn);
        header("location:category.php");
    }

} else {
    $_SESSION['error'] = "You are not authorized to access this page without login.";
    header("location:index.php");
    exit; 
}
?>
