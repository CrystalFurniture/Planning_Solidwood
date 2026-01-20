<?php 
//error_reporting(0);
 date_default_timezone_set("Asia/Kolkata");
include_once('../conn.php');
	$db= new DbConnect();
	$mysqli=$db->getDbConnection();

	//$cust_id=1;
	if ($mysqli->connect_errno) {
    	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
		$mysqli->connect_error;
	}

$id = $_POST['id'];
$prod_color = $mysqli -> real_escape_string($_POST['prod_color']);
$part_id=$mysqli -> real_escape_string($_POST['part_id']);
$sub_assembly = $mysqli -> real_escape_string($_POST['sub_assembly']);
$description = $mysqli -> real_escape_string($_POST['description']);
$copies = $mysqli -> real_escape_string($_POST['copies']);
$thick = $mysqli -> real_escape_string($_POST['thick']);
$width = $mysqli -> real_escape_string($_POST['width']);

$prod_length = $mysqli -> real_escape_string($_POST['prod_length']);
$material_type = $mysqli -> real_escape_string($_POST['material_type']);
$material_name = $mysqli -> real_escape_string($_POST['material_name']);
$can_rotate = $mysqli -> real_escape_string($_POST['can_rotate']);
$banding = $mysqli -> real_escape_string($_POST['banding']);

//echo $prod_length;

$result = $mysqli->query("SELECT pn.prod_name,pd.prod_item_desc FROM product_details pd INNER JOIN product_name pn 
	ON pn.prod_id = pd.prod_detail_id WHERE pd.id ='$id'");
$row=$result->fetch_array();
print_r($row);
$product_name = $row['prod_name'];
$item_name = $row['prod_item_desc'];

/*$result = $mysqli->query("SELECT prod_name FROM product_name WHERE 
	prod_id ='$row[prod_detail_id]'");
$row1=$result->fetch_array();
*/
$stmt = $mysqli->prepare("UPDATE product_details SET prod_colour=?,prod_part_id=?,prod_sub_assembly=?,
prod_description=?,prod_copies=?,prod_thick=?,prod_width=?,prod_length=?,prod_material_type=?,prod_material_name=?,prod_can_rotate=?,prod_banding=? 
	WHERE id=?");
$stmt->bind_param("ssssssssssssi",$prod_color,$part_id,$sub_assembly,$description,$copies,$thick,$width,
	$prod_length,$material_type,$material_name,$can_rotate,$banding,$id);
$output= $stmt->execute();
if ($output) {

$file = 'log_update.txt';

$current = file_get_contents($file);
$current .= "<tr><td> "." ".date("d/m/Y g:i a")."</td><td>$product_name</td><td>$item_name</td><td>$prod_color</td><td> $part_id </td><td> $sub_assembly</td><td> $description</td><td> $copies</td><td> $thick</td><td> $width</td><td> $prod_length</td><td>  $material_type</td><td> $material_name</td><td> $can_rotate</td><td> $banding </td></tr>"; 
file_put_contents($file, $current);
}


echo $output;


 ?>