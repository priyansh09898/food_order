<?php
session_start();
?>

<!DOCTYPE php>
<php lang="en">
<head>
	<title>Home</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- all style -->
<?php
include_once('includes/style.php');
?>
</head>
<body class="animsition">
               <?php
               include_once('includes/config.php');
            //    $settingqry = "SELECT * FROM sitesettings";
            //    $settingresult = mysqli_query($conn, $settingqry) or exit("Csettings select failed: " . mysqli_error($conn));
            //    $settingrow = mysqli_fetch_array($settingresult);
               ?>
			   
	<!-- Header -->
   <?php
   include_once('includes/header.php');
   ?>

	<!-- Sidebar -->
	<aside class="sidebar trans-0-2">
		<!-- Button Hide sidebar -->
		<button class="btn-hide-sidebar ti-close color0-hov trans-0-2"></button>

		<!-- - -->
		<ul class="menu-sidebar p-t-95 p-b-70">
			<li class="t-center m-b-13">
				<a href="index.php" class="txt19">Home</a>
			</li>

			<li class="t-center m-b-13">
				<a href="menu.php" class="txt19">Menu</a>
			</li>
			 
			<li class="t-center m-b-13">
				<a href="category.php" class="txt19">category</a>
			</li>

			<li class="t-center m-b-13">
				<a href="gallery.php" class="txt19">Gallery</a>
			</li>

			<li class="t-center m-b-13">
				<a href="about.php" class="txt19">About</a>
			</li>

			<li class="t-center m-b-33">
				<a href="contact.php" class="txt19">Contact</a>
			</li>

			<li class="t-center m-b-33">
				<a href="order.php" class="order-btn">Contact</a>
			</li>

			<li class="t-center">
				<!-- Button3 -->
				<a href="reservation.php" class="btn3 flex-c-m size13 txt11 trans-0-4 m-l-r-auto">
					Reservation
				</a>
			</li>
		</ul>

	</aside>

	<!-- Slide1 -->


	<!-- Welcome -->


	<!-- Intro -->
	<section class="section-intro">
	

	 

	<!-- Our menu -->
	<section class="section-ourmenu bg2-pattern p-t-115 p-b-120">
		<div class="container">
			<div class="title-section-ourmenu t-center m-b-22">
				<span class="tit2 t-center">
					Discover
				</span>

				<h3 class="tit5 t-center m-t-2">
					Our Menu
				</h3>
			</div>

<div class="row">
	<?php
	$catid = $_REQUEST['id'];
	$subcatqry = "SELECT * FROM subcategories WHERE catid='" . $catid . "' ORDER BY id DESC";
	$subcatresult = mysqli_query($conn, $subcatqry) or exit("Category query failed: " . mysqli_error($conn));

	while ($subcatrow = mysqli_fetch_array($subcatresult)) {
	?>
		<div class="col-sm-6 col-md-4 m-t-30">
			<div class="item-ourmenu bo-rad-10 hov-img-zoom pos-relative">
				<img src="images/subcategories/<?php echo $subcatrow['image']; ?>" alt="IMG-MENU">

				<!-- Button2 -->
				<a href="viewfood.php?catid=<?php echo $catid; ?>&subcatid=<?php echo $subcatrow['id']; ?>" class="btn2 flex-c-m txt5 ab-c-m size4">
					<?php echo $subcatrow['subcatname']; ?>
				</a>
			</div>
		</div>
	<?php
	}
	?>
       </div>
		</div>
	</section>



	<!-- footer here -->
    <?php
	 include_once('includes/footer.php');
	 ?>

	<!-- Back to top -->
	<div class="btn-back-to-top bg0-hov" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="fa fa-angle-double-up" aria-hidden="true"></i>
		</span>
	</div>

	<!-- Container Selection1 -->
	<div id="dropDownSelect1"></div>

	<!-- Modal Video 01-->
	<div class="modal fade" id="modal-video-01" tabindex="-1" role="dialog" aria-hidden="true">

		<div class="modal-dialog" role="document" data-dismiss="modal">
			<div class="close-mo-video-01 trans-0-4" data-dismiss="modal" aria-label="Close">&times;</div>

			<div class="wrap-video-mo-01">
				<div class="w-full wrap-pic-w op-0-0"><img src="images/icons/video-16-9.jpg" alt="IMG"></div>
				<div class="video-mo-01">
					<iframe src="https://www.youtube.com/embed/5k1hSu2gdKE?rel=0&amp;showinfo=0" allowfullscreen></iframe>
				</div>
			</div>
		</div>
	</div>
    <!-- all js file -->
<?php
include_once("includes/script.php");
?>

</body>
</php>
