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
            <h1 class="m-0">categories</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a href="category.php">category</a></li>
              <li class="breadcrumb-item active">category ADD</li>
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
                <h3 class="card-title">CATEGORY ADD</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="category_add_db.php" method="post" enctype="multipart/form-data">
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">category Name</label>
                    <input type="text" class="form-control" id="catname" name="catname" placeholder="category name">
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">category description</label>
                   <textarea name="catdescription" class="form-control" id="catdescription"></textarea>
                  </div> 
                  <div class="form-group">
                    <label for="exampleInputFile">select image</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="exampleInputFile" name="image">
                        <label class="custom-file-label" for="exampleInputFile">ADD FOOD</label>
                      </div>
                    </div>
                  </div>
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