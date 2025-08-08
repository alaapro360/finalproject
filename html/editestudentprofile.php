<?php
session_start();
if(isset($_SESSION['student_info']))
{
  require('../include/dbconnect.php');



?>
<?php
if (isset($_POST['editestudent'])) {
                $id=$_SESSION['student_info']['id'];
                $aname = trim($_POST['aname']);
                $aemail = trim(($_POST['aemail']));
                $apassword=trim(($_POST['apassword']));
                $hashpass=password_hash($apassword,PASSWORD_BCRYPT);
                $aimage=$_FILES['aimage'];
                $image_name= $aimage['name'];
                $image_type= $aimage['type'];
                $image_tmp= $aimage['tmp_name'];
                $errors = array();
                $extensions=array('jpg','gif','png');
                 $file_explode=explode('.',$image_name);
                 $file_extension=strtolower(end($file_explode));
                if(!isset($aimage) )
                {
                    if(!in_array($file_extension,$extensions))
                    {
                    $errors['image_error'] = "<div style='color:red'>file extensions is Not Vaild</div>";
                    }
                }
                //echo strpos($aemail,'@');
                if(strpos($aemail,'@')<0)
                {
                    $errors['aemail_empty'] = "<div style='color:red'>Wrong email</div>";
                }
                if (empty($aemail)) {
                    $errors['aemail'] = "<div style='color:red'>Enter email of admin</div>";
                }
                if (empty($aname)) {
                    $errors['aname'] = "<div style='color:red'>Enter Name of teacher</div>";
                } 
               if (is_numeric($aname)) {
                    $errors['anameNumber'] = "<div style='color:red'>teacher name must be string</div>";
                }
                if(strlen($apassword)<4)
                {
                    $errors['apassword'] = "<div style='color:red'>password lengthmust be greater than 4</div>";
                }
               // print_r($errors);
               // echo isset($aimage);
                if (empty($errors)) {
                    if ( move_uploaded_file($image_tmp, "../upload/".$image_name)) {
                    $sql = "update student set  user_name=? ,email=? ,password=?,image=? where id=? ";//,image=? 
                    $stm = $con->prepare($sql);
                    $stm->execute(array($aname, $aemail,$hashpass,$image_name,$id));//,$image_name
                    if ($stm->rowCount()==1) {
                      //  echo "<div class='alert alert-success'>profile updated</div> ";
                       echo 
                       "<script>
                       window.open('student_profile.php','_self')
                         </script> 
                        ";
                    } else {
                        echo "<div class='alert alert-danger'>Data not Updated </div>";
                    }
                }
            }
            }

?>
    <?php
    }
    else {
      header("location:sstudent_login.php");
    }
  ?>