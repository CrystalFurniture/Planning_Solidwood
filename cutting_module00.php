<?php
session_start();

//ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once "dbHandlerMysqli.php";
global $db;

$dbHan = new dbHandlerMysqli();
$data =  $dbHan->getPlanList();
//print_r($data);
/*foreach ($data as $key => $value) {
    echo  $key ."<br>" ;
    $i= 0 ;
  foreach ($value as $key => $val) {
      echo  $val ."<br>" ;
  }
}
*/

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
				
				
    </style>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.min.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/pop_up.css">
    <link rel="stylesheet" type="text/css" href="css/order_module.css">

    <script src="http://code.jquery.com/jquery-latest.min.js" type="text/javascript"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
    <link rel="stylesheet" type="text/css" href="css/cutting_module.css">
    <script src="js/main.js" type="text/javascript"></script>
    <script type="text/javascript" src="js/cutting_module.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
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

       <ul id="plan_layout_ul">
            <?php

            foreach ($data as $key => $value)
            {
            $key_sepration = explode("#", $key);
            ?>

            <li class="plan_layout_li">

                <span class="show_product_details" onclick="show_prod_detail('<?php echo $key_sepration['1']; ?>')"  > Plan Information </span>
                <div id="containt_list_<?php echo $key_sepration['1']; ?>" class="show_containt_list" style="top:30px; " align="center">
                    <img src="image/closebox.png" id="content_list_div" class="del_prod" >
                    <table class="prod_info_table_class">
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
                                <td> <?php echo $prod_info_value['product_name']; ?> </td>
                                <td> <?php echo $prod_info_value['prod_des']; ?> </td>
                                <td> <?php echo $prod_info_value['color']; ?> </td>
                                <td> <?php echo $prod_info_value['product_qty']; ?> </td>
                            </tr>
                        <?php } ?>
                    </table>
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