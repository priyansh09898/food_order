<?php
session_start();
if(isset($_SESSION['uname'])){
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>project2</title>

  <?php include_once('includes/style.php'); ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <?php include_once('includes/header.php'); ?>
  <?php include_once('includes/sidebar.php'); ?>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">SubCategory Edit</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a href="subcategory.php">SubCategory</a></li>
              <li class="breadcrumb-item active">Edit</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
             <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">SUBCATEGORY EDIT</h3>
              </div>

              <?php
              include_once('includes/config.php');
              $id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : die("Invalid ID");

              $qry = "SELECT * FROM subcategories WHERE id = $id";
              $result = mysqli_query($conn, $qry) or exit("Category query failed: " . mysqli_error($conn));
              $row = mysqli_fetch_array($result);

              $catqry = "SELECT * FROM categories";
              $catresult = mysqli_query($conn, $catqry) or exit("Category query failed: " . mysqli_error($conn));           
              ?>

              <form action="subcategory_update_db.php" method="post" enctype="multipart/form-data">
                <div class="card-body">
                  <div class="form-group">
                    <label>Select Category</label>
                    <select name="catid" id="catid" class="form-control">
                      <option value="" disabled>Select category</option>
                      <?php while ($catrow = mysqli_fetch_array($catresult)) { ?>
                        <option value="<?php echo $catrow['id']; ?>" 
                          <?php echo ($row['catid'] == $catrow['id']) ? "selected" : ""; ?>>
                          <?php echo htmlspecialchars($catrow['catname']); ?>
                        </option>
                      <?php } ?>
                    </select>
                  </div>

                  <div class="form-group">
                    <label>SubCategory Name</label>
                    <input type="text" class="form-control" name="subcatname" 
                           value="<?php echo $row['subcatname']; ?>">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                  </div>

                  <div class="form-group">
                    <label>SubCategory Description</label>
                    <textarea name="subcatdescription" class="form-control"><?php echo $row['subcatdescription']; ?></textarea>
                  </div>

                  <!-- ✅ New Image -->
                  <div class="form-group">
                    <label>Select New Image (optional)</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" name="new_image">
                        <label class="custom-file-label">Choose file</label>
                      </div>
                    </div>
                  </div>

                  <!-- ✅ Old Image -->
                  <div class="form-group">
                    <label>Old Image</label>
                    <input type="hidden" name="old_image" value="<?php echo $row['image']; ?>">
                    <img src="../images/subcategories/<?php echo $row['image']; ?>" alt="" width="200px">
                  </div>
                </div>

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Update</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <?php include_once('includes/footer.php'); ?>
</div>

<?php include_once('includes/script.php'); ?>
</body>
</html>
<?php
}else{
  $_SESSION['error'] = "You are not authorized to access this page without login";
  header("location:index.php");
}
?>
