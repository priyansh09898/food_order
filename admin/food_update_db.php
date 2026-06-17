<?php
session_start();
if(isset($_SESSION['uname']))
{
include_once('includes/config.php');
extract($_POST);
$fooddescription= mysqli_real_escape_string($conn,$fooddescription);
if($_FILES['image']['error']==0){
    $filename=time()."_".$_FILES['image']['name'];
$path="../images/foods/".$filename;
if(move_uploaded_file($_FILES['image']['tmp_name'],$path))
{
    $qry="update foods set  foodname='".$foodname."',fooddescription='".$fooddescription."',foodprice='".$foodprice."',image='".$filename."' where id=$id";
    mysqli_query($conn,$qry) or exit("food update fail".mysqli_error($conn));
    $_SESSION['error'] = "food Update successfully";
   header("location:food.php");
}
else{
    $_SESSION['error'] = "file upload fail";
    header("location:food_add.php");
}
}
else{
    $qry="update foods set foodname='".$foodname."',fooddescription='".$fooddescription."',foodprice='".$foodprice."' where id=$id";
    mysqli_query($conn,$qry) or exit("foods insert fail".mysqli_error($conn));
    $_SESSION['error'] = "foods Update successfully";
   header("location:food.php");
}

}
else{
$_SESSION['error'] = "you are not athorize to this page whithout login";
 header("location:index.php");
}
?>