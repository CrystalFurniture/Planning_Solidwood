<?php
//ini_set('display_errors', 1);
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
/*
<td> Dscp</td>
<td>".$order_stmt_result['item_description'] ."</td> 

*/

$select_order_date ="<tr class=\"product_list_table\"> 
<td>Party Name</td> <td>Order No</td><td class=\"item_desc_td\"> Item Code</td>
<td> Size</td> <td> Color </td><td>Bal</td> <td>Prod</td></tr>";

$product_bal_list = "";
$product_completed_list = "";
$product_master_list = "";




// item color array loop start here
foreach ($color_array as $key => $color_id)
{
    //$color_id = trim($color_id);

    if(isset($_POST['order_id']) && !empty($_POST['order_id']))
    { // start of if

        $order_id = $_POST['order_id'];
        $order_sql_first = "SELECT sod.item_no_id,sod.item_code,sod.item_description,sod.item_size,
		pct.product_color as product_color,sod.item_qty,sod.item_bal_qty,pnt.party_name,sot.order_num FROM 
		sale_order_tbl as sot INNER JOIN sale_order_details as sod 
		ON sod.order_id = sot.order_id JOIN product_color_tbl as pct ON pct.product_color_id=sod.item_color_id 
		JOIN party_name_tbl as pnt ON pnt.party_id = sot.party_id
		WHERE pct.product_color like '".$color_id."' AND sot.order_id IN (" . implode(',', is_array($order_id) ? $order_id : [$order_id]) . ")";
//        echo $order_sql_first;
        $order_stmt = $mysqli->query($order_sql_first);
        $index = 0;
        // echo  $order_sql_first;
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

            if ($order_stmt_result['item_bal_qty'] !== "Completed.")
            { // start of if block

                $product_bal_list = $product_bal_list .
                    "<tr>
				<td><span id=\"party_name_".$order_stmt_result['item_no_id']."\">
			".$order_stmt_result['party_name']."
			</span>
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
				
				<td>".$order_stmt_result['item_size'] ."</td>
				<td>".$order_stmt_result['product_color'] ."</td>
				<td><input type=\"text\" readonly=\"true\" value= \"".$order_stmt_result['item_bal_qty'] ."\" > 
				</td>
				<td><input type=\"text\" readonly=\"true\" id=\"product_".$order_stmt_result['item_no_id']."\" 
				onchange=\"changeVal('".$val."','".$order_stmt_result['item_no_id']."')\" 
				value= \"0\" >    </td>
				</tr>";
                $index++;
                // end of if block
            } else{
                if ($order_stmt_result['item_bal_qty'] == "Completed.")
                {

                    $product_completed_list = $product_completed_list .
                        "<tr>
					<td><span id=\"party_name_".$order_stmt_result['item_no_id']."\">
			".$order_stmt_result['party_name']."
			</span>
					</td>
					<td>
					<span id=\"order_id_".$order_stmt_result['item_no_id']."\">
			".$order_stmt_result['order_num']."
			</span>
					</td> 
					<td> 
					<span class=\"item_description_span\">
					<input type=\"checkbox\" $disabled onclick=\"funCheckBox(this,'".$order_stmt_result['item_no_id']."')\" 
					class=\"product_check\" id=\"".$order_stmt_result['item_no_id']."\">  
					".$order_stmt_result['item_code'] ."
					</span>
					</td>

					<td>".$order_stmt_result['item_size'] ."</td>
					<td><span id=\"product_color_".$order_stmt_result['item_no_id']."\">
			".$order_stmt_result['product_color'] ."
			</span></td>
					<td>    <input type=\"text\" readonly=\"true\" value= \"".$order_stmt_result['item_bal_qty'] ."\" > 
					</td>
					<td><input type=\"text\" readonly=\"true\" id=\"product_".$order_stmt_result['item_no_id']."\" 
					onchange=\"changeVal('".$val."','".$order_stmt_result['item_no_id']."')\" 
					value= \"0\" >    </td>
					</tr>";
                    $index++;
                    // end of if block
                }
            }  // end of else block
        } //end of while loop
        /*
        <!--<input type=\"checkbox\" value=\"".$order_stmt_result['item_no_id']."\">
        -->
        */
        //echo $select_order_date.$select_order_date_option;
        // end of order if
    } else {
        $party_name = $_POST['party_name'];
        //	print_r($party_name);
        foreach ($party_name as $key => $party_name_value)
        {
            //	echo $party_name_value;
            $stmt = $mysqli->query("SELECT sot.order_id FROM party_name_tbl as pnt INNER JOIN sale_order_tbl as sot on pnt.party_id = sot.party_id WHERE
					pnt.party_name = '".$party_name_value."'");
            while ($stmt_row = $stmt->fetch_assoc())
            {
                //	echo "order id = ".$stmt_row['order_id'];

                $order_sql_second = "SELECT sod.item_no_id,sod.item_code,sod.item_description,sod.item_size,
					pct.product_color as product_color,sod.item_qty,sod.item_bal_qty,pnt.party_name,sot.order_num 
					FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod 
					ON sod.order_id = sot.order_id JOIN product_color_tbl as pct ON pct.product_color_id=sod.item_color_id 
					JOIN party_name_tbl as pnt ON pnt.party_id = sot.party_id
					WHERE pct.product_color like '%".$color_id."%' AND sot.order_id='".$stmt_row['order_id']."'";

                $order_stmt = $mysqli->query($order_sql_second);
                $index = 0;

                // echo  $order_sql_second;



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

                    if ($order_stmt_result['item_bal_qty'] !== "Completed.")
                    {  // if block start here

                        $product_bal_list = $product_bal_list .
                            "<tr>
							<td>
							<span id=\"party_name_".$order_stmt_result['item_no_id']."\">
			".$order_stmt_result['party_name']."
			</span>
							</td>
							<td>
							<span id=\"order_id_".$order_stmt_result['item_no_id']."\">
			".$order_stmt_result['order_num']."
			</span>
							</td> 
							<td> 
							<span class=\"item_description_span\">
							<input type=\"checkbox\" $disabled onclick=\"funCheckBox(this,'".$order_stmt_result['item_no_id']."')\" 
							class=\"product_check\" id=\"".$order_stmt_result['item_no_id']."\">  
							".$order_stmt_result['item_code'] ."
							</span>
							</td>
							
							<td>".$order_stmt_result['item_size'] ."</td>
							<td><span id=\"product_color_".$order_stmt_result['item_no_id']."\">
			".$order_stmt_result['product_color'] ."
			</span></td>
							<td>    <input type=\"text\" readonly=\"true\" value= \"".$order_stmt_result['item_bal_qty'] ."\" > 
							</td>
							<td>   <input type=\"text\" readonly=\"true\" id=\"product_".$order_stmt_result['item_no_id']."\" 
							onchange=\"changeVal('".$val."','".$order_stmt_result['item_no_id']."')\" 
							value= \"0\" > </td>
							</tr>";
                        $index++;
                        // if block end here
                    }else{
                        if ($order_stmt_result['item_bal_qty'] == "Completed.")
                        {
                            // if block start here
                            $product_completed_list = $product_completed_list .
                                "<tr>
								<td>
								<span id=\"party_name_".$order_stmt_result['item_no_id']."\">
			".$order_stmt_result['party_name']."
			</span>
								</td>
								<td>
								<span id=\"order_id_".$order_stmt_result['item_no_id']."\">
			".$order_stmt_result['order_num']."
			</span>
								</td> 
								<td> 
								<span class=\"item_description_span\">
								<input type=\"checkbox\" $disabled onclick=\"funCheckBox(this,'".$order_stmt_result['item_no_id']."')\" 
								class=\"product_check\" id=\"".$order_stmt_result['item_no_id']."\">  
								".$order_stmt_result['item_code'] ."
								</span>
								</td>
								
								<td>".$order_stmt_result['item_size'] ."</td>
								<td><span id=\"product_color_".$order_stmt_result['item_no_id']."\">
			".$order_stmt_result['product_color'] ."
			</span></td>
								<td>    <input type=\"text\" readonly=\"true\" value= \"".$order_stmt_result['item_bal_qty'] ."\" > 
								</td>
								<td>   <input type=\"text\" readonly=\"true\" id=\"product_".$order_stmt_result['item_no_id']."\" 
								onchange=\"changeVal('".$val."','".$order_stmt_result['item_no_id']."')\" 
								value= \"0\" >    </td>
								</tr>";
                            $index++;
                            // if block end here
                        }
                    }  // end of else block
                } // end of inner while
            }  // end of while
            /*
            <!--<input type=\"checkbox\" value=\"".$order_stmt_result['item_no_id']."\">
            -->

            */
        }	 // end of for each
        //echo $select_order_date.$select_color_code;
    } // end of else block
}  // loop end here

//$order_stmt->close();

$product_master_list= $product_bal_list.$product_completed_list;

$data['data'][] =  array('product_master_list' =>$product_master_list,
    'product_bal_list' => $product_bal_list ,'product_completed_list' => $product_completed_list);
echo json_encode($data);
//echo $select_order_date.$select_order_date_option.$select_color_code;	
