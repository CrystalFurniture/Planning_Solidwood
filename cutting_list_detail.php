<?php
session_start();
//require_once "dbHandlerMysqli.php";
require_once "cutting_handler/get_cut_master.php";

global $db;
// echo "main";
$dbHan = new dbHandlerMysqli();
$data =  $dbHan->get_master_file_list();
?>
<html>
<head>
    <title>Crystal Furniture</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.min.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/pop_up.css">
    <link rel="stylesheet" type="text/css" href="css/order_module.css">
    <link rel="stylesheet" type="text/css" href="css/cutting_list_detail.css">
    <script src="js/jquery-1.11.1.min.js" type="text/javascript"></script>
    <script src="js/jquery-ui-1.10.3.min.js"></script>
    <link rel="stylesheet" type="text/css" href="css/cutting_module.css">
    <script src="js/main.js" type="text/javascript"> </script>
    <script type="text/javascript" src="js/cutting_module.js"></script>
    <script type="text/javascript" src="js/get_edit.js"></script>
    <script type="text/javascript">
         plan_num_array = [];

		//Delete Plans
		
		        function delete_plan_select()
        {
			//alert("Test");
            $("input:checkbox[name=plan_id_chk]:checked").each(function(){
                console.log(" befor calling plan_id = "+$(this).val());
                plan_num_array.push($(this).val());
            });


            var x;
            if (confirm("Are you sure want to delete selected plan in the database ?") == true)
            {
                $.ajax({url:"order_handler/get_plan_delete.php",type:"POST",
                    data:{plan_num_array:plan_num_array},
                    success:function(result)
                    {
                        console.log("get prod_id = "+ result);
                        window.location.assign("cutting_list_detail.php");
                    }
                });

            } else {
                x = "You pressed Cancel!";
            }


        }


		
		var master_value = new Array();
        var index = 0;
        var master_id = new Array();
        function set_input_value(id)
        {
            //console.log("id = "+ id );
            master_value[index] = $("#cutting_plan_input_"+id).val();

            master_id[index] = id;
            index++;
        }
        function set_master_value(val)
        {
				/* alert(master_id);
				alert(master_value); */
            //var confi = confirm("Are you sure to save the values of for master file list.");
            /*
             if (confi == true)
             {*/
            $.ajax({url:"cutting_handler/set_cut_master.php",
                type:"POST",
                data:{master_id:master_id,master_value:master_value},
                success:function(result){
                    //console.log("result = " +result);
                    master_value=[];
                    master_id=[];
                    index=0;
                    // $("#complit_task_list_ul").html(result);
                    window.location.assign("cutting_list_detail.php");
                }});
            //}
        }
        $(document).ready(function()
        {
            $('.show_containt_list').hide();
            //  $('#containt_list_plan#1928').show();
            $('.del_prod').click(function()
            {
                $('.show_containt_list').hide();
            });
        });
        function show_prod_detail(prod_num)
        {
            //console.log("containt_list_"+prod_num);
            $("#containt_list_"+prod_num).show();
            //  $('#containt_list_'+prod_num).html(prod_num);
        }
		
		
		

    </script>
