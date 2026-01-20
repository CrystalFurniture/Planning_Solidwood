<?php

include_once('../conn.php');
	$db= new DbConnect();
	$mysqli=$db->getDbConnection();

	//$cust_id=1;
	if ($mysqli->connect_errno) {
    	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
		$mysqli->connect_error;
	}

 $q=$_GET['q'];
 //$my_data=mysql_real_escape_string($q);
$my_data = $mysqli->real_escape_string($q);

//  $mysqli=mysqli_connect('localhost','root','','csv_db') or die("Database Error");
 $sql="SELECT product_color FROM product_color_tbl WHERE product_color LIKE '%$my_data%' And product_color != '-' ORDER BY product_color";
 $result=$mysqli->query($sql) or die(mysqli_error());
 //$result = mysqli_query($mysqli,$sql) or die(mysqli_error());

 if($result)
 {
  while($row=mysqli_fetch_array($result))
  {
   echo $row['product_color']."\n";
  }
 }
?>