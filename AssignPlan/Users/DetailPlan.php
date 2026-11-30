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
 error_reporting(E_ALL);
 					// Create connection
					// Tally database connection (set in conn.php)
					$connectPHP = getTallyConnection();
					
  $PHPsql = '';

  date_default_timezone_set("Asia/Calcutta");   
	$time = date("h:i:s A");
	$date = date('d/m/Y');
	error_reporting(E_ALL);	
		 $result = mysqli_query($conn,"SELECT * FROM tbl_plant WHERE p_id = '".$_SESSION['machine_id']."'");
		$sql = mysqli_fetch_assoc($result);


	if (isset($_POST['revise'])){
		
		
	 if (isset($_POST['plan_id_revise']) && $_POST['reason'] != ""){
			
			$user = $_SESSION['login_user'];
			
			$query = mysqli_query($conn,"SELECT * FROM plan_tbl WHERE plan_id = '".$_POST['plan']."'");
			$row = mysqli_fetch_array($query);
				if($query){
						
						$query1 = mysqli_query($conn,"SELECT * FROM revise_plan WHERE plan_id = '".$_POST['plan']."' order by rev_id DESC");
						$row1 = mysqli_fetch_array($query1);
						
						$num_rows = mysqli_num_rows($query1);
						
					 if($num_rows == 0){
						 $plan_details = $row['plan_details'];
						$result1 = mysqli_query($conn,"INSERT INTO revise_plan(plan_id, plan_num, status, rev_reason, rev_num, rev_from, rev_date, rev_time)
						values('".$row['plan_id']."', '".$row['plan_num']."',   '".$row['status']."',   '".$_POST['reason']."', '1',   '".$user."',   '".$date."',   '".$time."')");
						
						//echo $row['plan_id'] . "</br> ". $row['plan_num'] . "</br> ". $row['plan_details'] . "</br> ". $row['status'] . "</br> ";

						}else{
							$plan_details = $row['plan_details'];

							$rev_num = $row1['rev_num']+1;
						$result1 = mysqli_query($conn,"INSERT INTO revise_plan(plan_id, plan_num,  status, rev_reason, rev_num, rev_from, rev_date, rev_time)
						values('".$row['plan_id']."', '".$row['plan_num']."', '".$row['status']."',  '".$_POST['reason']."','".$rev_num."' ,  '".$user."',   '".$date."',   '".$time."')");

						}

				}	
				$last_id = mysqli_insert_id($conn);	
				
			$query2 = mysqli_query($conn,"SELECT * FROM tbl_assign WHERE as_id = '".$_POST['assignId']."'");
			$row2 = mysqli_fetch_array($query2);
				if($query2){
						
						$result1 = mysqli_query($conn,"INSERT INTO tbl_revise (as_id, pln_id)
						values('".$row2['as_id']."', '".$last_id."')");

				}	
				$rev_id = mysqli_insert_id($conn);	
				
				
				
			$plan = $_POST['plan_id_revise'];
			foreach($plan as $key=>$val){
				
					$result_rev = mysqli_query($conn, "SELECT * from tbl_assign_plan WHERE tap_id = '".$val."'");
					$row_rev = mysqli_fetch_array($result_rev);
					
					 if($result){
						// Updataing Completion
						$query = mysqli_query($conn,"INSERT INTO tbl_revise_plan (tap_id, tas_id, tap_desc, tap_copies, tap_thick, tap_width, tap_length, tap_material, tap_rotate, tap_banding, tap_date, tap_done)
						values('".$row_rev['tap_id']."','".$rev_id."', '".addslashes($row_rev['tap_desc'])."',  '".$row_rev['tap_copies']."',  '".$row_rev['tap_thick']."',  '".$row_rev['tap_width']."',  '".$row_rev['tap_length']."',  '".$row_rev['tap_material']."',  '".$row_rev['tap_rotate']."',  '".$row_rev['tap_banding']."',  '".$row_rev['tap_date']."',  '".$row_rev['tap_done']."')");


						/* $num_rows = mysqli_num_rows($query);
						
						if ($num_rows == 0)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET cut='1' WHERE as_id ='".$_GET['id']."'");
						} */
					
					} 

				$exec = mysqli_query($conn,"UPDATE tbl_assign_plan SET cut_done='1',cut_date='".$date."',  bind_done='1',bind_date='".$date."', cnc_done='1',cnc_date='".$date."', assembly_done='1',assembly_date='".$date."', pack_done='1',pack_date='".$date."', tap_revised='1' WHERE tap_id = '".$val."'");
				
				
				
			} 
			if($sql["plant"] == 'Cutting')
					{
					
					
						// Updataing Completion
						$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' AND  cut_done='0'");
						$num_rows = mysqli_num_rows($query);
						
						if ($num_rows == 0)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET cut='1', complete_cutDate= '".$date."' , complete_cutTime = '".$time."' WHERE as_id ='".$_GET['id']."'");
						}
					}
			
				else if($sql["plant"] == 'Polish'){
					
						// Updataing Completion
						$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' AND  bind_done='0'");
						$num_rows = mysqli_num_rows($query);
						
						if ($num_rows == 0)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET binding='1', complete_bindDate= '".$date."' , complete_bindTime = '".$time."' WHERE as_id ='".$_GET['id']."'");
						}
				}
			
				else if($sql["plant"] == 'Painting'){
					
						// Updataing Completion
						$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' AND  paint_done='0'");
						$num_rows = mysqli_num_rows($query);
						
						if ($num_rows == 0)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET painting='1', complete_paintDate= '".$date."' , complete_paintTime = '".$time."' WHERE as_id ='".$_GET['id']."'");
						}
				
				}
			
				else if($sql["plant"] == 'CNC' || $sql["plant"] == 'MB'){
					
						// Updataing Completion
						$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' AND  cnc_done='0'");
						$num_rows = mysqli_num_rows($query);
						
						if ($num_rows == 0)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET cnc='1', complete_cncDate= '".$date."' , complete_cncTime = '".$time."' WHERE as_id ='".$_GET['id']."'");
						}
				
				}
			
				else if($sql["plant"] == 'Assembly'){
					
						// Updataing Completion
						$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' AND  assembly_done='0'");
						$num_rows = mysqli_num_rows($query);
						
						if ($num_rows == 0)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET assembly='1', complete_assemblyDate= '".$date."' , complete_assemblyTime = '".$time."' WHERE as_id ='".$_GET['id']."'");
						}
				
				}
			
				else if($sql["plant"] == 'Packing'){
					
						// Updataing Completion
						$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' AND  pack_done='0'");
						$num_rows = mysqli_num_rows($query);
						
						if ($num_rows == 0)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET packing='1', complete_packDate= '".$date."' , complete_packTime = '".$time."' WHERE as_id ='".$_GET['id']."'");
						}
					
				}
			
		
					// Setting Plan To Complete END
			
			
			
			$sucmsg	=	base64_encode(serialize("Plan Updated successfully!"));
			header("Location:ViewPlans.php?sucmsg=$sucmsg");
			exit; 
		

			
		}
		else{
						echo ("<script LANGUAGE='JavaScript'>
				window.alert('Please Update Reason For Revise And Process');
				</script>");

			
		}
			// Setting Plan To Complete
			



	}		
		

	if (isset($_POST['submit'])){
				
			if($sql['plant'] == 'Packing'){
				//Production Entry
					
					
					$partyName 		= $_POST['party_name'];
					$order_id 		= $_POST['order_id'];
					$product_name 	= $_POST['product_name'];
					$color			= $_POST['color'];
					$product_qty 	= $_POST['product_qty'];
					$plan_num 		= $_POST['plan_num'];
					$product_key 		= $_POST['product_key'];
					$ItemId 		= $_POST['ItemId'];
					$polish 		= isset($_POST['polish']) ? $_POST['polish'] : array();
					$wood 			= isset($_POST['wood']) ? $_POST['wood'] : array();
					$fabric 		= isset($_POST['fabric']) ? $_POST['fabric'] : array();

					foreach($partyName as $i => $vals){
						
						if($product_qty[$i] != '0' && $product_qty[$i] != ''){

							// Plan JSON may lack ItemOrderId (older plans / orders not created via Import) - fetch it from the order line
							if(!isset($ItemId[$i]) || trim($ItemId[$i]) == '' || $ItemId[$i] == '0'){
								$ItemId[$i] = 0;
								$fgOrder = mysqli_real_escape_string($conn, trim($order_id[$i]));
								$fgItem  = mysqli_real_escape_string($conn, str_replace(' ', '', $product_name[$i]));
								$fgColor = mysqli_real_escape_string($conn, trim($color[$i]));

								$sqlId = mysqli_query($conn, "SELECT sod.OrderItemId FROM sale_order_tbl sot INNER JOIN sale_order_details sod ON sod.order_id = sot.order_id
															LEFT JOIN product_color_tbl pct ON pct.product_color_id = sod.item_color_id
															WHERE sot.order_num = '".$fgOrder."' AND REPLACE(sod.item_code, ' ', '') = '".$fgItem."'
															AND sod.OrderItemId IS NOT NULL AND sod.OrderItemId != '' AND sod.OrderItemId != '0'
															ORDER BY (TRIM(pct.product_color) = '".$fgColor."') DESC, sod.item_no_id ASC LIMIT 1");

								if($sqlId && $rowId = mysqli_fetch_assoc($sqlId)){
									$ItemId[$i] = $rowId['OrderItemId'];
								}
							}

							$fgColorVal = mysqli_real_escape_string($connectPHP, isset($color[$i]) ? trim($color[$i]) : '');
							$fgPolish = mysqli_real_escape_string($connectPHP, isset($polish[$i]) ? trim($polish[$i]) : '');
							$fgWood   = mysqli_real_escape_string($connectPHP, isset($wood[$i]) ? trim($wood[$i]) : '');
							$fgFabric = mysqli_real_escape_string($connectPHP, isset($fabric[$i]) ? trim($fabric[$i]) : '');

						$sqlp = mysqli_query($connectPHP,'INSERT INTO tbl_finishedgoods(fg_partyName, fg_orderNum, fg_productName, fg_Color, fg_Polish, fg_Wood, fg_Fabric, fg_Mahalgaon, fg_productionDate, fg_plan_num, fg_productKey, fg_PackUser, fg_ItemId)
						VALUES ("'.$vals.'", "'.$order_id[$i].'", "'.$product_name[$i].'", "'.$fgColorVal.'", "'.$fgPolish.'", "'.$fgWood.'", "'.$fgFabric.'", "'.$product_qty[$i].'", "'.date("d-m-Y").'", "'.$plan_num[$i].'", "'.$product_key[$i].'", "MG- '.$_SESSION['login_user'].'", "'.$ItemId[$i].'")');
						
							$product = str_replace(" ","",$product_name[$i]);
						
						// $sqli = mysqli_query($connectPHP, "SELECT * FROM `itempackinglist` WHERE REPLACE(ItemName, ' ', '') = '".$product."'");
								
						// 	if(mysqli_num_rows($sqli) > 0){
								
						// 		while ($rows = mysqli_fetch_assoc($sqli)) {
									
						// 			$sqlw = mysqli_query($connectPHP, "SELECT RackId FROM `tbl_rack` WHERE RackPlant LIKE '%Waiting%' AND RackGodown = 'Kadoli' AND RackCity = 'Nagpur'");
									
						// 			$roww = mysqli_fetch_assoc($sqlw);

																
						// 		$PHPsql = mysqli_query($connectPHP, "INSERT INTO tbl_rackin(InRackId, InItem, InDescription, InPacket, InQty) VALUES ('".$roww['RackId']."', '".$rows['ItemName']."', '".$rows['PartName']."', '".$rows['PackingCode'].'/'.$rows['ItemPacket']."', '".$product_qty[$i]."')");
								
						// 		}
						// 	}
						
						


							/* $sql1 = mysqli_query($conn, "SELECT * FROM product_name pn INNER JOIN product_details pd
														on pn.prod_id = pd.prod_detail_id where pn.prod_name = '".$product_name[$i]."' AND pd.prod_material_type LIKE '%Packing%'");
								
							if(mysqli_num_rows($sql1) > 0){
								
								while ($rows = mysqli_fetch_assoc($sql1)) {
										
								
								$size = $rows['prod_length'] . "*" . $rows['prod_width'] . "*" . $rows['prod_thick'];
								
								$PHPsql = mysqli_query($connectPHP, "INSERT INTO tbl_carton(c_ItemName, c_Description, c_Size, c_Qty, c_PlanNum, c_PackCode, c_Date, c_Completed) VALUES ('".$product_name[$i]."','".$rows['prod_description']."', '".$size."', '-".$product_qty[$i]."',  '".$plan_num[$i]."', '".$rows['prod_copies']."',  '".date('d-m-Y')."' , '2')");
								

								}
							} */
						}
							
					
					}
					
					// mysqli_close($connectPHP); 

					
			}
			

		if (isset($_POST['plan_id_chk'])){
			
			
			$plan = $_POST['plan_id_chk'];
			
			echo "<pre>";print_r($plan);echo "</pre>";
			foreach($plan as $key=>$val){
				if($sql["plant"] == 'Wood Work'){
					
					$result = mysqli_query($conn,"UPDATE tbl_assign_plan SET cut_done='1',cut_date='".$date."' WHERE tap_id = '".$val."'");
					
					if($result){
						// Updataing Completion
						$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' AND  cut_done='0'");
						$num_rows = mysqli_num_rows($query);
						
						if ($num_rows == 0)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET cut='1', complete_cutDate= '".$date."' , complete_cutTime = '".$time."' WHERE as_id ='".$_GET['id']."'");
						}
					
					}

				}
			
				else if($sql["plant"] == 'Polish'){
					
					$result = mysqli_query($conn,"UPDATE tbl_assign_plan SET bind_done='1',bind_date='".$date."' WHERE tap_id = '".$val."'");
					
					if($result){
						// Updataing Completion
						$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' AND  bind_done='0'");
						$num_rows = mysqli_num_rows($query);
						
						if ($num_rows == 0)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET binding='1', complete_bindDate= '".$date."' , complete_bindTime = '".$time."' WHERE as_id ='".$_GET['id']."'");
					}
						
					
				}

			}
			
				
				else if($sql["plant"] == 'CNC' || $sql["plant"] == 'MB'){
					
					$result = mysqli_query($conn,"UPDATE tbl_assign_plan SET cnc_done='1',cnc_date='".$date."' WHERE tap_id = '".$val."'");
				
					if($result){
						// Updataing Completion
						$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' AND  cnc_done='0'");

						$num_rows = mysqli_num_rows($query);
						
						if ($num_rows == 0)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET cnc='1', complete_cncDate= '".$date."' , complete_cncTime = '".$time."' WHERE as_id ='".$_GET['id']."'");
						
						
							// Check For painting Material
							
						if($update){
							$paint_query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' AND  tap_material ='Painting'");
							
							$num_paint = mysqli_num_rows($paint_query);
							// No painting material
							if ($num_paint == 0)
							{
								$update_assign = mysqli_query($conn, "UPDATE tbl_assign SET painting='1', complete_paintDate= 'NA' , complete_paintTime = 'NA'  , paint_user = 'NA' WHERE as_id ='".$_GET['id']."'");
								
								
								
							}// If paint available update rest to complete
							else{	
								$update_plan = mysqli_query($conn,"UPDATE tbl_assign_plan SET paint_done='1',paint_date='NA' WHERE tas_id = '".$_GET['id']."' AND  tap_material !='Painting' ");
							}

							
						 }

						}
						
						
						// Top Sheet
						$query1 = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."'");

						while ($row = mysqli_fetch_assoc($query1)) {
							
							
						
						if($row['tap_desc'] == "Topsheet"){
							
							
							
							 $result1 = mysqli_query($conn,"UPDATE tbl_assign_plan SET assembly_done='1',assembly_date='NA' WHERE tap_id = '".$val."'");
				
								if($result1){
									// Updataing Completion
									$query2 = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' AND  assembly_done='0'");
									$num_rows1 = mysqli_num_rows($query2);
									
									if ($num_rows1 == 0)
									{
										$update1 = mysqli_query($conn, "UPDATE tbl_assign SET assembly='1', complete_assemblyDate= 'NA' , complete_assemblyTime = 'NA', assembly_user = 'NA' WHERE as_id ='".$_GET['id']."'");
									}
								
								} 
							
							}
					
					}
													
					

					}
				}
			
				else if($sql["plant"] == 'Painting'){
					
					$result = mysqli_query($conn,"UPDATE tbl_assign_plan SET paint_done='1',paint_date='".$date."' WHERE tap_id = '".$val."'");
				
					if($result){
						// Updataing Completion
						$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' AND  paint_done='0'");
						$num_rows = mysqli_num_rows($query);
						
						if ($num_rows == 0)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET painting='1', complete_paintDate= '".$date."' , complete_paintTime = '".$time."' WHERE as_id ='".$_GET['id']."'");
						}
					
					}
				}
			
				else if($sql["plant"] == 'Assembly'){
					
					$result = mysqli_query($conn,"UPDATE tbl_assign_plan SET assembly_done='1',assembly_date='".$date."' WHERE tap_id = '".$val."'");
				
					if($result){
						// Updataing Completion
						$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' AND  assembly_done='0'");
						$num_rows = mysqli_num_rows($query);
						
						if ($num_rows == 0)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET assembly='1', complete_assemblyDate= '".$date."' , complete_assemblyTime = '".$time."' WHERE as_id ='".$_GET['id']."'");
						}
					
					}
				}
			
