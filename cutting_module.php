<?php
session_start();
session_destroy(); 
//ini_set('display_errors', 1);

require_once "dbHandlerMysqli.php";
include 'conn.php';


$conn = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);

global $db;

$dbHan = new dbHandlerMysqli();
$data =  $dbHan->getPlanList();
//echo "<pre>";print_r($data); echo "</pre>";
/*foreach ($data as $key => $value) {
    echo  $key ."<br>" ;
    $i= 0 ;
  foreach ($value as $key => $val) {
      echo  $val ."<br>" ;
  }
}
*/ echo "123";
error_reporting(E_ALL);

if(isset($_SESSION['product_qty']) && isset($_SESSION['product_name']))
{
    $prod_qty_tble = $_SESSION['product_qty'];
    $product_name  = $_SESSION['product_name'];
    $prod_des  = $_SESSION['prod_des'];
    $party_name_array = $_SESSION['$party_name_array'];
    /*print_r($product_name);
    print_r($prod_des);
    print_r($prod_qty_tble);
    print_r($party_name_array);*/
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Crystal Furniture</title>
    <style type="text/css">
        #menu_id_8{
            background-color: #1AAE88;
        }
        .show_containt_list{
            margin-left: 0px !important;
            width: 500px !important;
        }
        .prod_info_table_class{
            font-size: 12px;
            width: 98%;
            border: 1px solid #ccc;
            margin: 25px 0px 0px 0px;
        }
        .prod_info_table_class td{
            border: 1px solid #ccc;
            padding: 10px;
        }
        .show_product_details{
            margin-left: 90px;
            margin-top: 5px;
            position: absolute;
            z-index: 1;
            color: #fff;
        }
		
		.searchBar #myInput {
			width: 200px;
		}
		::-webkit-input-placeholder {
		   text-align: center;
		}

		:-moz-placeholder { /* Firefox 18- */
		   text-align: center;  
		}

		::-moz-placeholder {  /* Firefox 19+ */
		   text-align: center;  
		}

		:-ms-input-placeholder {  
		   text-align: center; 
		}
				
.plan_layout_li, .pro_date {
    color: white;
}				
    </style>
     <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/order_module.css">

  <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
  <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
  <link rel="stylesheet" type="text/css" href="css/cutting_module.css">
    <script src="js/main.js" type="text/javascript"></script>
    <script type="text/javascript" src="js/cutting_module.js"></script>
	
           <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css" />  
		 
           <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css" />  


           <script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>  
           <script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>  
	
	
<script>
$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#plan_layout_ul li").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>

	
    <script type="text/javascript">

        $(document).ready(function()
        {
            $('.show_containt_list').hide();
            //  $('#containt_list_plan#1928').show();

            $('.del_prod').click(function(){
                $('.show_containt_list').hide();
            });
        });
        function show_prod_detail(prod_num)
        {
            console.log("containt_list_"+prod_num);
            $("#containt_list_"+prod_num).show();
            //  $('#containt_list_'+prod_num).html(prod_num);
        }
		
				function closediv(){

            $('.show_containt_list').hide();
		  }

    </script>
	
	<script>
$(document).ready(function(){
    $('.button-hide').click(function(){
        $("#complit_task_list_box").toggle();
    });
});
</script>

<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />




</head>
<body>
<?php include_once('LeftNavigation.php'); ?>
<br/>
<div>
    <h2 class="new_h3">Cutting Details</h2>
</div>


