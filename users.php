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
 
 $servername = HOST_NAME;
$username = USER_NAME;
$password = PASSWORD;
$dbname =  DB_NAME;
// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

 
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
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css"> -->

	  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">
	  <link rel="stylesheet" type="text/css" href="  https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
	  <link rel="stylesheet" type="text/css" href="  https://cdn.datatables.net/buttons/1.5.1/css/buttons.dataTables.min.css">

    <style type="text/css">
        /*#menu_id_1{*/
            /*background-color: #1AAE88;*/
        /*}*/
        .menu-items:hover{
            background-color: #1AAE88;
        }
        #content{
            padding-top: 50px;
        }
        .item_description_span {
            margin-left: 0px;
            /*width: 150px;*/
        }
    </style>
	

<style>



h1,
p,
h2,
button {
  font-family: "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
  font-weight: 100;
  letter-spacing: 0.5px;
}

h1 {
  font-size: 40px;
  text-align: center;
  color: #666666;
  margin: 0 0 30px 0;
}

p {
  color: #666666;
  margin: 30px auto;
  text-align: center;
  font-size: 16px;
}

.popup {
  background: rgba(100, 100, 100, 0.6);
  position: fixed;
  display: none;
  z-index: 5000;
  height: 100%;
  width: 100%;
  left: 0;
  top: 0;
}

.popup>div {
  border-radius: 10px;
  position: fixed;
  background: #FFFFFF;
  box-shadow: 0px 0px 15px 0px rgba(0, 0, 0, 0.3);
  padding: 30px 15px;
  /* Width of popup can be changed */
  width: 90%;
  
  z-index: 5001;
  -moz-transform: translate(-50%, -50%);
  -ms-transform: translate(-50%, -50%);
  -webkit-transform: translate(-50%, -50%);
  transform: translate(-50%, -50%);
  left: 50%;
  top: 50%;
  text-align: left;
  border: 5px solid #f28920;
}

.popup-btn-close {
  position: absolute;
  background-color: #f28920;
  color: white;
  top: -15px;
  right: -15px;
  border-radius: 50%;
  width: 30px;
  height: 30px;
  line-height: 30px;
  text-align: center;
  font-size: 20px;
  font-weight: bold;
  font-family: 'Arial Black', Arial, sans-serif;
  cursor: pointer;
  -webkit-box-shadow: -4px -2px 6px 0px rgba(0, 0, 0, 0.1);
  -moz-box-shadow: -4px -2px 6px 0px rgba(0, 0, 0, 0.1);
  box-shadow: -3px 1px 6px 0px rgba(0, 0, 0, 0.1);
}

.popup-btn-close:hover {
  background-color: #ac5918;
  color: #fff;
}

.popup-text {
	    width: 100%;
    height: 500px;
    overflow: scroll;
  background: #fff;
  color: #333;
  font-size: 19px;
  line-height: 30px;
  z-index: 9999;
}


.col-md-2, .col-md-3, .col-md-1, .col-md-4 {
    border: 1px solid;
	white-space: nowrap; 
    overflow: hidden;
    text-overflow: ellipsis;
}




</style>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>


<!--  jQuery -->
<script type="text/javascript" src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<!--Date Picker-->
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet">  
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.5.0/css/bootstrap-datepicker.css" rel="stylesheet">  
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.5.0/js/bootstrap-datepicker.js"></script>
<!--Date Picker-->

	
</head>
<body>
<div class="container">
<?php include_once('LeftNavigation.php'); ?>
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
		<th>Designation</th>
		<th>Status</th>

		<th>Action</th>
            </tr>
        </thead>
        <tbody>
	<?php 
		$query = "SELECT u.*, d.* from users u inner join designation d on u.designation = d.d_id where u.designation !='1' ORDER BY u.id DESC ";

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
		<?php echo $row["post"]	?></td>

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
				  <a class="tip-bottom"  href="view_user.php?id=<?php echo base64_encode(serialize($row['id']));?>&des=<?php echo base64_encode(serialize($row['designation']));?>" title="" data-original-title="Update User">
				  View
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
		<th>Designation</th>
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
<script src="js/show_order_list.js"></script>
</html>
