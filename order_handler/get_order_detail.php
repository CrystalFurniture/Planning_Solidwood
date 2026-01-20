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
     global $select_order_date_option ;
     
 $party_name = $_POST['party_name'];
     foreach ($party_name as $key => $value) {
    $select_order_date = "";
		 
		 $order_stmt = $mysqli->query("SELECT sod.ord_date,sod.order_id FROM sale_order_tbl AS sod JOIN party_name_tbl AS pnt 
		 	ON sod.party_id = pnt.party_id  WHERE pnt.party_name='".$value."'");
		 while ($order_stmt_result = $order_stmt->fetch_assoc())
		 {
		 $select_order_date_option = $select_order_date_option . 
		 "<option value='". $order_stmt_result['order_id']."'>" .
		  $order_stmt_result['ord_date']. "</option>" ;
		 


		 }
	echo $select_order_date.$select_order_date_option;

		 $select_order_date_option = "";
 	
     }
 ?>