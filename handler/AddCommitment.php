<?php
        include_once('../conn.php');
$conn = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);

	$id = $_POST['id'];
	$date = $_POST['date'];
	
	error_reporting(0);
	

		$sql = mysqli_query($conn, "Update `plan_tbl` SET commitmentDate = '".$date."' WHERE plan_id = '".$id."'");
		
echo $id . ' --- '. $date;
