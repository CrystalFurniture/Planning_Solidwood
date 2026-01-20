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

 
 			<div class="tab">
				<button class=" btn-danger tablinks" onclick="planTab(event, 'InCompleted')">In Completed</button>
				<button class=" btn-success tablinks" onclick="planTab(event, 'Completed')">Completed</button>
			</div>

		
	
<span>&nbsp; </span>
<span>&nbsp; </span>
	

	<div id="InCompleted" class="tabcontent"  style="display: block;">
                <div class="card">

<table id="incomplete" class="display" style="width:100%" data-page-length="100" >
        <thead>
        <tr>
	    <th>Sr. No.</th>
	    <th>Plan No</th>
		<th>Accepted On</th>
		<th>Status</th>
		<th>Action</th>
        </tr>
        </thead>
        <tbody>
	<?php 
		
		 $result = mysqli_query($conn,"SELECT * FROM tbl_plant WHERE p_id = '".$_SESSION['machine_id']."'");
				$sql = mysqli_fetch_assoc($result);
		
		if($sql["plant"] == 'Cutting'){
			$query = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE cut_user = '".$_SESSION['user_id']."' AND cut = 0 ");
		}
		else if($sql["plant"] == 'EdgeBinding'){
			$query = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE bind_user = '".$_SESSION['user_id']."' AND binding = 0 ");
		}
		else if($sql["plant"] == 'Painting'){
			$query = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE paint_user = '".$_SESSION['user_id']."' AND painting = 0 ");
		}
		else if($sql["plant"] == 'CNC' || $sql["plant"] == 'MB'){
			$query = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE cnc_user = '".$_SESSION['user_id']."' AND cnc = 0 ");
		}
		else if($sql["plant"] == 'Assembly'){
			$query = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE assembly_user = '".$_SESSION['user_id']."' AND assembly = 0 ");		
		}
		
		else if($sql["plant"] == 'Packing'){
			$query = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE pack_user = '".$_SESSION['user_id']."' AND packing = 0 ");		
		}
		
		
		$counter = 1;

		while ($row = mysqli_fetch_array($query)) {
/* 			echo $row['order_no']. "</br>";
 */			
			?>


    <tr>
        <td><?php echo $counter++; ?></td>
        <td><?php echo $row["plan_num"] ." BAL - ". $row['rev_num'] ?></td>
        <td><?php 
		
				if($sql["plant"] == 'Cutting')
				{
				echo $row["cut_date"] ." - ". $row['cut_time'];
				}
				else if($sql["plant"] == 'EdgeBinding'){
				echo $row["bind_date"] ." - ". $row['bind_time'];
					
				}
				else if($sql["plant"] == 'Painting'){
				echo $row["paint_date"] ." - ". $row['paint_time'];
					
				}
				else if($sql["plant"] == 'CNC' || $sql["plant"] == 'MB'){
				echo $row["cnc_date"] ." - ". $row['cnc_time'];
					
				}
				else if($sql["plant"] == 'Assembly'){
				echo $row["assembly_date"] ." - ". $row['assembly_time'];
					
				}
				
				else if($sql["plant"] == 'Packing'){
				echo $row["pack_date"] ." - ". $row['pack_time'];
					
				}
				
		
		?></td>

                  <td class="center">
							<?php 
		
				if($sql["plant"] == 'Cutting' && $row["cut"] == '0')
				{ ?>
				<button class='btn btn-danger '>Incomplete </button>
				<?php }
				else if($sql["plant"] == 'EdgeBinding'  && $row["binding"] == '0'){
				?>
				<button class='btn btn-danger '>Incomplete </button>
				<?php
					
				}
				else if($sql["plant"] == 'Painting'  && $row["painting"] == '0'){
				?>
				<button class='btn btn-danger '>Incomplete </button>
				<?php
					
				}
				else if(($sql["plant"] == 'CNC' || $sql["plant"] == 'MB') && $row["cnc"] == '0'){
				?>
				<button class='btn btn-danger '>Incomplete </button>
				<?php
					
				}
				else if($sql["plant"] == 'Assembly'   && $row["assembly"] == '0'){
				?>
				<button class='btn btn-danger '>Incomplete </button>
				<?php
					
				}
				else if($sql["plant"] == 'Packing'   && $row["packing"] == '0'){
				?>
				<button class='btn btn-danger '>Incomplete </button>
				<?php
					
				}
				// Complete Plans
				else if($sql["plant"] == 'Cutting' && $row["cut"] == '1')
				{ ?>
				<button class='btn btn-success '>Complete </button>
				<?php }
				else if($sql["plant"] == 'EdgeBinding'  && $row["binding"] == '1'){
				?>
				<button class='btn btn-success '>Complete </button>
				<?php
					
				}
				else if($sql["plant"] == 'Painting'  && $row["painting"] == '1'){
				?>
				<button class='btn btn-success '>Complete </button>
				<?php
					
				}
				else if(($sql["plant"] == 'CNC' || $sql["plant"] == 'MB') && $row["cnc"] == '1'){
				?>
				<button class='btn btn-success '>Complete </button>
				<?php
					
				}
				else if($sql["plant"] == 'Assembly'   && $row["assembly"] == '1'){
				?>
				<button class='btn btn-success '>Complete </button>
				<?php
					
				}
				else if($sql["plant"] == 'Packing'   && $row["packing"] == '1'){
				?>
				<button class='btn btn-success '>Complete </button>
				<?php
					
				}
				
		
		?>
				  
				</td>

				<td class="center">
					<a href="DetailRevised.php?id=<?php echo $row["trev_id"] ?>"> View </a>
				  
				</td>
       <?php /*	   <td><span class="edit_tbl_span delete_btn"> 
		 	<input type="checkbox" name="rev_id_chk" value="<?php echo $row["id"]; ?>" >	
			
			 </td> 
			 */ ?>
			 
    </tr>
	<?php }
	?>
        </tbody>
        <tfoot>
            <tr>
	    <th>Sr. No.</th>
	    <th>Plan No</th>
		<th>Accepted On</th>
		<th>Status</th>

		<th>Action</th>
            </tr>
        </tfoot>
    </table>	

		</div>
	</div>



	<div id="Completed" class="tabcontent">
                <div class="card">

