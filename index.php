<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <meta http-equiv="X-UA-Compatible" content="ie=edge">

  <meta name="copyright" content="MACode ID, https://macodeid.com/">

  <title>Online Learning</title>

  <link rel="stylesheet" href="assets/css/maicons.css">

  <link rel="stylesheet" href="assets/css/bootstrap.css">

  <link rel="stylesheet" href="assets/vendor/owl-carousel/css/owl.carousel.css">

  <link rel="stylesheet" href="assets/vendor/animate/animate.css">

  <link rel="stylesheet" href="assets/css/theme.css">
</head>


  <!-- Back to top button -->
 <?php
 include('include/header_i.php');
 include('db/conection.php');
 ?>

  

  <div class="page-hero bg-image overlay-dark" style="background-image: url(assets/img/e/ba1.jpg);">
    <div class="hero-section">
      <div class="container text-center wow zoomIn">
        <span class="subhead">Let's make your life happier</span>
        <h1 class="display-4">Online Studying</h1>
        <a href="#course" class="btn btn-primary">See Courses</a>
      </div>
    </div>
  </div>


  <div class="bg-light">
    <div class="page-section py-3 mt-md-n5 custom-index">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-4 py-3 py-md-0">
            <div class="card-service wow fadeInUp">
              <div class="circle-shape bg-secondary text-white">
                <span class="mai-chatbubbles-outline"></span>
              </div>
              <p><span>Chat</span> with a Teachers</p>
            </div>
          </div>
          <div class="col-md-4 py-3 py-md-0">
            <div class="card-service wow fadeInUp">
              <div class="circle-shape bg-primary text-white">
                <span class="mai-shield-checkmark"></span>
              </div> 
                <p><span>One</span>-Courses Protection</p>
            </div>
          </div>
          <div class="col-md-4 py-3 py-md-0">
            <div class="card-service wow fadeInUp">
              <div class="circle-shape bg-accent text-white">
                <span class="mai-basket"></span>
              </div>
           
              <p><span>One</span>-Programing</p>
            </div>
          </div>
        </div>
      </div>
    </div> <!-- .page-section -->

    <div class="page-section pb-0">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 py-3 wow fadeInUp">
            <h1>Welcome to Your Coursrs  <br> Center</h1>
            <?php
             $stm =$con->prepare('select * from about_us where id=1');
             $stm->execute();
             if($stm->rowCount())
             {
               foreach($stm->fetchAll() as $row )
               {
               $name=$row['descrption'];
              
       
             
             
             ?>
            <p class="text-grey mb-4"> <?php echo $name?></p>
            <?php }} ?>
            <a href="html/about.php" class="btn btn-primary">Learn More</a>
          </div>
          <div class="col-lg-6 wow fadeInRight" data-wow-delay="400ms">
            <div class="img-place custom-img-1">
              <img src="assets/img/e/ab2.jpg" alt="">
            </div>
          </div>
        </div>
      </div>
    </div> <!-- .bg-light -->
  </div> <!-- .bg-light -->

  <div class="page-section">
    <div class="container">
      <h1 class="text-center mb-5 wow fadeInUp">Our Teachers</h1>

      <div class="owl-carousel wow fadeInUp" id="doctorSlideshow">
      <?php
          $stm=$con->prepare('select * from teacher');
