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
              <h4 class="fw-bold py-3 mb-4">Add new Student</h4>
              <?php if(isset($_POST['submitstudent'])) 
                        { 
                           
                           $sname =trim($_POST['sname']);
                           $suname =trim($_POST['suname']);
                           $semail =trim($_POST['semail']);
                           $spass =trim($_POST['spassword']);
                           $hashpass=password_hash($spass,PASSWORD_BCRYPT);
                        //    $image = $_FILES['simage'];
                        //    $image_name= $image['name'];
                        //    $image_type= $image['type'];
                        //    $image_tmp= $image['tmp_name'];
                        //    $errors=array();
                        //    $extensions=array('jpg','gif','png');
                        //    $file_explode=explode('.',$image_name);
                        //    $file_extension=strtolower(end($file_explode));
                        //     if(!in_array($file_extension,$extensions))
                        //     {
                        //       $errors['image_error'] = "<div style='color:red'>file extensions is Not Vaild</div>";
                        //     }
                        if (empty($suname)) {
                            $errors['suname'] = "<div style='color:red'>Enter UerName of student</div>";
                        }
                        if (empty($sname)) {
                            $errors['sname'] = "<div style='color:red'>Enter Name of student</div>";
                        } 

                        elseif (is_numeric($sname)) {
                            $errors['snameNumber'] = "<div style='color:red'>student name must be string</div>";
                        }
                        else {
                            
                        } 
                        $stmm=$con->prepare('select * from student where email=?');
                        $stmm->execute(array($semail));
                        if($stmm->rowCount())
                        {
                          $errors['semail'] = "<div style='color:red'>Email already exists</div>";
                        }
                            if(empty($errors)){
                                // if (move_uploaded_file($image_tmp, "../upload/".$image_name))
                                //  {
                                    $sql="INSERT INTO student (name,user_name,password,email)#image,
                                     VALUES  (?,?,?,?)";#,?
                                    $stm = $con->prepare($sql);
                                    $stm->execute(array($sname ,$suname,$hashpass,$semail));#,$image_name 
                                    if ($stm->rowCount()) {
                                        echo "<div class='alert alert-success'>Row Inserted</div>" ;
                                    } else {
                                        echo "<div class='alert alert-danger'>Row Not Inserted</div>" ;
                                    }
                                // }
                                // else 
                                // {
                                //     echo "<div class='alert alert-danger'>Not upload file</div>";
                                // }
                            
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
                            <input type="text" class="form-control" id="basic-default-name" placeholder="Enter Name Here" name="sname"/>
                            <?php if (isset($errors['sname'])) echo $errors['sname'] ?>
                            <?php if (isset($errors['snameNumber'])) echo $errors['snameNumber'] ?>
                          </div>
                        </div>
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-company">User Name</label>
                          <div class="col-sm-10">
                            <input
                              type="text"
                              class="form-control"
                              id="basic-default-company"
                              placeholder="Enter User Name"
                              name="suname"
                            />
                            <?php if (isset($errors['suname'])) echo $errors['suname'] ?>
                          </div>
                        </div>
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-email">Email</label>
                          <div class="col-sm-10">
                            <div class="input-group input-group-merge">
                              <input
                                type="email"
                                id="basic-default-email"
                                class="form-control"
                                placeholder="email@email.com"
                                aria-label="john.doe"
                                aria-describedby="basic-default-email2"
                                name="semail"
                              />
                              <div>
                              <?php if (isset($errors['semail'] )) echo $errors['semail'] ?>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-phone">Password</label>
                          <div class="col-sm-10">
                            <input
                              type="password"
                              name="spassword"
                              id="basic-default-phone"
                              class="form-control phone-mask"
                              placeholder="******"
                            />
                          </div>
                        </div>
                        <!-- <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-message">Profile Image</label>
                          <div class="col-sm-10">
                          <input
                              type="file"
                              name="simage"
                              id="basic-default-phone"
                              class="form-control phone-mask"
                              placeholder="******"
                            />
                          </div>
                        </div> -->
                        <div class="row justify-content-center">
                          <div class="col-sm-10">
                            <button type="submit" name="submitstudent" class="btn btn-primary">Send</button>
                            <button type="reset" class="btn btn-primary" >Cancel</button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
             </div>
             <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4"> View Student</h4>
              <?php
                if(isset($_GET['action'],$_GET['id']))
                {
                    
                    $id=$_GET['id'];
                    switch ($_GET['action']) {
                        case 'delete':
                            $stm = $con->prepare("delete from student where id=:sid");
                            $stm->execute(array("sid"=>$id));
                            if ($stm->rowCount()==1)
                             {
                                echo "<div class='alert alert-success'>One Row deleted</div> ";
                             }
                            break;
                        case 'active':
                          $stm = $con->prepare("select * from student where id=:sid");
                          $stm->execute(array("sid"=>$id));
                          if ($stm->rowCount()) 
                          {
                            $data=$stm->fetch();
                            $state=$data['active'];
                            $state=1-$state;
                            $sql = "update student set active=? where id=? ";//,image=? 
                            $stm = $con->prepare($sql);
                            $stm->execute(array($state,$id));//,$image_name
                            if ($stm->rowCount()) {
                                echo "<div class='alert alert-success'>Student activated</div> ";
                               echo 
                               "<script>
                               window.open('addstudent.php','_self')
                                 </script> 
                                ";
                            } else {
                                echo "<div class='alert alert-danger'>Student is not activated</div>";
                            }
                          }
                            break;
                        default:
                            echo 'other';
                            break;
                    }
                }
                    // $stm = $con->prepare("select * from student where id=:sid");
                    // $stm->execute(array("sid"=>$id));
                    // if ($stm->rowCount()) {

            ?>
              <!-- Basic Bootstrap Table -->
              <div class="card">
                <h5 class="card-header">Student Table</h5>
                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>UserName</th>
                        <th>Email</th>
                        <th>Image</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                    <?php
                                        $sql="select * from student" ;
                                        $stm = $con->prepare($sql);
                                        $stm->execute();

                                        if($stm->rowCount())
                                        {
                                            foreach ($stm->fetchAll() as $row) {
                                                ?>
                      <tr>
                        <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong><?php echo $row['id'];  ?></strong></td>
                        <td><?php echo $row['name'];  ?></td>
                        <td><?php echo $row['user_name'];  ?></td>
                        <td><?php echo $row['email'];  ?></td>
                        <td                              
                             data-bs-toggle="tooltip"
                              data-popup="tooltip-custom"
                              data-bs-placement="top"
>
                        <img src="../upload/<?php echo $row['image'] ?>" alt="not yet" class="rounded-circle" width="60px" />
                        </td>
                        <?php
                            switch ($row['active']) 
                            {
                                case 0:
                                   $dis="<span class='badge bg-label-primary me-1'>inactive</span>";
                                    break;
                                case 1:
                                    $dis="<span class='badge bg-success me-1'>active</span>";
                                    break;
                                default:
                                $dis="<span class='badge bg-label-danger me-1'>not specified</span>";
                                break;   
                            }

                        ?>  
                        <td><a href="?action=active&id=<?php echo $row['id'];  ?>" ><?php echo $dis ?></a></td>
                        <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="editestudent.php?action=edit&id=<?php echo $row['id'];  ?>" 
                                ><i class="bx bx-edit-alt me-1"></i> Edit</a
                              >

                             <a class="dropdown-item"  href="?action=delete&id=<?php echo $row['id'];  ?>" id="delete" 
                             onclick="return confirm('Are you sure!')"
                                ><i class="bx bx-trash me-1"></i> Delete</a>

                                
                            </div>
                          </div>
                        </td>
                      </tr>
                      <?php
                                            }}  ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <!--/ Basic Bootstrap Table -->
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
    <!-- <script>
      $('#delete').click(function(){
            return confirm('Are you sure!');
      });
    </script> -->
    <!-- Vendors JS -->
    <script src="../assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../assets/js/dashboards-analytics.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <!-- <script async defer src="https://buttons.github.io/buttons.js"></script> -->
    <?php
    }
    else {
      header("location:admin_login.php");
    }
  ?>
</body>
</html>