<table id="example" class="display" style="width:100%" data-page-length="100" >
        <thead>
        <tr>
	    <th>Sr. No.</th>
	    <th>Plan No</th>
		<th>Accepted On</th>
		<th>Status</th>
		<!--<th>Action</th>-->
        </tr>
        </thead>
        <tbody>
	<?php 
		
		 $result = mysqli_query($conn,"SELECT * FROM tbl_plant WHERE p_id = '".$_SESSION['machine_id']."'");
				$sql = mysqli_fetch_assoc($result);
		
		if($sql["plant"] == 'Cutting'){
			$query = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE cut_user = '".$_SESSION['user_id']."' AND cut = 1 ");
		}
		else if($sql["plant"] == 'EdgeBinding'){
			$query = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE bind_user = '".$_SESSION['user_id']."' AND binding = 1 ");
		}
		else if($sql["plant"] == 'Painting'){
			$query = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE paint_user = '".$_SESSION['user_id']."' AND painting = 1 ");
		}
		else if($sql["plant"] == 'CNC' || $sql["plant"] == 'MB'){
			$query = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE cnc_user = '".$_SESSION['user_id']."' AND cnc = 1 ");
		}
		else if($sql["plant"] == 'Assembly'){
			$query = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE assembly_user = '".$_SESSION['user_id']."' AND assembly = 1 ");		
		}
		
		else if($sql["plant"] == 'Packing'){
			$query = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE pack_user = '".$_SESSION['user_id']."' AND packing = 1 ");		
		}
		
		
		$counter = 1;

		while ($row = mysqli_fetch_array($query)) {
/* 			echo $row['order_no']. "</br>";
 */			
			?>


    <tr>
        <td><?php echo $counter++; ?></td>
        <td><?php echo $row["plan_num"] ." BAL - ". $row['rev_num'] ?></td>
        <td><?php 
		
				if($sql["plant"] == 'Cutting')
				{
				echo $row["cut_date"] ." - ". $row['cut_time'];
				}
				else if($sql["plant"] == 'EdgeBinding'){
				echo $row["bind_date"] ." - ". $row['bind_time'];
					
				}
				else if($sql["plant"] == 'Painting'){
				echo $row["paint_date"] ." - ". $row['paint_time'];
					
				}
				else if($sql["plant"] == 'CNC' || $sql["plant"] == 'MB'){
				echo $row["cnc_date"] ." - ". $row['cnc_time'];
					
				}
				else if($sql["plant"] == 'Assembly'){
				echo $row["assembly_date"] ." - ". $row['assembly_time'];
					
				}
				
				else if($sql["plant"] == 'Packing'){
				echo $row["pack_date"] ." - ". $row['pack_time'];
					
				}
				
		
		?></td>

                  <td class="center">
							<?php 
		
				if($sql["plant"] == 'Cutting' && $row["cut"] == '0')
				{ ?>
				<button class='btn btn-danger '>Incomplete </button>
				<?php }
				else if($sql["plant"] == 'EdgeBinding'  && $row["binding"] == '0'){
				?>
				<button class='btn btn-danger '>Incomplete </button>
				<?php
					
				}
				else if($sql["plant"] == 'Painting'  && $row["painting"] == '0'){
				?>
				<button class='btn btn-danger '>Incomplete </button>
				<?php
					
				}
				else if(($sql["plant"] == 'CNC' || $sql["plant"] == 'MB') && $row["cnc"] == '0'){
				?>
				<button class='btn btn-danger '>Incomplete </button>
				<?php
					
				}
				else if($sql["plant"] == 'Assembly'   && $row["assembly"] == '0'){
				?>
				<button class='btn btn-danger '>Incomplete </button>
				<?php
					
				}
				else if($sql["plant"] == 'Packing'   && $row["packing"] == '0'){
				?>
				<button class='btn btn-danger '>Incomplete </button>
				<?php
					
				}
				// Complete Plans
				else if($sql["plant"] == 'Cutting' && $row["cut"] == '1')
				{ ?>
				<button class='btn btn-success '>Complete </button>
				<?php }
				else if($sql["plant"] == 'EdgeBinding'  && $row["binding"] == '1'){
				?>
				<button class='btn btn-success '>Complete </button>
				<?php
					
				}
				else if($sql["plant"] == 'Painting'  && $row["painting"] == '1'){
				?>
				<button class='btn btn-success '>Complete </button>
				<?php
					
				}
				else if(($sql["plant"] == 'CNC' || $sql["plant"] == 'MB') && $row["cnc"] == '1'){
				?>
				<button class='btn btn-success '>Complete </button>
				<?php
					
				}
				else if($sql["plant"] == 'Assembly'   && $row["assembly"] == '1'){
				?>
				<button class='btn btn-success '>Complete </button>
				<?php
					
				}
				else if($sql["plant"] == 'Packing'   && $row["packing"] == '1'){
				?>
				<button class='btn btn-success '>Complete </button>
				<?php
					
				}
				
		
		?>
				  
				</td>

			 <?php /*	<td class="center">
					<a href="DetailRevised.php?id=<?php echo $row["trev_id"] ?>"> View </a>
				  
				</td>
      	   <td><span class="edit_tbl_span delete_btn"> 
		 	<input type="checkbox" name="rev_id_chk" value="<?php echo $row["id"]; ?>" >	
			
			 </td> 
			 */ ?>
			 
    </tr>
	<?php }
	?>
        </tbody>
        <tfoot>
            <tr>
	    <th>Sr. No.</th>
	    <th>Plan No</th>
		<th>Accepted On</th>
		<th>Status</th>

            </tr>
        </tfoot>
    </table>	

		</div>
	</div>



