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
			
			$sql="DELETE FROM users where id =" .$id;

			$result=mysqli_query($connect,$sql);
				
			if($result) {

				$msg	=	base64_encode(serialize("User Deleted Sucessfully"));			
				echo ("<script language='JavaScript'>
				 window.location.href='users.php?infomsg=$msg';
			   </script>");

			}
			else{
				$msg	=	base64_encode(serialize("Something Went Wrong!"));			
				echo ("<script language='JavaScript'>
				 window.location.href='users.php?sucmsg=$msg';
			   </script>");
	
			}
?>