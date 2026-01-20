<?php
/**
 * PHPExcel - Excel data import to MySQL database script example
 * ==============================================================================
 * 
 * @version v1.0: PHPExcel_excel_to_mysql_demo.php 2016/03/03
 * @copyright Copyright (c) 2016, http://www.ilovephp.net
 * @author Sagar Deshmukh <sagarsdeshmukh91@gmail.com>
 * @SourceOfPHPExcel https://github.com/PHPOffice/PHPExcel, https://sourceforge.net/projects/phpexcelreader/
 * ==============================================================================
 *
 */
 include('conn.php');
  include("includes/session.php"); 
$connectPHP = mysqli_connect('localhost', 'root', '', 'tally_io');
error_reporting(0);
	$result = mysqli_query($conn,"SELECT * FROM tbl_plant WHERE p_id = '".$_SESSION['machine_id']."'");
	$sql = mysqli_fetch_assoc($result);
 ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Crystal Furniture</title>
	
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-theme.css"> -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>

	  <link rel="stylesheet" type="text/css" href="css/jquery.dataTables.min.css">
	  <link rel="stylesheet" type="text/css" href="css/jquery-ui.css">
	  <link rel="stylesheet" type="text/css" href="css/buttons.dataTables.min.css">

<style>

.tabcontent {
  display: none;
  padding: 6px 12px;
  border: 1px solid #ccc;
  border-top: none;
}

</style>
	
</head>
<body onload="startTime()">

<?php include 'nav.php'; ?>
<div class="container">
<!--  <form action="" method="post"> -->
<div id="col-md-12">
<h2 class="alert-heading">Pending For Production!</h2>
	<?php if(isset($_GET['errmsg'])) { ?>
		<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a>
			<h4 class="alert-heading">Error!</h4>
	<?php echo unserialize(base64_decode($_GET['errmsg']));?></a> </div>
	<?php } 
	if(isset($_GET['infomsg'])) { ?>
		<div class="alert alert-block"> <a class="close" data-dismiss="alert" href="#">×</a>
			<h4 class="alert-heading">Warning!</h4>
	<?php echo unserialize(base64_decode($_GET['infomsg']));?></a> </div>
	<?php } 
	if(isset($_GET['sucmsg'])) {?>
		<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a>
		<h4 class="alert-heading">Success!</h4>
	<?php echo unserialize(base64_decode($_GET['sucmsg']));?></a>  </div>
	<?php } ?>	

	<div>
                <div class="card">

					<table id="pending" class="display" style="width:100%" data-page-length="100" >
						<thead>
						<tr>
						<th>Sr. No.</th>
						<th>Plan No</th>
						<th>Action</th>
						</tr>
						</thead>
						<tbody>
					<?php 
						
						
						 $result = mysqli_query($conn,"SELECT p_id FROM tbl_plant WHERE p_id = '".$_SESSION['machine_id']."'");
								$sql = mysqli_fetch_assoc($result);

						$query = mysqli_query($conn, "SELECT plan_num, plan_details, as_id from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.packing = 1 AND pack_user = '".$_SESSION['user_id']."' AND (plan_num NOT LIKE '%KITCHEN%' AND plan_num NOT LIKE '%RPL%' )  AND (STR_TO_DATE(REPLACE(ta.complete_packDate, '/', '-'), '%d-%m-%Y') > '2022-04-03') ORDER BY as_id DESC LIMIT 0, 200 "); 

							$counter = 1;
							error_reporting(E_ALL);

							while ($row = mysqli_fetch_assoc($query)) {
				
							 $plan_update = '';
								$details = explode(':', $row['plan_details']);
								$details = json_decode($row['plan_details'],true);
								
								foreach ($details as $key => $value) {
								 
								$resultNew = mysqli_query($connectPHP,"SELECT SUM(fg_Factory) AS TotalQty FROM tbl_finishedgoods WHERE fg_partyName  ='".$value['party_name']."' AND fg_orderNum = '".$value['order_id']."' AND fg_productName ='".$value['product_name']."' AND fg_plan_num = '".$row["plan_num"]."' ");
						
								$sqlNew = mysqli_fetch_assoc($resultNew);
										
								$return = $sqlNew['TotalQty'] > 0 ? $sqlNew['TotalQty'] : 0;
										
								//echo $return;
								
								if($value['product_qty'] - $return > 0){
									
										$data[] = $row;
	
									}
								}

							 } 
							 
						$dataNew = array_map("unserialize", array_unique(array_map("serialize", $data)));
						foreach($dataNew as $key => $val){ ?>
						<tr>
						<td><?php echo $counter++; ?></td>
						<td><?php echo $val["plan_num"] ?></td>

								<td class="center">
									<a href="DetailPlan.php?id=<?php echo $val["as_id"] ?>"> View </a>
								  
							 
					</tr>
							 
					<?php	}  ?>	 
                      </tbody>
                    </table>

				</div>
				</div>




  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>

  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>


  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>


  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/dataTables.jqueryui.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.colVis.min.js"></script>

  <script>
 $(document).ready(function() {
 $('#pending').DataTable({ }); 

	
} );



</script>

  
</div>
<div class="loading"></div>
</div>
</body>
</html>
