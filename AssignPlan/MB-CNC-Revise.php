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


<div class="row margin-x-md">
		<div class="col-md-10">	

 <h1 style="text-transform: capitalize;">Revised Plan MB / CNC</h1>		</div>

		<div class="col-md-2">	
		
		
		</div>
	</div>		
	
<span>&nbsp; </span>
<span>&nbsp; </span>
	

                <div class="card">

<table id="incomplete" class="display" style="width:100%" data-page-length="100" >
        <thead>
        <tr>
	    <th>Sr. No.</th>
	    <th>Plan No</th>
		
		<th>Status</th>
        </tr>
        </thead>
        <tbody>
	<?php 
		
		 $result = mysqli_query($conn,"SELECT * FROM revise_plan pt inner join tbl_revise ta ON
														pt.rev_id = ta.pln_id WHERE ta.cnc = 0 ORDER BY CONVERT(SUBSTRING_INDEX(pt.plan_num,'#',-1),UNSIGNED INTEGER) ASC");
				
		
		$counter = 1;

		while ($row = mysqli_fetch_array($result)) {
/* 			echo $row['order_no']. "</br>";
 */			
			?>


    <tr>
        <td><?php echo $counter++; ?></td>
        <td><?php echo $row["plan_num"]." - ".$row["rev_num"] ;?></td>
		
		<td class="center"><?php
			
			if($row['mb_cnc'] == "0")
			{ ?> 
			<button class="btn btn-info" onClick="MBItem(<?php echo $row['pln_id']; ?>, '0')"> CNC</button> 
			<?php }
			else{ ?>
			<button class="btn btn-success" onClick="MBItem(<?php echo $row['pln_id']; ?>, '1')"> MB</button> 
			<?php	}
			?>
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
		<th>Status</th>
            </tr>
        </tfoot>
    </table>	

		</div>




<span>&nbsp; </span>


		<script type="text/javascript">

			function MBItem(x, y){
			var checkstr =  confirm('Are you sure you want to Update this?');
			if(checkstr == true){
			 window.location.href = 'UpdateMB-CNC-Revise.php?id='+x+'&status='+y;
			
			}else{
			return false;
			}
		  }

		  </script>




			 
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
   var t = $('#incomplete').DataTable({
	
	order: [],
		columnDefs:	[         
                { 
                    'searchable'    : false, 
                    'targets'       : [0,2] 
                },
				{ orderable: false, targets: [0,2] }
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
                columns: [ 0, 1, 2 ]
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: [ 0, 1, 2]
                }
            },
            {
                extend: 'print',
                exportOptions: {
                    columns: [ 0, 1, 2]
					
					
                }
            },
            {
                extend: 'pdfHtml5',
                exportOptions: {
                    columns: [ 0, 1, 2]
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
  
  
</div>
<div class="loading"></div>
</div>
</body>
</html>
