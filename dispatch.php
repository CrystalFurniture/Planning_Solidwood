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

 
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dispatch Details</title>
	
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-theme.css"> -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css"> -->

	  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">
	  <link rel="stylesheet" type="text/css" href="  https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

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
		table {
			border-collapse: collapse;
			border-spacing: 0;
			width: 100%;
			border: 1px solid #ddd;
		}

		th, td {
			text-align: left;
			padding: 8px;
		}

    </style>
	
</head>
<body>
<div class="container">
<?php include_once('LeftNavigation.php'); ?>
<!--  <form action="" method="post"> -->
<div id="col-md-10" style="margin:  40px 0 0 100px;">


<span>&nbsp; </span>

<span>&nbsp; </span>
<span>&nbsp; </span>
	


<table id="example" class="display table" style="width:100%" data-page-length="25" >
        <thead>
            <tr>
	    <th>Sr. No.</th>
	    <th>Party Name</th>
		<th>Order No</th>
		<th>Order Date</th>
		<th>Item</th>
		<th>Size</th>
		<th>Color</th> 
		<th>Ordered Qty</th>
		<th>Inv No</th>
		<th>Inv Date</th>
		<th>Inv Qty</th>
		<th>Rate</th>
		<th>Amount</th>
		<!--<th></th> -->
            </tr>
        </thead>

       <tbody>

<?php
 $sql = "SELECT p.*, o.*, c.*, d.*, dis.* FROM tbl_dispatch dis 
			inner join party_name_tbl p	ON dis.party_tbl_id = p.party_id 
			inner join sale_order_tbl o ON dis.order_tbl_id = o.order_id
			inner join sale_order_details d on dis.detail_tbl_id = d.item_no_id
			inner join product_color_tbl c on dis.color_tbl_id = c.product_color_id
			where dis.d_id != 1";
$result = $conn->query($sql);
$counter = 1;
    // output data of each row
    while($row = $result->fetch_assoc()) { 
	?>

    <tr>
        <td><?php echo $counter++; ?></td>
        <td><?php echo $row["party_name"] ?></td>
        <td><?php echo $row["order_num"] ?></td>
        <td><?php echo $row["ord_date"] ?></td>
        <td><?php echo $row["item_code"] ?></td>
        <td><?php echo $row["item_size"] ?></td>
        <td><?php echo $row["product_color"] ?></td>
        <td><?php echo $row["item_qty"] ?></td>
        <td><?php echo $row["inv_no"] ?></td>
        <td><?php echo $row["inv_date"] ?></td>
        <td><?php echo $row["inv_qty"] ?></td>
        <td><?php echo $row["inv_rate"] ?></td>
        <td><?php echo $row["inv_amt"] ?></td>
    </tr>
	<?php }
	?>
        </tbody>
        <tfoot>
            <tr>
	    <th>Sr. No.</th>
	    <th>Party Name</th>
		<th>Order No</th>
		<th>Order Date</th>
		<th>Item</th>
		<th>Size</th>
		<th>Color</th> 
		<th>Ordered Qty</th>
		<th>Inv No</th>
		<th>Inv Date</th>
		<th>Inv Qty</th>
		<th>Rate</th>
		<th>Amount</th>
		<!--<th></th>-->
            </tr>
        </tfoot>
    </table>	
<span>&nbsp; </span>


	
  <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>

  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>


  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>


  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/dataTables.jqueryui.min.js"></script>

  <script>
 $(document).ready(function() {
   var t = $('#example').DataTable({
	order: [],
		columnDefs:	[         
                { 
                    'searchable'    : false, 
                    'targets'       : [0,3,5,6,7,8] 
                },
				{ orderable: false, targets: [0] }
		],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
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
<script src="js/show_order_list.js"></script>
</html>
