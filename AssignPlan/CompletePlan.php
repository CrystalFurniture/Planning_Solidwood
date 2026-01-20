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
 require_once('../vendor/php-excel-reader/excel_reader2.php');
require_once('../vendor/SpreadsheetReader.php');

error_reporting(E_ALL);
  date_default_timezone_set("Asia/Calcutta");   
	$time = date("h:i:s A");
	$date = date('d/m/Y');
 
 if (isset($_POST['submit'])){
	 
		$plan = $_POST['plan'];
			
		foreach($plan as $key=>$val){
					
					//$result = mysqli_query($conn,"UPDATE tbl_assign_plan SET cut_done='1',cut_date='".$date."' WHERE tap_id = '".$val."'");
					
					$query = mysqli_query($conn,"SELECT * FROM tbl_assign WHERE pln_id = '".$val."'");
					$row = mysqli_fetch_assoc($query);
					

					if($query){
						// Updataing Completion
						$result = mysqli_query($conn,"UPDATE tbl_assign_plan SET cut_done='1',cut_date='".$date."',  bind_done='1',bind_date='".$date."',  cnc_done='1',cnc_date='".$date."',  assembly_done='1',assembly_date='".$date."',  pack_done='1',pack_date='".$date."'  WHERE tap_id = '".$row['as_id']."'");
						
						
						if ($result)
						{
							$update = mysqli_query($conn, "UPDATE tbl_assign SET cut = '1',cut_user = 'admin',cut_date = '".$date."' ,cut_time = '".$time."' ,complete_cutDate = '".$date."',complete_cutTime =  '".$time."' ,
							binding = '1',bind_user = 'admin',bind_date = '".$date."' ,bind_time = '".$time."' ,complete_bindDate = '".$date."' ,complete_bindTime =  '".$time."' ,
							cnc = '1',cnc_user = 'admin',cnc_date =  '".$date."' ,cnc_time = '".$time."' ,complete_cncDate =  '".$date."' ,complete_cncTime =  '".$time."' ,
							assembly = '1',assembly_user = 'admin',assembly_date = '".$date."' ,assembly_time = '".$time."' ,complete_assemblyDate =  '".$date."' ,complete_assemblyTime = '".$time."' ,
							packing = '1',pack_user = 'admin',pack_date = '".$date."' ,pack_time = '".$time."' ,complete_packDate = '".$date."' ,complete_packTime =  '".$time."' WHERE pln_id = '".$val."'");
						}
					
					}

		}
			


			/* $result = mysqli_query($conn,"INSERT INTO tbl_assign(pln_id, pnt_id, assign_date, update_date)
			values('".$_POST['plan']."', '".$_POST['plant']."','".$date."', '".$date."')");
				if($result)
			{
				$machine = $_POST['machine'];
				
				foreach($machine as $key=>$val){
					echo $val;
				
				}
				
				
				$sucmsg	=	base64_encode(serialize("Plan Added successfully!"));
				header("Location:AssignPlan.php?sucmsg=$sucmsg");
				exit;
			}
			else
			{
				$errmsg	=	base64_encode(serialize("Error Adding Plan ! Please Try Again"));
					header("Location:AssignPlan.php?errmsg=$errmsg");
				exit;
			}	 */
					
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
<body>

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

 
 
<h2> Complete Plan</h2>


<div id=" col-md-offset-3 col-md-10" style="margin:  40px 200px 0 200px;">


<span>&nbsp; </span>
	<span>&nbsp; </span>
		<span>&nbsp; </span>
			<form class="form-horizontal" method="POST"  action="#" >
			<div class="form-group">
			  <label for="plan">Select Plan:</label>
				  <select class="form-control" id="plan" name="plan[]" multiple>
					<?php 
							$result = mysqli_query($conn,"SELECT * FROM plan_tbl pt inner join tbl_assign ta ON
														pt.plan_id = ta.pln_id WHERE ta.packing = 0 ORDER BY CONVERT(SUBSTRING_INDEX(pt.plan_num,'#',-1),UNSIGNED INTEGER) ASC");
							while($drow = mysqli_fetch_assoc($result))
						{
					?>
							<option value="<?php echo $drow['plan_id'];?>"><?php echo $drow['plan_num'];?></option>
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


  
</div>
<div class="loading"></div>
</div>
</body>
<script src="js/show_order_list.js"></script>
</html>
