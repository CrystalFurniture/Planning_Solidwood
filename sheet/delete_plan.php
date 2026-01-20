<?php

 include("includes/variables.php"); 
		$queryStatus1 = mysqli_query($connect,"DELETE FROM tbl_plan where plan_id=".$_GET['id']);	
	$msg	=	base64_encode(serialize("Plan deleted sucessfully!"));			
		echo ("<script language='JavaScript'>
         window.location.href='plans.php?sucmsg=$msg';
       </script>");
?>