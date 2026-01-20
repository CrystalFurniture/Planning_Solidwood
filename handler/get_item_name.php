<?php
include_once('../conn.php');
	$db= new DbConnect();
	$mysqli=$db->getDbConnection();

	//$cust_id=1;
	if ($mysqli->connect_errno) {
    	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
		$mysqli->connect_error;
	}

 $q=$_POST['prod_name'];
 //$my_data=mysql_real_escape_string($q);
$my_data = $mysqli->real_escape_string($q);

//  $mysqli=mysqli_connect('localhost','root','','csv_db') or die("Database Error");
 $sql="SELECT prod_item_desc,prod_detail_id FROM product_name pn INNER JOIN product_details pd ON  pd.prod_detail_id = pn.prod_id 
WHERE pn.prod_name = '$q'";
 $result=$mysqli->query($sql) or die(mysqli_error());
 //$result = mysqli_query($mysqli,$sql) or die(mysqli_error());

 if($row=mysqli_fetch_array($result))
 {
 	$id = str_replace(' ', '',$q);

   echo "<span id =\"$id\">" . $row['prod_item_desc'];
  // echo "_".$row['prod_detail_id'];
  
 }
?>

