<?php
error_reporting(0);
include_once('conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
        $mysqli->connect_error;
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
    */  if ($uploadOk == 1)
{
    if (move_uploaded_file($_FILES["pdfUpload"]["tmp_name"], $target_file))
    {


        /*echo $file_name;*/

        $prod_name = "";
        if (isset($_POST['product_id']))
        {
            $prod_name =  $_POST['product_id'] ;
            echo "$prod_name";

        }

        $stmt = $mysqli->prepare("UPDATE ".PRODUCT_NAME." SET product_pdf_img=? WHERE prod_name =?");
        $stmt->bind_param('ss',$file_name,$prod_name);
        $stmt->execute();
    }

}

}





if(isset($_POST['prod_item_submit']))
{

    $target_dir = "prod_diagram/";
    $file_name = basename($_FILES["pdf_item_Upload"]["name"]);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;

    if ($uploadOk == 1)
    {
        if (move_uploaded_file($_FILES["pdf_item_Upload"]["tmp_name"], $target_file))
        {


            //  echo "file_name = ".$file_name;

            $prod_id = 0;
            if (isset($_POST['product_item_id']))
            {
                $prod_id =  $_POST['product_item_id'] ;

                //echo "id = " . $prod_id;
            }


            $stmt = $mysqli->prepare("UPDATE product_details SET prod_pdf_img=? WHERE id = ?");
            $stmt->bind_param('si',$file_name,$prod_id);
            $stmt->execute();
        }

    }

}


?>
<html>
<head>
    <title></title>
    <script type="text/javascript" src="js/jquery-1.10.2.js"></script>



    <link rel="stylesheet" type="text/css" href="jquery.autocomplete.css" />
    <script type="text/javascript" src="jquery.js"></script>
    <!-- <script type="text/javascript" src="jquery.autocomplete.js"></script>
    -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="css/pop_up.css">

<!--    <script type="text/javascript" src="js/upclick-min.js"></script> -->

    <script type="text/javascript" src="js/get_edit.js"></script>


    <style type="text/css">
        #upload_form{

        }

        .edit_item_img{
            visibility: hidden;
        }


        #menu_id_2{
            background-color: #1AAE88;
        }

        .menu-items:hover{
            background-color: #1AAE88;
        }

        #containt{
            width: 800px;
            height: auto;
            border: 1px solid #ccc;
            display: block;
            -webkit-box-shadow: 1px 1px 6px 0px rgba(0,0,0,0.50);
            -moz-box-shadow: 1px 1px 6px 0px rgba(0,0,0,0.50);
            box-shadow: 0px 1px 3px -2px rgba(0,0,0,0.50);
            margin-top: 55px;
            font-size: 14px;
            padding-bottom: 15px;
            margin-left: 300px;
        }

        .product_name_td{
            width: 200px;
        }

        table{
            border: solid 1px #ddd;
            color: #666;
            font-size: 12px;
            width: 90%;
            font-family: lato;

        }

        table td{
            height: 20pt;
            text-align: center;
        }





        .td_del_prod{
            border-top: 1px solid #ccc;

        }

        .del_prod{
            cursor: pointer;
        }



    </style>


    <script type="text/javascript">