</head>
<body>
<?php include_once('LeftNavigation.php'); ?>
<br>
<div class="cut_list_div">
    <?php
    //    echo "<pre>";
    //    echo json_encode($data);
    //    echo "</pre>";
    ?>
    <ul class="plan_tabel_ul row" style="margin-left: 100px;">

        <li class="span7">
            <h3 class="h3_heading"> Required Plan List </h3>
			<span class="plan_name_span_del" style="float:;left;padding-left:40px;font-weight: bolder; padding-bottom:  5px;"> 
			<button type="button" class="btn btn-success"  onclick="delete_plan_select()">
          Delete Selected Plan  
        </button>
			
				</span>
            <table class="plan_table" border="1" style="margin-left: 10%;">
                <tr>
                    <th> Plan Name </th>
                    <th> File List </th>
                    
                    <th> Save </th>
                </tr>
                <?php
                foreach ($data as $key => $file_list_array)
                {
                    $index = 0;
                    ?>
                    <tr>
                        <td> <?php echo $key;
                            $key_sepration = explode("#", $key);
                            //echo($key_sepration[1]);
                            ?>
                            <br><br>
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
                                    $prod_info = json_decode($file_list_array['product_info'],true);
                                    foreach ($prod_info as $prod_info_key => $prod_info_value)
                                    { ?>
                                        <tr>
                                            <td> <?php echo $prod_info_value['party_name']; ?></td>
                                            <td> <?php echo $prod_info_value['order_id']; ?> </td>
                                            <td> <?php echo $prod_info_value['product_name']; ?> </td>
                                            <td> <?php echo $prod_info_value['prod_des']; ?> </td>
                                            <td> <?php echo $prod_info_value['color']; ?> </td>
                                            <td> <?php echo $prod_info_value['product_qty']; ?> </td>
                                        </tr>
                                    <?php }
                                    ?>
                                </table>
                            </div>
                        </td>
                        <td>
                            <ul class="cutting_plan_ul">
                                <?php
                                foreach ($file_list_array as $file_key => $file_list)
                                { ?>
                                    <li>
                                        <?php if (is_int($file_key))
                                        {  echo $file_list; ?>
									</br>
                                            <input type="text"  maxlength="3" onfocusout="set_input_value('<?php echo $file_key; ?>')"
                                                   id="<?php echo "cutting_plan_input_".$file_key; ?>"  >
										
										<input type="checkbox" name="plan_id_chk" value="<?php echo $file_key; ?>" style="margin-right: 10px;float:  right;"/>	

										<?php $index++;
                                        }?>
                                    </li>
                                <?php } ?>
                            </ul>
                        </td>
                        
                        <td>
                            <input type="button" value="Save" onclick="set_master_value('<?php echo $index; ?>')">
                        </td>
                    </tr>
                <?php } ?>
                <!-- <tr>
                    <td colspan="2">
                    </td>
                </tr> -->
            </table>
        </li>
        <li class="span7">
            <h3 class="h3_heading" style="padding-bottom: 15px;"> Planned Plan List </h3>
			</br>
            <table class="plan_table" border="1" style="margin:  0;float: right;">
                <tr>
                    <th> Plan Name </th>
                    <th> File List </th>
                    <th> Save </th>
                </tr>
                <?php
                foreach ($data['complet'] as $key => $file_list_array)
                {
                    $index = 0;
                    ?>
                    <tr>
                        <td> <?php echo $key;
                            $key_sepration = explode("#", $key);
                            //echo($key_sepration[1]);
                            ?>
                            </br></br>
                            <span class="show_product_details" onclick="show_prod_detail('<?php echo $key_sepration['1']; ?>')" > Plan Information </span>
                            <div id="containt_list_<?php echo $key_sepration['1']; ?>" class="show_containt_list complet_list_table" style="top:30px; " align="center">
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
                                    $prod_info = json_decode($file_list_array['product_info'],true);
                                    //print_r($prod_info);
                                    foreach ($prod_info as $prod_info_key => $prod_info_value)
                                    { ?>
                                        <tr>
                                            <td> <?php echo $prod_info_value['party_name']; ?></td>
                                            <td> <?php echo $prod_info_value['order_id']; ?> </td>
                                            <td> <?php echo $prod_info_value['product_name']; ?> </td>
                                            <td> <?php echo $prod_info_value['prod_des']; ?> </td>
                                            <td> <?php echo $prod_info_value['color']; ?> </td>
                                            <td> <?php echo $prod_info_value['product_qty']; ?> </td>
                                        </tr>
                                    <?php }
                                    ?>
                                </table>
                            </div>
                        </td>
                        <td>
                            <ul class="cutting_plan_ul">
                                <?php
                                foreach ($file_list_array as $file_key => $file_list) { ?>
                                    <li>
                                        <?php if (is_int($file_key))
                                        {  echo $file_list ; ?>
                                            <input type="text" readonly="true" value="<?php echo $file_list_array[$file_key.'val']; ?>"  maxlength="3" onfocusout="set_input_value('<?php echo $file_key; ?>')"
                                                   id="<?php echo "cutting_plan_input_".$file_key; ?>">
                                            <?php $index++;
                                        } ?>
                                    </li>
                                <?php } ?>
                            </ul>
                        </td>
                        <td>
                            <input type="button" value="Save" onclick="set_master_value('<?php echo $index; ?>')">
                        </td>
                    </tr>
                <?php } ?>
                <!-- <tr>
                    <td colspan="2">
                    </td>
                </tr> -->
            </table>
        </li>
    </ul>
</div>
</div>
</body>
</html>