<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <meta http-equiv="X-UA-Compatible" content="ie=edge">

  <meta name="copyright" content="MACode ID, https://macodeid.com/">

  <title>Our Courses</title>

  <link rel="stylesheet" href="../assets/css/maicons.css">

  <link rel="stylesheet" href="../assets/css/bootstrap.css">

  <link rel="stylesheet" href="../assets/vendor/owl-carousel/css/owl.carousel.css">

  <link rel="stylesheet" href="../assets/vendor/animate/animate.css">

  <link rel="stylesheet" href="../assets/css/theme.css">
</head>
<body>

<?php
  include('../include/header .php' );
  include('../db/conection.php');
 ?>
 <?php
 session_start();
 ?>


  <div class="page-banner overlay-dark bg-image" style="background-image: url(../assets/img/e/ba1.jpg);">
    <div class="banner-section">
      <div class="container text-center wow fadeInUp">
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb breadcrumb-dark bg-transparent justify-content-center py-0 mb-2">
            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">courses</li>
          </ol>
        </nav>
        <h1 class="font-weight-normal">COURSES</h1>
      </div> <!-- .container -->
    </div> <!-- .banner-section -->
  </div> <!-- .page-banner -->
 <!-- "text-center wow fadeInUp"
  wow zoomIn -->
   <!-- start course -->
   <div class="our-course text-center py-4" id="course">
    <div class="container">
      <div class="main-title text-center mt-5 mb-5">
        <!-- <img class="mb-4"src="img/clipboardplan_118087 (1).png" alt=""> -->
        <!-- <img class="mb-4" src="img/5.jpg" alt="" width="100px" > -->
        <h2>Our course</h2>
        <p class="text-black-50"> welcome </p>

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
        $id=$row['id'];

      
      
      ?>

     
          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="feat">
              <div class="icon-holder wow zoomIn">
              <td><img src="../admin/upload/<?php echo $image ?>"  width="250px" height="200"></td>
              </div>
              <h5 class="mt-3 mb-3 pb-3  text-uppercase"><?php echo $name?></h5>
              <a class="btn btn-outline-primary  sl"  href="course_deatail.php?id=<?php echo $id ?>">View Details</a>
        </div>
            </div>
            <?php }}?>
          </div>
          
          
          
          
          
       
       
          <!-- <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="feat">
              <div class="icon-holder wow zoomIn">
                  <img src="../assets/img/course/20943511.jpg" alt="" width="300px" height="200">
              </div>
              <h5 class="mt-3 mb-3 pb-3 text-uppercase">WEB DEVELOPMENT</h5>
              <a class="btn rounded-pill btn-outline-info"  href="course_deatail.php">View Details</a>

            </div>
          </div>
          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="feat">
              <div class="icon-holder wow zoomIn">
                  <img src="../assets/img/course/20945234.jpg" alt="" width="250px" height="200">
              </div>
              <h5 class="mt-3 mb-3 pb-3 text-uppercase">DATA SCIENCE </h5>
            </div>
          </div>

          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="feat">
              <div class="icon-holder wow zoomIn">
                  <img src="../assets/img/course/20945821.jpg" alt="" width="250px" height="200">
              </div>
              <h5 class="mt-3 mb-3 pb-3 text-uppercase">ADVANCE DATA MINING</h5>
            </div>
          </div>

          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="feat">
              <div class="icon-holder wow zoomIn">
                  <img src="../assets/img/course/20945597.jpg" alt="" width="250px" height="200">
              </div>
              <h5 class="mt-3 mb-3 pb-3 text-uppercase">CYPER SECURITY</h5>
            </div>
          </div>

          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="feat">
              <div class="icon-holder wow zoomIn">
                  <img src="../assets/img/course/4412009.jpg" alt="" width="250px" height="200">
              </div>
              <h5 class="mt-3 mb-3 pb-3 text-uppercase">APPLICATION DEVELOPMENT</h5>
            </div>
          </div>
     
            <div class="col-sm-12 col-md-6 col-lg-4">
              <div class="feat">
                <div class="icon-holder wow zoomIn">
                    <img src="../assets/img/course/20945604.jpg" alt="" width="300px" height="200">
                </div>
                <h5 class="mt-3 mb-3 pb-3  text-uppercase">ROBOT CONTROL</h5>
              </div>
            </div> -->

            <!-- <div class="col-sm-12 col-md-6 col-lg-4">
              <div class="feat">
                <div class="icon-holder wow zoomIn">
                    <img src="../assets/img/course/20944117.jpg" alt="" width="300px" height="200">
                </div>
                <h5 class="mt-3 mb-3 pb-3  text-uppercase">PROJECT MANAGEMENT</h5>
              </div>
            </div>

            <div class="col-sm-12 col-md-6 col-lg-4">
              <div class="feat">
                <div class="icon-holder wow zoomIn">
                    <img src="../assets/img/course/20945347.jpg "alt="" width="300px" height="200">
                </div>
                <h5 class="mt-3 mb-3 pb-3  text-uppercase">MACHINE LEARNING</h5>
              </div>
            </div> -->
      </div> 

    </div>
  </div>

  <?php
  include('../include/footer.php' );
 ?>

<script src="../assets/js/jquery-3.5.1.min.js"></script>

<script src="../assets/js/bootstrap.bundle.min.js"></script>

<script src="../assets/vendor/owl-carousel/js/owl.carousel.min.js"></script>

<script src="../assets/vendor/wow/wow.min.js"></script>

<script src="../assets/js/theme.js"></script>
  
</body>
</html>