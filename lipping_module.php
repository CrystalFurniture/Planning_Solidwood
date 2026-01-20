<?php
require_once "dbHandlerMysqli.php";
global $db;

$dbHan = new dbHandlerMysqli();
$data =  $dbHan->get_lipping_list();

?>
<!DOCTYPE html>
<html>
<head>
    <title>Crystal Furniture</title>
    <style type="text/css">
        #menu_id_8{
           /*  background-color: #1AAE88; */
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
				
		.center {
    margin: auto;
    width: 80% !important;
    padding: 10px;
}		
    </style>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.min.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/pop_up.css">
    <link rel="stylesheet" type="text/css" href="css/order_module.css">

    <script src="http://code.jquery.com/jquery-latest.min.js" type="text/javascript"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
    <link rel="stylesheet" type="text/css" href="css/lipping_module.css">

    <script src="js/main.js" type="text/javascript"></script>
    <script type="text/javascript" src="js/lipping_module.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

	        <script type="text/javascript" src="js/get_edit.js"></script>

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
    </script>
	
	<script>
$(document).ready(function(){
    $('.button-hide').click(function(){
        $("#complit_task_list_box").toggle();
    });
});

	
	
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
<?php include_once('LeftNavigation.php'); ?>
<br/>
<div>
    <h2 class="new_h3">Lipping Details</h2>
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
              "<html><head><title></title></head><body>" + 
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

                <span class="show_product_details" onclick="show_prod_detail('<?php echo $key_sepration['1']; ?>')"  > Plan Information </span>
                <div id="containt_list_<?php echo $key_sepration['1']; ?>" class="show_containt_list" style="top:30px; " align="center">
                    <a href="javascript:onClick=window.location.reload()">
					<img src="image/closebox.png" id="content_list_div" class="del_prod" >
					</a>
					<div  id="print_list<?php echo $key_sepration['1']; ?>">
                    <table class="prod_info_table_class">
					 <h4 align="center"> <?php echo $key ?> </h4>
					 
					 <span>
					 <?php 					 
					 /* $product_date = $value['product_date']; 
					echo "Generation Date : " . date("jS M Y",strtotime($product_date)); */
					  ?>
					 </span>
                        <tr>
                            <td> Party Name</td>
                            <td> Order Id </td>
                            <td> Product Name </td>
                            <td> Product description </td>
                            <td> Color </td>
                            <td> Product QTY </td>
                        </tr>

                        <?php
                        $prod_info = json_decode($value['product_info'],true);
                        //print_r($prod_info);
                        foreach ($prod_info as $prod_info_key => $prod_info_value) { ?>
                            <tr>
                                <td> <?php echo $prod_info_value['party_name']; ?></td>
                                <td> <?php echo $prod_info_value['order_id']; ?> </td>
                                <td>
								<span onclick="product_name_span('<?php echo $prod_info_value['product_name']; ?>')" class="prod_name_class">
								<?php echo $prod_info_value['product_name']; ?></span> </td>
                                <td> <?php echo $prod_info_value['prod_des']; ?> </td>
                                <td> <?php echo $prod_info_value['color']; ?> </td>
                                <td> <?php echo $prod_info_value['product_qty']; ?> </td>
                            </tr>
                        <?php } ?>
                    </table>
					
					</br>
					<?php
					//echo "Date : " . date("jS M Y");
					?>
					
					</div>
					<button type="button" onclick="javascript:printDiv('print_list<?php echo $key_sepration['1']; ?>')"> Print</button>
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
                                    <!-- <input type="checkbox" name="plan_file_name" > -->
                                    <?php
									/*echo $plan_key;
									echo "</br>"; */
                                    echo $plan;
                                    ?>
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
	
	<div id="containt_list" class="show_containt_list center" style="margin-left:  190px !important;">

        <a href="javascript:onClick=window.location.reload()">
					<img src="image/closebox.png" id="content_list_div" class="del_prod" >
					</a>
        <br>

        <h5><span id="content_prod_name" class=""> </span> &nbsp;&nbsp; <span id="content_item_name" class=""> </span></h5>

        <div id="content_tbl" class="tbl_content">

        </div>
        <br>
    </div>

	
    <div style="padding-bottom: 50px;">
        <input type="button" value="Show Complit Task" class="button-hide" />
        <input type="button" value="Delete Plan" id="del_plan" class="button-show"  />
        <div id="complit_task_list_box">
            <table id="complit_task_list_ul">
            </table>
        </div>
    </div>
</center>
</body>
</html>