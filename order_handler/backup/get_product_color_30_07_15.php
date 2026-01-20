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
     global $select_order_date_option,$disabled,$color_id ,$select_color_code;
     $color_array = $_POST['color_id'];


     $select_order_date ="<tr class=\"product_list_table\"> 
     <td>Party Name</td> <td>Order No</td><td class=\"item_desc_td\"> Item Code</td>
    <td> Dscp</td><td> Size</td> <td> Color </td><td>Bal</td> <td>Prod</td></tr>";

	// item color array loop start here
     foreach ($color_array as $key => $color_id) 
     {
    
     if(isset($_POST['order_id']))
      {
     	 $order_id = $_POST['order_id'];
		 $order_stmt = $mysqli->query("SELECT sod.item_no_id,sod.item_code,sod.item_description,sod.item_size,
		 	pct.product_color as product_color,sod.item_qty,sod.item_bal_qty,pnt.party_name,sot.order_num FROM 
		 	sale_order_tbl as sot INNER JOIN sale_order_details as sod 
		 	ON sod.order_id = sot.order_id JOIN product_color_tbl as pct ON pct.product_color_id=sod.item_color_id 
		 	JOIN party_name_tbl as pnt ON pnt.party_id = sot.party_id
		 	WHERE sod.item_color_id = (SELECT product_color_id FROM product_color_tbl WHERE product_color = '".$color_id."') AND 
		 	sot.order_id='".$order_id."'");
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
				
		 $select_order_date_option = $select_order_date_option .
		 "<tr>
		 <td>
		 
		 ".$order_stmt_result['party_name']."

		 
		 </td>

		 <td>

		 ".$order_stmt_result['order_num']."

		  </td> 

		  <td> 
		   <span class=\"item_description_span\">


		  <input type=\"checkbox\" $disabled onclick=\"funCheckBox(this,'".$order_stmt_result['item_no_id']."')\" 
		  class=\"product_check\" id=\"".$order_stmt_result['item_no_id']."\">  
		  ".$order_stmt_result['item_code'] ."
		  </span>
		  </td>


		  
		  <td>".$order_stmt_result['product_color'] ."</td> 

		  <td>    <input type=\"text\" readonly=\"true\" value= \"".$order_stmt_result['item_bal_qty'] ."\" > 
		    </td>
		  
		  <td>   <input type=\"text\" readonly=\"true\" id=\"product_".$order_stmt_result['item_no_id']."\" 
		 onchange=\"changeVal('".$val."','".$order_stmt_result['item_no_id']."')\" 
		 value= \"0\" >    </td>
		  
		  </tr>";
		 $index++;
		 }

		 /*
		 <!--<input type=\"checkbox\" value=\"".$order_stmt_result['item_no_id']."\"> 
		 -->

		 */

		//echo $select_order_date.$select_order_date_option;	
     } else {
     	$party_name = $_POST['party_name'];

     //	print_r($party_name);
     	     

    
     	foreach ($party_name as $key => $party_name_value) {
     	//	echo $party_name_value;
     	$stmt = $mysqli->query("SELECT sot.order_id FROM party_name_tbl as pnt INNER JOIN sale_order_tbl as sot on pnt.party_id = sot.party_id WHERE 
		 pnt.party_name = '".$party_name_value."'");
		 while ($stmt_row = $stmt->fetch_assoc()) {
		 	//	echo "order id = ".$stmt_row['order_id'];

		 $order_stmt = $mysqli->query("SELECT sod.item_no_id,sod.item_code,sod.item_description,sod.item_size,
		 	pct.product_color as product_color,sod.item_qty,sod.item_bal_qty,pnt.party_name,sot.order_num 
		 	FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod 
		 	ON sod.order_id = sot.order_id JOIN product_color_tbl as pct ON pct.product_color_id=sod.item_color_id 
		 	JOIN party_name_tbl as pnt ON pnt.party_id = sot.party_id
		 	WHERE sod.item_color_id = (SELECT product_color_id FROM product_color_tbl WHERE product_color = '".$color_id."') AND 
		 	sot.order_id='".$stmt_row['order_id']."'");
		 $index = 0;

		 //item_".$order_stmt_result['item_no_id']."_


		 while ($order_stmt_result = $order_stmt->fetch_assoc())
		 {	
		 	//print_r($order_stmt_result);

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
		 $select_color_code = $select_color_code .
		  "<tr>
		 <td>
		 
		 ".$order_stmt_result['party_name']."

		 
		 </td>

		 <td>
		 ".$order_stmt_result['order_num']."
		  </td> 




		  <td> 
		   <span class=\"item_description_span\">


		  <input type=\"checkbox\" $disabled onclick=\"funCheckBox(this,'".$order_stmt_result['item_no_id']."')\" 
		  class=\"product_check\" id=\"".$order_stmt_result['item_no_id']."\">  
		  ".$order_stmt_result['item_code'] ."
		  </span>
		  </td>


		  <td>".$order_stmt_result['item_description'] ."</td>
		  
		  <td>".$order_stmt_result['item_size'] ."</td>
		  


		  
		  <td>".$order_stmt_result['product_color'] ."</td> 

		  <td>    <input type=\"text\" readonly=\"true\" value= \"".$order_stmt_result['item_bal_qty'] ."\" > 
		    </td>
		  
		  <td>   <input type=\"text\" readonly=\"true\" id=\"product_".$order_stmt_result['item_no_id']."\" 
		 onchange=\"changeVal('".$val."','".$order_stmt_result['item_no_id']."')\" 
		 value= \"0\" >    </td>
		  
		  </tr>";
		 $index++;


		 } // end of inner while

		}  // end of while 

		 /*
		 <!--<input type=\"checkbox\" value=\"".$order_stmt_result['item_no_id']."\"> 
		 -->

		 */
		

   	} // end of for each

	//echo $select_order_date.$select_color_code;

   } // end of else block
     

}  // loop end here

echo $select_order_date.$select_order_date_option.$select_color_code;	

 $order_stmt->close();
     
 ?>