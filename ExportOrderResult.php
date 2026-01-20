<?php 
	include 'conn.php';
	$conn = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);

	error_reporting(E_ALL);
	
	if(isset($_POST['submit'])) {
		
		$start = $_POST['start'];
		$end = $_POST['end'];
		
	$sql = mysqli_query($conn,"SELECT pn.*, sot.* FROM party_name_tbl pn 
								INNER JOIN sale_order_tbl sot
								ON sot.party_id = pn.party_id
								
								where sot.order_num BETWEEN ".$start." AND ".$end);
?>
<html>
<head>
  <title>Excel</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
	
	<style>
		.p-5 {
			padding: 5px;
			}
		
		.table-bordered>tbody>tr>td {
		font-size: 12px !important;
		}
		
	</style>
	
</head>
<body>
<?php include_once('LeftNavigation.php'); ?>
	<div class="container col-md-10 col-md-push-2">
			<div class="p-5">
			<input type="button" class="btn btn-success" onclick="tableToExcel('testTable', 'Shivek')" value="Excel">
			</div>
	<table class="table table-bordered" id="testTable" border='100'>
						
						<?php 
							while($row = mysqli_fetch_assoc($sql))
							{
						?>
							<tr>
								 <td colspan="7" style="font-size: 20PX !IMPORTANT; font-weight: 900;  text-align: center;" border='100'>
									<?php echo $row['party_name'];?>
								 </td>
							 </tr>

							 <tr >
								 <td colspan="2" style="font-size: 14px; font-weight: 900;" border='100'>
								  SR. NO.
								 </td>

								 <td style="font-size: 14px; font-weight: 900;" border='100'>
								 ORDER NO. <?php echo $row['order_num'];?>
								 </td>

								 <td style="font-size: 14px; font-weight: 900;" border='100'>
								 <?php echo $row['ord_date'];?>
								 </td>

								 <td colspan="3" style="font-size: 14px; font-weight: 900;" border='100'>
								 Delivery Date: 
								 </td>
							 </tr>

							 <tr>
								<td> Sr No</td>
								<td> Code </td>
								<td> Description </td>
								<td> Size  </td>
								<td> Note  </td>
								<td> Color </td>
								<td> QTY </td>
							</tr>
								<?php
									$sql1 = mysqli_query($conn,"SELECT pn.*, pct.*, sot.*, sod.* FROM party_name_tbl pn 
									INNER JOIN sale_order_tbl sot
									ON sot.party_id = pn.party_id
									INNER JOIN sale_order_details sod
									ON sot.order_id = sod.order_id
									INNER JOIN product_color_tbl pct
									ON sod.item_color_id = pct.product_color_id
									where sot.order_num =".$row['order_num']);
									
										$i = 1;
									while($row1 = mysqli_fetch_assoc($sql1))
									{

									?>
								<tr>
									<td> <?php echo $i++; ?></td>
									<td> <?php echo $row1['item_code'];?> </td>
									<td> <?php echo $row1['item_description'];?> </td>
									<td> <?php echo $row1['item_size'];?> </td>
									<td>  </td>
									<td> <?php echo $row1['product_color'];?> </td>
									<td> <?php echo $row1['item_qty'];?> </td>
								</tr>
							<?php 
								}
								echo '<tr>  <td colspan="7" style="font-size: 14px; font-weight: 900;  text-align: center;"> 			</td>
								</tr>';
							}
							?>


	</table>


						 
	</div>
					 
<script>
	var tableToExcel = (function() {
    var uri = 'data:application/vnd.ms-excel;base64,',
        template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>',
        base64 = function(s) {
            return window.btoa(unescape(encodeURIComponent(s)))
        },
        format = function(s, c) {
            return s.replace(/{(\w+)}/g, function(m, p) {
                return c[p];
            })
        }
    return function(table, name) {
        if (!table.nodeType) table = document.getElementById(table)
        var ctx = {
            worksheet: name || 'Worksheet',
            table: table.innerHTML
        }
        window.location.href = uri + base64(format(template, ctx))
    }
})()    
</script>
<?php 

	}
	
?>
</body>
</html>