$stm->execute();
 if($stm ->rowcount())
 {
 
 
foreach($stm ->fetchAll() as $row)
{

  
  $name=$row['name'];
  $spe=$row['specialization_id'];
  $image=$row['image'];

 
?>
        <div class="item">
          <div class="card-doctor">
            <div class="header">
            <td><img src="upload/<?php echo $image ?>"></td>
              <div class="meta">
                <a href="#"><span class="mai-call"></span></a>
                <a href="#"><span class="mai-logo-whatsapp"></span></a>
              </div>
            </div>
            <?php 
                    $sql="select * from specialization where id=?";
                    $stmm=$con->prepare($sql);
                    $stmm->execute(array( $spe ));
                    if($stmm ->rowcount())
                    $s=$stmm->fetch();
 {
                ?>
            <div class="body">   
                 <p class="text-xl mb-0"><?php echo $name ?></p>
                  <span class="text-sm text-grey"><?php echo $s['name']; ?></span>
            </div>
          </div>
          <?php }?>
        </div>
        <?php }} ?>
        <!-- <div class="item">
          <div class="card-doctor">
            <div class="header">
              <img src="assets/img/e/p3.jpg" alt="">
              <div class="meta">
                <a href="#"><span class="mai-call"></span></a>
                <a href="#"><span class="mai-logo-whatsapp"></span></a>
              </div>
            </div>
            <div class="body">
        
                  <p class="text-xl mb-0">T. Alexa Melvin</p>
                  <span class="text-sm text-grey">intelligence</span>
            </div>
          </div>
        </div>
        <div class="item">
          <div class="card-doctor">
            <div class="header">
              <img src="assets/img/e/p1.jpg" alt="">
              <div class="meta">
                <a href="#"><span class="mai-call"></span></a>
                <a href="#"><span class="mai-logo-whatsapp"></span></a>
              </div>
            </div>
            <div class="body">
                  <p class="text-xl mb-0">T. Rebecca Steffany</p>
                  <span class="text-sm text-grey">General Courses</span>
            </div>
          </div>
        </div>
        <div class="item">
          <div class="card-doctor">
            <div class="header">
              <img src="assets/img/e/p3.jpg" alt="">
              <div class="meta">
                <a href="#"><span class="mai-call"></span></a>
                <a href="#"><span class="mai-logo-whatsapp"></span></a>
              </div>
            </div>
            <div class="body">
                  <p class="text-xl mb-0">T. Stein Albert</p>
                  <span class="text-sm text-grey">General lesson</span>
            </div>
          </div>
        </div>
        <div class="item">
          <div class="card-doctor">
            <div class="header">
              <img src="assets/img/e/p1.jpg" alt="">
              <div class="meta">
                <a href="#"><span class="mai-call"></span></a>
                <a href="#"><span class="mai-logo-whatsapp"></span></a>
              </div>
            </div>
            <div class="body">
                  <p class="text-xl mb-0">T. Alexa Melvin</p>
                  <span class="text-sm text-grey">learning</span>
            </div>
          </div>
        </div> -->
      </div>
    </div>
  </div>
  <!-- "text-center wow fadeInUp"
  wow zoomIn -->
   <!-- start course -->
   <div class="our-course text-center py-4" id="course">
    <div class="container">
      <div class="main-title text-center mt-5 mb-5">  
        <h1>Our Courses</h1>
        <!-- <p class="text-black-50">Lorem ipsum  atque!</p> -->
      </div>
      <div class="row">
      <?php
      $stm =$con->prepare('select * from course');
      $stm->execute();
      if($stm->rowCount())
      {
        foreach($stm->fetchAll() as $row )
        {
        $name=$row['name'];
        $image=$row['image'];

      
      
      ?>
          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="feat">
              <div class="icon-holder wow zoomIn">
              <td><img src="admin/upload/<?php echo $image ?>"  width="250px" height="200"></td>
              </div>
              <h5 class="mt-3 mb-3 pb-3  text-uppercase"><?php echo $name?></h5>
            </div>
          </div>
          <?php }}?>
          <!-- <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="feat">
              <div class="icon-holder wow zoomIn">
                  <img src="assets/img/course/20943511.jpg" alt="" width="300px" height="200">
              </div>
              <h5 class="mt-3 mb-3 pb-3 text-uppercase">Project Management</h5>
            </div>
          </div>
          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="feat">
              <div class="icon-holder wow zoomIn">
                  <img src="assets/img/course/20945234.jpg" alt="" width="250px" height="200">
              </div>
              <h5 class="mt-3 mb-3 pb-3 text-uppercase">Deep Learning</h5>
            </div>
          </div>

          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="feat">
              <div class="icon-holder wow zoomIn">
                  <img src="assets/img/course/20945821.jpg" alt="" width="250px" height="200">
              </div>
              <h5 class="mt-3 mb-3 pb-3 text-uppercase">Data Mining</h5>
            </div>
          </div>

          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="feat">
              <div class="icon-holder wow zoomIn">
                  <img src="assets/img/course/20945597.jpg" alt="" width="250px" height="200">
              </div>
              <h5 class="mt-3 mb-3 pb-3 text-uppercase">Cyber Security</h5>
            </div>
          </div>

          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="feat">
              <div class="icon-holder wow zoomIn">
                  <img src="assets/img/course/20945604.jpg" alt="" width="250px" height="200">
              </div>
              <h5 class="mt-3 mb-3 pb-3 text-uppercase">Robot Control</h5>
            </div>
          </div> -->


      </div>

    </div>
    <div class="container text-center wow zoomIn">
        <a href="html/courses.php" class="btn btn-primary">More Courses</a>
      </div>
  </div>
  <!-- end course -->

  
  <!-- .page-section -->

  <div class="page-section" id="appointment">
    <div class="container">
      <h1 class="text-center wow fadeInUp">join us</h1>

      <form class="main-form">
        <div class="row mt-5 ">
          <div class="col-12 col-sm-6 py-2 wow fadeInLeft">
            <input type="text" class="form-control" placeholder="Full name">
          </div>
          <div class="col-12 col-sm-6 py-2 wow fadeInRight">
            <input type="text" class="form-control" placeholder="Email address..">
          </div>
          <div class="col-12 col-sm-6 py-2 wow fadeInLeft" data-wow-delay="300ms">
            <input type="date" class="form-control">
          </div>
          <div class="col-12 col-sm-6 py-2 wow fadeInRight" data-wow-delay="300ms">
            <select name="departement" id="departement" class="custom-select">
              <option value="Web">Web develpement</option>
              <option value="Data">Data Science</option>
              <option value="Machine">Machine Learning</option>
              <option value="Cyber">Cyber security</option>
              <option value="App">Application Develpement</option>
            </select>
          </div>
          <div class="col-12 py-2 wow fadeInUp" data-wow-delay="300ms">
            <input type="text" class="form-control" placeholder="Number..">
          </div>
          <div class="col-12 py-2 wow fadeInUp" data-wow-delay="300ms">
            <textarea name="message" id="message" class="form-control" rows="6" placeholder="Enter message.."></textarea>
          </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3 wow zoomIn">Submit Request</button>
      </form>
    </div>
  </div> <!-- .page-section -->

  <div class="page-section banner-home bg-image" style="background-image: url(assets/img/banner-pattern.svg);">
    <div class="container py-5 py-lg-0">
      <div class="row align-items-center">
        <div class="col-lg-4 wow zoomIn">
          <div class="img-banner d-none d-lg-block">
            <img src="assets/img/mobile_app.png" alt="">
          </div>
        </div>
        <div class="col-lg-8 wow fadeInRight">
          <h1 class="font-weight-normal mb-3">Get easy access of all features using One Health Application</h1>
          <a href="#"><img src="assets/img/google_play.svg" alt=""></a>
          <a href="#" class="ml-2"><img src="assets/img/app_store.svg" alt=""></a>
        </div>
      </div>
    </div>
  </div> <!-- .banner-home -->

  <?php
  include('include/footer.php' );
 ?>

<script src="assets/js/jquery-3.5.1.min.js"></script>

<script src="assets/js/bootstrap.bundle.min.js"></script>

<script src="assets/vendor/owl-carousel/js/owl.carousel.min.js"></script>

<script src="assets/vendor/wow/wow.min.js"></script>

<script src="assets/js/theme.js"></script>
  
</body>
</html>