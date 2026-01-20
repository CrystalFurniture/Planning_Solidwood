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

$prod_detail_id = $_POST['prod_detail_id'];
$prod_color = $_POST['prod_color'];
/*
$item_name = $_POST['item_name'];
*/
$part_id=$_POST['part_id'];
$sub_assembly = $_POST['sub_assembly'];
$description = $_POST['description'];
$copies = $_POST['copies'];
$thick = $_POST['thick'];
$width = $_POST['width'];

$prod_length = $_POST['prod_length'];
$material_type = $_POST['material_type'];
$material_name = $_POST['material_name'];
$can_rotate = $_POST['can_rotate'];
$banding = $_POST['banding'];

echo "length " .$prod_length;

$result = $mysqli->query("SELECT pn.prod_name,pd.prod_item_desc FROM product_details pd INNER JOIN product_name pn ON pn.prod_id = pd.prod_detail_id WHERE 
	pd.prod_detail_id ='$prod_detail_id'");
$row=$result->fetch_array();
print_r($row);
$product_name = $row['prod_name'];
$item_name = $row['prod_item_desc'];

$stmt = $mysqli->prepare("INSERT INTO product_details(prod_detail_id,prod_part_id,
	prod_sub_assembly,prod_item_desc,prod_colour,prod_description,
    prod_copies,prod_thick,prod_width,prod_length,prod_material_type,prod_material_name,
    prod_can_rotate,prod_banding) 
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

 $stmt->bind_param('ssssssssssssss',$prod_detail_id,$part_id,$sub_assembly,$item_name,
      $prod_color,$description,$copies,$thick,$width,$prod_length,$material_type,
      $material_name,$can_rotate,$banding);
 $output = $stmt->execute();




if ($output) {

$file = 'log_update.txt';

$current = file_get_contents($file);
$current .= "<tr><td> "." ".date("d/m/Y g:i a")."</td><td>$product_name</td> <td> $item_name </td><td>$prod_color</td><td> $part_id </td><td> $sub_assembly</td><td> $description</td><td> $copies</td><td> $thick</td><td> $width</td><td> $prod_length</td><td>  $material_type</td><td> $material_name</td><td> $can_rotate</td><td> $banding </td></tr>"; 
file_put_contents($file, $current);
}


echo $output;


 ?>