<?php
session_start();
include_once('../conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();
error_reporting(E_ALL);
if ($mysqli->connect_errno)
{
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
        $mysqli->connect_error;
}
global $get_result_array ,$select_order_date_option,$item_qty,$item_code,$prod_des,$product_not_present,$result;
 $product_name = [];
$product_name_temp = array();

$_SESSION['item_id'] = '';
$_SESSION['ProdQty'] = '';


$product_value_array = $_POST['product_value_array'];
$item_id_array = $_POST['item_id_array'];
$party_name_array = $_POST['party_name_array'];
$order_id_array = $_POST['order_id_array'];
$product_color_array = $_POST['product_color_array'];
$fs_order_array = $_POST['fs_order_array'];
$ItemOrderId = $_POST['ItemOrderId']; 
//$ItemOrderId = ($_POST['ItemOrderId'] != '') ? $_POST['ItemOrderId'] : '0';

//echo "<pre>"; print_r($item_id_array); echo "</pre>";

// 
$_SESSION['item_id'] = $item_id_array;
$_SESSION['ProdQty'] = $_POST['product_value_array'];

	foreach ($item_id_array as $key => $item_id)
	{
		$no_polish[$key] = '';
		$no_wood[$key]   = '';
		$no_fabric[$key] = '';

		$stmt = $mysqli->query("SELECT item_qty,item_code,item_bal_qty,item_polish,item_wood,item_fabric FROM sale_order_details WHERE item_no_id ='".$item_id."'");
		if($result = $stmt->fetch_assoc())
		{
			// Polish / Wood / Fabric imported from the order - carried into the plan
			$no_polish[$key] = (string) $result['item_polish'];
			$no_wood[$key]   = (string) $result['item_wood'];
			$no_fabric[$key] = (string) $result['item_fabric'];

			$item_qty = $result['item_qty'];
			$item_code = $mysqli -> real_escape_string($result['item_code']); 
			$item_code = str_replace(' ', '', $item_code);
			
		}

		// echo  "item code = " .$item_code;
		$sql = "SELECT * FROM product_name WHERE REPLACE(prod_name, ' ', '') = '".$item_code."'" ;

		if ($mysqli->query($sql)->fetch_assoc())
		{/*----------start here ---------------*/
			// echo  "1 - SELECT * FROM product_name WHERE REPLACE(prod_name, ' ', '') = '".$item_code."'</br>" ;
			$result_array = $mysqli->query("SELECT pro_nm.prod_name,pro_det.prod_item_desc
					FROM product_name AS pro_nm INNER JOIN product_details AS pro_det ON pro_nm.prod_id = pro_det.prod_detail_id 
					WHERE REPLACE(pro_nm.prod_name, ' ', '') = '".$item_code."'")->fetch_assoc();
					
					$no_product[$key] = $result_array['prod_name'];
					$no_desc[$key] = $result_array['prod_item_desc'];

		}
		
				$no_qty[$key] = $product_value_array[$key];
	
	}

foreach ($item_id_array as $key => $item_id)
{
    // echo "item_id" .$item_id;

    $item_stmt = $mysqli->query("SELECT item_qty,item_code,item_bal_qty FROM sale_order_details WHERE item_no_id ='".$item_id."'");
    if($result = $item_stmt->fetch_assoc())
    {
        $item_qty = $result['item_qty'];
        $item_code = $mysqli -> real_escape_string($result['item_code']);
		$item_code = str_replace(' ', '', $item_code);
		
    }

    // echo  "item code = " .$item_code;
    $prod_name_sql = "SELECT * FROM product_name WHERE REPLACE(prod_name, ' ', '') = '".$item_code."'" ;

    if ($mysqli->query($prod_name_sql)->fetch_assoc())
    {/*----------start here ---------------*/
	   
        $get_result_array = $mysqli->query("SELECT pro_nm.prod_name,pro_det.prod_item_desc
				FROM product_name AS pro_nm INNER JOIN product_details AS pro_det ON pro_nm.prod_id = pro_det.prod_detail_id 
				WHERE REPLACE(pro_nm.prod_name, ' ', '') = '".$item_code."'")->fetch_assoc();

        $temp_product_name = $get_result_array['prod_name'];

        
        if ($temp_product_name == "" || empty($temp_product_name)) {
            $prod_name_row=$mysqli->query($prod_name_sql)->fetch_assoc();
            $temp_product_name = $prod_name_row['prod_name'];
            /* ---------------------------------------- */
            $product_name[$key] = $temp_product_name;
            $product_name_temp[$key]=$product_value_array[$key];
            $prod_des[$key] = $get_result_array['prod_item_desc'];
            /* ---------------------------*/
        }else{
			/* echo  $temp_product_name."<pre></br>";
			print_r($product_name);
			echo  "</pre></br>"; */
			
            if (in_array($temp_product_name, $product_name)) {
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

        if ($result['item_bal_qty'] == 0 )
        {
            $item_production_balance_qty = $item_qty - $product_value_array[$key] ;
        } else {
            if ($result['item_bal_qty'] !== "Completed.")
            {
                $item_production_balance_qty = $result['item_bal_qty'] - $product_value_array[$key] ;
            }

            if ($item_production_balance_qty < 0 || $item_production_balance_qty == 0 )
            {
                $item_production_balance_qty = "Completed.";

 				 $production_date = date("Y-m-d h:i:s");
/*         $insert_stmt= $mysqli->prepare("UPDATE sale_order_details SET production_qty=?,item_bal_qty=?,production_date=?, stock = ?
				WHERE item_no_id=?");
        $insert_stmt->bind_param('ssssi',$product_value_array[$key],$item_production_balance_qty,$production_date,$stock,$item_id);
 */

        $insert_stmt= $mysqli->prepare("UPDATE sale_order_details SET production_qty=?,production_date=?, stock = ?
				WHERE item_no_id=?");
        $insert_stmt->bind_param('sssi',$product_value_array[$key],$production_date,$stock,$item_id);

		$insert_stmt->execute();

            }elseif ($product_value_array[$key] == "stock") {
                $item_production_balance_qty = "Completed.";
              // $fs_order_array[$key] = 0;
               $stock =  $fs_order_array[$key];
                $product_value_array[$key] = 0;

 				 $production_date = date("Y-m-d h:i:s");
        $insert_stmt= $mysqli->prepare("UPDATE sale_order_details SET production_qty=?,item_bal_qty=?,production_date=?, stock = ?
				WHERE item_no_id=?");
        $insert_stmt->bind_param('ssssi',$product_value_array[$key],$item_production_balance_qty,$production_date,$stock,$item_id);
        $insert_stmt->execute();
            }
		
       }
        // echo "update = ".$insert_stmt->affected_rows;
        /* ------------ end here ----------------*/
    }else if ($product_value_array[$key] == "stock") {
		
				
						$item_production_balance_qty = "Completed.";
					  // $fs_order_array[$key] = 0;
						$stock =  $fs_order_array[$key];
						$product_value_array[$key] = 0;
					
				
		$product_name[$key] = $item_code;
        $product_name_temp[$key]=$product_value_array[$key];
        $prod_des[$key] = "As Per";
		
         $production_date = date("Y-m-d h:i:s");
        $insert_stmt= $mysqli->prepare("UPDATE sale_order_details SET production_qty=?,item_bal_qty=?,production_date=?, stock = ?
				WHERE item_no_id=?");
        $insert_stmt->bind_param('ssssi',$product_value_array[$key],$item_production_balance_qty,$production_date,$stock,$item_id);
        $insert_stmt->execute(); 


		/* $production_date = date("Y-m-d h:i:s");
        $insert_stmt= $mysqli->prepare("UPDATE sale_order_details SET production_qty=?,item_bal_qty=?,production_date=?, stock = ?
				WHERE item_no_id=?");
        $insert_stmt->bind_param('ssssi',$product_value_array[$key],$item_production_balance_qty,$production_date,$stock,$item_id);
        $insert_stmt->execute();
		*/
		
        //$product_not_present[$key] = $item_code;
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
}elseif (!is_numeric($product_value_array[$key])) {
    echo "<table align=\"center\" style=\"\">
				<tr>
				<td>

				<span style=\"color:#ff0000;\">Please insert production value in numbers for $item_code . </span> .

				</td>
				</tr>
				</table>
				<br/>";
}


	foreach ($_POST['item_id_array']as $key => $item_id)
	{
		$stmt = $mysqli->query("SELECT item_qty,item_code,item_bal_qty FROM sale_order_details WHERE item_no_id ='".$item_id."'");
		if($result = $stmt->fetch_assoc())
		{
			$item_qty = $result['item_qty'];
			$item_code = $mysqli -> real_escape_string($result['item_code']);
			$item_code = str_replace(' ', '', $item_code);
			
		}

		// echo  "item code = " .$item_code;
		$sql = "SELECT * FROM product_name WHERE REPLACE(prod_name, ' ', '') = '".$item_code."'" ;

		if ($mysqli->query($sql)->fetch_assoc())
		{/*----------start here ---------------*/
			// echo  "item code = " .$item_code;
			$result_array = $mysqli->query("SELECT pro_nm.prod_name,pro_det.prod_item_desc
					FROM product_name AS pro_nm INNER JOIN product_details AS pro_det ON pro_nm.prod_id = pro_det.prod_detail_id 
					WHERE REPLACE(pro_nm.prod_name, ' ', '') = '".$item_code."'")->fetch_assoc();
					
					$no_product[$key] = $result_array['prod_name'];
					$no_desc[$key] = $result_array['prod_item_desc'];

		}
		
				$no_qty[$key] = $product_value_array[$key];
	
	}




global $show_detail_array;
if (is_array($product_name) || is_object($product_name))
{
	foreach ($party_name_array as $key => $value)
	{
    $show_detail_array[$key]['party_name'] = trim($party_name_array[$key]);
    $show_detail_array[$key]['product_name'] = $no_product[$key];
    $show_detail_array[$key]['prod_des'] = $no_desc[$key];
    $show_detail_array[$key]['order_id'] = trim($order_id_array[$key]);
    $show_detail_array[$key]['color'] = $product_color_array[$key];
    $show_detail_array[$key]['product_qty'] = $no_qty[$key];
    $show_detail_array[$key]['ItemOrderId'] = $ItemOrderId[$key];
    $show_detail_array[$key]['polish'] = isset($no_polish[$key]) ? $no_polish[$key] : '';
    $show_detail_array[$key]['wood'] = isset($no_wood[$key]) ? $no_wood[$key] : '';
    $show_detail_array[$key]['fabric'] = isset($no_fabric[$key]) ? $no_fabric[$key] : '';
    // end of for loop
	}
}

/* foreach ($product_not_present as $key => $value)
{
    $show_detail_array[$key]['color'] = $product_color_array[$key];
    $show_detail_array[$key]['product_qty'] = $product_value_array[$key];
    $show_detail_array[$key]['order_id'] = trim($order_id_array[$key]);
    $show_detail_array[$key]['party_name'] = trim($no_product[$key]);
    $show_detail_array[$key]['product_name'] = $value;
    $show_detail_array[$key]['prod_des'] = "Product name <span style=\"color:#ff0000;\"> $item_code
				</span>are not present in database.";
} */

$_SESSION['order_id'] = $order_id_array;
$_SESSION['product_name'] = $product_name;
$_SESSION['product_qty'] = $product_name_temp;
$_SESSION['prod_des'] = $prod_des;
$_SESSION['product_not_present'] = $product_not_present;
$_SESSION['party_name_array']= $party_name_array;
$_SESSION['prod_info'] = $show_detail_array;

$item_stmt->close();

/* echo "<span style=\"color:#ff0000;\"> <pre> ";
print_r( $_SESSION['order_id']);
print_r( $_POST['product_value_array']);
print_r( $_SESSION['product_qty']);
print_r( $_SESSION['prod_des']);
print_r( $_SESSION['product_not_present']);
print_r( $_SESSION['party_name_array']);
print_r( $_SESSION['prod_info']);
echo "</pre></span>  "; */


?>