$(document).ready(function(){

            $("#containt_list").hide();

            $("#content_list_div").click(function(){

                $("#containt_list").hide();

            });
 
 
 var limit = 50;
 var start = 0;
 var Numbering = 1;
 var action = 'inactive';
 var status = 'scroll';
 function load_product(limit, start, status)
 {
  $.ajax({
   url:"handler/get_row_ajax.php",
   method:"POST",
   dataType:"html",  
   data:{limit:limit, start:start, status:status},
   cache:true,
   success:function(data)
   {
    $('#load_data').append(data);
	// $("#check").html(result);
    if(data == '')
    {
     $('#load_data_message').html("<button type='button' class='btn btn-info'>Data Loaded Completely</button>");
     action = 'active';
    }
    else
    {
     //$('#load_data_message').html("<button type='button' class='btn btn-warning'>Please Wait....</button>");
     action = "inactive";
    }
   }
  });
 }

 if(action == 'inactive')
 {
  action = 'active';
  load_product(limit, start, status);
 }
 $(window).scroll(function(){
  
/*     if(action == 'inactive' || action = 'active')
  {
 */	action = 'active';
   start = start + limit;
   Numbering += 50;
 
    load_product(limit, start, status);
  //}
 
 });
 

 $('#search').change(function(){ 

     //var product_id = $(this).attr("id"); 
    var search = $('#search').val();  
    var status = "search";  


	if(search != ''){
     //alert(narration);
		 $.ajax({  
				  url :"handler/get_row_ajax.php",  
				  method:"POST",  
				  dataType:"html",  
				  data:{search:search, status:status},
				  success:function(data){  
						 $('#load_data').html(data);  
						 
						 //$("#order_table").load(" #order_table");
				  }  
			 }); 
		}else{
			$('#load_data').empty();
		 var limit = 50;
		 var start = 0;
		 var Numbering = 1;
		 var action = 'inactive';
		 var status = 'scroll';
			load_product(limit, start, status);
		}
    }); 

});   
 

 /*  $(function() {
            $("#containt_list").hide();

            $("#content_list_div").click(function(){

                $("#containt_list").hide();

            });
			 $('.loading').show();

            $.ajax({url:"handler/get_row_ajax.php",type:"GET",success:function(result){
				

                // console.log(result);
                $("#check").html(result);
 				$('.loading').hide();
           }});

        }); */

        function get_delete(arg)
        {

            var x;
            if (confirm("Do you sure want to delete product in the database ?") == true) {
                $.ajax({url:"handler/get_delete.php",type:"POST",data:{prod_id:arg},success:function(result){
                    // console.log("get prod_id = "+ result);
                    window.location.assign("show_product_list.php");
                }});

            } else {
                x = "You pressed Cancel!";
            }




        };


        function product_name_span(arg,item_name)
        {
            //console.log("prod_name == " + arg );
            $("#containt_list").show();

            item_name = $("#item_"+item_name).text();

            $.ajax({url:"handler/get_tbl_content.php",type:"POST",
                data:{product_name:arg},
                success:function(result)
                {
                    //console.log(result);
                    $("#content_prod_name").html(arg);
                    $("#content_item_name").html(item_name);
                    $("#content_tbl").html(result);

                }});


            $(".edit_item_img").hide();


        }





    </script>

    <style type="text/css">


        .prod_name_class{
            cursor: pointer;

        }

        .prod_name_class:hover{
            text-decoration: underline;
            color: #0000ff;
        }

    </style>

</head>
<body>

<?php include_once('LeftNavigation.php'); ?>


<div id="containt" align="center">
    <br><br>

<div id="load_data_message"></div>
    <div>
		<input type="text" name="search" id="search" style=" width: 80%;" Placeholder="Search Here..."/>
        <form name="zips" action="" id="zip_form" method="post" enctype="multipart/form-data" >

            <table id="load_data" border="1">


            </table>



            <div id="diagram_content_div" class="show_containt_list" style="height:550px; margin-left:-200px; overflow-y: hidden;overflow-x: hidden;" >
                <img src="image/closebox.png" id="diagram_div_close"  class="del_prod" ><br>
                <span> Upload PDF file here &nbsp; </span><input type="file" name="pdfUpload" id="pdfToUpload">
                <input type="submit"  value="Upload"  name="prod_submit">
                <input type="hidden" id="upload_set_id" name="product_id"  >

                <br><br>

                <object data="" id="show_pdf" type="application/pdf" width="100%" height="450px">
                </object>
            </div>









       <div id="containt_list" class="show_containt_list" style="top:30px;margin-left:-200px; " align="center">

                <img src="image/closebox.png" id="content_list_div" class="del_prod" ><br>
                <h5> <span id="content_prod_name" class=""> </span>
                    &nbsp;&nbsp;
                    <span id="content_item_name" class=""> </span></h5>
                <table id="content_tbl" class="tbl_content" style="width:98%;"  border="1">


                </table>
                <br>


        <?php /*             <!-- start  item diagram div -->

                <div id="diagram_item_div" class="show_containt_list" style="height:550px; margin-left:0px;margin-top:-60px; overflow-y: hidden;overflow-x: hidden;" >
                    <img src="image/closebox.png" id="diagram_item_close" style="margin-right: 35px;"  class="del_prod" ><br>
                    <span> Upload PDF file here &nbsp; </span><input type="file" name="pdf_item_Upload" id="pdfitemUpload">
                    <input type="submit"  value="Upload"  name="prod_item_submit">
                    <input type="hidden" id="upload_set_item_id" name="product_item_id"  >
                    <br><br>
                    <object data="" id="show_item_pdf" type="application/pdf" width="100%" height="450px">
                    </object>
                </div>

                <!-- end item diagram div  -->*/ ?>
            </div> 




        </form>


    </div>

</div>

<div class="loading" style="display: none;"></div>

</body>
</html>