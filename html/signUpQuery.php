<?php
	session_start();
	require('dbconnect.php');
  echo 'done1';
  // if(empty($_POST['signup']))
  // {
  //   echo 'error';
  // }
	if(ISSET($_POST['signUp']))
  {
		echo 'done2';
		if($_POST['name'] != "" || $_POST['user_name'] != "" || $_POST['password'] != ""){
			try{
        echo 'done3';
				$name = $_POST['name'];
				$username = $_POST['user_name'];
				$email = $_POST['email'];
				// md5 encrypted
				// $password = md5($_POST['password']);
				$password = $_POST['pass'];
				$image = $_FILES['simage'];
				$image_name= $image['name'];
				$image_type= $image['type'];
				$image_tmp= $image['tmp_name'];
				$con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql="INSERT INTO student (name,user_name,password,email)
        VALUES  (?,?,?,?)";
       
       $stm = $con->prepare($sql);
       $stm->execute(array($name ,$username,$password,$email));
			}catch(PDOException $e){
				echo $e->getMessage();
			}
			$_SESSION['message']=array("text"=>"User successfully created.","alert"=>"info");
			$con= null;
			header('location:profile.php');
		}else{
			echo "
				<script>alert('Please fill up the required field!')</script>
				<script>window.location = 'signUp.php'</script>
			";
		}
	}
?>