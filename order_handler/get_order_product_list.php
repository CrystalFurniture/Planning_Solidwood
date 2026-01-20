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

     global $val,$disabled;

          $party_name = $_POST['party_name'];
        //  print_r($party_name);
 		  $select_order_date = "";
	

	

foreach ($party_name as $key => $value) {
   	 
		 $order_stmt = $mysqli->query("SELECT (SELECT product_color FROM product_color_tbl WHERE product_color_id = sod.item_color_id) as color, 
		 	sod.item_no_id,sod.item_code,sod.item_qty,
		 	sod.item_description,sod.item_size,sod.item_bal_qty FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod 
		 	ON sod.order_id = sot.order_id JOIN party_name_tbl AS pnt ON sot.party_id = pnt.party_id WHERE pnt.party_name ='".$value."'");
		 $index=0;
		 while ($order_stmt_result = $order_stmt->fetch_assoc())
		 {
		 	//item_".$order_stmt_result['item_no_id']."_
		 	
		 		if ($order_stmt_result['item_bal_qty'] == 0) {
		 			$val = $order_stmt_result['item_qty'];
		 		} else {
		 			$val = $order_stmt_result['item_bal_qty'];
		 		}

		 		if ($order_stmt_result['item_bal_qty'] == "Completed.") 
		 		{
					$disabled ="class=\"product_uncheck\"";
				}else{
					$disabled ="class=\"product_check\"";
				}

		 $select_order_date_option = $select_order_date_option ."<tr>

		  <td>
		  <input type=\"text\" readonly=\"true\" value= \"".$order_stmt_result['item_bal_qty'] ."\" > 
		   </td>


		 <td>
		  <input type=\"text\" readonly=\"true\" id=\"product_".$order_stmt_result['item_no_id']."\" 
		  onchange=\"changeVal('".$val ."','".$order_stmt_result['item_no_id']."')\" 
		  value= \"0\" > 
		  </td><td>
		  	<input type=\"checkbox\" $disabled onclick=\"funCheckBox(this,'".$order_stmt_result['item_no_id']."')\"  id=\"".$order_stmt_result['item_no_id']."\">
		  	".$order_stmt_result['item_code']." </td>  
		  <td> ".$order_stmt_result['item_size'] ." </td> <td> ".$order_stmt_result['color'] ." </td>
		  <td> ".$order_stmt_result['item_qty'] ." </td>
		  </tr>";
		  $index++;
		 }

/*
<td> <span class=\"item_description_span\"> ".$order_stmt_result['item_description']  ." </span></td>

<!-- <input type=\"checkbox\" value=\"".$order_stmt_result['item_no_id']."\"> --> 
*/
	echo $select_order_date.$select_order_date_option;

		 $select_order_date_option = "";
 	
     }

$order_stmt->close();

 ?>