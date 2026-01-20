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

 			require_once "dbHandlerMysqli.php";
			global $db;

			$dbHan = new dbHandlerMysqli();
			$data =  $dbHan->get_plan_list();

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
	
    <script type="text/javascript">

        plan_num_array = new Array();


        function dispatch_order_select()
        {
			//alert('hi');
            $("input:checkbox[name=plan_id_chk]:checked").each(function(){
                console.log(" befor calling plan_id = "+$(this).val());
                plan_num_array.push($(this).val());
				
				           // console.log("array = "+ plan_num_array );

            });


            var x;
            if (confirm("Are you sure want to Dispatch selected Order ?") == true)
            {
                $.ajax({url:"order_handler/dispatch_order.php",type:"POST",
                    data:{plan_num_array:plan_num_array},
                    success:function(result)
                    {
                        console.log("get_prod_id = "+ result);
                        window.location.assign("purchase.php");
                    }
                });

            } else {
                x = "You pressed Cancel!";
            }


        }





    </script>


	
	        <script type="text/javascript">

            //console.log("hi");
            var counter = 2 ;
            var genarate_flag = 0 ;
            var arg = new Array();
            var qty = new Array();

            var sub_result;

            var index = 0 ;

            var idx = 0;

            var product_info = <?php echo json_encode($product_info); ?>;

            console.log(product_info);

            function product_name_span(arg) {
                console.log("prod_name == " + arg );
                $("#containt_list").show();
                var str = 'content_tbl';

                console.log("str = "+ str);
                var input = document.getElementById(str);
                var text = input.innerHTML;
                //var item =  $("#"+str).html();
                //console.log("item = " +text  + " "+str);
                $.ajax({
                    url : "handler/get_tbl.php",
                    type : "POST",
                    data : {
                        product_name : arg
                    },
                    success : function(result) {

                        console.log(result);

                        $("#content_tbl").html(result);

                    }
                });

            }



        </script>


</head>
<body>
<div class="container">
<?php include_once('LeftNavigation.php'); ?>
<!--  <form action="" method="post"> -->
<div id="col-md-10" style="margin:  40px 0 0 100px;">

<!--<div class="panel panel-default">
    <div class="panel-body">
	
	
	<form method="post" enctype="multipart/form-data">
  <div class="form-group">
    <label for="fileToUpload">Choose File To Upload</label>
    <input type="file" class="form-control" id="file" name="fileToUpload"/>
  </div>
  
  <button type="submit" class="btn btn-success" name="submit">Submit</button>
</form>
	
	</div>
</div>
-->
<span>&nbsp; </span>

<!--Dispatch Button -->
	<a  class="btn btn-success pull-right" href="summerized_view.php" style="
    margin-bottom: 15px;
">
            	Summerized View </a>
				
<span>&nbsp; </span>
<span>&nbsp; </span>
	


<table id="example" class="display" style="width:100%" data-page-length="25" >
        <thead>
            <tr>
	    <th>Sr. No.</th>
	    <th>Party Name</th>
		<th>Order No</th>
		<th>Order Date</th>
		<th>Plan No</th>
		<th>Item</th>
		<th>Ordered Qty</th> 
		<th>Produced Qty</th>
		<th>Balance Qty</th>
		<!--<th></th> -->
            </tr>
        </thead>
        <tbody>
<?php
 $sql = "SELECT * FROM reschedule where id != 1 And balance > 0  AND dispatched != 'yes'";
$result = $conn->query($sql);
$counter = 1;
    // output data of each row
    while($row = $result->fetch_assoc()) { 
	?>

    <tr>
        <td><?php echo $counter++; ?></td>
        <td><?php echo $row["name"] ?></td>
        <td><?php echo $row["order_no"] ?></td>
        <td><?php
		
		echo $row["order_date"] ?></td>
		<td><?php 
		$sql1 = mysqli_query($conn, "SELECT DISTINCT sod.stock FROM sale_order_details sod inner Join sale_order_tbl sot on sod.order_id = sot.order_id where  sot.order_num = '".$row['order_no']."' AND sod.item_code = '".$row['item']."'");

		while($row1 = mysqli_fetch_assoc($sql1)){
			if($row1['stock'] != '')
			echo "FS#".$row1['stock']."</br>";
		} 

			 foreach ($data as $key => $value)
            {
					$key_sepration = explode("#", $key);
					
				$prod_info = json_decode($value['product_info'],true);
                       // print_r($prod_info);
						//$prod_info = array_unique($prod_info);
                        foreach ($prod_info as $prod_info_key => $prod_info_value) { 
								//echo '</br>'.$prod_info_value['order_id'].'</br>';
						 if(strpos($prod_info_value['order_id'], $row["order_no"] ) !== false && strpos($prod_info_value['product_name'], $row['item'] ) !== false)
							{
							echo ''.$key.' </br>';
							
							}
						
							}
						
						}


		?>
		</td>
        <td><?php echo $row["item"] ?></td>
        <td><?php echo $row["ordered"] ?></td>
        <td><?php echo $row["production"] ?></td>
        <td><?php echo $row["balance"] ?></td>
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
	    <th>Party Name</th>
		<th>Order No</th>
		<th>Order Date</th>
		<th>Plan No</th>
		<th>Item</th>
		<th>Ordered Qty</th>
		<th>Produced Qty</th>
		<th>Balance Qty</th>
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
                    'targets'       : [0,3,6,7,8] 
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
