
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/login.css">
    <link rel="stylesheet" href="../assets/css/theme.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <title>Login</title>

</head>
<body >
     <!-- Back to top button -->
     <?php
include('../include/header .php');
?>
 <?php
include('../db/conection.php');
if(isset($_POST['teacherlogin'])) 
                        { 
                           $temail =trim($_POST['temail']);
                           $tpass=trim($_POST['tpassword']);
                          
                           if(empty( $temail) | empty($tpass))
                           {
                             echo 'Fields are required!';
                           }
                           else 
                           {
                             $query="select * from student where email=:email";
                             $stm=$con->prepare($query);
                             $stm->execute(array("email"=> $temail));
                             if ($stm->rowCount()==1)
                            {
                                  $teacher=$stm->fetch();
                                  // print_r($teacher);
                                  $vpass=password_verify($tpass,$teacher['password']);
                                  if($vpass)
                                  {
                                    $_SESSION['student_info']=$stm->fetch();
                                    // echo  $_SESSION['user_info']['user_name'];
                                    header("location:../index.php");
                                  }
                                  else 
                                  {
                                    echo "<div class='alert alert-danger'> password does not match</div>" ;
                                  }
                            }
                            else
                             {
                              echo "<div class='alert alert-danger'>wrong name or password</div>" ;
                              }
                        }
                      }
              ?>
    <!-- Content -->

    <div class="container">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
          <!-- Register -->
          <div class="card">
            <div class="card-body">
              <!-- Logo -->
              <div class="app-brand justify-content-center">
                <a href="index.html" class="app-brand-link gap-2">
           
                  <span class="app-brand-text demo text-body fw-bolder">E-Learning</span>
                </a>
              </div>
              <!-- /Logo -->
              <h4 class="mb-2">Welcome to E-Learning  zone! 👋</h4>
              <p class="mb-4">Please sign-in to your account and start the adventure</p>

              <form id="formAuthentication" class="mb-3" action="#" method="POST">
                <div class="mb-3">
                  <label for="email" class="form-label">Email or Username</label>
                  <input
                    type="text"
                    class="form-control"
                    id="email"
                    name="temail"
                    placeholder="Enter your email or username"
                    autofocus
                  />
                </div>
                <div class="mb-3 form-password-toggle">
                  <div class="d-flex justify-content-between">
                    <label class="form-label" for="password">Password</label>
                    <a href="auth-forgot-password-basic.html">
                      <small>Forgot Password?</small>
                    </a>
                  </div>
                  <div class="input-group input-group-merge">
                    <input
                      type="password"
                      id="password"
                      class="form-control"
                      name="tpassword"
                      placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                      aria-describedby="password"
                    />
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                  </div>
                </div>
                <div class="mb-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember-me" />
                    <label class="form-check-label" for="remember-me"> Remember Me </label>
                  </div>
                </div>
                <div class="mb-3">
                  <button class="btn btn-primary d-grid w-100" type="submit" name="teacherlogin">Sign in</button>
                </div>
              </form>

              <p class="text-center">
                <span>New on our platform?</span>
                <a href="auth-register-basic.html">
                  <span>Create an account</span>
                </a>
              </p>
            </div>
          </div>
          <!-- /Register -->
        </div>
      </div>
    </div>

    <!-- / Content -->



    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="../admin/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../admin/assets/vendor/libs/popper/popper.js"></script>
    <script src="../admin/assets/vendor/js/bootstrap.js"></script>
    <script src="../admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../admin/assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="../admin/assets/js/main.js"></script>

    <!-- Page JS -->

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <?php
    include('../include/footer.php');
    ?>
</body>
</html>