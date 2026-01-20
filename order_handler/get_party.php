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
		ON sod.party_id = pnt.party_id WHERE (SELECT COUNT(*) FROM '. SALE_ORDER_DETAILS .' WHERE order_id = sod.order_id AND (item_bal_qty!="Completed." AND item_bal_qty!="0")) > 0 ';
    $order_stmt = $mysqli->query($orderQuery);
} else {
    $orderQuery = "SELECT sod.ord_date,sod.order_id,sod.order_num FROM sale_order_tbl AS sod JOIN party_name_tbl AS pnt
    		ON sod.party_id = pnt.party_id  WHERE pnt.party_name IN ('".implode("','", $party_name)."') AND (SELECT COUNT(*) FROM ". SALE_ORDER_DETAILS ." WHERE order_id = sod.order_id AND (item_bal_qty!='Completed.' AND item_bal_qty!='0')) > 0";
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
			ON sod.party_id = pnt.party_id');
} else {
    $order_stmt = $mysqli->query("SELECT sod.ord_date,sod.order_id FROM sale_order_tbl AS sod JOIN party_name_tbl AS pnt
			ON sod.party_id = pnt.party_id  WHERE pnt.party_name IN ('".implode("','", $party_name)."')");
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
		sod.item_no_id,sod.item_code,sod.item_qty,
		sod.item_description,sod.item_size,sod.item_bal_qty,pnt.party_name,sot.order_num FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod
		ON sod.order_id = sot.order_id JOIN party_name_tbl AS pnt ON sot.party_id = pnt.party_id');
} else {
    $order_stmt = $mysqli->query("SELECT (SELECT product_color FROM product_color_tbl WHERE product_color_id = sod.item_color_id) as color,
		sod.item_no_id,sod.item_code,sod.item_qty,
		sod.item_description,sod.item_size,sod.item_bal_qty,pnt.party_name,sot.order_num FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod
		ON sod.order_id = sot.order_id JOIN party_name_tbl AS pnt ON sot.party_id = pnt.party_id WHERE pnt.party_name IN ('".implode("','", $party_name)."')");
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

    if ($order_stmt_result['item_bal_qty'] !== 'Completed.') {   // if start here

        $product_bal_list = $product_bal_list.
            '<tr>
			<td><span id="party_name_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['party_name'].'
			</span></td>
			<td>
			<span id="order_id_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['order_num']."
			</span>
			</td>
			<td>
			<span class=\"item_description_span\">
			<input type=\"checkbox\" $disabled onclick=\"funCheckBox(this,'".$order_stmt_result['item_no_id']."')\"
			id=\"".$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['item_code'].'
			</span>
			</td>

			<td>'.$order_stmt_result['item_size'].'</td>
			<td> <span id="product_color_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['color'].'
			</span>
			</td>
			<td>
			<input type="text" readonly="true" value= "'.$order_stmt_result['item_bal_qty'].'" >
			</td>
			<td>
			<input type="text" readonly="true" id="product_'.$order_stmt_result['item_no_id']."\"
			onchange=\"changeVal('".$val."','".$order_stmt_result['item_no_id']."')\"
			value=\"0\">
			</td>
			</tr>";
        ++$index;

        // if block end here
    } else {
        if ($order_stmt_result['item_bal_qty'] == 'Completed.') {
            $product_completed_list = $product_completed_list.
                '<tr>
				<td><span id="party_name_'.$order_stmt_result['item_no_id'].'">'.
                $order_stmt_result['party_name'].
                '</span>
				</td>
				<td>
				<span id="order_id_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['order_num']."
			</span>
				</td>
				<td>
				<span class=\"item_description_span\">
				<input type=\"hidden\" $disabled onclick=\"funCheckBox(this,'".$order_stmt_result['item_no_id']."')\"
				id=\"".$order_stmt_result['item_no_id'].'">
				'.$order_stmt_result['item_code'].'
				</span>
				</td>

				<td>'.$order_stmt_result['item_size'].'</td>
				<td><span id="product_color_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['color'].'
			</span></td>
				<td>
				<span class="item_description_span">
				<input type="checkbox" $disabled onclick="funCheckBox(this,"'.$order_stmt_result['item_no_id']."')\"
				id=\"".$order_stmt_result['item_no_id'].'">
				
				</span>
				</td>
				<td>
				<input type="text" readonly="true" id="product_'.$order_stmt_result['item_no_id']."\"
				onchange=\"changeVal('".$val."','".$order_stmt_result['item_no_id']."')\"
				value=\"0\">
				</td>
				</tr>";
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

