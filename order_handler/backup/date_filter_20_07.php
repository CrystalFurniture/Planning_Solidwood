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

     global $select_order_date_option,$disabled;
    
     $order_id  = $_POST['order_id'];
     //	echo $order_color." ".$order_date;
    /*  $select_order_date = "<tr class=\"product_list_table\"> 
     <td>Balance</td> <td>Production</td><td>Item Code</td> <td class=\"item_desc_td\">Item Description</td>
    <td>Item Size </td> <td> Item Colour </td><td> Item Qty</td> </tr>";
	*/	
  echo "<tr class=\"product_list_table\"> 
     <td>Balance</td> <td>Production</td><td>Item Code</td> <td class=\"item_desc_td\">Item Description</td>
    <td>Item Size </td> <td> Item Colour </td><td> Item Qty</td> </tr>";
	

	 $order_stmt = $mysqli->query("SELECT sod.item_no_id,sod.item_code,sod.item_description,sod.item_size,
		 	pct.product_color as product_color,sod.item_qty,sod.item_bal_qty FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod 
		 	ON sod.order_id = sot.order_id JOIN product_color_tbl as pct ON pct.product_color_id=sod.item_color_id 
		 	WHERE sot.order_id='".$order_id."'");

		 
		 $index = 0;

		 //item_".$order_stmt_result['item_no_id']."_


		 while ($order_stmt_result = $order_stmt->fetch_assoc())
		 {

		 	
		 $val = "";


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

		 	
	//	 $select_order_date_option = $select_order_date_option .
		 echo "<tr>
		 <td>
		  <input type=\"text\" readonly=\"true\" value= \"".$order_stmt_result['item_bal_qty'] ."\" > 
		   </td>

		 <td><input type=\"text\" readonly=\"true\" id=\"product_".$order_stmt_result['item_no_id']."\" 
		 onchange=\"changeVal('".$val."','".$order_stmt_result['item_no_id']."')\" 
		 value= \"0\" >
		  </td> <td> <input type=\"checkbox\" $disabled onclick=\"funCheckBox(this,'".$order_stmt_result['item_no_id']."')\" 
		  class=\"product_check\" id=\"".$order_stmt_result['item_no_id']."\">  ".$order_stmt_result['item_code'] ."</td>
		  <td><span class=\"item_description_span\"> ".$order_stmt_result['item_description']."</span></td> 
		  <td>".$order_stmt_result['item_size'] ."</td> <td>".$order_stmt_result['product_color'] ." </td>
		  <td>".$order_stmt_result['item_qty'] ."</td>
		  </tr>";
		 $index++;
		 }

		 /*
		 <!--<input type=\"checkbox\" value=\"".$order_stmt_result['item_no_id']."\"> 
		 -->

		 */

	//	echo $select_order_date.$select_order_date_option;

		$order_stmt->close();
 ?>

