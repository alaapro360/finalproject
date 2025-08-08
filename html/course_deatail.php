<style>
 .title {
    font-size: 21px;
    border: none;
    cursor: pointer;
    margin-top: 40px;
    border-bottom: 1px solid #eeeeee;
    position: relative;
    padding-bottom: 10px;
    margin-bottom: 22px;}
    

body {
    color: #0062cc;
    font-family: "Roboto", sans-serif;
    font-size: 14px;
    font-weight: 300;
    line-height: 1.625em;
}
 .title:after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -1px;
    height: 1px;
    width: 74px;
    background: #0062cc;
}
 .course-list li .btn {
    background: #0062cc;
    color: #0062cc;
    box-shadow: none;
    font-size: 12px;
    height: 32px;
    line-height: 32px;
    padding: 0 20px;
}
.btn:not(:disabled):not(.disabled) {
    cursor: pointer;
}
::selection {
    background-color: #0062cc;
    color: #fff;
}

</style>
  <!-- Back to top button -->
  <?php
 include('../include/header .php');
 //include('../db/conection.php');
 ?>
 <?php
 session_start();

  ///require('../admin/html/dbconnect.php');

require('../db/conection.php');

?>
 
 
 <?php  
         //Starting PHP session
      
     
        // print("Session Id: ".$sid);
         if(isset($_GET['id']) )
         {

             $id=$_GET['id'];
            }

 ?>
 
<body>
    
 
<div class="page-banner overlay-dark bg-image" style="background-image: url(../assets/img/e/ba1.jpg);">
    <div class="banner-section">
      <div class="container text-center wow fadeInUp">
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb breadcrumb-dark bg-transparent justify-content-center py-0 mb-2">
            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">course_detial</li>
          </ol>
        </nav>
        <h1 class="font-weight-normal">course_detial</h1>
      </div> <!-- .container -->
    </div> <!-- .banner-section -->
  </div> <!-- .page-banner -->

    <!-- ================ start banner Area ================= -->
    
    <!-- ================ End banner Area ================= -->

    <!--================ Start Course Details Area =================-->
    <section class="course-details-area section-gap">
        <div class="container">
            <div class="row">
                <?php
            if(isset($_GET['id']) )
                            {
                                $id=$_GET['id'];
                             $stm = $con->prepare("select * from course where id=:catid");
                             $stm->execute(array("catid"=>$id));
                             if ($stm->rowCount()) {
                                foreach($stm->fetchAll() as $row )
                                {
                                $name=$row['name'];
                                $image=$row['image'];
                                $content=$row['content'];
                                $id=$row['id'];
                                $des=$row['description'];



                                ?>
                <div class="col-lg-8 course-details-left">
                    <div class=" main-image p-1 mt-1 text-center">
                    <td><img src="../admin/upload/<?php echo $image ?>"  width="350px" height="200"></td>
                    </div>
                    <div class="content-wrapper">
                        <h4 class="title">Objectives</h4>
                        <div class="content"><?php echo  $content?>
                            
                            <br>
                            <br>
                        
                        </div>

                        <h4 class="title">Eligibility</h4>
                        <div class="content">
                        <?php echo  $content?>
                            <br>
                            <br>
                           
                        </div>
                        <?php }}}?>

                        <h4 class="title">Course Outline</h4>
                        <div class="content">
                        <?php

                             $stm = $con->prepare("select name from lessons where course_id=:catid");
                             $stm->execute(array("catid"=>$id));
                             if ($stm->rowCount()) {
                                foreach($stm->fetchAll() as $row )
                                {
                                $name=$row['name'];
                            
                                ?>
                            <ul class="course-list">
                        
                                <li class="justify-content-between d-flex">
                                    <p><?php echo $name?></p>
                                </li>
                               
                               

                            </ul>
<?php }}?>

<?php

                            if (isset($_POST['submit'])) {
                                $s_id = trim($_POST['s_id']);
                                $c_id = trim(($_POST['c_id']));
                                $progress = trim(($_POST['progress']));
                              
                                    $sql = "insert into course_taken_by_student (s_id,c_id,progress) values (?,?,?) ";
                                    $stm = $con->prepare($sql);
                                    $stm->execute(array($s_id, $c_id,$progress));
                                    // print("asdasdasd");

                                    if ($stm->rowCount()) {

                                        // echo "<div class='alert alert-success'>One Row Inserted </div>";
                                        // $ur='location:../lessons.php?id='.$id;
                                        // header($ur);
                                        echo("<script>location.href ='lessons.php?id=$id';</script>");

                                        // header("location:../index.php");

                                        //  header('Location:../lessons.php');

                                    } else {
                                        echo "<div class='alert alert-danger'>One Row  not Inserted </div>";
                                    }
                                
                            }
                        
                            ?>
                            <?php
                                                  if(isset($_SESSION['student_info']))
                                                  $st_id=$_SESSION['student_info']['id'];
                                     
                                    //  print_r($st_id);
                                                                 
                                                                 ?>

                            
                            <form role="form" method="post">
                                <input type="hidden" value="<?php echo $st_id?>" name="s_id" />
                                <input type="hidden" value="<?php echo $id?>" name="c_id" />
                                <input type="hidden" value="Start Course" name="progress" />
                                <?php if(isset($_SESSION['student_info']))
                                                {   ?>
                            <center class="detials">
                            <button name="submit" type="submit" class="btn btn-outline-info ml-lg-3"  href="lessons.php?id=<?php echo $id?>">
                            Get Course
                        </button>

                            </center>
                            </form>
                            <?php
    
                            }
                            else{
?>                            <center>    <span >  <a class="btn btn-outline-info" href="sstudent_login.php"> Goto login</a></span></center>
                        <?php }?>
                            </div>

                        </div>
                    </div>
                </div>


                 
                                            
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
   
    </body>
  <?php
  include('../include/footer.php' );
 ?>

    <!--================ End Course Details Area =================-->