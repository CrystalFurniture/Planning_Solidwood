<?php 
error_reporting(0);
include_once('../conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();
	if ($mysqli->connect_errno)
	 {
	 	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
        $mysqli->connect_error;
     }

$color_array = array();
$item_color_array = array();
  $index = 0;

      $party_name = $_POST['party_name'];
         foreach ($party_name as $key => $value) {
   		 $select_order_date = "<option value=\"null\"> </option>";
		 $order_stmt = $mysqli->query("SELECT sod.item_color_id ,
		 (SELECT product_color FROM product_color_tbl WHERE product_color_id = sod.item_color_id) as color 
		 FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod 
		 	ON sod.order_id = sot.order_id WHERE sot.party_id=(SELECT party_id FROM party_name_tbl WHERE 
		 party_name = '".$value."')");
		 while ($order_stmt_result = $order_stmt->fetch_assoc())
		 {

		 	$color_array[$index] = $order_stmt_result['color'];
		 	$color_id_array[$index] = $order_stmt_result['item_color_id'];
			$index++;
		 }

		

		
 	
     }

      $result_color = array_unique($color_array);


 foreach ($result_color as $key => $color_value) {

		 $select_order_date_option = $select_order_date_option . 
		 "<option value='". $color_value."'>" .
		  $color_value. "</option>" ;

		 	
		 }




		echo $select_order_date.$select_order_date_option;

		 $select_order_date_option = "";

$order_stmt->close();
 ?>