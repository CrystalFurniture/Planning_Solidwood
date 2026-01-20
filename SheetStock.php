<?php
session_start();
error_reporting(0);
include_once('conn.php');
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
$party_name_array = $_POST['party_name_array'];
$order_id_array = $_POST['order_id_array'];
$product_color_array = $_POST['product_color_array'];
$fs_order_array = $_POST['fs_order_array'];


/*   echo "<pre>";
// Qty
print_r($order_id_array);

//Product ID
//print_r($item_id_array);

echo "</pre>";  */


foreach ($item_id_array as $key => $item_id)
{
    // echo "item_id" .$item_id;

    $item_stmt = $mysqli->query("SELECT item_qty,item_code,item_bal_qty FROM sale_order_details WHERE item_no_id ='".$item_id."'");
    if($result = $item_stmt->fetch_assoc())
    {
        $item_qty = $result['item_qty'];
        $item_code = $result['item_code'];
		$item_code = str_replace(' ', '', $item_code);
		
    }

    // echo  "item code = " .$item_code;
    $prod_name_sql = "SELECT * FROM product_name WHERE REPLACE(prod_name, ' ', '') = '".$item_code."'" ;

    if ($mysqli->query($prod_name_sql)->fetch_assoc())
    {/*----------start here ---------------*/
        // echo  "item code = " .$item_code;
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


    }

}/* ----------     end loop          ---------------*/





global $show_detail_array;
if (is_array($product_name) || is_object($product_name))
{
	foreach ($party_name_array as $key => $value)
	{
    $show_detail_array[$key]['party_name'] = trim($party_name_array[$key]);
    $show_detail_array[$key]['order_id'] = trim($order_id_array[$key]);
    $show_detail_array[$key]['color'] = $product_color_array[$key];
    // end of for loop
	}
}

foreach ($product_not_present as $key => $value)
{
    $show_detail_array[$key]['color'] = $product_color_array[$key];
    $show_detail_array[$key]['product_qty'] = $product_value_array[$key];
    $show_detail_array[$key]['order_id'] = trim($order_id_array[$key]);
    $show_detail_array[$key]['product_name'] = $value;
}

$_SESSION['product_name_new'] = $product_name ;
$_SESSION['product_qty_new'] = $product_name_temp;
$_SESSION['party_name_array_new']= $party_name_array;

 
/*  echo "<pre>";
print_r($_SESSION['product_name_new']);
print_r($_SESSION['product_qty_new']);

echo "</pre>"; */ 

$products = implode("', '", $_SESSION['product_name_new']);
// Changes Use Product_info array	 

$data = array();
?>

	<table id="SheetStock" class="display" style="width:100%" data-page-length="25" >
			<thead>
            <tr>
	    <th>Sr. No.</th>
	    <th>Sheet Color</th>
	    <th>Sheet Thick</th>
	    <th>Approx Sq. Meter</th>
	    <th>Approx. Sheet 8x6</th>
		
            </tr>
        </thead>
        <tbody>
		 
	<?php 

	$sumArray = array();
	$conn    = mysqli_connect(HOST_NAME, USER_NAME, PASSWORD, DB_NAME) or die("Error : ".mysql_error());		

	
		
		$query = "SELECT DISTINCT pd.prod_colour, pd.prod_thick  FROM product_details pd inner join product_name pn
					ON pd.prod_detail_id = pn.prod_id
					WHERE pn.prod_name in ( '".$products."')  AND pd.prod_colour NOT LIKE '%HARDWARE%' AND pd.prod_colour NOT LIKE '%Lipping%' AND pd.prod_colour NOT LIKE '%PACKING%'  Group By pd.prod_colour, pd.prod_thick order by prod_colour ASC" ;
		
		
			
        $result = mysqli_query($conn, $query);
		
		$counter = 1;

		while ($row = mysqli_fetch_array($result)) {
			
			
		foreach ($_SESSION['product_name_new'] as $key => $value) {
		//echo $row['prod_detail_id'];
				

			 $sql1 = "SELECT SUM((prod_length*prod_width)/1000000*(prod_copies*'".$_SESSION['product_qty_new'][$key]."')) AS TotalQty, prod_colour, prod_thick FROM product_details pd inner join  product_name pn
								ON pd.prod_detail_id = pn.prod_id Where prod_colour = '".$row['prod_colour']."' AND prod_thick = '".$row['prod_thick']."' AND prod_name = '".$value."'";

			$result1 = mysqli_query($conn, $sql1);
			
			//$data = array(); // create a variable to hold the information
				$i += 1;
			while($row1 = mysqli_fetch_assoc($result1)){
			
			if($row1["TotalQty"] != 0):

			$data[$i] = $row1;
			
			endif;
			}
		}
	}			

			$res  = array();
			foreach($data as $vals){
				if(isset($vals['prod_colour']) && isset($vals['prod_thick']))
				{
					$res[$vals['prod_colour'].'-'.$vals['prod_thick']]['prod_colour']      	= $vals['prod_colour'];
					$res[$vals['prod_colour'].'-'.$vals['prod_thick']]['prod_thick']   	  	= $vals['prod_thick'];
					$res[$vals['prod_colour'].'-'.$vals['prod_thick']]['TotalQty']	 		+= $vals['TotalQty'];
					

				}
				else{
					$res[$vals['prod_colour'].'-'.$vals['prod_thick']]  = $vals;
				}
			}

			/* echo "<pre>";
			print_r($res); */

		$Total = 0;
	foreach($res as $val){
		$Total 		+= $val['TotalQty']; 
		$TotalSheet += $val['TotalQty']/4.4652; 
	?>
	<tr>
		<?php $sheet = $val['TotalQty']/4.4652; ?>
				
        <td><?php echo $counter++; ?></td>
        <td><?php echo $val["prod_colour"] ?></td>
        <td><?php echo $val["prod_thick"] ?></td>
        <td>
		<?php echo (round($val['TotalQty'],2));?>
		</td>
        <td>
		<?php echo (round($sheet,2));?>
		</td>
    </tr>
	<?php 
		
	}	?>
	
       </tbody>
        <tfoot>
            <tr>
	    <th></th>
	    <th></th>
	    <th>Total</th>
	    <th><?php echo (round($Total,2));?></th>
	    <th><?php echo (round($TotalSheet,2));?></th>
		
            </tr>
        </tfoot>
    </table>	


<script>
$(document).ready(function() {
    $('#SheetStock').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            { extend: 'copyHtml5', footer: true },
            { extend: 'excelHtml5', footer: true },
            { extend: 'csvHtml5', footer: true },
            { extend: 'pdfHtml5', footer: true }
        ]
    } );
} );


</script>

<?php 
unset($_SESSION['order_id_new']);
unset($_SESSION['product_name_new']);
unset($_SESSION['product_qty_new']);
unset($_SESSION['prod_des_new']);
unset($_SESSION['product_not_present_new']);
unset($_SESSION['party_name_array_new']);
unset($_SESSION['prod_info_new']);

?>

