<?php

 include('conn.php');
  include("includes/session.php"); 
 
		$id = $_GET['id'];
		$status = $_GET['status'];
		if($status == '0'){

		$queryStatus1 = mysqli_query($conn,"UPDATE tbl_revise SET mb_cnc='1' WHERE pln_id='".$id."'");	
		$msg	=	base64_encode(serialize("Plan Assign To Multi Boring sucessfully!"));			
		echo ("<script language='JavaScript'>
         window.location.href='MB-CNC-Revise.php?sucmsg=$msg';
       </script>");

	   }else{

		$queryStatus1 = mysqli_query($conn,"UPDATE tbl_revise SET mb_cnc='0' WHERE pln_id='".$id."'");	
		$msg	=	base64_encode(serialize("Plan Assign To CNC sucessfully!"));			
		echo ("<script language='JavaScript'>
         window.location.href='MB-CNC-Revise.php?sucmsg=$msg';
       </script>");

		}
?>