<?php
session_start();
include_once ('conn.php');
$db = new DbConnect();
$mysqli = $db -> getDbConnection();
//$cust_id=1;
$_SESSION["ProductInfo"] = array();   // array, not '' - appending with [] to a string is a fatal error on PHP 7+

if ($mysqli -> connect_errno)
{
    echo "Failed to connect to MySQL: (" . $mysqli -> connect_errno . ") " . $mysqli -> connect_error;
}



if (isset($_POST['prod_submit']))
{
    //print_r($_FILES);
    $target_dir = "prod_diagram/";
    $file_name = basename($_FILES["pdfUpload"]["name"]);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    //echo $target_file;
    /*if (file_exists($target_file)) {
     echo "Sorry, file already exists.";
     $uploadOk = 0;
     }
     */
    if ($uploadOk == 1)
    {
        if (move_uploaded_file($_FILES["pdfUpload"]["tmp_name"], $target_file))
        {
            /*echo $file_name;*/
            $prod_name = "";
            if (isset($_POST['product_id'])) {
                $prod_name = $mysqli -> real_escape_string($_POST['product_id']);
                echo "$prod_name";
            }
            $stmt = $mysqli -> prepare("UPDATE " . PRODUCT_NAME . " SET product_pdf_img=? WHERE prod_name =?");
            $stmt -> bind_param('ss', $file_name, $prod_name);
            $stmt -> execute();
        }
    }
}

if (isset($_POST['prod_item_submit']))
{
    $target_dir = "prod_diagram/";
    $file_name = basename($_FILES["pdf_item_Upload"]["name"]);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["pdf_item_Upload"]["tmp_name"], $target_file)) {
            //  echo "file_name = ".$file_name;
            $prod_id = 0;
            if (isset($_POST['product_item_id']))
            {
                $prod_id = $_POST['product_item_id'];
                //echo "id = " . $prod_id;
            }
            $stmt = $mysqli -> prepare("UPDATE " . PRODUCT_DETAILS . " SET prod_pdf_img=? WHERE id = ?");
            $stmt -> bind_param('si', $file_name, $prod_id);
            $stmt -> execute();
        }

    }

}

global $product_name,$prod_qty_tble , $product_info;
//print_r($_SESSION);

if(isset($_SESSION['product_qty']) && isset($_SESSION['product_name']))
{
	//echo "<pre>"; print_r($_SESSION['product_qty']); echo'</pre>';

    $prod_qty_tble = $_SESSION['product_qty'];
    $product_name  = $_SESSION['product_name'];
    $prod_des  = $_SESSION['prod_des'];
    $party_name_array = $_SESSION['party_name_array'];
    $product_not_present = $_SESSION['product_not_present'];
    $product_info = $_SESSION['prod_info'];

// Changes Use Product_info array	
	/* foreach ($product_info as $key => $value) {
		
		echo " - ". $value['party_name']. '</br>';
		echo " - ". $value['product_name']. '</br>';
		echo " - ". $value['prod_des']. '</br>';
		echo " - ". $value['order_id']. '</br>';
		echo " - ". $value['color']. '</br>';
		echo " - ". $value['product_qty']. '</br>';
		echo " --- \t\t --- </br>";
	} */
	
	
	//    echo "<pre>";
//    var_dump($_SESSION['prod_info']);
//    echo "</pre>";

    //  print_r($product_name);
    // print_r($prod_des);
    // print_r($prod_qty_tble);
    // print_r($party_name_array);
    //print_r($product_not_present);
    // print_r($_SESSION['prod_info']);

}

// Product Info For Carton Purpose

foreach($product_name as $key => $val) {


                 $item_array = array(  
                    'product_name'       =>     $product_name[$key],  
                    'product_qty'        =>     $prod_qty_tble[$key] 
                );  
                $_SESSION["ProductInfo"][] = $item_array;  

}


