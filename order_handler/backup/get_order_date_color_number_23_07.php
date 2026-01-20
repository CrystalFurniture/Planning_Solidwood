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

       global $val,$disabled , $select_order_date_option , $select_order_date ,$party_order_date_list;

          $party_name = $_POST['party_name'];


          $party_name_array = array();


          /* ----    Start here get order number ----------*/

          $party_order_date_list = "";

          $select_order_date_option = "";


		foreach ($party_name as $key => $value)
		{
		 $order_stmt = $mysqli->query("SELECT sod.ord_date,sod.order_id,sod.order_num FROM sale_order_tbl AS sod JOIN party_name_tbl AS pnt 
		 	ON sod.party_id = pnt.party_id  WHERE pnt.party_name='$value'");
		 $index=0;

		  while ($order_stmt_result = $order_stmt->fetch_assoc())
		 {
		$party_name_array['order_num_list'] = $party_name_array['order_num_list']. 
		 "<option value='". $order_stmt_result['order_id']."'>" .
		  $order_stmt_result['order_num']. "</option>" ;

		 } // end of while loop 
	///	$party_order_date_list = $party_order_date_list.$select_order_date_option;
	} // end of loop
		//$party_name_array['order_num_list'] = $party_order_date_list ;  

		$select_order_date_option = " ";


          /* ----------  End here get order number  ---------------*/



          /* ----------- Start here get order color list --------------*/



          $color_array = array();
	
  		  $index = 0;
     		// $party_name = $_POST['party_name'];
         foreach ($party_name as $key => $value)
         {
   		 $select_order_date = "<option > </option>";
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
 	  foreach ($result_color as $key => $color_value)
 	  {
		 $select_order_date_option = $select_order_date_option . 
		 "<option value='". $color_value."'>" .
		  $color_value. "</option>" ;
	  }

	  $party_name_array['color_list']  = $select_order_date.$select_order_date_option;

		 $select_order_date_option = "";

          /*------------ End here get order color list ----------------*/




          /*----------------  Get party order date start here -------------- */



          // global $select_order_date_option ;
     
 		//$party_name = $_POST['party_name'];
	  
	  $item_ord_date_array = "";

    
     foreach ($party_name as $key => $value)
    {

		 
		 $order_stmt = $mysqli->query("SELECT sod.ord_date,sod.order_id FROM sale_order_tbl AS sod JOIN party_name_tbl AS pnt 
		 	ON sod.party_id = pnt.party_id  WHERE pnt.party_name='".$value."'");
		 while ($order_stmt_result = $order_stmt->fetch_assoc())
		 {
		// $select_order_date_option = $select_order_date_option . 
		      $party_name_array['order_date_list'] =
		       $party_name_array['order_date_list']. "<option value='". $order_stmt_result['order_id']."'>" .
		  $order_stmt_result['ord_date']. "</option>" ;
		 


		 }
	
	//$item_ord_date_array = $item_ord_date_array.$select_order_date_option;

	//	 $select_order_date_option = "";
 	
     }

//     $party_name_array['order_date_list'] = $item_ord_date_array;


          /*-----------  get party order date end here ------------------*/




          /* ----------------- Get order product list start here ---------------------------*/




               global $val,$disabled;

          $product_list = " ";
    

	

foreach ($party_name as $key => $value) {
   	 
		 $order_stmt = $mysqli->query("SELECT (SELECT product_color FROM product_color_tbl WHERE product_color_id = sod.item_color_id) as color, 
		 	sod.item_no_id,sod.item_code,sod.item_qty,
		 	sod.item_description,sod.item_size,sod.item_bal_qty,pnt.party_name,sot.order_num FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod 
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
		  	  id=\"".$order_stmt_result['item_no_id']."\">
		  	  ".$order_stmt_result['item_code']." 
		  	  </span>
		  </td>

		  <td> ".$order_stmt_result['color'] ." </td> 

		 
		  <td> 
		  		  <input type=\"text\" readonly=\"true\" value= \"".$order_stmt_result['item_bal_qty'] ."\" > 
 		  </td>
		 

		 <td>
		  <input type=\"text\" readonly=\"true\" id=\"product_".$order_stmt_result['item_no_id']."\" 
		  onchange=\"changeVal('".$val ."','".$order_stmt_result['item_no_id']."')\" 
		  value= \"0\" > 
		  </td>
		  </tr>";
		  $index++;
		 }

/*
<!-- <input type=\"checkbox\" value=\"".$order_stmt_result['item_no_id']."\"> --> 
*/
	$product_list = $product_list. $select_order_date_option;

		 $select_order_date_option = "";
 	
     }

     $party_name_array['product_list'] = $product_list ; 

$order_stmt->close();


          /*---------------------------   Get order product list End  here --------------------*/



          /*	echo '{"data":[{ "order_num_list": "'.$party_name_array['order_num_list'].'",
          	"color_list":"'.$party_name_array['color_list'].'",
          	"order_date_list" : "'.$party_name_array['order_date_list'].'"
          }]}';
*/
          $data = array();
          $data['product_list'] =$party_name_array['product_list']; 
          $data2 = array();
          $data2['data'][] =  array('order_date_list' => $party_name_array['order_date_list'] ,
          	'order_num_list' => $party_name_array['order_num_list'],
          	'color_list' => $party_name_array['color_list'],'product_list' =>$party_name_array['product_list']);

          echo json_encode($data2);
          //echo '{"data":[{"product_list":"'.$party_name_array['product_list'].'"}]}';
         // echo "{'data':[{'product_list':'".$party_name_array['product_list']."'}]}";

          //echo '{"data":[{ "product_list": "'.$party_name_array['product_list'].'"}]}';


          //echo json_encode( array('party_data' => $party_name_array, ));

 ?>