// Changes Packing to update packing_details
 				else if($sql["plant"] == 'Packing'){
					
					$result = mysqli_query($conn,"UPDATE tbl_assign_plan SET pack_done='1',pack_date='".$date."' WHERE tap_id = '".$val."'");
				
					if($result){
						// Updataing Completion
						$query = mysqli_query($conn,"SELECT pln_id FROM tbl_assign_plan ap inner join tbl_assign a on a.as_id = ap.tas_id  WHERE tas_id = '".$_GET['id']."' AND  pack_done='0'");
						$num_rows = mysqli_num_rows($query);
						
						if ($num_rows == 0)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET packing='1', complete_packDate= '".$date."' , complete_packTime = '".$time."' WHERE as_id ='".$_GET['id']."'");
							

							$querys = mysqli_query($conn,"SELECT * FROM plan_tbl inner join tbl_assign  on plan_id = pln_id   WHERE as_id ='".$_GET['id']."'");

							$outPut= mysqli_fetch_assoc($querys);
							
											
						$PHPsql  =  mysqli_query($connectPHP, "UPDATE tbl_carton SET c_BalQty = '', c_Qty =  c_Qty, c_Completed = '2' WHERE c_PlanNum  =  '".$outPut['plan_num']."' AND  c_Completed = '1'");


							//	$PHPsql .= "INSERT INTO tbl_carton(c_ItemName, c_Size, c_Qty,  c_BalQty, c_Description, c_PlanNum, c_PackCode, c_Date, c_Completed, c_Godown, c_User) VALUES ('".$rows['c_ItemName']."', '".$rows['c_Size']."', '-".$Qty."', '',  '".$rows['c_Description']."',  '".$rows['c_PlanNum']."', '".$rows['c_PackCode']."',  '".date('d-m-Y')."' , '2' , 'Mahalgaon Godown', '".$_SESSION['login_user']."');";


							}
					
					}
					
					
				}
				//echo "Value : ".$val. "Key : " . $key;
			}
			mysqli_multi_query($connectPHP, $PHPsql);
			$sucmsg	=	base64_encode(serialize("Plan Submitted successfully!"));
			header("Location:ViewPlans.php?sucmsg=$sucmsg");
			exit; 
		} else
			{
				$errmsg	=	base64_encode(serialize("Error Updating Plan ! Please Try Again"));
				header("Location:ViewPlans.php?errmsg=$errmsg");
				exit;
			}	 

		
	}
			

				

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
	.margin-x-md {
    margin: 1em;
}
.table-inactive {
    background-color: rgba(0, 0, 0, 0.03) !important;
    color: #ff00005c;
    font-weight: 600;
}
	</style>
	
