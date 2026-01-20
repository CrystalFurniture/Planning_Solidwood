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
 
 //query
 
 ALTER TABLE `tbl_revise` ADD `painting` INT(100) NOT NULL DEFAULT '0' AFTER `complete_bindTime`, ADD `paint_user` INT(100) NOT NULL AFTER `painting`, ADD `paint_date` VARCHAR(100) NOT NULL AFTER `paint_user`, ADD `paint_time` VARCHAR(100) NOT NULL AFTER `paint_date`, ADD `complete_paintDate` VARCHAR(100) NOT NULL AFTER `paint_time`, ADD `complete_paintTime` VARCHAR(100) NOT NULL AFTER `complete_paintDate`;
 
 
 ALTER TABLE `tbl_assign` ADD `painting` INT(100) NOT NULL DEFAULT '0' AFTER `complete_bindTime`, ADD `paint_user` INT(100) NOT NULL AFTER `painting`, ADD `paint_date` VARCHAR(100) NOT NULL AFTER `paint_user`, ADD `paint_time` VARCHAR(100) NOT NULL AFTER `paint_date`, ADD `complete_paintDate` VARCHAR(100) NOT NULL AFTER `paint_time`, ADD `complete_paintTime` VARCHAR(100) NOT NULL AFTER `complete_paintDate`;
 
 
 ALTER TABLE `tbl_assign_plan` ADD `paint_done` ENUM('0','1') NOT NULL DEFAULT '0' AFTER `bind_date`, ADD `paint_date` VARCHAR(100) NOT NULL AFTER `paint_done`;
 
 
 ALTER TABLE `tbl_revise_plan` ADD `paint_done` ENUM('0','1') NOT NULL DEFAULT '0' AFTER `bind_date`, ADD `paint_date` VARCHAR(100) NOT NULL AFTER `paint_done`;
 
 
UPDATE `tbl_assign` SET `painting` = 1, `paint_user` = 'NA', `paint_date` = 'NA', `paint_time` = 'NA ', `complete_paintDate` = 'NA', `complete_paintTime`='NA' where complete_bindDate != ""