<center>

    <div id="cssmenu" class="groupSelectList" style="width:500px;" >
	<div class="searchBar">
	
 <input id="myInput" type="text" placeholder="Type Plan Or Color Code..." style="margin-top: 0px;">
 </div>
 
 <!-- Print Div -->
	<script language="javascript" type="text/javascript">
        function printDiv(divID) {
            //Get the HTML of div
            var divElements = document.getElementById(divID).innerHTML;
            //Get the HTML of whole page
            var oldPage = document.body.innerHTML;

            //Reset the page's HTML with div's HTML only
            document.body.innerHTML = 
              "<html><head><title></title> "+
			  '<style type="text/css">' +
				'table {'+
				' border-collapse: collapse;'+
				'}' +
				'table th, table td {' +
				'border:1px solid #000;' +
				'padding:0.5em !important; border-spacing: 0;border-collapse: collapse; CELLSPACING=0;' +
				'}' +
			'</style>'
			  +"</head><body>" + 
              divElements + "</body>";


            //Print Page
            window.print();

            //Restore orignal HTML
            document.body.innerHTML = oldPage;

          
        }
		
    </script>
 <!-- Print Div -->

 
 
 <ul id="plan_layout_ul">
            <?php
				//print_r($data);
            foreach ($data as $key => $value)
            {
            $key_sepration = explode("#", $key);
            ?>

            <li class="plan_layout_li">
		                

                <span class="show_product_details planNum" data-plan="<?= $key_sepration['1']; ?>" > Plan Information </span>
                <div id="containt_list_<?php echo $key_sepration['1']; ?>" class="show_containt_list" style="top:30px; " align="center">
                    <a href="javascript:onClick=closediv()">
					<img src="image/closebox.png" id="content_list_div" class="del_prod" >
					</a>
					<div  id="print_list<?php echo $key_sepration['1']; ?>">
					</br>
					<?php
					echo "Date : " . date("jS M Y");
					?>
					
					</div>
					<input type="button" class="btn btn-danger"  onclick="javascript:printDiv('print_list<?php echo $key_sepration['1']; ?>')" value="Print"> 

					 <input type="button" class="btn btn-success" onclick="tableToExcel('testTable<?php echo $key_sepration['1']; ?>', 'W3C Example Table')" value="Excel">
                </div>

                <a class="plan_layout_a">
                    <?php echo $key ?>
                </a>

                <ul class="names">
                    <?php
                    //  print_r($value);
                    foreach ($value as $plan_key => $plan)
                    {
                        if (is_int($plan_key))
                        {
                            ?>
                            <li>
                                <a class="plan_list_a">
                                   
                                    <?php $plan = strip_tags($plan); ?>
									<span onclick="my_function('<?php echo mysqli_real_escape_string($conn, $plan); ?>')"> <?php echo strip_tags($plan); ?></span>

                                </a>
                            </li>
                        <?php
                        } // end of if block
                    }   // inner loop end here ?>
                </ul>
                <?php } // outer loop end here
                ?>
            </li>
        </ul>
        <br/><br/>
    </div>

				
            <!-- Modal -->
            <div class="modal fade" id="PlanModal" role="dialog">
                <div class="modal-dialog">
                
                    <!-- Modal content-->
                    <div class="modal-content">
                    <div class="modal-header">
					
					<input type="button" class="btn btn-danger"  onclick="javascript:printDiv('print_list')" value="Print"> 

					 <input type="button" class="btn btn-success" onclick="tableToExcel('testTable', 'W3C Example Table')" value="Excel">
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                          
                        </div>
                        <div class="modal-body">
                          
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-default" onClick="window.location.reload();" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                  
                </div>
            </div>


    <div style="padding-bottom: 50px;">
        <input type="button" value="Show Complete Task" class="button-hide" />
        <input type="button" value="Delete Plan" id="del_plan" class="button-show"  />
        <div id="complit_task_list_box">
            <table id="complit_task_list_ul">
            </table>
        </div>
    </div>
</center>

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.colVis.min.js"></script>


 <script>
var tableToExcel = (function() {
    var uri = 'data:application/vnd.ms-excel;base64,',
        template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>',
        base64 = function(s) {
            return window.btoa(unescape(encodeURIComponent(s)))
        },
        format = function(s, c) {
            return s.replace(/{(\w+)}/g, function(m, p) {
                return c[p];
            })
        }
    return function(table, name) {
        if (!table.nodeType) table = document.getElementById(table)
        var ctx = {
            worksheet: name || 'Worksheet',
            table: table.innerHTML
        }
        window.location.href = uri + base64(format(template, ctx))
    }
})()    




		$(document).ready(function() {
			$('.planTable').DataTable({
				 dom: 'Bfrtip',
				"responsive": true,
				 "paging":   true,

				dom: 'Bfrtip',
					buttons: [
						
						'excelHtml5',
						
						'pdfHtml5',
						'print'
					]
			});
		});


$(document).on('blur', '.datepicker', function(){

	$('.datepicker').daterangepicker({
    "autoApply": true,
	minDate: new Date(),
	singleDatePicker: true,
    //showDropdowns: true,
    minYear: 2021,
	locale: {
      format: 'DD-MM-YYYY'
    }
  }, function(start, end, label) {
   console.log('New date range selected: ' + start.format('DD-MM-YYYY') + ' to  (predefined range: ' + label + ')');
  });
});



 //Update Discount
 $(document).on('change', '.datepicker', function(){  
    var id = $(this).attr("id");;
    var date = $(this).val();  

	$.ajax({  
          url:"handler/AddCommitment.php",  
          method:"POST",  
              dataType:"json",  
              data:{id:id, date:date},  
              success:function(data){  
                   console.log(data);
              }  
         }); 
      
});   





</script>

</body>
</html>