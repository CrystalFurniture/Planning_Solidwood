<?php 
include_once('delete_filename_dbHandlerMysqli.php');
$plan_file_name = $_POST['plan_file_name'];

$dbHan = new dbHandlerMysqli();
$data =  $dbHan->setPlanFile_binding_list($plan_file_name);
	
	if ($data) {
		echo "update Successfully ." ;
	}else{
		echo "update failed ." ;
	}







 ?>