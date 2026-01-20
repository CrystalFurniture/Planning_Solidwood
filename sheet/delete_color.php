<?php

 include("includes/variables.php"); 
		$queryStatus1 = mysqli_query($connect,"DELETE FROM tbl_color where color_id=".$_GET['id']);	
	$msg	=	base64_encode(serialize("Color Code deleted sucessfully!"));			
		echo ("<script language='JavaScript'>
         window.location.href='colors.php?sucmsg=$msg';
       </script>");
?>