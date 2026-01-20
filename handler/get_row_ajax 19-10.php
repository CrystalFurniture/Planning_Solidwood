<?php 
error_reporting(0);
include_once('../conn.php');
	$db= new DbConnect();
	$mysqli=$db->getDbConnection();

	//$cust_id=1;
	if ($mysqli->connect_errno) {
    	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
		$mysqli->connect_error;
	}


	global $option ;
$option = "<tr>
<td class=\"product_name_td\"> <span> Product Name </span> </td>
  <td> <span>Item Name </span> </td>
<td><span>  Options  </span></td>
</tr>";

//	<span onclick="product_name_span('CS-31 (DT-23)')" class="prod_name_class">CS-31 (DT-23)</span>

	$sql1 ="SELECT * FROM ".PRODUCT_NAME." ORDER BY prod_name ASC";
	$smt1=$mysqli->query($sql1);
	while($row1 = $smt1->fetch_object()) {
		$smt2 = $mysqli->query("SELECT prod_item_desc FROM ".PRODUCT_DETAILS." WHERE prod_detail_id='$row1->prod_id'");

			$row_name = $smt2->fetch_object();

		$option = $option . "<tr class=\"td_del_prod\">  <td><span onclick=\"product_name_span('$row1->prod_name','$row1->prod_id')\" class=\"prod_name_class\">
		". $row1->prod_name." </span> </td>  <td id=\"item_$row1->prod_id\">". $row_name->prod_item_desc."</td>
		
		<td>
		<img id=\"pdf_img\"  src=\"image/slideshow.png\"  onclick=\"get_pdf('$row1->prod_name')\" style=\"width: 17px;height: 17px;\">
		<img src=\"image/download.png\" onclick=\"get_print('$row1->prod_name')\" title=\"get_print('$row1->prod_name')\" style=\"width: 23px;height: 23px;\">
		<img src=\"image/closebox.png\" class=\"del_prod\" onclick=\"get_delete('$row1->prod_id')\">


		</td>

		</tr>"; 


	
	}
	
echo $option;


 ?>