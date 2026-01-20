<?php
ini_set('display_errors', 1);
include_once('../conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();

if ($mysqli->connect_errno)
{
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
        $mysqli->connect_error;
}

error_reporting(0);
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



global $select_order_date_option,$disabled;

$order_id  = $_POST['order_id'];

$product_bal_list = "";
$product_completed_list = "";
$product_master_list="";

$select_order_date = "<tr class=\"product_list_table\"> 
<td>Party Name</td> <td>Order No</td><td class=\"item_desc_td\"> Item Code</td>
<td> Size</td> <td> Color </td><td>Bal</td> <td>Prod</td> </tr>";

//echo $select_order_date;
error_reporting(0);
$order_id = array_unique($order_id);

foreach ($order_id as $key => $value)
{
    $order_stmt = $mysqli->query("SELECT sot.order_id, sod.item_no_id, sod.OrderItemId, sod.item_code,sod.item_description,sod.item_size,sod.stock,
		pct.product_color as product_color,sod.item_qty,sod.item_bal_qty,pnt.party_name,sot.order_num,pnt.party_name, pnt.party_id, 
		sot.order_num FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod 
		ON sod.order_id = sot.order_id Left JOIN product_color_tbl as pct 
		ON pct.product_color_id=sod.item_color_id JOIN party_name_tbl as pnt ON pnt.party_id = sot.party_id 
		WHERE sot.order_id='".$value."' AND sot.order_num != 'F-1'");
		
		/*echo "SELECT sot.order_id, sod.item_no_id,sod.item_code,sod.item_description,sod.item_size,sod.stock,
		pct.product_color as product_color,sod.item_qty,sod.item_bal_qty,pnt.party_name,sot.order_num,pnt.party_name, pnt.party_id, 
		sot.order_num FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod 
		ON sod.order_id = sot.order_id Left JOIN product_color_tbl as pct 
		ON pct.product_color_id=sod.item_color_id JOIN party_name_tbl as pnt ON pnt.party_id = sot.party_id 
		WHERE sot.order_id='".$value."' AND sot.order_num != 'F-1'";*/

    $index = 0;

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
        if ($order_stmt_result['item_bal_qty'] !== "Completed.")
        {  // if block start here
            $product_bal_list = $product_bal_list .             '<tr>
			<td><span id="party_name_'.$order_stmt_result['item_no_id'].'">
			'.$mysqli -> real_escape_string($order_stmt_result['party_name']).'
			</span></td>
			<td>
			<span id="order_id_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['order_num'].'
			</span>
			</td>
			<td>
			<span class="item_description_span">
			<input type="checkbox" $disabled onclick="funCheckBox(this,'.$order_stmt_result['item_no_id'].')"
			id="'.$order_stmt_result['item_no_id'].'">
			'.$mysqli -> real_escape_string($order_stmt_result['item_code']).' 
			</span>
			</td>

			<td>'.$order_stmt_result['item_size'].'</td>
			<td> <span id="product_color_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['product_color'].'
			</span>
			</td>';
			
						// 2nd DB Query
			
			$Avg = '0';
			$ShortFall = '0';
			$myresult = mysqli_query($connect,'SELECT * FROM  items where item = "'.$mysqli -> real_escape_string($order_stmt_result['item_code']).'"');
				
			$row = mysqli_fetch_assoc($myresult);
			
			
			$Avg = ($row['SalesFS']/$diff)/2;
			
			$ShortFall = ($row['FSSalesOrdersDue']) + ($row['available']);
			
			if($Avg > $ShortFall){
					$ToPlan = round($Avg + $ShortFall) . " Nos"; 
					}else{
						$ToPlan = '';
					}

//error_reporting(E_ALL);
			/* $stmt = mysqli_query($connect, "SELECT im.ItemName, sf.fg_productName, sf.FactoryClosing, sf.MahalgaonClosing, sf.PartyDue  from vw_itemmaster im  LEFT JOIN stockfinalreport sf ON replace(`sf`.`fg_productName`,' ','') = replace(`im`.`ItemName`,' ','') where replace(`sf`.`fg_productName`,' ','') = replace('".$order_stmt_result['item_code']."',' ','') GROUP BY REPLACE(sf.fg_productName, ' ', ''), replace(im.ItemName, ' ', '') Order By im.ItemName ASC  ");
			
			$exce=mysqli_fetch_assoc($stmt);
			
					$FactoryClosing 	= ($exce['FactoryClosing'] == '') ? '0' : $exce['FactoryClosing'];
					$MahalgaonClosing 	= ($exce['MahalgaonClosing'] == '') ? '0' : $exce['MahalgaonClosing'];
					$PartyDue 			= ($exce['PartyDue'] == '') ? '0' : ($exce['PartyDue']);
					
					$ToPlan = $PartyDue - $FactoryClosing; */ $ToPlan = '';
					
			$product_bal_list = $product_bal_list.'<td data-toggle="collapse" data-target="#accordion_'.$index.'_'.$order_stmt_result['party_id'].'_'.$order_stmt_result['order_id'].'">
			<span style="font-weight: bolder;">'.$ToPlan.' <i class="fa fa-sort" aria-hidden="true"></i></span>
			</td>';
			
			// ----- END -----//

			
			$product_bal_list = $product_bal_list.'<td>
			<input type="text" readonly="true" value= "'.$order_stmt_result['item_bal_qty'].'" >
			<input type="hidden" readonly="true" value= "'.$order_stmt_result['OrderItemId'].'"  id="ItemOrderId_'.$order_stmt_result['item_no_id'].'">
			</td>
			
			<td>
			<input type="text" readonly="true" id="product_'.$order_stmt_result['item_no_id'].'"
			onchange="changeVal('.$val.','.$order_stmt_result['item_no_id'].')"
			value="0">
			</td>
			<td>
			
			<input type="text" readonly="true" id="stock_'.$order_stmt_result['item_no_id'].'" value="0" onchange="changeVal('.$val.','.$order_stmt_result['item_no_id'].')">
			
			</td>
			</tr>';

		$order_in = $mysqli->query("SELECT (SELECT product_color FROM product_color_tbl WHERE product_color_id = sod.item_color_id) as color,
		sod.item_no_id,sod.item_code,sod.item_qty,sod.stock, sod.OrderItemId,
		sod.item_description,sod.item_size,sod.item_bal_qty,sod.production_qty,pnt.party_name,sot.order_num FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod
		ON sod.order_id = sot.order_id JOIN party_name_tbl AS pnt ON sot.party_id = pnt.party_id WHERE REPLACE(sod.item_code, ' ','') = REPLACE('".$mysqli -> real_escape_string($order_stmt_result['item_code'])."', ' ','') AND (sod.item_bal_qty  != 'Completed.' And sod.item_bal_qty  != '0') AND sod.order_id NOT IN (". implode(',', $order_id) .") order by pnt.party_name ='Factory Stock ( Finished Goods )' DESC, sod.item_no_id ASC ");
		
		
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
			'.$mysqli -> real_escape_string($order_in_result['party_name']).'
			</span></td>
			<td>
			<span id="order_id_'.$order_in_result['item_no_id'].'">
			FS-'.$count.'
			</span>
			</td>
			<td>
			<span class="item_description_span">
			<input type="checkbox"'. $disabled.' onclick="funCheckBox(this,'.$order_in_result['item_no_id'].')" id="'.$order_in_result['item_no_id'].'">
			'.$mysqli -> real_escape_string($order_stmt_result['item_code']).'
			</span>
			</td>

			<td>'.$order_in_result['item_size'].'</td>
			<td> <span id="product_color_'.$order_in_result['item_no_id'].'">
			'.$order_in_result['color'].'
			</span>
			</td>
			
			
			<td>
			<input type="hidden" readonly="true" value= "'.$order_in_result['item_bal_qty'].'" >
			<input type="hidden"  value= "'.$order_in_result['OrderItemId'].'"  id="ItemOrderId_'.$order_in_result['item_no_id'].'">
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
			'.$mysqli -> real_escape_string($order_in_result['party_name']).'
			</span></td>
			<td>
			<span id="order_id_'.$order_in_result['item_no_id'].'">
			'.$order_in_result['order_num'].'
			</span>
			</td>
			<td>
			<span class="item_description_span">
			<input type="checkbox"'. $disabled.' onclick="funCheckBox(this,'.$order_in_result['item_no_id'].')" id="'.$order_in_result['item_no_id'].'">
			'.$mysqli -> real_escape_string($order_stmt_result['item_code']).'
			</span>
			</td>

			<td>'.$order_in_result['item_size'].'</td>
			<td> <span id="product_color_'.$order_in_result['item_no_id'].'">
			'.$order_in_result['color'].'
			</span>
			</td>
			
			
			<td>
			<input type="text" readonly="true" value= "'.$order_in_result['item_bal_qty'].'" >
			<input type="hidden" readonly="true" value= "'.$order_in_result['OrderItemId'].'"  id="ItemOrderId_'.$order_in_result['item_no_id'].'">
			</td>
			<td>
			<input type="text"  readonly="true"  id="product_'.$order_in_result['item_no_id'].'"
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

	$index++;
            // if block end here
        }else{
            if ($order_stmt_result['item_bal_qty'] == "Completed.")
            {  // if block start here
		
				$sql = $mysqli->query("SELECT * FROM `plan_tbl` where REPLACE(plan_details, ' ','') LIKE REPLACE('%".$mysqli -> real_escape_string($order_stmt_result['party_name'])."%', ' ','') AND REPLACE(plan_details, ' ','') LIKE '%".$order_stmt_result['order_num']."%' AND REPLACE(plan_details, ' ','') LIKE REPLACE('%".$mysqli -> real_escape_string($order_stmt_result['item_code'])."%', ' ','')");
		
				$stmt = $sql->fetch_assoc();
				
				$stock = ($order_stmt_result['stock'] != '') ? $order_stmt_result['stock']  : $stmt['plan_num'];

                $product_completed_list = $product_completed_list.             '<tr>
			<td><span id="party_name_'.$order_stmt_result['item_no_id'].'">
			'.$mysqli -> real_escape_string($order_stmt_result['party_name']).'
			</span></td>
			<td>
			<span id="order_id_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['order_num'].'
			</span>
			</td>
			<td>
			<span class="item_description_span">
			<input type="checkbox" $disabled onclick="funCheckBox(this,'.$order_stmt_result['item_no_id'].')"
			id="'.$order_stmt_result['item_no_id'].'">
			'.$mysqli -> real_escape_string($order_stmt_result['item_code']).'
			</span>
			</td>

			<td>'.$order_stmt_result['item_size'].'</td>
			<td> <span id="product_color_'.$order_stmt_result['item_no_id'].'">
			'.$order_stmt_result['product_color'].'
			</span>
			</td>
			<td></td>
			<td>
			<input type="text" readonly="true" value= "'.$order_stmt_result['item_bal_qty'].'" >
			</td>
			
			<td>
			<input type="text" readonly="true" id="product_'.$order_stmt_result['item_no_id'].'"
			onchange="changeVal('.$val.','.$order_stmt_result['item_no_id'].')"
			value="0">
			</td>
			
			<td style="vertical-align:  bottom; font-weight:  600;">'.$stock.' </td>
			</tr>';

                $index++;
            }
        }
    }
}

$product_master_list = $product_bal_list.$product_completed_list;

$order_stmt->close();

$query = "SELECT sod.item_color_id ,
			(SELECT product_color FROM product_color_tbl WHERE product_color_id = sod.item_color_id) as color
			FROM sale_order_details as sod
			WHERE sod.order_id IN (". implode(',', $order_id) .") AND (SELECT COUNT(*) FROM ". SALE_ORDER_DETAILS ." WHERE order_id = sod.order_id AND (item_bal_qty!='Completed.' AND item_bal_qty!='0') AND item_color_id = sod.item_color_id) > 0";
//echo $query;
$color_stmt = $mysqli->query($query);

while ($color_stmt_result = $color_stmt->fetch_assoc()) {
    $color_array[$index] = $color_stmt_result['color'];
    $color_id_array[$index] = $color_stmt_result['item_color_id'];
    ++$index;
}

$result_color = array_unique($color_array);

foreach ($result_color as $key => $color_value) {
    $select_order_date_option = $select_order_date_option .
        "<option value='" . $color_value."'>" .
        $color_value . '</option>';
}

$data['data'] =  array(
    'product_master_list' => $product_master_list,
    'product_bal_list' => $product_bal_list ,
    'product_completed_list' => $product_completed_list,
    'color_list' => $select_order_date_option
);



echo json_encode($data);
