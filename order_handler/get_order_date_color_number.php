<?php
//ini_set('display_errors', 1);
error_reporting(0);
include_once '../conn.php';
$db = new DbConnect();
$mysqli = $db->getDbConnection();
if ($mysqli->connect_errno) {
    echo 'Failed to connect to MySQL: ('.$mysqli->connect_errno.') '.
        $mysqli->connect_error;
}

if(empty($_POST['party_name'])){
	exit();
}
// Plan No
$file = '../handler/count.txt';

$fp = fopen($file, 'c+');
flock($fp, LOCK_EX);

$count = (int)fread($fp, filesize($file));


$count += 1; 
//echo $count


// 2nd DB Query//
$year = date("Y");
$previousyear = $year -1;

$date1 = $previousyear.'-04-01';
$date2 = date('Y-m-d');

$ts1 = strtotime($date1);
$ts2 = strtotime($date2);

$year1 = date('Y', $ts1);
$year2 = date('Y', $ts2);

$month1 = date('m', $ts1);
$month2 = date('m', $ts2);

$diff = (($year2 - $year1) * 12) + ($month2 - $month1);


// ----- END -----//

global $val,$disabled , $select_order_date_option , $select_order_date ,$party_order_date_list;

$party_name = $_POST['party_name'];

$party_name_array = array();

/* ----    Start here get order number ----------*/

$party_order_date_list = '';

$select_order_date_option = '';

$orderIds = array();

//foreach ($party_name as $key => $value) {
	
//----------- Populate Order ID----//

// checking if all parties data is to be find or selected parties only
if ($party_name[0] == 'all_parties') {
    $orderQuery = 'SELECT sod.ord_date,sod.order_id,sod.order_num FROM sale_order_tbl AS sod JOIN party_name_tbl AS pnt
		ON sod.party_id = pnt.party_id WHERE (SELECT COUNT(*) FROM '. SALE_ORDER_DETAILS .' WHERE order_id = sod.order_id AND (item_bal_qty!="Completed." AND item_bal_qty!="0")) > 0  AND sod.order_num != "F-1"';
    $order_stmt = $mysqli->query($orderQuery);
} else {
    $orderQuery = "SELECT sod.ord_date,sod.order_id,sod.order_num FROM sale_order_tbl AS sod JOIN party_name_tbl AS pnt
    		ON sod.party_id = pnt.party_id  WHERE pnt.party_name IN ('".implode("','", $party_name)."') AND (SELECT COUNT(*) FROM ". SALE_ORDER_DETAILS ." WHERE order_id = sod.order_id AND (item_bal_qty!='Completed.' AND item_bal_qty!='0')) > 0 AND sod.order_num != 'F-1'";
    $order_stmt = $mysqli->query($orderQuery);
}

//echo $orderQuery;

$index = 0;

while ($order_stmt_result = $order_stmt->fetch_assoc()) {
    $party_name_array['order_num_list'] = $party_name_array['order_num_list'].
        "<option value='".$order_stmt_result['order_id']."'>".
        $order_stmt_result['order_num'].'</option>';

    array_push($orderIds, $order_stmt_result['order_id']);

} // end of while loop

//}

$select_order_date_option = ' ';

$color_array = array();

$index = 0;
// $party_name = $_POST['party_name'];
//foreach ($party_name as $key => $value) {

$select_order_date = '<option> </option>';

//if ($party_name[0] == 'all_parties') {
//    $order_stmt = $mysqli->query('SELECT sod.item_color_id ,
//			(SELECT product_color FROM product_color_tbl WHERE product_color_id = sod.item_color_id) as color
//			FROM sale_order_details as sod
//            WHERE sot.order_id IN ('. implode(',', $orderIds) .') AND (SELECT COUNT(*) FROM '. SALE_ORDER_DETAILS .' WHERE order_id = sod.order_id AND (item_bal_qty!="Completed." AND item_bal_qty!="0") AND item_color_id = sod.item_color_id) > 0');
//} else {
	
//----------- Populate Color----//

    $query = "SELECT sod.item_color_id ,
			(SELECT product_color FROM product_color_tbl WHERE product_color_id = sod.item_color_id) as color
			FROM sale_order_details as sod
			WHERE";

    if(!empty($orderIds))
        $query .= " sod.order_id IN (". implode(',', $orderIds) .") AND";
    else
        $query .= " sod.order_id= '' AND";

    $query .= " (SELECT COUNT(*) FROM ". SALE_ORDER_DETAILS ." WHERE order_id = sod.order_id AND (item_bal_qty!='Completed.' AND item_bal_qty!='0') AND item_color_id = sod.item_color_id) > 0";
    $order_stmt = $mysqli->query($query);
//}

//echo $query;

