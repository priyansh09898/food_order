<?php
$hostname="localhost";
$username="root";
$pass="";
$database="project";
$conn=mysqli_connect($hostname,$username,$pass,$database) or exit("connection failed");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>