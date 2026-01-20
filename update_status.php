<?php

 include('conn.php');
 
 $servername = HOST_NAME;
$username = USER_NAME;
$password = PASSWORD;
$dbname =  DB_NAME;
// Create connection
$connect = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}
		$id = $_GET['id'];
		if($_GET['status'] == 'Active'){
			
			$sql="Select * from assign_plans where user_id =" .$id;

			$result=mysqli_query($connect,$sql);
			$rowcount=mysqli_num_rows($result);
				
			if($rowcount > 0) {

				$msg	=	base64_encode(serialize("User have assigned task, User Cannot Be Deactivated!"));			
				echo ("<script language='JavaScript'>
				 window.location.href='users.php?infomsg=$msg';
			   </script>");

			}
			else{
			$query = mysqli_query($connect,'UPDATE users SET status="Inactive" where id='.$id);
			
			if($query){
				$msg	=	base64_encode(serialize("Status Updated Successfully!"));			
				echo ("<script language='JavaScript'>
				 window.location.href='users.php?sucmsg=$msg';
			   </script>");
					}
	
			}
	}	
		else if($_GET['status'] == 'Inactive'){
			$query = mysqli_query($connect,'UPDATE users SET status="Active" where id='.$id);
			
			if($query){
				$msg	=	base64_encode(serialize("Status Updated Successfully!"));			
				echo ("<script language='JavaScript'>
				 window.location.href='users.php?sucmsg=$msg';
			   </script>");

				
			}
		}
?>