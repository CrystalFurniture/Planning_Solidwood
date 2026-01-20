<!doctype html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta charset="utf-8">
    <title>Total Sheet For Balance Order</title>
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-theme.css"> -->
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css"> -->
    <link rel="stylesheet" type="text/css" href="css/order_module.css">
    <script src="js/jquery-1.10.2.js"></script>
    <script src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="bootstrap/js/bootstrap.js"></script>
    <style type="text/css">
        /*#menu_id_1{*/
            /*background-color: #1AAE88;*/
        /*}*/
        .menu-items:hover{
            background-color: #1AAE88;
        }
        #content{
            padding-top: 50px;
        }
        .item_description_span {
            margin-left: 0px;
            /*width: 150px;*/
        }
    </style>


<!--Data Table Declarations-->

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.1/css/buttons.dataTables.min.css">

<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.flash.min.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.print.min.js"></script>

<!--/Data Table Declarations-->



</head>
<body>
<div class="container-fluid">
<?php include_once('LeftNavigation.php'); ?>


<?php
@session_start();

include_once('conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();
if ($mysqli->connect_errno)
{
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
        $mysqli->connect_error;
}
	$conn    = mysqli_connect(HOST_NAME, USER_NAME, PASSWORD, DB_NAME) or die("Error : ".mysql_error());		

//error_reporting(E_ALL);
	
$product_name_temp = array();


global $product_name, $i, $TotalQty , $TotalSheet ;



    $item_stmt = $mysqli->query("SELECT sot.order_id AS OrderNum, sod.item_no_id,sod.item_code,
		pct.product_color as product_color,sod.item_qty,SUM(sod.item_bal_qty) AS item_bal_qty, pnt.party_name,
		sot.order_num FROM sale_order_tbl as sot INNER JOIN sale_order_details as sod 
		ON sod.order_id = sot.order_id Left JOIN product_color_tbl as pct 
		ON pct.product_color_id=sod.item_color_id JOIN party_name_tbl as pnt ON pnt.party_id = sot.party_id 
		WHERE item_bal_qty != 'Completed.' AND item_bal_qty != '' AND item_bal_qty != '0'   AND pnt.party_name NOT LIKE '%Factory Stock ( Finished Goods )%' Group BY item_code order BY product_color ASC ");


    while($result = $item_stmt->fetch_assoc())
    {
        $item_qty = $result['item_qty'];
        $item_code = $result['item_code'];
        $item_bal = $result['item_bal_qty'];
		$item_code = str_replace(' ', '', $item_code);
		$product_name[] = str_replace(' ', '', $item_code);
        $item_balance[] = $result['item_bal_qty'];

	}

/* ----------     end loop          ---------------*/


$_SESSION['product_name_new'] = $product_name ;
$_SESSION['product_qty_new'] = $item_balance;

$products = implode("', '", $_SESSION['product_name_new']);

$data = array();
?>
	<div id="content">
			<div id="inner_content" >
				<div id="col-md-12" style="margin-left: 35px;">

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

	
		
			
		foreach ($_SESSION['product_name_new'] as $key => $value) {
				

			 $sql1 = "SELECT SUM((prod_length*prod_width)/1000000*(prod_copies*'".$_SESSION['product_qty_new'][$key]."')) AS TotalQty, prod_colour, prod_thick, prod_name FROM product_details pd inner join  product_name pn
								ON pd.prod_detail_id = pn.prod_id Where  prod_name = '".$value."' AND pd.prod_material_type = 'Sheet Good' GROUP BY prod_colour , prod_thick, prod_name order by prod_colour ASC";

								$result1 = mysqli_query($conn, $sql1);
			
				$i += 1;
			while($row1 = mysqli_fetch_assoc($result1)){
						
			if($row1["TotalQty"] != 0):

			$data[] = $row1;
			
			endif;
			}
		}
		

			$res  = array();
			foreach($data as  $vals){
				
				
				if(isset($vals['prod_colour']) && isset($vals['prod_thick']))
//				if(in_array($res[$vals['prod_colour'].'-'.$vals['prod_thick']]['prod_colour'], $data))
				{
					$res[$vals['prod_colour'].'-'.$vals['prod_thick']]['prod_colour'] = $vals['prod_colour'];
					$res[$vals['prod_colour'].'-'.$vals['prod_thick']]['prod_thick']  = $vals['prod_thick'];
					$res[$vals['prod_colour'].'-'.$vals['prod_thick']]['TotalQty']	+= $vals['TotalQty'];
					
				}
				else
				{
					$res[$vals['prod_colour'].'-'.$vals['prod_thick']]['prod_colour'] = $vals['prod_colour'];
					$res[$vals['prod_colour'].'-'.$vals['prod_thick']]['prod_thick']  = $vals['prod_thick'];
					$res[$vals['prod_colour'].'-'.$vals['prod_thick']]['TotalQty']	= $vals['TotalQty'];
				}
			}

			  /*  echo "<pre>";
			print_r($res);   */
			$key_values = array_column($res, 'prod_colour'); 
			array_multisort($key_values, SORT_ASC, $res);
			

		$Total = 0;
		$counter = 1;
	foreach($res as $val){
		$Total 		+= $val['TotalQty']; 
		$TotalSheet += $val['TotalQty']/4.4652; 
		
		if(round($val['TotalQty'],2) > 0):
	?>
	<tr>
		<?php $sheet = $val['TotalQty']/4.4652; ?>
				
        <td><?php echo $counter++; ?></td>
        <td><?php echo $val["prod_colour"] ?></td>
        <td style="text-align: center;"><?php echo $val["prod_thick"] ?></td>
        <td style="text-align: center;">
		<?php echo (round($val['TotalQty'],2));?>
		</td style="text-align: center;">
        <td style="text-align: center;">
		<?php echo (round($sheet,2));?>
		</td>
    </tr>
	<?php 
		endif;
	}	?>
	
       </tbody>
        <tfoot>
            <tr>
	  <th></th>
	    <th></th>
	    <th style="text-align: center;">Total</th>
	    <th style="text-align: center;"><?php echo (round($Total,2));?></th>
	    <th style="text-align: center;"><?php echo (round($TotalSheet,2));?></th>
		
            </tr>
        </tfoot>
    </table>	

			</div>
		</div>
	</div>
</div>
<script>
$(document).ready(function() {
    $('#SheetStock').DataTable( {
        dom: 'Bfrtip',
		"order": [],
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

