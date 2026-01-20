<?php 
session_start();
error_reporting(0);
include_once('../conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();
	if ($mysqli->connect_errno)
	 {
	 	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
        $mysqli->connect_error;
     }
     global $get_result_array ,$select_order_date_option,$item_qty,$product_name,$item_code,$prod_des,$product_not_present,$result;

     	$product_name_temp = array();


     $product_value_array = $_POST['product_value_array'];
     $item_id_array = $_POST['item_id_array'];


		


     /*print_r($product_value_array);*/
    // print_r($item_id_array);

     foreach ($item_id_array as $key => $item_id)
     {
      // echo "item_id" .$item_id;

     	 $item_stmt = $mysqli->query("SELECT item_qty,item_code,item_bal_qty FROM sale_order_details WHERE item_no_id ='".$item_id."'");
		 if($result = $item_stmt->fetch_assoc())
		 {
		 	$item_qty = $result['item_qty'];
		 	$item_code = $result['item_code'];
		 }

		// echo  "item code = " .$item_code;  
		 $prod_name_sql = "SELECT * FROM product_name WHERE prod_name LIKE '%".$item_code."%'" ;

		  if ($mysqli->query($prod_name_sql)->fetch_assoc()) 
		  	{/*----------start here ---------------*/
				// echo  "item code = " .$item_code;  		 
			$get_result_array = $mysqli->query("SELECT pro_nm.prod_name,pro_det.prod_item_desc 
			FROM product_name AS pro_nm INNER JOIN product_details AS pro_det ON pro_nm.prod_id = pro_det.prod_detail_id 
			WHERE pro_nm.prod_name LIKE '%".$item_code."%'")->fetch_assoc();

			$temp_product_name = $get_result_array['prod_name'];



			if ($temp_product_name == "" || empty($temp_product_name)) {
					
					$prod_name_row=$mysqli->query($prod_name_sql)->fetch_assoc();
					$temp_product_name = $prod_name_row['prod_name'];
					

					/* ----------------------------------------*/

					$product_name[$key] = $temp_product_name;
					$product_name_temp[$key]=$product_value_array[$key];
				$prod_des[$key] = $get_result_array['prod_item_desc'];
					/* ---------------------------*/

			
			}else{
			if (in_array($temp_product_name,$product_name)) {
				$prod_key = array_search($temp_product_name, $product_name);
 				$product_name_temp[$prod_key]=$product_name_temp[$prod_key] + $product_value_array[$key] ;


			}else{

				//echo "entry = " .$temp_product_name  ;
				//echo "prod_name blok = " . $get_result_array['prod_name'] . "key = " . $key;
				
				$product_name[$key] = $temp_product_name;
				$product_name_temp[$key]=$product_value_array[$key];
				$prod_des[$key] = $get_result_array['prod_item_desc'];
			}
			}

			/*echo "val abc= ".$temp_product_name;


			print_r($product_name);*/



			 if ($result['item_bal_qty'] == 0 || $result['item_bal_qty'] < 0)
			  {
		 			$item_production_balance_qty = $item_qty - $product_value_array[$key] ;	
		 	  } else {
		 			if ($result['item_bal_qty'] !== "Completed.")
		 			{
		 				$item_production_balance_qty = $result['item_bal_qty']  - $product_value_array[$key] ;
		 			}

		 			if ($item_production_balance_qty < 0 || $item_production_balance_qty == 0 )
		 	 		{
		 				$item_production_balance_qty = "Completed.";	
		 	 		}elseif ($product_value_array[$key] == "stock") {
		 	 			$item_production_balance_qty = "Completed.";
		 	 			$product_value_array[$key] = 0;
		 	 		}

		 		}


		 $production_date = date("Y-m-d h:i:s");

		 $insert_stmt= $mysqli->prepare("UPDATE sale_order_details SET production_qty=?,item_bal_qty=?,production_date=? 
		 	WHERE item_no_id=?");
		 $insert_stmt->bind_param('sssi',$product_value_array[$key],$item_production_balance_qty,$production_date,$item_id);
		 $insert_stmt->execute();
		// echo $insert_stmt->affected_rows;




		 
/* ------------ end here ----------------*/	
}else{

$product_not_present[$key] = $item_code;

}
		
		


}/* ----------     end loop          ---------------*/

/*
			print_r($product_name);
			print_r($product_name_temp);
			print_r($prod_des);*/

//		echo	count($product_name) . "  ". count($product_name_temp);
		if (count($product_name) <= 0 || count($product_name_temp) <= 0 ) {
			//	echo "product not present";
				foreach ($product_not_present as $key => $value) {
					echo "<table align=\"center\" style=\"\">
            			<tr>
            				<td>
            					
            						Product name <span style=\"color:#ff0000;\"> $value  </span>are not present in database .
            					
            				</td>
            			</tr>
            		</table>
            		<br/>";
				}

			}elseif ($product_value_array[$key] == "stock") {
				echo "<table align=\"center\" style=\"\">
            			<tr>
            				<td>
            					
            						Product name <span style=\"color:#ff0000;\"> $item_code  </span>are already present in stock .
            					
            				</td>
            			</tr>
            		</table>
            		<br/>";
			}	





$_SESSION['product_name'] = $product_name ;
$_SESSION['product_qty'] = $product_name_temp;
$_SESSION['prod_des'] = $prod_des;
$_SESSION['product_not_present'] = $product_not_present;


$item_stmt->close();


?>