while ($order_stmt_result = $order_stmt->fetch_assoc()) {
    $color_array[$index] = $order_stmt_result['color'];
    $color_id_array[$index] = $order_stmt_result['item_color_id'];
    ++$index;
}
//}

$result_color = array_unique($color_array);
foreach ($result_color as $key => $color_value) {
    $select_order_date_option = $select_order_date_option.
        "<option value='".$color_value."'>".
        $color_value.'</option>';
}
$party_name_array['color_list'] = $select_order_date.$select_order_date_option;
$select_order_date_option = '';
/*------------ End here get order color list ----------------*/
/*----------------  Get party order date start here -------------- */
// global $select_order_date_option ;
//$party_name = $_POST['party_name'];
$item_ord_date_array = '';
//foreach ($party_name as $key => $value) {
if ($party_name[0] == 'all_parties') {
    $order_stmt = $mysqli->query('SELECT sod.ord_date,sod.order_id FROM sale_order_tbl AS sod JOIN party_name_tbl AS pnt
			ON sod.party_id = pnt.party_id where sod.order_num != "F-1"');
} else {
    $order_stmt = $mysqli->query("SELECT sod.ord_date,sod.order_id FROM sale_order_tbl AS sod JOIN party_name_tbl AS pnt
			ON sod.party_id = pnt.party_id  WHERE pnt.party_name IN ('".implode("','", $party_name)."') And sod.order_num != 'F-1'");
}

while ($order_stmt_result = $order_stmt->fetch_assoc()) {
    // $select_order_date_option = $select_order_date_option .
    $party_name_array['order_date_list'] = 
		$party_name_array['order_date_list']."<option value='".$order_stmt_result['order_id']."'>".
        $order_stmt_result['ord_date'].'</option>';
}

//}

$product_bal_list = '';
$product_completed_list = '';
$product_master_list = '';
global $val,$disabled;
$product_list = ' ';
//foreach ($party_name as $key => $value) {  // start loop here
if ($party_name[0] == 'all_parties') {
    $order_stmt = $mysqli->query('SELECT (SELECT product_color FROM product_color_tbl WHERE product_color_id = sod.item_color_id) as color,
		sod.item_no_id,sod.item_code,sod.item_qty,sod.stock, pnt.party_id, 
		sod.item_description,sod.item_size,sod.item_bal_qty,sod.production_qty,pnt.party_name,sot.order_num FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod
		ON sod.order_id = sot.order_id JOIN party_name_tbl AS pnt ON sot.party_id = pnt.party_id where sot.order_num != "F-1"');
} else {
    $order_stmt = $mysqli->query("SELECT (SELECT product_color FROM product_color_tbl WHERE product_color_id = sod.item_color_id) as color,
		sod.item_no_id,sod.item_code,sod.item_qty,sod.stock, pnt.party_id, 
		sod.item_description,sod.item_size,sod.item_bal_qty,sod.production_qty,pnt.party_name,sot.order_num FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod
		ON sod.order_id = sot.order_id JOIN party_name_tbl AS pnt ON sot.party_id = pnt.party_id WHERE pnt.party_name IN ('".implode("','", $party_name)."') AND sot.order_num != 'F-1'");
}

$index = 0;

while ($order_stmt_result = $order_stmt->fetch_assoc()) {

    if ($order_stmt_result['item_bal_qty'] == 0) {
        $val = $order_stmt_result['item_qty'];
    } else {
        $val = $order_stmt_result['item_bal_qty'];
    }
    if ($order_stmt_result['item_bal_qty'] == 'Completed.') {
        $disabled = 'class="product_uncheck"';
    } else {
        $disabled = 'class="product_check"';
    }

    if ($order_stmt_result['item_bal_qty'] != 0 && $order_stmt_result['item_bal_qty'] != 'Completed.' ) {   // if start here

        $product_bal_list = $product_bal_list.
            '<tr>
			<td><span id="party_name_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['party_name'].'
			</span></td>
			<td>
			<span id="order_id_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['order_num'].'
			</span>
			</td>
			<td>
			<span class="item_description_span">
			<input type="checkbox"'. $disabled.' onclick="funCheckBox(this,'.$order_stmt_result['item_no_id'].')" id="'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['item_code'].'
			</span>
			</td>

			<td>'.$order_stmt_result['item_size'].'</td>
			<td> <span id="product_color_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['color'].'
			</span>
			</td>';
			// 2nd DB Query
			
			$Avg = '0';
			$ShortFall = '0';
			$myresult = mysqli_query($connect,'SELECT * FROM  items where item = "'.$order_stmt_result["item_code"].'" ');
				
			$row = mysqli_fetch_assoc($myresult);
			
			
			$Avg = ($row['SalesFS']/$diff)/2;
			
			$ShortFall = ($row['FSSalesOrdersDue']) + ($row['available']);
			
			if($Avg > $ShortFall){
					$ToPlan = round($Avg + $ShortFall) . " Nos"; 
					}else{
						$ToPlan = '';
					}

			$product_bal_list = $product_bal_list.'<td data-toggle="collapse" data-target="#accordion_'.$index.'_'.$order_stmt_result['party_id'].'_'.$order_stmt_result['order_id'].'">
			<span style="font-weight: bolder;">'.$ToPlan.' <i class="fa fa-sort" aria-hidden="true"></i></span>
			</td>';
			
			// ----- END -----//
			
			$product_bal_list = $product_bal_list.'<td>
			<input type="text" readonly="true" value= "'.$order_stmt_result['item_bal_qty'].'" >
			</td>
			<td>
			<input type="text" readonly="true" id="product_'.$order_stmt_result['item_no_id'].'"
			onchange="changeVal('.$val.','.$order_stmt_result['item_no_id'].')"
			value="0">
			</td>
			<td>
			
			<input type="text" readonly="true" id="stock_'.$order_stmt_result['item_no_id'].'" value="0" onchange="changeVal('.$val.','.$order_stmt_result['item_no_id'].')">
			
			</td>
			</tr>
			';
			
		$order_in = $mysqli->query("SELECT (SELECT product_color FROM product_color_tbl WHERE product_color_id = sod.item_color_id) as color,
		sod.item_no_id,sod.item_code,sod.item_qty,sod.stock,
		sod.item_description,sod.item_size,sod.item_bal_qty,sod.production_qty,pnt.party_name,sot.order_num FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod
		ON sod.order_id = sot.order_id INNER JOIN party_name_tbl AS pnt ON sot.party_id = pnt.party_id WHERE REPLACE(sod.item_code, ' ','') = REPLACE('".$order_stmt_result['item_code']."', ' ','') AND (sod.item_bal_qty  != 'Completed.' AND sod.item_bal_qty  != '0') AND pnt.party_name NOT IN ('".implode("','", $party_name)."')  order by pnt.party_name ='Factory Stock ( Finished Goods )' DESC, sod.item_no_id ASC ");
		
		
		
			$product_bal_list = $product_bal_list.'<tr  id="accordion_'.$index.'_'.$order_stmt_result['party_id'].'_'.$order_stmt_result['order_id'].'" class="collapse"> <td colspan="9"> <table class="show_product_list_table" style="margin-top: 20px;">
			 <tr class="product_list_table" style="font-weight: bolder;">  <td>Party Name</td>
			 
				<td class="item_desc_td">Order No.</td>
				
                    <td> Item Code</td><td> Size</td>
					<td> Color </td>
					<td>Bal</td>
					<td>Prod</td>
					<td>Stock</td>
					</tr>
			
		
					';
			
		
		while ($order_in_result = $order_in->fetch_assoc()) {
			
			// IF Factory Stock Order
			
			if(strpos($order_in_result['party_name'], 'Factory Stock') !== false):
			$product_bal_list = $product_bal_list.
            '<tr>
			<td><span id="party_name_'.$order_in_result['item_no_id'].'">
			'.$order_in_result['party_name'].'
			</span></td>
			<td>
			<span id="order_id_'.$order_in_result['item_no_id'].'">
			FS-'.$count.'
			</span>
			</td>
			<td>
			<span class="item_description_span">
			<input type="checkbox"'. $disabled.' onclick="funCheckBox(this,'.$order_in_result['item_no_id'].')" id="'.$order_in_result['item_no_id'].'">
			'.$order_in_result['item_code'].'
			</span>
			</td>

			<td>'.$order_in_result['item_size'].'</td>
			<td> <span id="product_color_'.$order_in_result['item_no_id'].'">
			'.$order_in_result['color'].'
			</span>
			</td>
			
			
			<td>
			<input type="hidden" readonly="true" value= "'.$order_in_result['item_bal_qty'].'" >
			</td>
			<td>
			<input type="text" id="product_'.$order_in_result['item_no_id'].'"
			onchange="changeVal(500,'.$order_in_result['item_no_id'].')"
			value="0">
			</td>
			<td>
			
			<input type="hidden" readonly="true" id="stock_'.$order_in_result['item_no_id'].'" value="0" onchange="changeVal('.$val.','.$order_in_result['item_no_id'].')">
			
			</td>
			</tr>';
			// End IF
			
			else:
			
			$product_bal_list = $product_bal_list.
            '<tr>
			<td><span id="party_name_'.$order_in_result['item_no_id'].'">
			'.$order_in_result['party_name'].'
			</span></td>
			<td>
			<span id="order_id_'.$order_in_result['item_no_id'].'">
			'.$order_in_result['order_num'].'
			</span>
			</td>
			<td>
			<span class="item_description_span">
			<input type="checkbox"'. $disabled.' onclick="funCheckBox(this,'.$order_in_result['item_no_id'].')" id="'.$order_in_result['item_no_id'].'">
			'.$order_in_result['item_code'].'
			</span>
			</td>

			<td>'.$order_in_result['item_size'].'</td>
			<td> <span id="product_color_'.$order_in_result['item_no_id'].'">
			'.addslashes($order_in_result['color']).'
			</span>
			</td>
			
			
			<td>
			<input type="text" readonly="true" value= "'.$order_in_result['item_bal_qty'].'" >
			</td>
			<td>
			<input type="text" readonly="true" id="product_'.$order_in_result['item_no_id'].'"
			onchange="changeVal('.$order_in_result['item_bal_qty'].','.$order_in_result['item_no_id'].')"
			value="0">
			</td>
			<td>
			
			<input type="text" readonly="true" id="stock_'.$order_in_result['item_no_id'].'" value="0" onchange="changeVal('.$val.','.$order_in_result['item_no_id'].')">
			
			</td>
			</tr>';

			endif;
			// END Else
				
		}
	
		$product_bal_list = $product_bal_list.'</table ></td> </tr> ';
	
        ++$index;

        // if block end here
    } else {
        if ($order_stmt_result['item_bal_qty'] == 'Completed.' || $order_stmt_result['item_bal_qty'] == 0) {
				
				$sql = $mysqli->query("SELECT * FROM `plan_tbl` where REPLACE(plan_details, ' ','') LIKE REPLACE('%".$order_stmt_result['party_name']."%', ' ','') AND REPLACE(plan_details, ' ','') LIKE '%".$order_stmt_result['order_num']."%' AND REPLACE(plan_details, ' ','') LIKE REPLACE('%".$order_stmt_result['item_code']."%', ' ','')");
		
				$stmt = $sql->fetch_assoc();
				
				$stock = ($order_stmt_result['stock'] != '') ? $order_stmt_result['stock']  : $stmt['plan_num'];
		
				//echo "<h1>".$stock."</h1>";	

			
            $product_completed_list = $product_completed_list.
                '<tr>
				<td><span id="party_name_'.$order_stmt_result['item_no_id'].'">'.
                $order_stmt_result['party_name'].
                '</span>
				</td>
				<td>
				<span id="order_id_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['order_num'].'
			</span>
				</td>
				<td>
				<span class="item_description_span">
				<input type="checkbox" '.$disabled.' onclick="funCheckBox(this,'.$order_stmt_result['item_no_id'].')\"
				id="'.$order_stmt_result['item_no_id'].'">
				'.$order_stmt_result['item_code'].'
				</span>
				</td>

				<td>'.$order_stmt_result['item_size'].'</td>
				<td><span id="product_color_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['color'].'
			</span></td>
				<td></td>
				<td>
				<input type="text" readonly="true" value= "'.$order_stmt_result['item_bal_qty'].'" >
				</td>
				<td>
				<input type="text" readonly="true" id="product_'.$order_stmt_result['item_no_id'].'"
				onchange="changeVal('.$val.','.$order_stmt_result['item_no_id'].')\"
				value="'.$order_stmt_result['production_qty'].'">
				</td>
				<td style="vertical-align:  bottom; font-weight:  600;">'.$stock.' </td>
				</tr>';
            ++$index;
            // end block of completed list
        }
        //end of else block
    }
} // end of while loop
$product_master_list = $product_bal_list.$product_completed_list;
/*
<!-- <input type=\"checkbox\" value=\"".$order_stmt_result['item_no_id']."\"> -->
*/

$product_list = $product_list.$product_bal_list;
$select_order_date_option = '';
//}  // end loop here

$party_name_array['product_list'] = $product_master_list;
$order_stmt->close();

/*---------------------------   Get order product list End  here --------------------*/

/*	echo '{"data":[{ "order_num_list": "'.$party_name_array['order_num_list'].'",
    "color_list":"'.$party_name_array['color_list'].'",
    "order_date_list" : "'.$party_name_array['order_date_list'].'"
}]}';
*/
$data = array();
$data['product_list'] = $party_name_array['product_list'];
$data2 = array();
$data2['data'][] = array('order_date_list' => $party_name_array['order_date_list'],
    'order_num_list' => $party_name_array['order_num_list'],
    'color_list' => $party_name_array['color_list'], 'product_list' => $party_name_array['product_list'], 'product_bal_list' => $product_bal_list, 'product_completed_list' => $product_completed_list, );

echo json_encode($data2);



