<!-- Footer -->
<footer class="bg1 text-light">
  <div class="container p-t-40 p-b-70">
    <div class="row">

      <!-- Contact Section -->
      <div class="col-sm-6 col-md-4 p-t-50">
        <h4 class="txt13 m-b-33">Contact Us</h4>
        <?php
          include_once 'includes/config.php';
          $settingqry = "SELECT * FROM sitesettings LIMIT 1";
          $settingresult = mysqli_query($conn, $settingqry);
          $settingrow = mysqli_fetch_assoc($settingresult);
        ?>
        <ul class="m-b-40">
          <li class="txt14 m-b-14">
            <i class="fa fa-map-marker fs-16 dis-inline-block size19"></i>
            <?php echo $settingrow['sitename']; ?>
          </li>
          <li class="txt14 m-b-14">
            <i class="fa fa-map-marker fs-16 dis-inline-block size19"></i>
            <?php echo $settingrow['address']; ?>
          </li>
          <li class="txt14 m-b-14">
            <i class="fa fa-phone fs-16 dis-inline-block size19"></i>
            +91 <?php echo $settingrow['phoneno']; ?>
          </li>
          <li class="txt14 m-b-14">
            <i class="fa fa-envelope fs-13 dis-inline-block size19"></i>
            <?php echo $settingrow['email']; ?>
          </li>
        </ul>

        <h4 class="txt13 m-b-32">Opening Times</h4>
        <ul>
          <li class="txt14">09:30 AM – 11:00 PM</li>
          <li class="txt14">Every Day</li>
        </ul>
      </div>

      <!-- Twitter Section -->
      <div class="col-sm-6 col-md-4 p-t-50">
        <h4 class="txt13 m-b-33">Latest Twitter</h4>

        <div class="m-b-25">
          <span class="fs-13 color2 m-r-5"><i class="fa fa-twitter"></i></span>
          <a href="#" class="txt15">@colorlib</a>
          <p class="txt14 m-b-18">
            Activello is a good option. It has a slider built in…
            <a href="#" class="txt15">https://buff.ly/2zaSfAQ</a>
          </p>
          <span class="txt16">10 oct 2025</span>
        </div>

        <div>
          <span class="fs-13 color2 m-r-5"><i class="fa fa-twitter"></i></span>
          <a href="#" class="txt15">@colorlib</a>
          <p class="txt14 m-b-18">
            Another cool slider example…
            <a href="#" class="txt15">https://buff.ly/2zaSfAQ</a>
          </p>
          <span class="txt16">10 oct 2025</span>
        </div>
      </div>
      <div class="col-sm-4 col-md-3 p-t-50"> 
        <div class="wrap-gallery-footer d-flex flex-wrap gap-2">
          <a class="item-gallery-footer" href="images/photo-gallery-01.jpg" data-lightbox="gallery-footer">
            <img src="images/hello.jpeg" alt="GALLERY">
          </a>
          <!-- <a class="item-gallery-footer" href="images/photo-gallery-02.jpg" data-lightbox="gallery-footer">
            <img src="images/photo-gallery-thumb-02.jpg" alt="GALLERY">
          </a>
          <a class="item-gallery-footer" href="images/photo-gallery-03.jpg" data-lightbox="gallery-footer">
            <img src="images/photo-gallery-thumb-03.jpg" alt="GALLERY">
          </a> -->
        </div>
      </div> 

    </div>
  </div>

  <!-- Footer Bottom -->
  <div class="end-footer bg2">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center flex-wrap p-t-22 p-b-22">
        <div class="p-t-5 p-b-5">
          <a href="#" class="fs-15 c-white"><i class="fa fa-tripadvisor"></i></a>
          <a href="#" class="fs-15 c-white m-l-18"><i class="fa fa-facebook"></i></a>
          <a href="#" class="fs-15 c-white m-l-18"><i class="fa fa-twitter"></i></a>
        </div>
        <div class="txt17 p-r-20 p-t-5 p-b-5">
          © 2025 Fire Up The Grill | Made with <i class="fa fa-heart"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
        </div>
      </div>
    </div>
  </div>
</footer>
