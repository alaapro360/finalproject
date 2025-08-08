<!DOCTYPE html>
<?php
session_start();
if(isset($_SESSION['student_info']))
{
  //print_r($_SESSION['teacher_info']) ;
   require('../include/dbconnect.php');



?>
<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"

  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Horizontal Layouts - Forms | Sneat - Bootstrap 5 HTML Admin Template - Pro</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../admin/assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

  <!-- Icons. Uncomment required icon fonts -->
  <link rel="stylesheet" href="../admin/assets/vendor/fonts/boxicons.css" />

<!-- Core CSS -->
<link rel="stylesheet" href="../admin/assets/vendor/css/core.css" class="template-customizer-core-css" />
<link rel="stylesheet" href=".../admin/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
<link rel="stylesheet" href="../admin/assets/css/demo.css" />
<link rel="stylesheet" href="../admin/assets/css/img.css" />
<link rel="stylesheet" href="../assets/css/all.min.css" />
<!-- <link rel="stylesheet" href="https://cdn.jsdeliver.net/npm/@fortawsome/fontawsome-free@6.2.1/css/fontawsome.min.css"> -->

<!-- Vendors CSS -->
<link rel="stylesheet" href="../admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

<!-- Page CSS -->
<!-- Page -->
<link rel="stylesheet" href="../admin/assets/vendor/css/pages/page-auth.css" />
<!-- Helpers -->
<script src="../admin/assets/vendor/js/helpers.js"></script>

<!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
<!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
<script src="../admin/assets/js/config.js"></script>
  </head>
  <body>
   <!-- Content -->

   <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
          <!-- Register -->
          <div class="card">
            <div class="card-body">
            <h4 class="mb-2 text-center">Edit student profile! 👋</h4>
                <form method="post" action="editestudentprofile.php" enctype="multipart/form-data">
                <?php    
                                   $id=$_SESSION['student_info']['id'];
                                    $sql="select * from student where id=:id" ;
                                    $stm = $con->prepare($sql);
                                    $stm->execute(array("id"=>$id));
                                    // foreach ($stm->fetchAll() as $row) {
                                      $student=$stm->fetch();
                                      ?>
                          <div class="d-flex flex-column align-items-center text-center ">
                          <div id="cont">
                          <img src="../upload/<?php echo $student['image']?>" alt="student" class="rounded-circle" width="100">
                          <input type="file" name="aimage" class="try">
                          </div>
                          <h4><?php echo $student['name']?></h4>
                        <div class="row mb-3 ">
                          <label class="col-sm-3 text-center col-form-label" for="basic-default-name">Name</label>
                          <div class="col-sm-9">
                            <input type="text" class="form-control" id="basic-default-name" placeholder="Enter Name Here" name="aname" value="<?php echo $student['user_name']  ?>"/>
                          </div>
                        </div>
                        <div class="row mb-3">
                          <label class="col-sm-3" for="basic-default-email">Email</label>
                          <div class="col-sm-9">
                            <div class="input-group input-group-merge">
                              <input
                                type="email"
                                id="basic-default-email"
                                class="form-control"
                                placeholder="email@email.com"
                                aria-label="john.doe"
                                aria-describedby="basic-default-email2"
                                name="aemail"
                                value="<?php echo $student['email']  ?>"
                              />
                            </div>
                          </div>
                        </div>
                        <div class="row mb-3">
                          <label class="col-sm-3 px-0" for="basic-default-email">Password</label>
                          <div class="col-sm-9">
                            <div class="input-group input-group-merge">
                              <input
                                type="password"
                                id="basic-default-email"
                                class="form-control"
                                placeholder="****"
                                aria-label="john.doe"
                                name="apassword"
                                value=""
                              />
                            </div>
                          </div>
                        </div>
                        <div class="row justify-content-center">
                          <div class="col-sm-12">
                            <button type="submit" name="editestudent" class="btn btn-success">Send</button>
                            
                          </div>
                        </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
    <?php
    }
    else {
      header("location:sstudent_login.php");
    }
  ?>
  </body>
</html>
        