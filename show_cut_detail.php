<html>
<head>
    <title>Crystal Furnituer
    </title>

    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css"> -->
    <!-- <link rel="stylesheet" type="text/css" href="css/order_module.css"> -->
    <link rel="stylesheet" type="text/css" href="css/show_cut_detail.css">
    <script src="//code.jquery.com/jquery-1.12.0.min.js"></script>
    <script src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="bootstrap/js/bootstrap.js"></script>
    <script src="js/set_pending.js"></script>
    <!-- 	<link rel="stylesheet" href="http://jqueryvalidation.org/files/demo/site-demos.css">

        <script src="http://jqueryvalidation.org/files/dist/jquery.validate.min.js"></script>
        <script src="http://jqueryvalidation.org/files/dist/additional-methods.min.js"></script>
     -->
    <script type="text/javascript">
        // just for the demos, avoids form submit
        // jQuery.validator.setDefaults({
        // 	debug: true,
        // 	success: "valid"
        // });
        // $( ".myform" ).validate({
        // 	rules: {
        // 		field: {
        // 			required: true,
        // 			number: true
        // 		}
        // 	}
        // });
    </script>

</head>
<body>

<?php include_once('LeftNavigation.php'); ?>
<div align="center" id="product_table_div">
    <div class="list_btn_detail btn-group top-menu-btn-div" data-toggle="buttons">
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
    <form id="myform">

        <div class="show_detail_table">
            <table id="pending_list_table" class="show_product_list_table table-bordered" border="0" >
                <tr class="product_list_table">
                    <td colspan="0">Pending File List</td>
                    <td colspan="0">Values</td>
                </tr>
            </table>
            <table id="completed_list_table" class="show_product_list_table table-bordered" border="0" >
                <tr class="product_list_table">
                    <td colspan="0">Completed File List</td>
                    <td colspan="0">Values</td>
                </tr>
            </table>
            <table id="master_list_table" class="show_product_list_table table-bordered" border="0" >
                <tr class="product_list_table">
                    <td colspan="0">Master File List</td>
                    <td colspan="0">Values</td>
                </tr>
            </table>
        </div>
    </form>

</div>
<script src="js/show_cut_detail.js"></script>
</body>
</html>