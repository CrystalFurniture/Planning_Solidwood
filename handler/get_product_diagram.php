<?php 
include_once('../conn.php');
	$db= new DbConnect();
	$mysqli=$db->getDbConnection();

	//$cust_id=1;
	if ($mysqli->connect_errno) {
    	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
		$mysqli->connect_error;
	}

	if (isset($_POST['prod_name'])) {
		
	//header("location:http://google.co.in")
		$prod_name = $_POST['prod_name'];

	$sql1 ="SELECT * FROM product_name WHERE prod_name = '$prod_name'";
	$smt1=$mysqli->query($sql1);
	if ($row = $smt1->fetch_object()) {
	echo $row->product_pdf_img;	
	}
	
	}
	

	if (isset($_POST['prod_item_id'])) {
		$prod_id = $_POST['prod_item_id'];

		$sql1 ="SELECT prod_pdf_img FROM product_details WHERE id ='$prod_id'";
	$smt1=$mysqli->query($sql1);
	if ($row = $smt1->fetch_object()) {
	echo $row->prod_pdf_img;	
	}
	
	}
	
 ?>