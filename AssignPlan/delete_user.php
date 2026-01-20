<?php

 include('conn.php');
  include("includes/session.php"); 

		$id = $_GET['id'];
		
			$sql="Select * from tbl_assign where user_id =" .$id;

			$result=mysqli_query($connect,$sql);
			$rowcount=mysqli_num_rows($result);
				
			if($rowcount > 0) {

				$msg	=	base64_encode(serialize("User have assigned task, User Cannot Be Deleted!"));			
				echo ("<script language='JavaScript'>
				 window.location.href='users.php?infomsg=$msg';
			   </script>");

			}
			else{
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
	
	}

			
			
?>