UPDATE `tbl_assign_plan` SET `paint_done` = 1, `paint_date` = 'NA'  where `bind_date` != ""


 
UPDATE `tbl_revise`` SET `painting` = 1, `paint_user` = 'NA', `paint_date` = 'NA', `paint_time` = 'NA ', `complete_paintDate` = 'NA', `complete_paintTime`='NA' where complete_bindDate != ""


UPDATE `tbl_revise_plan` SET `paint_done` = 1, `paint_date` = 'NA'  where `bind_date` != ""



ALTER TABLE `tbl_assign` CHANGE `cut_user` `cut_user` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '0', CHANGE `bind_user` `bind_user` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '0', CHANGE `paint_user` `paint_user` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '0', CHANGE `cnc_user` `cnc_user` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '0', CHANGE `assembly_user` `assembly_user` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '0', CHANGE `pack_user` `pack_user` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '0';


ALTER TABLE `tbl_revise` CHANGE `cut_user` `cut_user` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '0', CHANGE `bind_user` `bind_user` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '0', CHANGE `paint_user` `paint_user` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '0', CHANGE `cnc_user` `cnc_user` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '0', CHANGE `assembly_user` `assembly_user` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '0', CHANGE `pack_user` `pack_user` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '0';

 
*/
 include('conn.php'); 
 include("includes/session.php"); 
require_once '../../Classes/PHPExcel.php';
require_once '../../Classes/PHPExcel/IOFactory.php';
ini_set('max_execution_time', 0); //0 is infinite
error_reporting(E_ALL);
   date_default_timezone_set("Asia/Calcutta");   
	$time = date("h:i:s A");

 if (isset($_POST['submit'])){
	 
	 		chmod('../../xls_files/', 0777);

	 
			 $date = date('d/m/Y');
			 
			 $result = mysqli_query($conn,"SELECT * FROM tbl_plant WHERE p_id = '".$_SESSION['machine_id']."'");
			$row = mysqli_fetch_assoc($result);
			
				
	if (isset($_POST['plan'])){
		$plan = $_POST['plan'];
				
				foreach($plan as $key=>$val){
					
				if($row['plant'] == "Wood Work"){
				
				$result1 = mysqli_query($conn,"INSERT INTO tbl_assign(pln_id, pnt_id, cut_user, cut_date, cut_time, assign_date, update_date)
				values('".$val."', '".$_SESSION['machine_id']."','".$_SESSION['user_id']."','".$date."','".$time."','".$date."', '".$date."')");
				
				$last_id = mysqli_insert_id($conn);	
				
					if($result1){
						$sql = mysqli_query($conn,"SELECT * FROM genrate_cutting_plan WHERE plan_num = '".$val."' and plan_file_name LIKE '%_Homag_%'");
						$row1 = mysqli_fetch_assoc($sql);


						$tmpfname = strip_tags($row1['plan_file_name']);
						$str_arr = explode (".xls", $tmpfname);  
						
						print_r($str_arr);
						if($str_arr[1] == ""){
						$targetPath = '../../xls_files/'.$str_arr[0].'.xls';   
							
						}else{
						$targetPath = '../../xls_files/'.$str_arr[0].'.xlsx';   
							
						}
						

						$excelReader = PHPExcel_IOFactory::createReaderForFile($targetPath);
						$excelObj = $excelReader->load($targetPath);
						$worksheet = $excelObj->getSheet(0);
						$lastRow = $worksheet->getHighestRow();
						

									for ($row = 1; $row <= $lastRow; $row++) {
									 
									 $rowA = $worksheet->getCell('A'.$row)->getValue();
									
									 $rowB =  $worksheet->getCell('B'.$row)->getValue();
									
									 $rowC =  $worksheet->getCell('C'.$row)->getValue();
									
									 $rowD =  $worksheet->getCell('D'.$row)->getValue();
									 
									 $rowE =  $worksheet->getCell('E'.$row)->getValue();
									 
									 $rowF =  $worksheet->getCell('F'.$row)->getValue();
									
									 $rowG =  $worksheet->getCell('G'.$row)->getValue();
									 
									 $rowH =  $worksheet->getCell('H'.$row)->getValue();
									 
									 $rowI =  $worksheet->getCell('I'.$row)->getValue();
									 
									 $desc = mysqli_real_escape_string($conn, $rowB);
									 
										if($rowB !="Description" && $rowB !=""){
										$query = mysqli_query($conn,"INSERT INTO tbl_assign_plan(tas_id,tap_desc, tap_copies, tap_thick, tap_width, tap_length, tap_material, tap_rotate, tap_banding, tap_date) VALUES ('".$last_id."', '".$desc."', '".$rowC."', '".$rowD."', '".$rowE."', '".$rowF."', '".$rowG."', '".$rowH."','".$rowI."','".$date."')"); 
									 
										}
								 
								}

								 
					}
				

				}
				

				else if($row['plant'] == "Polish"){
				$result = mysqli_query($conn,"UPDATE tbl_assign SET pnt_id='".$_SESSION['machine_id']."',bind_user='".$_SESSION['user_id']."',bind_date='".$date."',bind_time='".$time."',update_date='".$date."' WHERE pln_id = '".$val."'");
				}
				
				else if($row['plant'] == "Painting"){
				$result = mysqli_query($conn,"UPDATE tbl_assign SET pnt_id='".$_SESSION['machine_id']."',paint_user='".$_SESSION['user_id']."',paint_date='".$date."',paint_time='".$time."',update_date='".$date."' WHERE pln_id = '".$val."'");
				}
				
				
				else if($row['plant'] == "CNC" || $row['plant'] == "MB"){
				$result = mysqli_query($conn,"UPDATE tbl_assign SET pnt_id='".$_SESSION['machine_id']."',cnc_user='".$_SESSION['user_id']."',cnc_date='".$date."',cnc_time='".$time."',update_date='".$date."' WHERE pln_id = '".$val."'");
				}
				
				
				else if($row['plant'] == "Assembly"){
				$result = mysqli_query($conn,"UPDATE tbl_assign SET pnt_id='".$_SESSION['machine_id']."',assembly_user='".$_SESSION['user_id']."',assembly_date='".$date."',assembly_time='".$time."',update_date='".$date."' WHERE pln_id = '".$val."'");
				}
				
				
				else if($row['plant'] == "Packing"){
				$result = mysqli_query($conn,"UPDATE tbl_assign SET pnt_id='".$_SESSION['machine_id']."',pack_user='".$_SESSION['user_id']."',pack_date='".$date."',pack_time='".$time."',update_date='".$date."' WHERE pln_id = '".$val."'");
				}
				 else
				{
					$errmsg	=	base64_encode(serialize("Error Adding Plan ! Please Try Again"));
					header("Location:AcceptPlan.php?errmsg=$errmsg");
					exit;
				}	 
					
				
			}
			
			$sucmsg	=	base64_encode(serialize("Plan Added successfully!"));
			header("Location:ViewPlans.php?sucmsg=$sucmsg");
			exit; 
	}
			 else
			{
				$errmsg	=	base64_encode(serialize("Error Adding Plan ! Please Try Again"));
				header("Location:AcceptPlan.php?errmsg=$errmsg");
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

	
</head>
<body onload="startTime()">

<?php include 'nav.php'; ?>

<div class="container">
<!--  <form action="" method="post"> -->
<div id="col-md-10" style="margin:  40px 0 0 100px;">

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

 



<div id=" col-md-offset-3 col-md-10" style="margin:  40px 200px 0 200px;">


<span>&nbsp; </span>
	<span>&nbsp; </span>
		<span>&nbsp; </span>
			<form class="form-horizontal" method="POST"  action="#" >
			<div class="form-group">
			  <label for="plan">Select Plan:</label>
				  <select class="form-control" id="plan" name="plan[]" multiple="multiple"  data-native-menu="false">
					<?php 
						
									 
							 $query = mysqli_query($conn,"SELECT * FROM tbl_plant WHERE p_id = '".$_SESSION['machine_id']."'");
							 
							// echo "SELECT * FROM tbl_plant WHERE p_id = '".$_SESSION['machine_id']."'";
							 $sql = mysqli_fetch_assoc($query);

							if($sql["plant"] == 'Wood Work'){
							$result = mysqli_query($conn,"SELECT distinct(plan_num), plan_id, priority FROM plan_tbl WHERE plan_id NOT IN
											    	(SELECT pln_id FROM tbl_assign) ORDER BY priority ASC, CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER)");
							}
							
							else if($sql["plant"] == 'Polish'){
								$result = mysqli_query($conn,"SELECT DISTINCT(p.plan_num), p.plan_id, p.priority, a.* FROM tbl_assign a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE cut = '1' AND bind_user = '0' AND binding = '0' ORDER BY  priority ASC, CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");
							}
													
							/* else if($sql["plant"] == 'CNC'){
								$result = mysqli_query($conn,"SELECT  DISTINCT(p.plan_num), p.plan_id, p.priority, a.* FROM tbl_assign a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE binding = '1' AND cnc_user = '0' AND cnc = '0'  AND a.mb_cnc = '0' ORDER BY  priority ASC, CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");
							} 
													
							else if($sql["plant"] == 'MB'){
								$result = mysqli_query($conn,"SELECT  DISTINCT(p.plan_num), p.plan_id, p.priority, a.* FROM tbl_assign a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE binding = '1' AND cnc_user = '0' AND cnc = '0' AND mb_cnc = '1' ORDER BY  priority ASC, CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");
							}
													
							else if($sql["plant"] == 'Painting'){
								$result = mysqli_query($conn,"SELECT  DISTINCT(p.plan_num), p.plan_id, p.priority, a.* FROM tbl_assign a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE CNC = '1' AND paint_user = '0' AND painting = '0' ORDER BY  priority ASC, CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");
							}
													
							else if($sql["plant"] == 'Assembly'){
								$result = mysqli_query($conn,"SELECT  DISTINCT(p.plan_num), p.plan_id, p.priority, a.* FROM tbl_assign a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE cnc = '1' AND assembly_user = '0' AND assembly = '0' ORDER BY  priority ASC, CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");								
							}*/
													
							else if($sql["plant"] == 'Packing'){
								$result = mysqli_query($conn,"SELECT  DISTINCT(p.plan_num), p.plan_id, p.priority, a.* FROM tbl_assign a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE binding = '1' AND pack_user = '0' AND packing = '0' ORDER BY  priority ASC, CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");								
							}
													
													
													
							while($drow = mysqli_fetch_assoc($result))
						{ 
					
							if($drow['priority'] == 0){
								$color = "#fd0000a6";
								
								//$star = "background-image:url(important.png)";
								$star = "***";
							}elseif($drow['priority'] == 1){
								$color = "#ffa500ad";
								$star = "*";
								
							}elseif($drow['priority'] == 2){
								$color = "#fff";
								$star = "";
								
							}
					?>
							<option value="<?php echo $drow['plan_id'];?>"  style="-webkit-appearance: none;  -moz-appearance: none;  background: <?php echo $color;?>;font-weight: 800;padding-top: 5px;" ><?php echo $drow['plan_num'] ?>  <?php echo $star; ?> </option>
					<?php
						}
					?>
				  </select>
			</div>


					  <div class="form-actions">
					  <button class="btn btn-success" type="submit" name="submit">Submit</button>

					  </div>
		  </form>
		</div>

	</div>

</div>

			 
<!-- Select Menu Options -->
<script type="text/javascript">
$(document).ready(function(){
    $('#plant').on('change',function(){
        var PlantID = $(this).val();
        if(PlantID){
            $.ajax({
                type:'POST',
                url:'PlantData.php',
                data:'plant_id='+PlantID,
                success:function(html){
                    $('#machine').html(html);
                }
            }); 
        }else{
            $('#machine').html('<option value="">Select Plant first</option>');
        }
    });
    
    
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
	
	order: [],
		columnDefs:	[         
                { 
                    'searchable'    : false, 
                    'targets'       : [0,5] 
                },
				{ orderable: false, targets: [0,5] }
		],
        /* dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ] */
		dom: 'Bfrtip',
        buttons: [
            {
                extend: 'copyHtml5',
                exportOptions: {
                columns: [ 0, 1, 2, 3,4 ]
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: [ 0, 1, 2, 3,4 ]
                }
            },
            {
                extend: 'print',
                exportOptions: {
                    columns: [ 0, 1, 2, 3,4 ]
					
					
                }
            },
            {
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: [ 0, 1, 2, 3,4 ]
                }
            }
			// Print Watermark
			/* ,
			 {
                extend: 'print',
                customize: function ( win ) 
				{
                    $(win.document.body)
                        .css( 'font-size', '10pt' )
                        .prepend(
                            '<img src="https://modernofficefurniture.in/crystalsales/assets/images/Logo.png" style="position:absolute; top:40%; left:40%	;" />'
                        );
 
                    $(win.document.body).find( 'table' )
                        .addClass( 'compact' )
                        .css( 'font-size', 'inherit' );
                }
			}  */
        ]
    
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

  <script type="text/javascript" charset="utf8" src="loader.js"></script>

  
</div>
<div class="loading"></div>
</div>
</body>
<script src="js/show_order_list.js"></script>
</html>
