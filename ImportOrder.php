<?php
include_once 'conn.php';
date_default_timezone_set("Asia/Kolkata");

// Tally database connection (set in conn.php)
$connectPHP = getTallyConnection();



$conn = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);
 	$from = date('Y-m-d H:i:s', strtotime('-90 day', time()));


	$to = date("Y-m-d H:i:s", strtotime('+1 day', time())) ;




 $result = [];
 
 // ordereport view includes timestamp and ProductPolish / ProductWood / ProductFabric
 $stmt = mysqli_query($connectPHP, "SELECT * FROM ordereport where STR_TO_DATE(timestamp, '%Y-%m-%d %H:%i:%s') BETWEEN '".$from."' AND '".$to."' ORDER BY torder_id DESC");

 
 while($row = mysqli_fetch_assoc($stmt)){
	 
	 $result[] = $row;
 }

 
 /* echo "<pre>";
 print_r(array_unique($orderNum));
echo "</pre>"; */
error_reporting(E_ALL);
	if(isset($_POST['ImportOrderNum'])){

		$OrderId = implode(' , ', array_unique($_POST['OrderNum_chk']));

		$Import = [];

		$stmt = mysqli_query($connectPHP, "SELECT * FROM ordereport where torder_id IN (" . $OrderId . ") ORDER BY torder_id DESC");

		while ($row = mysqli_fetch_assoc($stmt)) {
		    
		    $Import[] = $row;
		}

		foreach ($Import as $key => $value) {
		    
		    
		    
		    $orderNo       = $value['orderNum'];
		    $partyName     = str_replace("&amp;", "&", addslashes($value['CustomerName']));
		    $productName   = mysqli_real_escape_string($connectPHP, $value['ProductName']);
		    $productDesc   = mysqli_real_escape_string($connectPHP, $value['ProductDescription']);
		    $productColor  = mysqli_real_escape_string($connectPHP, $value['ProductColor']);
		    $productSize   = mysqli_real_escape_string($connectPHP, $value['ProductSize']);
		    $productPolish = mysqli_real_escape_string($connectPHP, trim((string) $value['ProductPolish']));
		    $productWood   = mysqli_real_escape_string($connectPHP, trim((string) $value['ProductWood']));
		    $productFabric = mysqli_real_escape_string($connectPHP, trim((string) $value['ProductFabric']));
		    $productQty    = $value['product_quantity'];
		    $productBalQty = $value['product_BalQty'];
		    $orderDate     = $value['creation_date'];
		    $OrderItemId   = $value['torder_id'];
		    
		    //Party Name
		    
		    $party_sql = 'SELECT * FROM ' . PARTY_NAME_TBL . " WHERE REPLACE(party_name, ' ','') = REPLACE('" . $partyName . "', ' ', '')";
		    
		    //        echo $party_sql . "</br>";
		    $result = mysqli_query($conn, $party_sql);
		    
		    if (mysqli_num_rows($result) > 0) {
		        $party_name_row = mysqli_fetch_assoc($result);
		        
		        $party_id = $party_name_row['party_id'];
		        //echo $Row[20] . " party_id = $party_id </br>";
		    } else {
		        $sql = "INSERT INTO " . PARTY_NAME_TBL . " (party_name) VALUES ('" . addslashes($value['CustomerName']) . "')";
		        
		        mysqli_query($conn, $sql);
		        $party_id = mysqli_insert_id($conn);
		    }
		    
		    // Order Query
		    $queryOrderSql = 'SELECT * FROM ' . SALE_ORDER_TBL . " WHERE order_num = '" . $orderNo . "'";
		    
		    $orderFetched = mysqli_query($conn, $queryOrderSql);
		    
		    if (mysqli_num_rows($orderFetched) > 0) {
		        $order_row = mysqli_fetch_assoc($orderFetched);
		        
		        $order_id = $order_row['order_id'];
		    } else {
		        // preparing query for inserting order
		        $sql = 'INSERT INTO ' . SALE_ORDER_TBL . " (order_num,ord_date,party_id) VALUES('" . $orderNo . "','" . $orderDate . "','" . $party_id . "')";
		        
		        mysqli_query($conn, $sql);
		        
		        $order_id = mysqli_insert_id($conn);
		    }
		    
		    // Color Query
		    $color = 'SELECT * FROM ' . PRODUCT_COLOR_TBL . " WHERE product_color = '" . $productColor . "'";
		    
		    $colorFetched = mysqli_query($conn, $color);
		    
		    if (mysqli_num_rows($colorFetched) > 0) {
		        $row_color = mysqli_fetch_assoc($colorFetched);
		        $color_id  = $row_color['product_color_id'];
		        
		    } else {
		        $color_stmt = 'INSERT INTO ' . PRODUCT_COLOR_TBL . '(product_color) VALUES ("' . $productColor . '")';
		        
		        mysqli_query($conn, $color_stmt);
		        
		        $color_id = mysqli_insert_id($conn);
		    }
		    
		    // Order Details
		    $detail = 'SELECT * FROM ' . SALE_ORDER_DETAILS . " WHERE order_id = '" . $order_id . "' AND item_code = '" . $productName . "' AND item_size = '" . $productSize . "' AND item_description = '" . $productDesc . "' ";
		    
		    $detailFetched = mysqli_query($conn, $detail);
		    
		    if (mysqli_num_rows($detailFetched) > 0) {
		        
		        $row_detail = mysqli_fetch_assoc($detailFetched);
		        $detail_id  = $row_detail['item_no_id'];

		        // Existing line created without OrderItemId (manual / xls upload) - link it to the imported order item
		        if (trim($row_detail['OrderItemId']) == '' || $row_detail['OrderItemId'] == '0') {
		            mysqli_query($conn, 'UPDATE ' . SALE_ORDER_DETAILS . ' SET OrderItemId = "' . $OrderItemId . '" WHERE item_no_id = "' . $detail_id . '"');
		            $row_detail['OrderItemId'] = $OrderItemId;
		        }

		        // Bring Polish / Wood / Fabric over from the order (only for the line that belongs to this order item)
		        if ($row_detail['OrderItemId'] == $OrderItemId) {
		            mysqli_query($conn, 'UPDATE ' . SALE_ORDER_DETAILS . ' SET item_polish = "' . $productPolish . '", item_wood = "' . $productWood . '", item_fabric = "' . $productFabric . '" WHERE item_no_id = "' . $detail_id . '"');
		        }

		    } else {
		        $stmt = 'INSERT INTO ' . SALE_ORDER_DETAILS . ' (order_id, OrderItemId, item_code,item_description,item_size,item_color_id,item_polish,item_wood,item_fabric,item_qty,production_qty,item_bal_qty,item_std) VALUES ("' . $order_id . '", "' . $OrderItemId . '", "' . $productName . '", "' . $productDesc . '", "' . $productSize . '", "' . $color_id . '", "' . $productPolish . '", "' . $productWood . '", "' . $productFabric . '","' . $productQty . '", "' . $productBalQty . '", "' . $productBalQty . '", "S")';
		        
		        mysqli_query($conn, $stmt);
		        
		        $detail_id = mysqli_insert_id($conn);
		    }
		    
		    
		}

		echo '<script>alert("Order successfully Imported")</script>';
		echo '<script>window.location.href="show_order_list.php"</script>';

		 /* echo "<pre>";
			 print_r($Import);
			echo "</pre>"; */
	}


