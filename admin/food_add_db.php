<?php
session_start();
if(isset($_SESSION['uname']))
{
include_once('includes/config.php');
extract($_POST);
$filename=time()."_".$_FILES['image']['name'];
$path="../images/foods/".$filename;
$fooddescription= mysqli_real_escape_string($conn,$fooddescription);
if(move_uploaded_file($_FILES['image']['tmp_name'],$path))
{
    $qry="insert into foods (catid,subcatid,foodname,fooddescription,foodprice,image) 
    values('".$catid."','".$subcatid."','".$foodname."','".$fooddescription."','".$foodprice."','".$filename."')";
    mysqli_query($conn,$qry) or exit("food insert fail".mysqli_error($conn));
    $_SESSION['error'] = "food Added successfully";
   header("location:food_add.php");
}
else{
    $_SESSION['error'] = "file upload fail";
    header("location:food_add.php");
}
}
else{
$_SESSION['error'] = "you are not athorize to this page whithout login";
 header("location:index.php");
}
?>