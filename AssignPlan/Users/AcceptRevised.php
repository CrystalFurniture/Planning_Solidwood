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
require_once('../../vendor/php-excel-reader/excel_reader2.php');
require_once('../../vendor/SpreadsheetReader.php');

   date_default_timezone_set("Asia/Calcutta");   
	$time = date("h:i:s A");


 error_reporting(E_ALL);
 if (isset($_POST['submit'])){
			 $date = date('d/m/Y');
			 
			 $result = mysqli_query($conn,"SELECT * FROM tbl_plant WHERE p_id = '".$_SESSION['machine_id']."'");
			$row = mysqli_fetch_assoc($result);
			
				
	if (isset($_POST['plan'])){
		$plan = $_POST['plan'];
				
				foreach($plan as $key=>$val){
					
				if($row['plant'] == "Cutting"){
				
				$result = mysqli_query($conn,"UPDATE tbl_revise SET pnt_id='".$_SESSION['machine_id']."',cut_user='".$_SESSION['user_id']."',cut_date='".$date."',cut_time='".$time."',update_date='".$date."' WHERE pln_id = '".$val."'");

				}
				

				else if($row['plant'] == "EdgeBinding"){
				$result = mysqli_query($conn,"UPDATE tbl_revise SET pnt_id='".$_SESSION['machine_id']."',bind_user='".$_SESSION['user_id']."',bind_date='".$date."',bind_time='".$time."',update_date='".$date."' WHERE pln_id = '".$val."'");
				
				}
				
				else if($row['plant'] == "Painting"){
				$result = mysqli_query($conn,"UPDATE tbl_revise SET pnt_id='".$_SESSION['machine_id']."',paint_user='".$_SESSION['user_id']."',paint_date='".$date."',paint_time='".$time."',update_date='".$date."' WHERE pln_id = '".$val."'");
				}
				
				else if($row['plant'] == "CNC" || $row['plant'] == "MB"){
				$result = mysqli_query($conn,"UPDATE tbl_revise SET pnt_id='".$_SESSION['machine_id']."',cnc_user='".$_SESSION['user_id']."',cnc_date='".$date."',cnc_time='".$time."',update_date='".$date."' WHERE pln_id = '".$val."'");
				}
				
				
				else if($row['plant'] == "Assembly"){
				$result = mysqli_query($conn,"UPDATE tbl_revise SET pnt_id='".$_SESSION['machine_id']."',assembly_user='".$_SESSION['user_id']."',assembly_date='".$date."',assembly_time='".$time."',update_date='".$date."' WHERE pln_id = '".$val."'");
				}
				
				
				else if($row['plant'] == "Packing"){
				$result = mysqli_query($conn,"UPDATE tbl_revise SET pnt_id='".$_SESSION['machine_id']."',pack_user='".$_SESSION['user_id']."',pack_date='".$date."',pack_time='".$time."',update_date='".$date."' WHERE pln_id = '".$val."'");
				}
				 else
				{
					$errmsg	=	base64_encode(serialize("Error Adding Plan ! Please Try Again"));
					header("Location:AcceptRevised.php?errmsg=$errmsg");
					exit;
				}	 
					
				
			}
			
			$sucmsg	=	base64_encode(serialize("Plan Added successfully!"));
			header("Location:ViewRevised.php?sucmsg=$sucmsg");
			exit; 
	}
			 else
			{
				$errmsg	=	base64_encode(serialize("Error Adding Plan ! Please Try Again"));
				header("Location:AcceptRevised.php?errmsg=$errmsg");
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
				  <select class="form-control" id="plan" name="plan[]" multiple="multiple">
					<?php 
						
									 
							 $query = mysqli_query($conn,"SELECT * FROM tbl_plant WHERE p_id = '".$_SESSION['machine_id']."'");
							 $sql = mysqli_fetch_assoc($query);

							if($sql["plant"] == 'Cutting'){
							$result = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE a.cut = '0' AND a.cut_user = '0'  ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");
							}
							else if($sql["plant"] == 'EdgeBinding'){
								$result = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE a.cut = '1' AND a.bind_user = '0' AND binding = '0'  ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");
							}
													
							else if($sql["plant"] == 'CNC'){
								$result = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE a.binding = '1' AND a.cnc_user = '0' AND a.cnc = '0' AND a.mb_cnc = '0'  ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");
							}
													
							else if($sql["plant"] == 'MB'){
								$result = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE a.binding = '1' AND a.cnc_user = '0' AND a.cnc = '0'  AND a.mb_cnc = '1' ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");
							}
													
							else if($sql["plant"] == 'Painting'){
								$result = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE CNC = '1' AND paint_user = '0' AND painting = '0' ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");
							}
													
							else if($sql["plant"] == 'Assembly'){
								$result = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE a.cnc = '1' AND a.assembly_user = '0' AND a.assembly = '0'  ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");								
							}
													
							else if($sql["plant"] == 'Packing'){
								$result = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE a.assembly = '1' AND a.pack_user = '0' AND a.packing = '0'  ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");								
							}
													
													
													
							while($drow = mysqli_fetch_assoc($result))
						{
					?>
							<option value="<?php echo $drow['rev_id'];?>"><?php echo $drow['plan_num'] ." BAL - ". $drow['rev_num'];?></option>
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
