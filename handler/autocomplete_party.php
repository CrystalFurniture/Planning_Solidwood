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
 $sql="SELECT party_name FROM party_name_tbl WHERE party_name LIKE '%$my_data%' ORDER BY party_name";
 $result=$mysqli->query($sql) or die(mysqli_error());
 //$result = mysqli_query($mysqli,$sql) or die(mysqli_error());

 if($result)
 {
  while($row=mysqli_fetch_array($result))
  {
   echo $row['party_name']."\n";
  }
 }
?>