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

     global $val,$disabled , $select_order_date_option , $select_order_date;

          $party_name = $_POST['party_name'];
         // print_r($party_name);
 		 // $select_order_date = "<option value=\"\">--- Select order number ---</option>";
	

	

foreach ($party_name as $key => $value) {
   	 
		 $order_stmt = $mysqli->query("SELECT sod.ord_date,sod.order_id,sod.order_num FROM sale_order_tbl AS sod JOIN party_name_tbl AS pnt 
		 	ON sod.party_id = pnt.party_id  WHERE pnt.party_name='$value'");
		 $index=0;
		 
		  while ($order_stmt_result = $order_stmt->fetch_assoc())
		 {
		 $select_order_date_option = $select_order_date_option . 
		 "<option value='". $order_stmt_result['order_id']."'>" .
		  $order_stmt_result['order_num']. "</option>" ;
		 


		 }


		echo  $select_order_date.$select_order_date_option;
		 $select_order_date_option = "";

}
 ?>