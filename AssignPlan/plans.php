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

 
 if (isset($_POST['submit'])){
			 $date = $_POST['dateset'];
			 $order = $_POST['order']; 
				$query = "UPDATE 	reschedule SET re_date='".$date."' WHERE order_no = '".$order."'";
				$result = mysqli_query($conn, $query);
				if($result) {
					
					header('location:reschedule.php');
					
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

 
		<!--Dispatch Button -->
	<a  class="btn btn-success pull-right" href="add_users.php" style="
    margin-bottom: 15px;
">
            Add	Users</a>

			
<span>&nbsp; </span>
<span>&nbsp; </span>
	


<table id="example" class="display" style="width:100%" data-page-length="10" >
        <thead>
            <tr>
	    <th>Sr. No.</th>
	    <th>Name</th>
		<th>Username</th>
		<th>Plant</th>
		<th>Status</th>

		<th>Action</th>
            </tr>
        </thead>
        <tbody>
	<?php 
		$query = "SELECT u.*, d.* from users u inner join tbl_plant d on u.plant_id = d.p_id where u.plant_id !='1' ORDER BY u.id DESC ";

        $result = mysqli_query($conn, $query);
		$counter = 1;

		while ($row = mysqli_fetch_array($result)) {
/* 			echo $row['order_no']. "</br>";
 */			
			?>


    <tr>
        <td><?php echo $counter++; ?></td>
        <td><?php echo $row["name"] ?></td>
        <td><?php echo $row["username"] ?></td>
        <td>
		<?php echo $row["plant"]	?></td>

                  <td class="center">
				  <?php if($row['status'] == 'Active'){ ?>
				  
				  <button onClick="status(<?php echo $row['id']; ?>, '<?php echo $row['status']; ?>')" class='btn btn-success '>Active </button> </td>
				  
				<?php  } else { ?>
				  <button onClick="status(<?php echo $row['id']; ?>, '<?php echo $row['status']; ?>' )" class='btn btn-danger' > Inactive</button> 
				<?php } ?>
				</td>

				<td class="center">
				  <a class="tip-bottom" href="edit_user.php?Editid=<?php echo base64_encode(serialize($row['id']));?>" title="" data-original-title="Update User">
				  Edit
				  </a> | 
				 <?php /* <a class="tip-bottom"  onClick="delete_user('<?php echo $row['id']; ?>')" title="" data-original-title="Delete User">
				  Delete |  */ ?>
				  
				  <a class="tip-bottom"  onClick="delete_user(<?php echo $row['id']; ?>)" class='btn btn-success '>Delete </a>
				  
				  
				  </td>
       <?php /*	   <td><span class="edit_tbl_span delete_btn"> 
		 	<input type="checkbox" name="plan_id_chk" value="<?php echo $row["id"]; ?>" >	
			
			 </td> 
			 */ ?>
			 
    </tr>
	<?php }
	?>
        </tbody>
        <tfoot>
            <tr>
	    <th>Sr. No.</th>
	    <th>Name</th>
		<th>Username</th>
		<th>Plant</th>
		<th>Status</th>

		<th>Action</th>
            </tr>
        </tfoot>
    </table>	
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
</html>
