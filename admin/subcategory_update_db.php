<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');

    $id = $_POST['id'];
    $catid = $_POST['catid'];
    $subcatname = mysqli_real_escape_string($conn, $_POST['subcatname']);
    $subcatdescription = mysqli_real_escape_string($conn, $_POST['subcatdescription']);
    $old_image = $_POST['old_image'];

    $new_image_name = $old_image; // default: keep old image

    // ✅ Check if new image uploaded
    if (isset($_FILES['new_image']) && $_FILES['new_image']['error'] == 0) {
        $filename = time() . "_" . $_FILES['new_image']['name'];
        $path = "../images/subcategories/" . $filename;

        if (move_uploaded_file($_FILES['new_image']['tmp_name'], $path)) {
            $new_image_name = $filename;

            // Optional: delete old image file
            if (!empty($old_image) && file_exists("../images/subcategories/" . $old_image)) {
                unlink("../images/subcategories/" . $old_image);
            }
        } else {
            $_SESSION['error'] = "File upload failed";
            header("location:subcategory.php");
            exit;
        }
    }

    // ✅ Update query
    $qry = "UPDATE subcategories 
            SET catid='$catid', subcatname='$subcatname', subcatdescription='$subcatdescription', image='$new_image_name' 
            WHERE id=$id";

    if (mysqli_query($conn, $qry)) {
        $_SESSION['success'] = "SubCategory updated successfully";
        header("location:subcategory.php");
    } else {
        $_SESSION['error'] = "Update failed: " . mysqli_error($conn);
        header("location:subcategory.php");
    }

} else {
    $_SESSION['error'] = "You are not authorized to access this page without login.";
    header("location:index.php");
    exit; 
}
?>
