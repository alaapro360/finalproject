<!-- <?php
	// session_start();
	
	// require_once 'dbconnect.php';
	
	// if(ISSET($_POST['login'])){
	// 	if($_POST['email'] != "" && $_POST['password'] != ""){
	// 		$email = $_POST['email'];
	// 		// md5 encrypted
	// 		// $password = md5($_POST['password']);
	// 		$password = $_POST['password'];
	// 		$sql = "SELECT * FROM student WHERE email=? AND password=? ";
	// 		$query = $con->prepare($sql);
	// 		$query->execute(array($email,$password));
	// 		$row = $query->rowCount();
	// 		$fetch = $query->fetch();
	// 		if($row > 0) {
	// 			$_SESSION['user'] = $fetch['id'];
	// 			header("location:profile.php");
	// 		} else{
	// 			echo "
	// 			<script>alert('Invalid username or password')</script>
	// 			<script>window.location = 'login.php'</script>
	// 			";
	// 		}
	// 	}else{
	// 		echo "
	// 			<script>alert('Please complete the required field!')</script>
	// 			<script>window.location = 'login.php'</script>
	// 		";
	// 	}
	//}
?> -->