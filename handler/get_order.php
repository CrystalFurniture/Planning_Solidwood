<?php 
include_once('../conn.php');
 $servername = HOST_NAME;
$username = USER_NAME;
$password = PASSWORD;
$dbname =  DB_NAME;
// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$party_name = $_POST['party_name'];
echo $party_name;

$query ="SELECT * FROM party_name_tbl where party_name ='".$party_name."'";
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_array($result)) {
	$id = $row['party_id'];
echo $id;	
}

	echo '<select id="order_num">';
	$sql ="SELECT * FROM sale_order_tbl where party_id =".$id;
	$result1 = mysqli_query($conn, $sql);
	while ($row1 = mysqli_fetch_array($result1)){
		
		echo "<option value=".$row1['order_num'].">".$row1['order_num']. " Order No</option>";
		
	}
	
echo "</select>";
	

?>