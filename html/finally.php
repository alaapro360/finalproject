<?php
include('../include/header .php');
//include('../db/conection.php');
?>
<!DOCTYPE html>

<?php
 session_start();
if(isset($_SESSION['student_info']))
{
  ///require('../admin/html/dbconnect.php');


require('../db/conection.php');

?>
<body>



<div class="page-banner overlay-dark bg-image" style="background-image: url(../assets/img/e/ba1.jpg);">
    <div class="banner-section">
      <div class="container text-center wow fadeInUp">
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb breadcrumb-dark bg-transparent justify-content-center py-0 mb-2">
            <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">certficate</li>
          </ol>
        </nav>
        <h1 class="font-weight-normal">certficate</h1>
      </div> <!-- .container -->
    </div> <!-- .banner-section -->
  </div> <!-- .page-banner -->
  <div id="regForm">
  <div class="container mt-5">
    <div class="row d-flex justify-content-center align-items-center">
        <div class="col-md-6">
            
        
                <?php  
                                     $f_id=$_SESSION['student_info']['id'];
                                     $n_id=$_SESSION['student_info']['name'];
                                    // $sql="select * from student where id=?" ;
                                    // $stm = $con->prepare($sql);
                                    // $stm->execute(array($f_id));
                                    // foreach ($stm->fetchAll() as $row) {
                                       //print_r($row);
                                        ?>
                                         <div class="card m-2 p-1">
                                         <div class="card-header text-center">
                                         <h3>Thanks you <?php echo $n_id?> </h3>
                                         <?php
                                       
                                    // } 
                                    ?>

   
            
                
<!--  
    
                <div class="card m-2 p-1">
                <div class="card-header text-center">
                <h3>Thanks you // </h3>  -->

                </div>
                <?php
                if(isset($_GET['id']) )
                {
                  
                    $id=$_GET['id'];
                 $s = $con->prepare("select name from course where id=:catid");
                 $s->execute(array("catid"=>$id));
                 if ($s->rowCount()) {
                    foreach($s->fetchAll() as $row )
                    {
                 
           $c_name=$row['name'];
                 
                 
                 ?>               
                <div class="card-body text-center">
                <span>congrgulation you complete <?php echo $c_name?></span>           
                 </div>
                 <?php }?>
            </div>
            <?php }}?>
          
            
          
            </div>
        </div>
    </div>
</div>
    <!-- <div>
        <div>
            <div class="card">
                <div class="card-header text-center">
                    Title
                </div>
                <div class="card-body text-center">
                    Content
                </div>
            </div>
        </div>
        <div>
            <div class="d-flex justify-content-around">

                <a class="btn btn-outline-primary">
                    Privous
                </a>
                <a class="btn btn-primary   ">
                    Next
                </a>
            </div>
        </div>
    </div> -->
    <?php
    }
    else
    {
        header("location:sstudent_login.php");
    }?>
    <?php
    include('../include/footer.php');
    ?>
</body>

</html>