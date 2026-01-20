<?php
include_once('conn.php');
 $servername = HOST_NAME;
$username = USER_NAME;
$password = PASSWORD;
$dbname =  DB_NAME;
// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

error_reporting(E_ALL);

	if(isset($_POST["submit"])){
		$party_name = $_POST['party_name'];
		$order_num  = $_POST['order_num'];
		$product_name = $_POST['product_name'];
		$order_qty = $_POST['order_qty'];
		$product_color = $_POST['product_color'];
		
		$item_code = str_replace(' ', '', $product_name);
		
			$query_p ="SELECT * FROM party_name_tbl where party_name ='".$party_name."'";
			$result_p = mysqli_query($conn, $query_p);
			$row_p = mysqli_fetch_array($result_p);
				$party_id = $row_p['party_id'];
				//echo $party_id;
	
			$query_o ="SELECT * FROM sale_order_tbl where order_num ='".$order_num."'";
			$result_o = mysqli_query($conn, $query_o);
			$row_o = mysqli_fetch_array($result_o);
				$order_id = $row_o['order_id'];
				//echo $order_id;
	
			$query_c ="SELECT * FROM product_color_tbl where product_color ='".$product_color."'";
			$result_c = mysqli_query($conn, $query_c);
			$row_c = mysqli_fetch_array($result_c);
				$product_color_id = $row_c['product_color_id'];
				//echo $product_color_id;
	
			$sql ="SELECT * FROM sale_order_details where order_id ='".$order_id."' AND item_color_id = '".$product_color_id."' AND REPLACE(item_code, ' ', '') = '".$item_code."'";
			$result = mysqli_query($conn, $sql);
			//$row = mysqli_fetch_array($result);

			//$rowcount=mysqli_num_rows($result);
			
			if (mysqli_num_rows($result) > 0) {
				$row = mysqli_fetch_array($result);
				
				$sales_order_id = $row['item_no_id'];
				$total_qty = $row['item_qty'] + $order_qty;
				$bal_qty = $row['item_bal_qty'] + $order_qty;
				
				$sql1 = 'UPDATE sale_order_details SET item_qty = "'.$total_qty.'" ,item_bal_qty = "'.$bal_qty.'" ,mannual = "1" WHERE item_no_id = "'.$sales_order_id.'"';

                $success = mysqli_query($conn, $sql1);
				if($success) {
					
					echo ("<script LANGUAGE='JavaScript'>
							window.alert('Succesfully Updated');
							window.location.href='show_order_list.php';
							</script>");
	
				}
				
			}else{
				
				$stmt = 'INSERT INTO sale_order_details (order_id,item_code,item_color_id,item_qty,item_bal_qty,item_std, mannual) VALUES ("'.$order_id.'", "'.$item_code.'", "'.$product_color_id.'", "'.$order_qty.'", "'.$order_qty.'", "S", "1")';

				$success = mysqli_query($conn, $stmt);
				if($success) {
					
					echo ("<script LANGUAGE='JavaScript'>
							window.alert('Succesfully Updated');
							window.location.href='show_order_list.php';
							</script>");
	
				}
			}
			
	}

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Crystal Furniture</title>
	
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-theme.css"> -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css"> -->

	  <link rel="stylesheet" type="text/css" href="jquery.autocomplete.css" />
    <script type="text/javascript" src="jquery.js"></script>
    <script type="text/javascript" src="jquery.autocomplete.js"></script>
<script>

$(document).ready(function(){
            $("#party_name").autocomplete("handler/autocomplete_party.php", {
                selectFirst: true
            });
            $("#containt_list").hide();

            $(".del_prod").click(function(){

                $("#containt_list").hide();

            });
			
			$("#product_name").autocomplete("handler/autocomplete.php", {
                selectFirst: true
            });
            $("#containt_list").hide();

            $(".del_prod").click(function(){

                $("#containt_list").hide();

            });
			
			$("#product_color").autocomplete("handler/autocomplete_color.php", {
                selectFirst: true
            });
            $("#containt_list").hide();

            $(".del_prod").click(function(){

                $("#containt_list").hide();

            });
			
        });
		
		$(function(){
			//party_id = document.getElementById('party_name').id;
			$('#party_name').change(function(){
			var party_name = document.getElementById('party_name').value;
			 console.log('Party Name  = ' + party_name);
				
				 $.ajax({url:"handler/get_order.php",
                    type:"POST",
                    data:{party_name:party_name},
                    success:function(final)
                    {
                        console.log("final = " + final);
						 $("#order_num").html(final);
                    }
                });
				
			})
		})
</script>
<style>
input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    margin: 0; 
}

</style>
</head>
<body>
<div class="container">
<?php include_once('LeftNavigation.php'); ?>

 <div class="col-md-4 col-md-offset-6" style="margin:  40px 0 0 40%;">
<form method="Post">
        <div class="form-group">
		  <label for="party_name">Enter Party Name:</label>
			<input type="text" id="party_name" name="party_name" class="form-control" placeholder="Enter Party Name">
		</div>
	
        <div class="form-group">
		  <label for="order_num">Select Order Num:</label>
			<select id="order_num" name="order_num" class="form-control">
						  <option>-- Order Number--</option>
						  
				</select>
		</div>
	
        <div class="form-group">
		  <label for="product_name">Enter Product Name:</label>
			<input type="text" id="product_name" name="product_name" class="form-control" placeholder="Enter Product Name">
		</div>
	
        <div class="form-group">
		  <label for="order_qty">Enter Order Quantity:</label>
			<input type="number" id="order_qty" name="order_qty"  class="form-control"  placeholder="Enter Order Quantity " >
			
		</div>
	
        <div class="form-group">
		  <label for="order_qty">Enter Color:</label>
			<input type="text" id="product_color" name="product_color"  class="form-control"  placeholder="Enter Product Color " >
			
		</div>
	
        <div class="form-group">
		  
			<input type="submit" class="btn btn-primary" name="submit" value="submit"/>
			
		</div>
	
    </form>
</div>	
	
	
	
	