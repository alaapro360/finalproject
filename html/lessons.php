<?php
include('../include/header .php');
//include('../db/conection.php');
?>
 <?php
 session_start();
if(isset($_SESSION['student_info']))
{
  ///require('../admin/html/dbconnect.php');

require('../db/conection.php');

?>
<!DOCTYPE html>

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
        <h1 class="font-weight-normal">lessons</h1>
      </div> <!-- .container -->
    </div> <!-- .banner-section -->
  </div> <!-- .page-banner -->

    <div class="container mt-5">
    <div class="row d-flex justify-content-center align-items-center">
        <div class="col-md-6">
            <div id="regForm">
                <?php
                if(isset($_GET['id']) )
                {
                    $id_c=$_GET['id'];
                 $s = $con->prepare("select * from course where id=:catid");
                 $s->execute(array("catid"=>$id_c));
                 if ($s->rowCount()) {
                    foreach($s->fetchAll() as $row )
                    {
                 
           $name=$row['name'];
           $id_c=$row['id'];
                 
                 
                 ?>
                
                <h1 id="all1"> <?php echo $name?></h1>
                <?php }}}?>
<?php
    if(isset($_GET['id']) )
    {
        $id=$_GET['id'];
     $stm = $con->prepare("select * from lessons where course_id=:catid");
     $stm->execute(array("catid"=>$id));

 if($stm ->rowcount())
 {

foreach($stm ->fetchAll() as $row)
{

   
    $cont=$row['content'];
    $name=$row['name'];
    $l_id=$row['id'];

   


?>
                 <span class="step"></span>  

                 <div class="tab"  data-id="<?php echo  $l_id?>">
                  <h3>  <p><?php echo $name?>  </p> </h3>
              
                    <p><?php echo $cont?>  </p>

                </div>
                
                <?php } }}?>
                <!-- <div class="tab">
                    <p><input placeholder="First Name" oninput="this.className = ''" name="first"></p>
                    <p><input placeholder="Last Name" oninput="this.className = ''" name="last"></p>
                    <p><input placeholder="Email" oninput="this.className = ''" name="email"></p>
                    <p><input placeholder="Phone" oninput="this.className = ''" name="phone"></p>
                    <p><input placeholder="Street Address" oninput="this.className = ''" name="address"></p>
                    <p><input placeholder="City" oninput="this.className = ''" name="city"></p>
                    <p><input placeholder="State" oninput="this.className = ''" name="state"></p>
                    <p><input placeholder="Country" oninput="this.className = ''" name="country"></p>

                </div>
                <div class="tab">
                    <p><input placeholder="First Name" oninput="this.className = ''" name="first"></p>
                    <p><input placeholder="Last Name" oninput="this.className = ''" name="last"></p>


                </div>
                <div class="tab">
                    <p><input placeholder="Credit Card #" oninput="this.className = ''" name="email"></p>
                    <p>Exp Month
                        <select id="month">
    <option value="1">January</option>
    <option value="2">February</option>
    <option value="3">March</option>
    <option value="4">April</option>
    <option value="5">May</option>
    <option value="6">June</option>
    <option value="7">July</option>
    <option value="8">August</option>
    <option value="9">September</option>
    <option value="10">October</option>
    <option value="11">November</option>
    <option value="12">December</option>
</select></p>
                    <p>Exp Year
                        <select id="year">
    <option value="2021">2021</option>
    <option value="2022">2022</option>
    <option value="2023">2023</option>
    <option value="2024">2024</option>
</select></p>

                    <p><input placeholder="CVV" oninput="this.className = ''" name="phone"></p>
                </div> -->

                <div class="thanks-message text-center" id="all3"> <img src="https://i.imgur.com/O18mJ1K.png" width="100" class="mb-4">
                    <h3>Thanks for your Donation!</h3> <span>Your donation has been entered! We will contact you shortly!</span>
                </div>
                <div class="d-flex justify-content-around" style="overflow:auto;" id="nextprevious">
                    <!-- <div style="float:right;">  -->
                        <input id="fid" type="hidden" value="<?php echo $id_c ?>">
                    <button class="btn btn-outline-info "  type="button" id="prevBtn" onclick="nextPrev(-1)" >Previous</button> 
                    <button class="btn btn-outline-primary" type="button" id="nextBtn" onclick="nextPrev(1)"  >Next</button> 
                <!-- </div> -->
                </div>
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
    else{
        header("location:sstudent_login.php");
    }
    
    ?>
    <?php
    include('../include/footer.php');
    ?>
</body>

</html>