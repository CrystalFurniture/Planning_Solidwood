<?php
include 'conn.php';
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
			/* $date_ymd = date('Y-m-d');
			$new_date_ymd = date('Y-m-d', strtotime($date.' - 10 days'));
			//echo $new_date;
			
			$date_dMy = date('d-M-Y');
			$new_date_dMy = date('d-M-Y', strtotime($date.' - 10 days'));
			echo $new_date_dMy; */
			
			
		
  
		
			$sql = "SELECT plan_num FROM genrate_cutting_plan where datediff(now(), genrate_cutting_plan.plan_genrate_date) > 90";
			$result = mysqli_query($conn,$sql);
		
		// Plan Table		
			while ($row = $result->fetch_assoc()){
			$plan = "delete from plan_tbl where plan_id = ". $row['plan_num'];
            $del_plan=mysqli_query($conn,$plan);
			}
		
		// Generate Cutting Plan
			$sql1 = "delete from genrate_cutting_plan where datediff(now(), genrate_cutting_plan.plan_genrate_date) > 90";
			$result1 = mysqli_query($conn,$sql1);
		
		// Select Order Id of Order Table		
			$sot = "SELECT order_id FROM sale_order_tbl where datediff(now(), STR_TO_DATE(ord_date, '%d-%b-%Y') )> 90";
			$result_sot = mysqli_query($conn,$sot);

		// Sale Order Detail		
			while($row_sot = $result_sot->fetch_assoc()){
			$sod = "delete from sale_order_details where order_id = ". $row_sot['order_id'];
            $del_sod = mysqli_query($conn,$sod);
			}
			
		// Sale Order Table
			$sql2 = "delete from sale_order_tbl where datediff(now(), STR_TO_DATE(ord_date, '%d-%b-%Y') )> 90";
		
			$result2 = mysqli_query($conn,$sql2);
			
		//reschedule
			$sql3 = "delete from reschedule where datediff(now(), STR_TO_DATE(order_date, '%d-%b-%Y') )> 90";
		
			$result3 = mysqli_query($conn,$sql3);
			
		//Ready
			$sql4 = "delete from ready where datediff(now(), STR_TO_DATE(order_date, '%d-%b-%Y') )> 90";
		
			$result4 = mysqli_query($conn,$sql4);
		
header("location:show_order_list.php");
?>

