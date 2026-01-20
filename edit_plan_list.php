<?php
require_once "dbHandlerMysqli.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Crystal Furniture </title>
    <script type="text/javascript" src="js/jquery-1.10.2.js"></script>
    <script type="text/javascript" src="js/get_edit.js"></script>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.min.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/pop_up.css">
    <link rel="stylesheet" type="text/css" href="css/order_module.css">

    <script type="text/javascript">

        plan_num_array = new Array();

        function get_delete_plan(plan_id)
        {
            console.log("ord_id = "+ plan_id );


            var x;
            if (confirm("Are you sure want to delete order in the database ?") == true)
            {
                $.ajax({url:"order_handler/get_plan_delete.php",type:"POST",
                    data:{plan_id:plan_id},
                    success:function(result){
                        console.log("get prod_id = "+ result);

                        window.location.assign("edit_plan_list.php");
                    }});

            } else {
                x = "You pressed Cancel!";
            }
        };


        function delete_plan_grp(plan_num_id)
        {
            // console.log("ord_id = "+ plan_id );

            var x;
            if (confirm("Are you sure want to delete plan group in the database ?") == true)
            {
                $.ajax({url:"order_handler/get_plan_delete.php",type:"POST",
                    data:{plan_num_id:plan_num_id},
                    success:function(result){
                        console.log("get prod_id = "+ result);

                        window.location.assign("edit_plan_list.php");
                    }});

            } else {
                x = "You pressed Cancel!";
            }
        };


        function delete_plan_select()
        {
            $("input:checkbox[name=plan_id_chk]:checked").each(function(){
                console.log(" befor calling plan_id = "+$(this).val());
                plan_num_array.push($(this).val());
				console.log("Array = "+ plan_num_array );

            });


            var x;
            if (confirm("Are you sure want to delete selected plan in the database ?") == true)
            {
                $.ajax({url:"order_handler/get_plan_delete.php",type:"POST",
                    data:{plan_num_array:plan_num_array},
                    success:function(result)
                    {
                        console.log("get prod_id = "+ result);
                        window.location.assign("edit_plan_list.php");
                    }
                });

            } else {
                x = "You pressed Cancel!";
            }


        }





    </script>

    <style type="text/css">
        .delete_btn,a{
            cursor: pointer;
        }
    </style>


</head>
<body>
<?php include_once('LeftNavigation.php'); ?>
<br/>
<div>
    <h2 class="new_h3">Plan Details</h2>
</div>
<center>
    <table align="center" class="product_list_table" id="edit_plan_table" border="1">
        <tr>
            <th>Plan Number</th>
            <th>Plan File Name</th>
            <th>Plan Genrate Date</th>
            <th>Plan Cutting Date</th>
            <th>Plan Lipping Date</th>
            <th>Plan CNC Date</th>
            <th> Plan Opertion  </th>

        </tr>

        <?php
error_reporting(0);

        $flag =array();

        $index = 0;

        $dbarray = new dbHandlerMysqli();
        $dbrow = $dbarray->get_all_plan_list();

        foreach ($dbrow['plan_id'] as $key => $value)
        {

            $data_format = "0000-00-00 00:00:00";

$span_class = "edit_tbl_span";
            /*switch ($data_format) {
                case $dbrow['production_date'][$key]:
                    $span_class = "edit_tbl_span";
                    break;
                case $dbrow['lipping_production_date'][$key]:
                    $span_class = "edit_tbl_span";
                    break;
                case $dbrow['cnc_production_date'][$key]:
                    $span_class = "edit_tbl_span";
                    break;
                default:
                    $span_class = "edit_tbl_span_bold";
                    break;

            }


*/

            if (count($flag) == 0) {
                $flag[$index] = $dbrow['plan_num'][$key];
                $index++ ;
                echo "<tr class=\"tr_plan_heading\">
		 		<td colspan=\"3\">
		 		<a onclick=\"delete_plan_grp('".$dbrow['plan_num_id'][$key]."')\">
            	Delete Plan</a>
		 		 <span class=\"plan_name_span\">
		 		 ".$dbrow['plan_num'][$key]."
		 		 </span> 
		 		 </td>
		 		 <td colspan=\"4\">


		 		<span class=\"plan_name_span_del\"> 
		 		<a onclick=\"delete_plan_select()\">
            	Delete Selected Plan </a>
		 		</span>
		 		 </td>
		 		 </tr>";
            }else{

                if(in_array($dbrow['plan_num'][$key], $flag)) {

                }else{

                    $flag[$index] = $dbrow['plan_num'][$key];
                    $index++ ;
                    echo "<tr class=\"tr_plan_heading\">
		 		 <td colspan=\"3\">
		 		<a onclick=\"delete_plan_grp('".$dbrow['plan_num_id'][$key]."')\">
            	Delete Plan </a>

		 		 <span class=\"plan_name_span\">
		 		 ".$dbrow['plan_num'][$key]."
		 		 </span> 
		 		 </td>
		 		 <td colspan=\"4\">
		 		<a onclick=\"delete_plan_select()\">
            	Delete Selected Plan </a>
		 		</span>

		 		 </td>

		 		 </tr>";
                }
            }
            echo "<tr><td> <span class=\"edit_tbl_span\">".$dbrow['plan_num'][$key] ."</span></td>
		 	<td><span class=\"edit_tbl_span\">" .$dbrow['plan_file_name'][$key] ."
		 	</span></td><td> <span class=\"edit_tbl_span\">".date_format(date_create($dbrow['plan_genrate_date'][$key]), 'd-m-Y H:i:s') ."</span></td>
		 	<td><span class=\"$span_class\">" .$dbrow['production_date'][$key] ."
		 	</span></td><td> <span class=\"$span_class\">".$dbrow['lipping_production_date'][$key] ."</span></td>
		 	<td> <span class=\"$span_class\">".$dbrow['cnc_production_date'][$key] ."</span></td>
		 	<td><span class=\"edit_tbl_span delete_btn\"> 
		 	<input type=\"checkbox\" name=\"plan_id_chk\" value=\"".$value."\">	
			 <!--	<a onclick=\"get_delete_plan('".$value."')\">
            Delete </a>
		 	</span> -->  </td> </tr>";
        }
        ?>
    </table>
</center>
</body>
</html>