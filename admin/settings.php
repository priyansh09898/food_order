<?php
session_start();
if(isset($_SESSION['uname'])){
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>master layout| Dashboard</title>

  <!-- add your style here -->
     <?php
 include_once('includes/style.php');
 ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>

   <!-- add navbar hear -->
      <?php
 include_once('includes/header.php');
 ?>
  <!-- add sidebar here -->
    <?php
 include_once('includes/sidebar.php');
 ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">site settings</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
              <li class="breadcrumb-item active">site settings</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-md-12">
             <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">SITE SETTINGS</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
               <?php
               include_once('includes/config.php');
              $settingqry = "SELECT * FROM sitesettings LIMIT 1";
              $settingresult = mysqli_query($conn, $settingqry) or die("Settings select failed: " . mysqli_error($conn));
              $settingrow = mysqli_fetch_assoc($settingresult);

               ?>
              <form action="settings_add_db.php" method="post" enctype="multipart/form-data">
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">site name</label>
                    <input type="text" class="form-control" id="sitename" name="sitename"  placeholder="enter site name" value="<?php echo isset($row['sitename'])?$row['sitename']:"";?>">
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">address</label>
                   <textarea name="address" class="form-control" id="address"><?php echo isset($row['address'])?$row['address']:"";?></textarea>
                  </div> 
                  <div class="form-group">
                    <label for="exampleInputEmail1">phone no</label>
                    <input type="text" class="form-control" id="phoneno" name="phoneno"  placeholder="enter mobile no or phone no" value="<?php echo isset($row['phoneno'])?$row['phoneno']:"";?>">
                  </div>
                   <div class="form-group">
                    <label for="exampleInputEmail1">email</label>
                    <input type="text" class="form-control" id="email" name="email" placeholder="enter email address" value="<?php echo isset($row['email'])?$row['email']:"";?>">
</div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">ADD</button>
                </div>
              </form>
            </div>
        </div>
          
      
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <!-- add footer here -->

   <?php
 include_once('includes/footer.php');
 ?>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- add script here -->
 <?php
 include_once('includes/script.php');
 ?>
</body>
</html>
<?php
}else{
  $_SESSION['error']="you are not authorize access this page without login";
  header("location:index.php");
}
?>