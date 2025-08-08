<?php
session_start();
if(isset($_SESSION['teacher_info']))
{
  require('../admin/html/dbconnect.php');



?>
<?php  

                                    $t_id=$_SESSION['teacher_info']['id'];
                                    $sql="select * from course where teacher_id=?" ;
                                    $stm = $con->prepare($sql);
                                    $stm->execute(array($t_id));
                                    foreach ($stm->fetchAll() as $row) {
                                       print_r($row);
                                    }
                            ?>

                            
    <?php
    }
    else {
      header("location:teacher_login.php");
    }
  ?>