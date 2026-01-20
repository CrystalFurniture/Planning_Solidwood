<?php
error_reporting(E_ALL);
include_once('conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();
if ($mysqli->connect_errno)
{
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
        $mysqli->connect_error;
}


/*  */


?>
<!doctype html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta charset="utf-8">
    <title>Crystal Furniture</title>
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-theme.css"> -->
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css"> -->
    <link rel="stylesheet" type="text/css" href="css/order_module.css">
    <script src="js/jquery-1.10.2.js"></script>
    <script src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="bootstrap/js/bootstrap.js"></script>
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


<!--Data Table Declarations-->

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.1/css/buttons.dataTables.min.css">

<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.flash.min.js"></script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.print.min.js"></script>

<!--/Data Table Declarations-->



</head>
<body>
<?php include_once('LeftNavigation.php'); ?>
<!--  <form action="" method="post"> -->
<div id="content">

	 <!-- Modal -->
            <div class="modal fade" id="empModal" role="dialog">
                <div class="modal-dialog">
                
                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                          <h4 class="modal-title">Sheet Info</h4>
                        </div>
                        <div class="modal-body">
                          
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                  
                </div>
            </div>


    <div id="inner_content" >
        <!--  multiple="multiple"  note :-  user for multiple selection    -->

        <div class="select_order_div">
            <ul id="select_order_ul">
                <li>
                    <label>Select Order Name :- </label>
                    <select id="select_party_name"  multiple="multiple" >
                        <option value="all_parties">All Parties</option>
                        <?php global $order_stmt;
                        $order_stmt = $mysqli->query("SELECT * FROM party_name_tbl ORDER BY party_name ASC ");
                        while ($order_stmt_result = $order_stmt->fetch_assoc())
                        {
                            ?>
                            <option value="<?php echo $order_stmt_result['party_name'];  ?>" title="<?php echo $order_stmt_result['party_name'];  ?>">
                                <?php echo $order_stmt_result['party_name'] ; ?>  </option>
                        <?php }
                        ?>
                    </select>
                </li>
                <li id="order_number_li" class="product_order_li">
                    <label>Select Order Number :- </label>
                    <span id="order_num_span">
                        <select id="order_number" multiple="multiple">
                            <option value="">--- Select order number ---</option>
 
                        <?php global $order;
						
						/* SELECT sod.order_id, sod.order_num FROM sale_order_tbl AS sod JOIN party_name_tbl AS pnt
		ON sod.party_id = pnt.party_id WHERE (SELECT COUNT(*) FROM SALE_ORDER_DETAILS  WHERE order_id = sod.order_id AND (item_bal_qty!="Completed." AND item_bal_qty!="0")) > 0  AND sod.order_num != "F-1" ORDER BY sod.order_id ASC */
		
                        $order = $mysqli->query('SELECT DISTINCT sod.order_num , sod.order_id FROM sale_order_tbl AS sod JOIN SALE_ORDER_DETAILS AS sd ON sod.order_id = sd.order_id WHERE (sd.item_bal_qty!="Completed." AND sd.item_bal_qty!="0") > 0 AND sod.order_num != "F-1" ORDER BY sod.order_id ASC  ');
                        while ($result = $order->fetch_assoc())
                        {
                            ?>
                            <option value="<?php echo $result['order_id'];  ?>" title="<?php echo $result['order_num'];  ?>">
                                <?php echo $result['order_num'] ; ?>  </option>
                        <?php }
                        ?>

						</select>
                    </span>
                </li>
<!--                <li id="product_color_li" class="product_order_li">
                    <label>
                        Select Product Colour :-
                    </label>
                    <span id="product_color">
                        <select id="select_product_color" multiple="multiple" >
                            <option value=""></option>
                            <?php global $order_stmt;
                            $order_color = $mysqli->query("SELECT * FROM product_color_tbl");
                            while ($order_stmt_result = $order_color->fetch_assoc())
                            {
                                ?>
                                <option value="<?php echo $order_stmt_result['product_color_id']; ?>">
                                    <?php  echo $order_stmt_result['product_color'] ; ?>  </option>
                            <?php } ?>
                        </select>
                    </span>
                </li>
                <li id="order_date_li" class="product_order_li">
                    <label>Select Order Date :- </label>
                    <span id="order_date">
                        <select id="select_order_date">
                            <option value=""></option>
                        </select>
                    </span>
                </li>
          -->  </ul>
        </div>
        <div class="edit_ord_btn_div">
            <input type="button" id="edit_ord_btn" value="Edit Order List">
        </div>
        <br/>

        <div align="center" id="product_table_div">
            <div class="btn-group top-menu-btn-div" data-toggle="buttons">
			
					
				
			<button onclick="loadDynamicContentModal('Sheet')" type="button" class="btn btn-info btn-modal-target" id="btn-jquery">Sheet Info</button>



                <label class="btn btn-default segmented_button" onclick="get_item('production')" >
                    <input type="radio"  name="item" value=""  />
                    Pending List
                </label>
                <label class="btn btn-default segmented_button" onclick="get_item('completed')" >
                    <input type="radio"  name="item" value=""  />
                    Completed List
                </label>
                <label class="btn btn-default segmented_button" onclick="get_item('master')" >
                    <input type="radio"  name="item" value=""  />
                    Master List
                </label>
                <br/>
            </div>
            <!--   <td> Dscp</td>   -->
            <table id="product_list_table_production" class="show_product_list_table" border="0" >
                <tr class="product_list_table">  <td>Party Name</td>
				<td class="item_desc_td">Order No.</td>
				
                    <td> Item Code</td><td> Size</td>
					<td> Color </td><td>Bal</td>
					<td>Prod</td></tr>
            </table>

            <table id="product_list_table_completed" class="show_product_list_table" border="0" >
                <tr class="product_list_table">  <td>Party Name</td> <td class="item_desc_td">Order No.</td>
                    <td> Item Code</td><td> Size</td> <td> Color </td><td>Bal</td> <td>Prod</td></tr>
            </table>

            <table id="product_list_table_main" class="show_product_list_table" border="0" >
                <tr class="product_list_table">  <td>Party Name</td> <td class="item_desc_td">Order No.</td>
                    <td> Item Code</td><td> Size</td> <td> Color </td><td>Bal</td> <td>Prod</td></tr>
            </table>
            <span id="no_item_span"> </span>
            <div id="btn_div">
                <input type="submit"  name="save" disabled="true" id="btnprocess" onclick="proccessBtn()" value="Proccess">
                <input type="reset" id="reset" value="Clear" />
            </div>
        </div>

    </div>


</div>
<div class="loading" style="display:none"></div>
</body>


<script src="js/show_order_list1.js"></script>
</html>
