<?php 
if(isset($_POST['party_id']))
{
?>	
<!DOCTYPE html>
<html>
<head>
	<script>
	alert('Here');
</script>
</head>
<body>

<?php
$party_id = $_POST['party_id'];

//include the following 2 files
error_reporting(0);

include_once 'conn.php';
$db = new DbConnect();
$mysqli = $db->getDbConnection();

if ($mysqli->connect_errno) {
    echo 'Failed to connect to MySQL: ('.$mysqli->connect_errno.') '.
        $mysqli->connect_error;
}
		echo"here";

?>

<?php
		$user_query = $mysqli->query("SELECT * FROM sale_order_tbl where party_id =".$party_id);
	echo '<select>	';
	    while($row = $user_query->fetch_assoc())
		{    
				 {
				  echo "<option>".$row['order_num']."</option>";
				 }

		}
	echo '</select>';
	exit;		
}	
?>	
</body>
</html>