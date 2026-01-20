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
	height: 1.8em;
    border: 1px solid;
	white-space: nowrap; 
    overflow: hidden;
    text-overflow: ellipsis;
}




</style>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

	 <!-- Print Div -->
	<script language="javascript" type="text/javascript">
        function printDiv(divID) {
			
			
            //Get the HTML of div
            var divElements = document.getElementById(divID).innerHTML;
            //Get the HTML of whole page
            var oldPage = document.body.innerHTML;

            //Reset the page's HTML with div's HTML only
            document.body.innerHTML = 
              "<html><head><title></title></head><body>" + 
              divElements + "</body>";
				//document.getElementsByTagName("head")[0].appendChild(script);

 		//alert(document.body.innerHTML);
           //Print Page
            window.print();

            //Restore orignal HTML
            //document.body.innerHTML = oldPage;
			location.reload(true);

          
        }
    </script>
 <!-- Print Div -->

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


<span>&nbsp; </span>

 
		<!--Dispatch Button -->
<!--	<a  class="btn btn-success pull-right" href="reschedule_detail.php" style="
    margin-bottom: 15px;
">
            	Rescheduled Detail View </a> -->

			
<span>&nbsp; </span>
<span>&nbsp; </span>
	


<table id="example" class="display" style="width:100%" data-page-length="25" >
        <thead>
            <tr>
	    <th>Sr. No.</th>
	    <th>Party Name</th>
		<th>Order No</th>
		<th>Plan No</th>
		<th>Total Ordered</th>

		<th>Total Produced</th>
		<th>Reschedule</th>
		<th>View </th>
            </tr>
        </thead>
        <tbody>
	<?php 
		$query = "SELECT COUNT(item) as TotalItems , sum(ordered) as TotalOrdered, sum(production) as TotalProduced, id, name, order_no , re_date FROM reschedule where id != 1 GROUP BY order_no ORDER BY re_date DESC ";

        $result = mysqli_query($conn, $query);
		$counter = 1;

		while ($row = mysqli_fetch_array($result)) {
/* 			echo $row['order_no']. "</br>";
 */			
			?>


    <tr>
        <td><?php echo $counter++; ?></td>
        <td><?php echo $row["name"] ?></td>
        <td><?php echo $row["order_no"] ?></td>
		<td><?php 
		$sql1 = mysqli_query($conn, "SELECT DISTINCT sod.stock FROM sale_order_details sod inner Join sale_order_tbl sot on sod.order_id = sot.order_id where  sot.order_num = '".$row['order_no']."'");

		while($row1 = mysqli_fetch_assoc($sql1)){
			if($row1['stock'] != '')
			echo "FS#".$row1['stock']."</br>";
		} 

			 foreach ($data as $key => $value)
            {
					$key_sepration = explode("#", $key);
					
				$prod_info = json_decode($value['product_info'],true);
                        //print_r($prod_info);
						$prod_info = array_unique($prod_info);
                        foreach ($prod_info as $prod_info_key => $prod_info_value) { 
								//echo '</br>'.$prod_info_value['order_id'].'</br>';
						 if( strpos( $prod_info_value['order_id'], $row["order_no"] ) !== false )
							{
							echo ' </br>'.$key.' </br>';
							
							}
						
							}
						
						}


		?>
		</td>
        <td><?php echo $row["TotalOrdered"] ?></td>

        <td><?php echo $row["TotalProduced"] ?></td>
        <td>
		<form method='post' >
<input type="text" maxlength='5' placeholder="click to show datepicker" autocomplete='off' readonly='readonly' value='<?php  echo $row["re_date"];?>' name='dateset' id='example<?php  echo $row["order_no"];?>' style=" width: 50%;">
<input type='hidden' value='<?php  echo $row["order_no"];?>' name='order' />
<input type='submit' value='send' name='submit' />
<span class='hide'> <?php  echo $row["re_date"];?></span>
</form>
<!-- Date Picker -->
<script type="text/javascript">
            // When the document is ready
            $(document).ready(function () {
                
                $('#example<?php  echo $row["order_no"];?>').datepicker({
					autoclose: true,  
                    format: "dd-m-yy"
                });  
            
            });
        </script>
		
		<script type="text/javascript">
 
 function myFunction(id) {
	  //var x = $('#example<?php  echo $row["order_no"];?>').val();
var x =  $('example<?php  echo $row["order_no"];?>').val();
	console.log(id);
   
    console.log(x);
} 
</script>
		
<!-- Date Picker -->

		</td>
		
        <td><a class="popup-trigger btn btn-info" data-target="#popup<?php echo $row['order_no'];?>">View Details</a></td>
       <?php /*	   <td><span class="edit_tbl_span delete_btn"> 
		 	<input type="checkbox" name="plan_id_chk" value="<?php echo $row["id"]; ?>" >	
			
			 </td> 
			 */ ?>
	<div id="popup<?php echo $row['order_no'];?>" class="popup">
	
	  <div class="popup-text" id="print_list<?php echo $row['order_no']; ?>">

	  <div id="container">
  <div id="row">

  	<div class="col-md-12">

  	<div class="col-md-4">
		<span style="text-decoration:  underline;float:  right;">Order No : <?php echo $row['order_no']; ?> </span>
	</div>
  	<div class="col-md-4">
		<span style="text-decoration:  underline;">Party : <?php echo $row['name']; ?> </span>
	</div>
  	<div class="col-md-4">
		<span style="text-decoration:  underline;float:  right;">Order Date : <?php echo $row['order_date']; ?> </span>
	</div>
	</div>
	<span>&nbsp; </span>
	
  	<div class="col-md-12">
		<div class="col-md-1">
  		<strong>Sr. No</strong>
		
		</div>
		
		<div class="col-md-1">
  		<strong>Scheduled date</strong>
		
		</div>
		
		<div class="col-md-3">
  		<strong>Plan No</strong>
		
		</div>
		
		<div class="col-md-4">
  		<strong>Item Name</strong>
		
		</div>
		
		<div class="col-md-1">
  		<strong>Ordered</strong>
		
		</div>
		
		<div class="col-md-1">
  		<strong>Produced</strong>
		
		</div>
		
		<div class="col-md-1">
  		<strong>Balance</strong>
		
		</div>
		
  	</div>

  	

	</div>
	<span>&nbsp;</span>
</div>

	  <?php 
	  			$sql1 = "SELECT  * FROM reschedule where order_no ='".$row['order_no']."'";			
			$result1 = mysqli_query($conn, $sql1);
			$i = 1;
			while ($row1 = mysqli_fetch_array($result1)){ 
			
						//echo $row1['id']. "</br>";


	  ?>
	  
	  
	  <div id="container">
  <div id="row">

  	<div class="col-md-12">
		<div class="col-md-1">
  		<?php echo $i++; ?>
		
		</div>
		
		<div class="col-md-1">
  		<?php echo $row1["re_date"] ?>
		
		</div>
		
		<div class="col-md-3">
  		<?php 
		$sql2 = mysqli_query($conn, "SELECT	 sod.stock FROM sale_order_details sod inner Join sale_order_tbl sot on sod.order_id = sot.order_id where sot.order_num = '".$row['order_no']."' AND sod.item_code = '".$row1['item']."'");

		while($row2 = mysqli_fetch_array($sql2)){
			if($row2['stock'] != ''){
			echo "FS#".$row2['stock'].", ";
			}
		} 
			 foreach ($data as $key => $value)
            {
					$key_sepration = explode("#", $key);
					
				$prod_info = json_decode($value['product_info'],true);
                        //print_r($prod_info);
						$prod_info = array_unique($prod_info);
                        foreach ($prod_info as $prod_info_key => $prod_info_value) { 
								//echo '</br>'.$prod_info_value['order_id'].'</br>';
					if( strpos( $prod_info_value['order_id'], $row["order_no"] ) !== false  && strpos( $prod_info_value['product_name'], $row1["item"] ) !== false)
							{
							echo $key_sepration[1]. ', ';
							
							}
						
							}
						
						}


		?>
		
		</div>
		
		<div class="col-md-4">
  		<?php echo $row1["item"] ?>
		
		</div>
		
		<div class="col-md-1  text-center">
  		<?php echo $row1["ordered"] ?>
		
		</div>
		
		<div class="col-md-1 text-center">
  		<?php echo $row1["production"] ?>
		
		</div>
		
		<div class="col-md-1 text-center">
  		<?php echo $row1["balance"] ?>
		
		</div>
		
  	</div>

  	

	</div>
</div>
	  
	  
	 <?php 
		}
	?>
 
	 </div>
			<div class="col-md-12  text-center">
				<button type="button" class="btn btn-warning" onclick="javascript:printDiv('print_list<?php echo $row['order_no']; ?>')" style="margin-top: 10px;"> Print</button> 
				</div>
  <span class="popup-btn-close">&times;</span>
	 	
 
	</div>
	 
			 
    </tr>
	<?php }
	?>
        </tbody>
        <tfoot>
            <tr>
	    <th>Sr. No.</th>
	    <th>Party Name</th>
		<th>Order No</th>
		<th>Plan No</th>
		<th>Total Ordered</th>

		<th>Total Produced</th>
		<th>Reschedule</th>
		<th>View </th>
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
                columns: [ 0, 1, 2, 3,4, 5,6 ]
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                columns: [ 0, 1, 2, 3,4, 5,6 ]
                }
            },
            {
                extend: 'print',
                exportOptions: {
                columns: [ 0, 1, 2, 3,4, 5,6 ]
                }
            },
            {
                extend: 'pdfHtml5',
                exportOptions: {
                columns: [ 0, 1, 2, 3,4, 5,6 ]
                }
            }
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