?>
    <html>

    <head>
        <title>Crystal Furniture</title>
        <!--   // <script type="text/javascript" src="js/jquery-1.7.2.js"></script> -->
        <script type="text/javascript" src="js/jquery-1.10.2.js"></script>

        <link rel="stylesheet" type="text/css" href="jquery.autocomplete.css" />
        <script type="text/javascript" src="jquery.js"></script>
        <script type="text/javascript" src="jquery.autocomplete.js"></script>

        <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
        <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.css">
        <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.min.css">
        <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

        <link rel="stylesheet" type="text/css" href="css/pop_up.css">
        <script type="text/javascript" src="js/get_edit.js"></script>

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

            //console.log(product_info);

            function product_name_span(arg) {
                //console.log("prod_name == " + arg );
                $("#containt_list").show();
                var str = arg.replace(/\s+/g, '');

               // console.log("str = "+ str);
                var input = document.getElementById(str);
                var text = input.innerHTML;
                //var item =  $("#"+str).html();
                //console.log("item = " +text  + " "+str);
                $.ajax({
                    url : "handler/get_tbl_content.php",
                    type : "POST",
                    data : {
                        product_name : arg
                    },
                    success : function(result) {

                        //console.log(result);

                        $("#content_prod_name").html(arg);
                        $("#content_item_name").html(text);

                        $("#content_tbl").html(result);

                    }
                });

            }


            $(function() {

                $("#diagram_item_close").click(function(){
                    $("#diagram_item_div").hide();
                });

                $("#genrate_tble").click(function()
                {
                    $("#genrate_num_span").html("");
                    if (genarate_flag == 1) {
                        $("#add_product").html("<tr><td> <span>Item Name </span> </td><td><span> Product Name </span></td><td><span>  Quantity  </span></td><td><span> Download  </span></td></tr>");
                        genarate_flag = 0 ;
                    };
                    $("#validate_quantity").html("");
                    $('#check').html(''); $('#check1').html('');
                    $.ajax({url:"handler/set_delete_files.php",type:"GET",success:function(result){
                        // console.log(result);
                        // $("#check").html(result);
                    }});

                    var product_name = $("#product_name").val();
                    var prod_qty_tble = $("#prod_qty_tble").val();

                    var numbers = /^[0-9]+$/;
                    if (!prod_qty_tble.match(numbers))
                    {
                        $("#validate_quantity").html("Please enter quantity in numbers.");
                    }
                    else
                    {
                        if(prod_qty_tble == "" || prod_qty_tble == null) {
                            prod_qty_tble = 1;
                        }
                        var item_name ;
                        $.ajax({url:"handler/get_item_name.php",type:"POST",data:{prod_name:product_name},success:function(result){
// $("#check").html(result);
// var prod_id = result.substring(result.indexOf("_")+1);
//  console.log("id ="+result);
                            var row = "<tr><td><span onClick=\"product_name_span('"+product_name+"')\" class=\"prod_name_class\" >" + product_name +
                                "</span></td><td>"+ result +"</td> <td>" + prod_qty_tble + "</td> <td> <img id=\"pdf_img\"  src=\"image/slideshow.png\"  onclick=\"get_pdf('"+product_name+"')\" style=\"width: 17px;height: 17px;\"> <img class=\"\"  src=\"image/download.png\" onclick=\"get_print('"+product_name+"')\" style=\"width: 17px;height: 17px;\"> </td> </tr>";
                            $("#add_product").append(row);
//       item_name = result;
                        }});
                        arg[index] = product_name;
                        qty[index] = prod_qty_tble;
                        $("#product_name").val("");
                        $("#prod_qty_tble").val("");
                        index++;

                    }
//console.log("item name =" + item_name);
//var row = "<tr><td>" + item_name + "</td><td>" + product_name + "</td> <td>" + prod_qty_tble + "</td></tr>";
                });




                <?php
                $common_product_name = array();
                $common_product_value = array();

                foreach ($product_name as $key => $value) {
                /*if (in_array($value, $common_product_name)) {

                };*/


                ?>

                var key_index =  "<?php echo $key ; ?>" ;
                //console.log("hi" + "<?php echo $value ; ?>");
                var item_name = "<?php echo $value ; ?>" ;
                var item_desc = "<?php echo $prod_des[$key]; ?>" ;
                var prod_qty = "<?php echo $prod_qty_tble[$key]; ?>" ;

                var item_popup_id =  "<?php echo str_replace(' ', '',$value); ?>" ;

                //console.log(" before ajax prod_name = " + item_name);
                // console.log("prod_qty = " + prod_qty);
                //  console.log("result = " + result);

                var build_row = "<tr><td><span onClick=\"product_name_span('"+item_name+"')\" class=\"prod_name_class\" >" + item_name +"</span></td><td><span id=\""+item_popup_id+ "\"> "+ item_desc +" </span> </td> <td>" + prod_qty + "</td> <td> <img id=\"pdf_img\"  src=\"image/slideshow.png\"  onclick=\"get_pdf('"+item_name+"')\" style=\"width: 17px;height: 17px;\"> <img class=\"\"  src=\"image/download.png\" onclick=\"get_print('"+item_name+"')\" style=\"width: 17px;height: 17px;\"> </td> </tr>";
                $("#add_product").append(build_row);


                /*      	var row = "<tr><td><span onClick=\"product_name_span('"+item_name+"')\" class=\"prod_name_class\" >" + item_name +"</span></td><td>"+ item_desc +"</td> <td>" + prod_qty + "</td> <td> <img id=\"pdf_img\"  src=\"image/slideshow.png\" onclick=\"get_pdf('"+item_name+"')\" style=\"width: 17px;height: 17px;\"> <img class=\"\"  src=\"image/download.png\" onclick=\"get_print('"+item_name+"')\" style=\"width: 17px;height: 17px;\"> </td> </tr>";
                 $("#add_product").append(row);
                 */

                arg[index] = item_name;
                qty[index] = prod_qty;
                index++;


                <?php }?>

                $('#print_btn_id').click(function()
                {

                    //  console.log("Click here");
                    $.ajax({url:"handler/get_print_table.php",
                        type:"POST",
                        data:{prod_id:arg,qty:qty},
                        success:function(final)
                        {
                            // console.log("final = " + final);
                        }
                    });
                });


            });

            function getvalue(){

                var genrate_num ;

                <?php $variable_from_file = (int)file_get_contents('handler/count.txt'); ?>

                genrate_num = <?php echo $variable_from_file; ?>;

                /* $.ajax({
                    url : "handler/num_genrate.php",
                    type : "GET",
                    success : function(result) {
                        console.log('get Value: ', result);
                        genrate_num = result;

                        $("#genrate_num_span").html("Plan #" + genrate_num);

                    }
                }); */

                //console.log("genrate_num = "+ genrate_num); ,genrate_num:genrate_num

                if (arg.length > 0) {
                   // console.log(arg);
				$('.loading').show();
	
                    $.ajax({
                        url : "handler/get_prod_type.php",
                        type : "POST",
                        data : {
                            prod_id : arg,
                            qty : qty,
                            product_info : product_info
                        },
                        success : function(result) {
                                //$('.loading').hide();
								//console.log('get prod type: ', result);
                            //     $('#check').append('<tr><td><input type="checkbox" name="files[]" value="'+obj[prop].filename+'" /><span>'+ obj[prop].filename +'</span> </td></tr>' );
                              console.log("filename =" + result);
                            window.location.href = "cutting_module.php";

                        }
                    });

                };

                arg = [];
                qty = [];
                genarate_flag = 1;

            }

            $(document).ready(function() {
                $("#product_name").autocomplete("handler/autocomplete.php", {
                    selectFirst : true
                });
                $("#containt_list").hide();

                $(".del_prod").click(function() {

                    $("#containt_list").hide();

                });

            });

            function my_function(arg) {
               // console.log("dwld arg =" + arg);
                window.location.href = "download.php?filename=" + arg;
            }



        </script>

        <style type="text/css">
            .edit_item_img {
                visibility: hidden;
            }

            #menu_id_1 {
                background-color: #1AAE88;
            }

            .menu-items:hover {
                background-color: #1AAE88;
            }
			loading {
				display: none;
			}

        </style>

    </head>
    <body>

    <?php
    include_once ('LeftNavigation.php');
    ?>

    <div id="navcontainer">
        <h3 align="center" id="heading" ><span id="genrate_num_span" style="font-size: 11pt;" > </span></h3>

        <br>
        <br>

        <!--<table align="center" style="border:none;" id="genrate_table">
            <tr>
                <td>
                    <input type="text" id="product_name" placeholder="Enter Product Name" >
                </td>
                <td>
                    <input type="text" id="prod_qty_tble"  placeholder="Enter Quantity " >
                </td>
                <td valign="top">
                    <button id="genrate_tble">
                        Add
                    </button></td>
            </tr>
        </table>-->
        <br/>

        <?php

        if (isset($_SESSION['product_not_present']))
        {
            foreach ($_SESSION['product_not_present'] as $key => $value)
            {
                ?>

                <table align="center">
                    <tr>
                        <td>
                           <span style="color:#ff0000;">
                              Product name <?php echo $value; ?> are not present in database .
                          </span>
                        </td>
                    </tr>
                </table>
                <br/>


            <?php
            }
        }
        ?>

        <table align="center" border="1" id="add_product">
            <tr>
                <td><span> Product Name </span></td>
                <td><span>Item Name </span></td>

                <td><span> Quantity </span></td>

                <td><span> Download </span></td>
            </tr>

        </table>

        <br>
        <br>

        <div align="center">
            <table style="border:none;">
                <tr>
                    <td>
                        <button id="genrate" onClick="getvalue()" >
                            Genrate
                        </button>
                        <button id="print_btn_id" class="print_btn_class" > Print </button>

                    </td>
                    <!-- <td>
                    <button id="prod_list">Show List</button>

                    </td>
                    <td> <button id="add_new_prod" onclick="">Add New</button>
                    </td> -->
                </tr>

            </table>

            <br/>
            <br/>
            <span id="succsess_span" style="color: #1ADC4E"></span>

            <div>

                <form name="zips" action="" enctype="multipart/form-data" id="zip_form" method="post">

                    <table style="border:none;">
                        <tr>
                            <td><table id="check" border="1"></table></td>

                            <td><table id="check1" border="1"></table></td>
                        </tr>
                    </table>
                    <br>
                    <br>
                    <span id="validate_quantity" style="color:red;font-size: 12pt;" > </span>

                    <div id="diagram_content_div" class="show_containt_list" style="height:550px; overflow-y: hidden;overflow-x: hidden;" >
                        <img src="image/closebox.png" id="diagram_div_close"  class="del_prod" >
                        <br>
                        <span> Upload PDF file here &nbsp; </span>
                        <input type="file" name="pdfUpload" id="pdfToUpload">
                        <input type="submit"  value="Upload" style="width: 79px;"  name="prod_submit">
                        <input type="hidden" id="upload_set_id" name="product_id"  >

                        <br>
                        <br>

                        <object data="" id="show_pdf" type="application/pdf" width="100%" height="450px"></object>
                    </div>

                    <div id="diagram_item_div" class="show_containt_list" style=" z-index:999;  height:550px; margin-left:239px;margin-top:0px; overflow-y: hidden;overflow-x: hidden;" >
                        <img src="image/closebox.png" id="diagram_item_close" style="margin-right: 35px;"  class="close_item_pdf" >
                        <br>
                        <span> Upload PDF file here &nbsp; </span>
                        <input type="file" name="pdf_item_Upload" id="pdfitemUpload">
                        <input type="submit"  value="Upload" style="width: 70px;"  name="prod_item_submit">
                        <input type="hidden" id="upload_set_item_id" name="product_item_id"  >
                        <br>
                        <br>
                        <object data="" id="show_item_pdf" type="application/pdf" width="100%" height="450px"></object>
                    </div>

                </form>

            </div>

        </div>

    </div>

    <div id="containt_list" class="show_containt_list" align="center">

        <img src="image/closebox.png" class="del_prod" >
        <br>

        <h5><span id="content_prod_name" class=""> </span> &nbsp;&nbsp; <span id="content_item_name" class=""> </span></h5>

        <table id="content_tbl" class="tbl_content" style="width:98%;"  border="1">

        </table>
        <br>
    </div>

    <style type="text/css">
        /*ul {
         display: block;
         list-style-type: disc;
         margin-top: 1em;
         margin-bottom: 1 em;
         margin-left: 0;
         margin-right: 0;
         padding-left: 40px;
         list-style: none;

         }
         */

        table {
            border: solid 1px #ddd;
            color: #666;
            font-size: 12px;
            width: 230px;
            font-family: lato;
        }

        table td {
            height: 20pt;
            text-align: center;
        }

    </style>
<div class="loading" style="display: none;"></div>
    </body>

    </html>

