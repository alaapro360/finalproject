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
    
  <div class="page-hero bg-image overlay-dark" style="background-image: url(../assets/img/e/ba1.jpg);">
    <div class="hero-section">
      <div class="container text-center wow zoomIn">
        <span class="subhead">Let's make your life happier</span>
        <h1 class="display-4">Online Studying</h1>
        <a href="#" class="btn btn-primary">Sign Up</a>
      </div>
    </div>
  </div>
    <div class="container f">
        <div class="row text-center">
            <div class="col lg-6 foor">
                <div class="title">
                    Sign Up 
                </div>
                <form class="form" action="signUpQuery.php" method="POST">
                <label>Name</label>
                <input class="inputs" type="text" name="name" >
                <label>UserName</label>
                <input class="inputs" type="text" name="user_name" >
                <label>Email</label>
                <input class="inputs" type="email" name="email" >
                <label>Password</label>
                <input class="inputs" type="password" name="pass" >
                <div class="form-group">
               <label>Profile image</label>
              <input type="file" placeholder="Please Enter your Name " class="form-control" name="simage" />
                                    </div>

                <!-- <input class="inputs btn-primary" type="button" name="signUp" value="Submit"> -->
                <button class="btn btn-primary form-control" name="signUp">signUp</button>
              </form>
                <p>Already have an account
                    <a href="login.php" >
                        Login here
                    </a>
                </p>

            </div>

        </div>
    </div>
    <?php
    include('../include/footer.php' );
   ?>
</body>
</html>