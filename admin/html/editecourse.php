<!DOCTYPE html>
<?php
session_start();
if(isset($_SESSION['admin_info']))
{
  //print_r($_SESSION['admin_info']) ;
   require('dbconnect.php');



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
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="../assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../assets/js/config.js"></script>
  </head>
  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
        <?php
        include('../include/headern.php');
        ?>
        
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4">Update Course</h4>
            <?php
    if(isset($_GET['action'],$_GET['id']) && $_GET['action']=='edit' )
    {
        
        $id=$_GET['id'];
        $stm = $con->prepare("select * from course where id=:id");
        $stm->execute(array("id"=>$id));
        if ($stm->rowCount()) {
        
            foreach ($stm->fetchAll() as $row) {
                $id = $row['id'];
                $name = $row['name'];
                $description= $row['description'];
                $content = $row['content'];
                $teacher_id= $row['teacher_id'];
                $special= $row['specialization_id'];
            if (isset($_POST['editcourse'])) {
                $ce_name = trim($_POST['name']);
                $ce_description= trim(($_POST['description']));
                $ce_content = trim(($_POST['content']));
                $ce_teacher=trim(($_POST['teacher_id']));
                $ce_special=trim(($_POST['specialization_id']));
                $ce_image=$_FILES['cimage'];
                $image_name= $ce_image['name'];
                $image_type= $ce_image['type'];
                $image_tmp= $ce_image['tmp_name'];
                $errors = array();
                $extensions=array('jpg','gif','png');
                 $file_explode=explode('.',$image_name);
                 $file_extension=strtolower(end($file_explode));
                if(!in_array($file_extension,$extensions))
                {
                $errors['image_error'] = "<div style='color:red'>file extensions is Not Vaild</div>";
                }

                if (empty($ce_name)) {
                    $errors['cname'] = "<div style='color:red'>Enter Name of course</div>";
                }
                if (empty($ce_description)) {
                    $errors['cdesc'] = "<div style='color:red'>Enter description of course</div>";
                } 
                elseif (is_numeric($ce_name)) {
                    $errors['cnameNumber'] = "<div style='color:red'>course name must be string</div>";
                }
                else {
                    
                } 
                if (!move_uploaded_file($image_tmp, "../upload/".$image_name))
                {
                    $errors['image_error2'] = "<div style='color:red'>Course image is required</div>";
                }
                
                if (empty($errors)) {

                    $sql = "update course set name=? , description=? ,content=? ,teacher_id=? , 
                    specialization_id=? ,image=? where id=? ";//
                    $stm = $con->prepare($sql);
                    $stm->execute(array($ce_name, $ce_description,$ce_content,$ce_teacher,$special,$image_name,$id));//,$image_name
                    if ($stm->rowCount()) {
                        echo "<div class='alert alert-success'>Row Inserted</div> ";
                       echo 
                       "<script>
                       window.open('addcourse.php','_self')
                         </script> 
                        ";
                    } else {
                        echo "<div class='alert alert-danger'>One Row  not Updated </div>";
                    }
                //}
            }
            }

?>
                <!-- Basic Layout & Basic with Icons -->
              <div class="row">
                <!-- Basic Layout -->
                <div class="col-xxl">
                  <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                      <h5 class="mb-0">Basic Layout</h5>
                      <small class="text-muted float-end">Default label</small>
                    </div>
                    <div class="card-body">
                    <form method="post" action="#" enctype="multipart/form-data">
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Name</label>
                          <div class="col-sm-10">
                            <input type="text" class="form-control" id="basic-default-name" placeholder="Enter Name Here" name="name" value="<?php echo $name ?>"/>
                            
                          </div>
                        </div>
                        <?php if (isset($errors['cname'])) echo $errors['cname'] ?>
                        <?php if (isset($errors['cnameNumber'])) echo $errors['cnameNumber'] ?>
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-company">Description</label>
                          <div class="col-sm-10">
                            <input
                              type="text"
                              class="form-control"
                              id="basic-default-company"
                              placeholder="Enter User Name"
                              name="description"
                              value="<?php echo $description ?>"
                            />
                           
                          </div>
                        </div>
                        <?php if (isset($errors['cdesc'])) echo $errors['cdesc'] ?>
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-message">Content</label>
                          <div class="col-sm-10">
                            <textarea
                              id="basic-default-message"
                              class="form-control"
                              placeholder="Write content here!"
                              aria-describedby="basic-icon-default-message2"
                              name="content"
                              rows="10"
                            > <?php echo $content?></textarea>
                            
                          </div>
                        </div>
                        <?php if (isset($errors['ccontent'])) echo $errors['ccontent'] ?>
                          <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-message">Profile Image</label>
                          <div class="col-sm-10">
                          <input
                              type="file"
                              name="cimage"
                              id="basic-default-phone"
                              class="form-control phone-mask"
                              placeholder="******"
                            />
                            <?php if (isset($errors['image_error2'])) echo $errors['image_error2'] ?>
                            <?php if (isset($errors['image_error'])) echo $errors['image_error'] ; ?>
                            
                          </div>
                        </div>
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-company">Specialization</label>
                          <div class="col-sm-10">
                            <select class="form-control" name="specialization_id" >
                                        <?php    
                                    $sql="select * from specialization" ;
                                    $stm = $con->prepare($sql);
                                    $stm->execute();
                                    foreach ($stm->fetchAll() as $row) {
                                        ?>
                                        <option value=<?php echo $row['id'] ?>
                                        <?php  
                                            if($row['id']==$special)
                                            {
                                              echo "selected";
                                            }
                                        ?>
                                        ><?php echo  $row['name'] ?>
                                        </option>
                                        <?php
                                    } ?>
                                    </select>
                          </div>
                          </div>
                          <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-company">Instructor</label>
                          <div class="col-sm-10">
                            <select class="form-control" name="teacher_id" >
                                        <?php    
                                    $sql="select * from teacher" ;
                                    $stm = $con->prepare($sql);
                                    $stm->execute();
                                    foreach ($stm->fetchAll() as $row) {
                                        ?>
                                        <option value=<?php echo $row['id'] ?>
                                        <?php  
                                            if($row['id']==$teacher_id)
                                            {
                                              echo "selected";
                                            }
                                        ?>
                                        ><?php echo  $row['name'] ?>
                                        </option>
                                        <?php
                                    } ?>
                                    </select>
                          </div>
                          </div>
                        <div class="row justify-content-center">
                          <div class="col-sm-10">
                            <button type="submit" name="editcourse" class="btn btn-primary">Send</button>
                            <button type="reset" class="btn btn-primary" >Cancel</button>
                          </div>
                        </div>
                      </form>
                      <?php } } } ?>
                    </div>
                  </div>
                </div>
             </div>
             </div>
            <!-- / Content -->
            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                <div class="mb-2 mb-md-0">
                  ©
                  <script>
                    document.write(new Date().getFullYear());
                  </script>
                  , made with ❤️ by
                  <a href="https://themeselection.com" target="_blank" class="footer-link fw-bolder">ThemeSelection</a>
                </div>
                <div>
                  <a href="https://themeselection.com/license/" class="footer-link me-4" target="_blank">License</a>
                  <a href="https://themeselection.com/" target="_blank" class="footer-link me-4">More Themes</a>

                  <a
                    href="https://themeselection.com/demo/sneat-bootstrap-html-admin-template/documentation/"
                    target="_blank"
                    class="footer-link me-4"
                    >Documentation</a
                  >

                  <a
                    href="https://github.com/themeselection/sneat-html-admin-template-free/issues"
                    target="_blank"
                    class="footer-link me-4"
                    >Support</a
                  >
                </div>
              </div>
            </footer>
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

<script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="../assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../assets/js/dashboards-analytics.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <?php
    }
    else {
      header("location:admin_login.php");
    }
  ?>
  </body>
</html>