<?php
require_once "dbHandlerMysqli.php";
?>


<!DOCTYPE html>
<html>
<head>
    <title>Crystal Furniture</title>
    <script type="text/javascript" src="js/jquery-1.10.2.js"></script>
    <script type="text/javascript" src="js/get_edit.js"></script>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.min.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/pop_up.css">
    <link rel="stylesheet" type="text/css" href="css/order_module.css">
    <!--  <script src="https://code.jquery.com/jquery-1.10.2.js"></script>
      <script src="http://code.jquery.com/jquery-latest.min.js" type="text/javascript"></script>
      <script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
    -->
    <script type="text/javascript">

        var order_num_array = new Array();

        function get_delete_order()
        {
            //console.log("ord_id = "+ order_id );
            $("input:checkbox[name=plan_id_chk]:checked").each(function(){
                console.log(" befor calling plan_id = "+$(this).val());
                order_num_array.push($(this).val());
            });

            var x;
            if (confirm("Are you sure want to delete selected order in the database ?") == true)
            {



                $.ajax({url:"order_handler/get_order_delete.php",type:"POST",
                    data:{order_num_array:order_num_array},
                    success:function(result){
                        console.log("get prod_id = "+ result);
                        window.location.assign("edit_order_list.php");
                    }
                });

            } else {
                x = "You pressed Cancel!";
            }
        };

        function get_delete_party(party_name)
        {
            //console.log("ord_id = "+ order_id );

            var x;
            if (confirm("Are you sure want to delete party in the database ?") == true)
            {
                $.ajax({url:"order_handler/get_order_delete.php",type:"POST",
                    data:{party_name:party_name},
                    success:function(result){
                        // console.log("get party_name = "+ result);

                        window.location.assign("edit_order_list.php");
                    }});

            } else {
                x = "You pressed Cancel!";
            }
        };

        $(document).ready(function(){

            $("#show_ord_btn").click(function()
            {
                //console.log("hello");
                window.location.assign("show_order_list.php");
            });


        });





    </script>

    <style type="text/css">
        a{
            cursor: pointer;
        }
    </style>

</head>
<body>
<?php include_once('LeftNavigation.php'); ?>
<br>
<center>
    <table align="center" class="product_list_table" id="edit_order_list_table" border="1">
        <tr>
            <th>Party Name</th>
            <th>Order Number</th>
            <th>Order Date</th>
            <th>Order Opertaion</th>
        </tr>
        <?php
        $db = new dbHandlerMysqli();
        $row = $db->getorder_list();
        //echo $row;
        $row = json_decode($row,true);

        // print_r($row);

        foreach ($row as $key => $value)
        {

            //echo $key;

            echo "<tr><td rowspan=\"".count($value)."\"><span class=\"edit_tbl_span\">".   $key."</span>
   <span class=\"get_delete_party\"> <a onclick=\"get_delete_party('".$key."')\">
            Delete </a>

         <!--   <a onclick=\"get_delete_order(".$val['order_id'] .")\">
            Delete selected order </a> -->
          </span> </td>";


            foreach ($value as $val)
            {
                echo "<td><span class=\"edit_tbl_span\"> ".$val['order_num']."
      </span></td>
 	 			  <td> <span class=\"edit_tbl_span\">". $val['ord_date']."</span> </td>
 	 			  <td> <span class=\"edit_tbl_span\"> 
          
          <input type=\"checkbox\" name=\"plan_id_chk\" value=\"".$val['order_id']."\"> 

          
          </span> 
          </td></tr>";
            }

        }

        ?>
    </table>


    <div align="center">
        <input type="button" id="show_ord_btn" value="Back">

        <input type="button" id="del_Selected_plan" onclick="get_delete_order()" value="Delete Selected Plan Here ">

    </div>
    <br/>

</center>
</body>
</html>