?>
<!DOCTYPE html>
<html>
<head>
    <title>Crystal Furniture</title>
    <script type="text/javascript" src="js/jquery-1.10.2.js"></script>
    <script type="text/javascript" src="js/get_edit.js"></script>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.min.css">
    <!-- <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css"> -->
    <link rel="stylesheet" type="text/css" href="css/pop_up.css">
    <link rel="stylesheet" type="text/css" href="css/order_module.css">
    <style>
    	td, th {
    	padding: 5px;
		}
    </style>

	<script>
	$(document).ready(function(){
	  $("#myInput").on("keyup", function() {
	    var value = $(this).val().toLowerCase();
	    $("#OrderDetail_List tr").filter(function() {
	      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
	    });
	  });
	});
	</script>

</head>

<body>
<?php include_once('LeftNavigation.php'); ?>
<br>
<center>
	<h2>Select Order To Import</h2>
</center>
	
	<div class="searchBar" style="text-align: right; padding-right: 100px;">	
		 <input id="myInput" type="text" placeholder="Search Here..." style="margin-top: 0px;">
	</div>

<center>
<table class="product_list_table"  border="1">
        <thead>
            <tr>
	            <th>Party Name</th>
	            <th>Order Number</th>
	            <th>Order Date</th>
	            <th>Product Name</th>
	            <th>Description</th>
	            <th>Polish</th>
	            <th>Wood</th>
	            <th>Fabric</th>
	            <th>Quantity</th>
	            <th>To Be Imported</th>
        	</tr>
        </thead>
 <form method='POST'>
 	<tbody id="OrderDetail_List">
 <?php
foreach($result as $key => $value){     ?>  
        <tr>
            <td><?= str_replace("&amp;", "&", addslashes($value['CustomerName'])); ?></td>
            <td><?= $value['orderNum']; ?></td>
            <td><?= $value['creation_date'] ?></td>
            <td><?= $value['ProductName']; ?></td>
            <td><?= $value['ProductDescription']; ?></td>
            <td><?= htmlspecialchars((string) $value['ProductPolish']); ?></td>
            <td><?= htmlspecialchars((string) $value['ProductWood']); ?></td>
            <td><?= htmlspecialchars((string) $value['ProductFabric']); ?></td>
            <td><?= $value['product_quantity']; ?></td>
			<td style="text-align: center;">
	          <input type="checkbox" name="OrderNum_chk[]" value="<?= $value['torder_id']; ?>"> 
          </td>

        </tr>
<?php } ?>

	</tbody>
	<tr>
		<td style="text-align: center;" colspan="10">
	          <input type="submit" class="btn btn-success" name="ImportOrderNum" value="Import"> 
          </td>
	</tr>

</form>
</table>
</center>
</body>
</html>
