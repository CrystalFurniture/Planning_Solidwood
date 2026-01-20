<?php
error_reporting(0);
include_once('conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();
if ($mysqli->connect_errno)
{
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
        $mysqli->connect_error;
}
?>
<!doctype html>
<html lang="en">
<head>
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
</head>
<body>
<?php include_once('LeftNavigation.php'); ?>
<!--  <form action="" method="post"> -->
<div id="content">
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
                            <option value="<?php echo $order_stmt_result['party_name']; ?>">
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
                        </select>
                    </span>
                </li>
                
                
            </ul>
        </div>
        <div class="edit_ord_btn_div">
            <input type="button" id="edit_ord_btn" value="Edit Order List">
        </div>
        <br/>

        <div align="center" id="product_table_div">
            <div class="btn-group top-menu-btn-div" data-toggle="buttons">
                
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
                <input type="submit"  name="save" disabled="true" id="btnprocess" onclick="print()" value="Print">
                <input type="reset" id="reset" value="Clear" />
            </div>
        </div>

    </div>


</div>
<div class="loading"></div>
</body>
<script src="js/party.js"></script>
</html>
