<?php 
	include 'conn.php';
	$conn = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);

	error_reporting(E_ALL);
	$sql = mysqli_query($conn,"SELECT pn.*, sot.* FROM party_name_tbl pn 
								INNER JOIN sale_order_tbl sot
								ON sot.party_id = pn.party_id
								
								where sot.order_num BETWEEN 16 AND 30");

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
	<div class="container col-md-10 col-md-push-3">

			<form class="form-horizontal" action="ExportOrderResult.php" method="POST" style="padding-top: 15%;">
			  <div class="form-group">
				<label class="control-label col-sm-2" for="start">Start Order No.:</label>
				<div class="col-md-4">
				  <input type="text" class="form-control" id="start"  name="start" placeholder="Enter Start Order Number">
				</div>
			  </div>
			  <div class="form-group">
				<label class="control-label col-sm-2" for="pwd">End Order No.:</label>
				<div class="col-md-4"> 
				  <input type="text" class="form-control" id="end"  name="end" placeholder="Enter End Order Number">
				</div>
			  </div>
			  <div class="form-group"> 
				<div class="col-sm-offset-2 col-sm-10">
				</div>
			  </div>
			  <div class="form-group"> 
				<div class="col-sm-offset-2 col-sm-10">
				 
				  <input type="submit" class="btn btn-success" name="submit" value="Submit">
				</div>
			  </div>
			</form>

	</div>
					 
</body>
</html>