</head>
<body onload="startTime()">

<?php include 'nav.php'; ?>
<div class="container-fluid">
<!--  <form action="" method="post"> -->
<div id="col-md-12 ">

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


<span>&nbsp; </span>
		<!--Dispatch Button -->
	
<span>&nbsp; </span>
<span>&nbsp; </span>
<form method="POST" id="my-form" onsubmit="return confirm('Are you sure you want to submit this form?');">
	<div class="row margin-x-md">
		<div class="col-md-10">	

 <?php
 		
		$sql1 = mysqli_query($conn,"SELECT * FROM tbl_assign ta INNER JOIN plan_tbl pt on ta.pln_id = pt.plan_id 
									WHERE ta.as_id ='".$_GET['id']."'");		
		
		$result1 = mysqli_fetch_assoc($sql1);
		echo "<h1 style='text-transform: capitalize;'>" .$result1['plan_num']. "</h1>";

 ?>
		</div>

		<div class="col-md-2">	
		 <!--<button type="submit" name="submit" class="load btn btn-success" form="my-form" >Submit</button>-->
			<?php if($sql["plant"] == 'Packing'){ ?>
		 <button type="button" class="btn btn-success submit-button" data-toggle="modal"  disabled="disabled" data-target="#mySubmit">Submit 1</button>
			<?php } else{ ?>
				<button type="submit" name="submit" class="load btn btn-success submit-button" form="my-form" >Submit 2</button>
			<?php
				}
			?>

		 <button type="button" class="btn btn-info submit-button" data-toggle="modal"  disabled="disabled" data-target="#myModal">Revise</button>
		 
		
		</div>
	</div>
<div class="container">
  
<?php if($sql["plant"] == 'Packing'){ ?>
  <!-- Modal  Submit -->
  <div class="modal fade" id="mySubmit" role="dialog">
    <div class="modal-dialog  modal-lg modal-dialog-scrollable">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Ready Items</h4>
        </div>
        <div class="modal-body">
			 <div class="container-fluid">
				<div class="row">
				
					<table id="items" class="display table" style="width:100%" data-page-length="100" >
						<thead>
							<tr>
						<th>Sr No</th>
						<th>Party Name</th>
						<th>Order No</th>
						<th>Product</th>
						<th>Color</th>
						<th>Polish</th>
						<th>Wood</th>
						<th>Fabric</th>
						<th>Order Qty</th>
						<th>Previous Qty</th>
						<th>Qty</th>

						</tr>
						</thead>
						<tbody>

		<?php
					$result2 = mysqli_query($conn,"SELECT * FROM plan_tbl WHERE plan_num ='".$result1['plan_num']."'");
						
					$sql2 = mysqli_fetch_array($result2);
					$details = explode(':', $sql2['plan_details']);
					$details = json_decode($sql2['plan_details'],true);
					
						
						 $ij = 1;
						
								foreach ($details as $key => $value) {
									?>
								<tr>
									<td width="5%"> <?= $ij++; ?>	</td>
									<td width="20%"><?php echo $value['party_name'];?> </td>
									<td width="10%"><?php echo $value['order_id'];?></td>
									<td width="25%"><?php echo $value['product_name'];?> </td>
									<td width="15%"><?php echo $value['color'];?> </td>
									<td><?php echo isset($value['polish']) ? htmlspecialchars($value['polish']) : '';?> </td>
									<td><?php echo isset($value['wood']) ? htmlspecialchars($value['wood']) : '';?> </td>
									<td><?php echo isset($value['fabric']) ? htmlspecialchars($value['fabric']) : '';?> </td>
									<td width="8%"><?php echo $value['product_qty'];?> </td>
									<td width="7%">
									
									<?php 
										$resultNew = mysqli_query($connectPHP,"SELECT SUM(fg_Mahalgaon) AS TotalQty FROM tbl_finishedgoods WHERE fg_partyName  ='".$value['party_name']."' AND fg_orderNum = '".$value['order_id']."' AND fg_productName ='".$value['product_name']."' AND fg_plan_num = '".$result1['plan_num']."' AND fg_productKey = '".$key."' ");
						
										$sqlNew = mysqli_fetch_assoc($resultNew);
										
										$return = $sqlNew['TotalQty'] > 0 ? $sqlNew['TotalQty'] : 0;
										
										echo  $return;
										
										
									?> 
									
									</td>
									<td width="10%"> 
									<?php if(($value['product_qty'] - $return) > 0){ ?>
									
										<input type='hidden' class="form-control col-md-2" name="party_name[]" value="<?php echo htmlspecialchars(addslashes($value['party_name']));?>" /> 
									
										<input type='hidden' class="form-control col-md-2" name="order_id[]" value="<?php echo $value['order_id'];?>" /> 
									
										<input type='hidden' class="form-control col-md-2" name="product_name[]" value="<?php echo $value['product_name'];?>" /> 
									
										<input type='hidden' class="form-control col-md-2" name="color[]" value="<?php echo trim($value['color']);?>" /> 
										
										<input type='number' class="form-control col-md-2" name="product_qty[]"  max="<?php echo $value['product_qty'] - $return;?>" value="<?php echo $value['product_qty'] - $return;?>" required /> 
										
										<input type='hidden' class="form-control col-md-2" name="product_key[]"  value="<?php echo $key;?>" required /> 
										
										<input type='hidden' class="form-control col-md-2" name="plan_num[]" value="<?php echo $result1['plan_num'];?>"  /> 
										
										<input type='hidden' class="form-control col-md-2" name="ItemId[]" value="<?php echo isset($value['ItemOrderId']) ? $value['ItemOrderId'] : 0;?>"  />

										<input type='hidden' name="polish[]" value="<?php echo isset($value['polish']) ? htmlspecialchars($value['polish']) : '';?>" />
										<input type='hidden' name="wood[]" value="<?php echo isset($value['wood']) ? htmlspecialchars($value['wood']) : '';?>" />
										<input type='hidden' name="fabric[]" value="<?php echo isset($value['fabric']) ? htmlspecialchars($value['fabric']) : '';?>" />
									<?php } ?>
										
									</td>
								</tr>
									
									<?php
										
										}
									?>
                </tbody>
        <tfoot>
            <tr>
	    <th>Sr No</th>
	    <th>Party Name</th>
		<th>Order No</th>
		<th>Product</th>
		<th>Color</th>
		<th>Polish</th>
		<th>Wood</th>
		<th>Fabric</th>
		<th>Order Qty</th>
		<th>Previous Qty</th>
		<th>Qty</th>


		</tr>
        </tfoot>
    </table>	

				</div>
			</div>
        </div>
        <div class="modal-footer">
		 <button type="submit" name="submit" class="load btn btn-success" form="my-form" id="submit-3">Submit 3</button>
        </div>
      </div>
      
    </div>
  </div>
<?php } ?>
   <!-- Modal  Submit End-->
  
  

  <!-- Modal  Revise -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Reason For Revise</h4>
        </div>
        <div class="modal-body">
		<textarea class="form-control" id="reason" name="reason" rows="5"></textarea>
          
        </div>
        <div class="modal-footer">
		 <button type="submit" name="revise" class="load btn btn-warning" form="my-form">Submit 4</button>
        </div>
      </div>
      
    </div>
  </div>
  
</div>

	
<table id="example" class="display" style="width:100%" data-page-length="100" >
        <thead>
            <tr>
	    <th>Sr. No.</th>
	    <th>Description</th>
		<th>Copies</th>
		<th>Thick</th>
		<th>Width</th>
		<th>Length</th>
		<th>Material Type</th>
		<th>Can Rotate</th>
		<th>Banding</th>

		<th>Revise</th>

		<th>Done</th>

		</tr>
        </thead>
        <tbody>

		<?php 
		
		
		if($sql["plant"] == 'Cutting'){
			$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' and (cut_done ='0' OR tap_revised ='1') order by tas_id ASC");
		}
		else if($sql["plant"] == 'Polish'){
			$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' and (bind_done ='0' OR tap_revised ='1') order by tas_id ASC");
		}
		else if($sql["plant"] == 'Painting'){
			$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' and (paint_done ='0' OR tap_revised ='1') order by tas_id ASC");
		}
		else if($sql["plant"] == 'CNC' || $sql["plant"] == 'MB'){
			$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' and (cnc_done ='0' OR tap_revised ='1') order by tas_id ASC");
		}
		else if($sql["plant"] == 'Assembly'){
			$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' and (assembly_done ='0' OR tap_revised ='1') order by tas_id ASC");				
		}
		
		else if($sql["plant"] == 'Packing'){
			$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' and (pack_done ='0' OR tap_revised ='1') order by tas_id ASC");				
		}
		else if($sql["plant"] == 'Wood Work'){
			$query = mysqli_query($conn,"SELECT * FROM tbl_assign_plan WHERE tas_id = '".$_GET['id']."' and (cut_done ='0' OR tap_revised ='1') order by tas_id ASC");				
		}
		
		
		$counter = 1;

		while ($row = mysqli_fetch_array($query)) {
/* 			echo $row['order_no']. "</br>";
 */			
			?>

<?php if($row['tap_revised'] == 1) {
	
	echo '<tr class="table-inactive">';
}else{
	echo '<tr>';
}
    
 ?>     <td><?php echo $counter++; ?></td>
 
		
		<td><?php echo $row["tap_desc"] ?></td>

		
        <td><?php echo $row["tap_copies"] ?></td>


        <td><?php echo $row["tap_thick"] ?></td>


        <td><?php echo $row["tap_width"] ?></td>


        <td><?php echo $row["tap_length"] ?></td>


        <td><?php echo $row["tap_material"] ?></td>


        <td><?php echo $row["tap_rotate"] ?></td>


        <td><?php echo $row["tap_banding"]; ?></td>


		<td class="center">
		
				<?php
					if($row['tap_revised'] == 1){
						echo '<input type="hidden" disabled="disabled" name="assignId" >';	
						echo '<input type="hidden"  disabled="disabled" name="plan">';

						echo '<input type="checkbox" disabled="disabled" name="plan_id_revise[]">';
					}else{

				$sql = mysqli_query($conn,"SELECT * FROM tbl_assign_plan tap inner join tbl_assign ta on tap.tas_id = ta.as_id INNER JOIN plan_tbl pt on ta.pln_id = pt.plan_id
							WHERE tap.tas_id = '".$_GET['id']."'");
							
							$row1 = mysqli_fetch_array($sql);
			
			?>
				<input type="hidden"  name="assignId" value="<?php echo $row1["as_id"]; ?>" >	
				<input type="hidden"  name="plan" value="<?php echo $row1["plan_id"]; ?>" >	

				<input type="checkbox" name="plan_id_revise[]" value="<?php echo $row["tap_id"]; ?>" >	
					<?php } ?>
		
		</td>


		<td class="center">
		<?php
					if($row['tap_revised'] == 1){
				echo '<input type="checkbox" checked="checked"  name="plan_id_chk[]"  disabled="disabled" >	';
					}else{
						?>
				<input type="checkbox" checked="checked"   name="plan_id_chk[]" value="<?php echo $row["tap_id"]; ?>" >	
			
				<?php		
					}
					?>

		</td>
        <?php /* <td><span class="edit_tbl_span delete_btn"> 
		 	<input type="checkbox" name="plan_id_chk" value="<?php echo $row["id"]; ?>" >	
			
		 </td>  */ ?>
			 
			 
    </tr>
	<?php }
	?>
 			</form>
       </tbody>
        <tfoot>
            <tr>
	    <th>Sr. No.</th>
	    <th>Description</th>
		<th>Copies</th>
		<th>Thick</th>
		<th>Width</th>
		<th>Length</th>
		<th>Material Type</th>
		<th>Can Rotate</th>
		<th>Banding</th>

		<th>Revise</th>

		<th>Done</th>

		</tr>
        </tfoot>
    </table>	
<span>&nbsp; </span>


			 
<script>


$("#submit-3").click(function(){
  $("#submit-3").hide();
});


function popupOpenClose(popup) {
  /* Add div inside popup for layout if one doesn't exist */
  if ($(".wrapper", popup).length == 0) {
    $(popup).wrapInner("<div class='wrapper'></div>");
  }

  /* Open popup */
  $(popup).show();

  /* Close popup if user clicks on background */
  $(popup).click(function(e) {
    if (e.target == this) {
      if ($(popup).is(':visible')) {
		  	e.stopPropagation();

        $(popup).hide();
      }
    }
  });

  /* Close popup and remove errors if user clicks on cancel or close buttons */
  $(popup).find(".popup-btn-close").on("click", function() {
    if ($(".formElementError").is(':visible')) {
      $(".formElementError").remove();
    }
    $(popup).hide();
  });
}

$(document).ready(function() {
  $(".popup-trigger").on("click", function() {
    var target = $(this).data('target');
    popupOpenClose($(target));
  });
});


// Button Disable

$(document).ready(function(){
    $(".submit-button").prop("disabled", false);
});

</script>
	 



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
   var t = $('#example').DataTable({
	
    
	});
	
	t.on( 'order.dt search.dt', function () {
        t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
            cell.innerHTML = i+1;
        } );
    } ).draw();
	
} );



  </script>
  
  		<script type="text/javascript">
		

			function status(x, y){
			var checkstr =  confirm('Are you sure you want to Change this?');
			if(checkstr == true){
			 window.location.href = 'update_status.php?id='+x+'&status='+y;
			
			}else{
			return false;
			}
		  }
		</script>


  		<script type="text/javascript">
		

			function delete_user(d){
			var checkstr =  confirm('Are you sure you want to Delete this?');
			if(checkstr == true){
			 window.location.href = 'delete_user.php?id='+d;
			
			}else{
			return false;
			}
		  }
		</script>

<!--  <script type="text/javascript" charset="utf8" src="loader1.js"></script>-->

  
</div>
<div class="loading"></div>
</div>
</body>
</html>
