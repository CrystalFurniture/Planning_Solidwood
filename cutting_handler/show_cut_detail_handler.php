<?php
// include_once('../conn.php');
// $db= new DbConnect();
// $mysqli=$db->getDbConnection();
// 	if ($mysqli->connect_errno)
// 	 {
// 	 	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
//         $mysqli->connect_error;
//      }

//include_once('get_cut_master.php');
include_once('cut_handler.php');

$dbHan = new dbHandlerMysqli();
$plan_list  = $dbHan->get_cutting_list_detail();

//print_r($plan_list['pending_list']);
//echo "test print" ;
//print_r($plan_list['completed_list']);

global $pending_list, $complete_list , $master_list,$pending_list_td,$complete_list_td;

// $pending_list="<tr class=\"product_list_table\"> 
// 					<td>Pending File List</td> 
// 					<td>Values</td> 
// 				</tr> ";

// 	$complete_list = "<tr class=\"product_list_table\"> 
// 					<td>Completed File List</td> 
// 					<td>Values</td> 
// 				</tr> ";

// 	$master_list = "<tr class=\"product_list_table\"> 
// 					<td>Completed File List</td> 
// 					<td>Values</td> 
// 				</tr> ";

// // $pending_list_td="";
// // $complete_list_td="";

// foreach ($plan_list['pending_list'] as $key => $row_value)
// { // forloop start here
// 	$pending_list_td=$pending_list_td."<tr id=\"tr_".$row_value['id']."\">
// 	<td id=\"td_pending_value_".$row_value['id']."\" >".$row_value['plan_file_name']."</td><td>
// 	<input type=\"text\" class=\"file_list_input myform\" onchange=\"addPendingValue('".$row_value['id']."');\" id=\"pending_value_".$row_value['id']."\" 
// 	value=\" \" maxlength=\"3\" >
// 	</td></tr>"; 
// } // forloop end here
// $pending_list = $pending_list.$pending_list_td;
// foreach ($plan_list['completed_list'] as $key => $row_value) 
// {
// 	$complete_list_td= $complete_list_td."<tr><td>".$row_value['plan_file_name']."</td><td>
// 	<input type=\"text\" class=\"file_list_input\" readonly=\"true\" id=\"pending_value_".$row_value['genrate_plan_id']."\" 
// 	value=\" ".$row_value['cut_complet_value']."\" >
// 	<td></tr>";
// }
// $complete_list = $complete_list.$complete_list_td;
// $master_list =$master_list.$complete_list_td.$pending_list_td;
// $data['data'][] =  array('pending_list' =>$pending_list,'complete_list'=>$complete_list,'master_list'=>$master_list);
// echo json_encode($data);
//echo " $pending_list";
?>