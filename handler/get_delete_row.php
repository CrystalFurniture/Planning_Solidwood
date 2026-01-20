<?php 
//error_reporting(0);
include_once('../conn.php');
	$db= new DbConnect();
	$mysqli=$db->getDbConnection();

	//$cust_id=1;
	if ($mysqli->connect_errno) {
    	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
		$mysqli->connect_error;
	}

$id = $_POST['prod_id'];


//echo $prod_id;



/*$sql = "DELETE pn,pd FROM product_name pn
INNER JOIN product_details pd ON pn.prod_id = pd.prod_detail_id WHERE pn.prod_id = '$prod_id'";

$result = $mysqli->query($sql);

if ($result == 1) {
*/
	$sql1 = "DELETE pd FROM product_details pd WHERE pd.id = '$id'";
	$result = $mysqli->query($sql1);
	echo "result1 = " . $result;

//}




//echo "$result";


?>