<span>&nbsp; </span>


			 
		<script>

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
                    'targets'       : [0,3] 
                },
				{ orderable: false, targets: [0,3] }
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
                columns: [ 0, 1, 2, 3 ]
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: [ 0, 1, 2, 3 ]
                }
            },
            {
                extend: 'print',
                exportOptions: {
                    columns: [ 0, 1, 2, 3]
					
					
                }
            },
            {
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: [ 0, 1, 2, 3]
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


 $(document).ready(function() {
   var t = $('#incomplete').DataTable({
	
	order: [],
		columnDefs:	[         
                { 
                    'searchable'    : false, 
                    'targets'       : [0,4] 
                },
				{ orderable: false, targets: [0,4] }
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
                columns: [ 0, 1, 2, 3 ]
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: [ 0, 1, 2, 3 ]
                }
            },
            {
                extend: 'print',
                exportOptions: {
                    columns: [ 0, 1, 2, 3]
					
					
                }
            },
            {
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: [ 0, 1, 2, 3]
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

  			<script>
			function planTab(evt, status) {
			  var i, tabcontent, tablinks;
			  tabcontent = document.getElementsByClassName("tabcontent");
			  for (i = 0; i < tabcontent.length; i++) {
				tabcontent[i].style.display = "none";
			  }
			  tablinks = document.getElementsByClassName("tablinks");
			  for (i = 0; i < tablinks.length; i++) {
				tablinks[i].className = tablinks[i].className.replace(" active", "");
			  }
			  document.getElementById(status).style.display = "block";
			  evt.currentTarget.className += " active";
			}
			</script>


  
</div>
<div class="loading"></div>
</div>
</body>
</html>
