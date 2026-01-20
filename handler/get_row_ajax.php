<?php 
include_once('../conn.php');
	$db= new DbConnect();
	$mysqli=$db->getDbConnection();

	//$cust_id=1;
	if ($mysqli->connect_errno) {
    	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
		$mysqli->connect_error;
	}

error_reporting(0);

	global $option ;
/*$option = "<tr>
<td class=\"sr_no\"> <span> Sr. No</span> </td>
<td class=\"product_name_td\"> <span> Product Name </span> </td>
  <td> <span>Item Name </span> </td>
<td><span>  Options  </span></td>
</tr>";
*/
//	<span onclick="product_name_span('CS-31 (DT-23)')" class="prod_name_class">CS-31 (DT-23)</span>

if($_GET['status'] == 'scroll'){
	$sql1 ="SELECT * FROM ".PRODUCT_NAME." ORDER BY prod_name ASC  LIMIT ".$_GET["start"].", ".$_GET["limit"]."";
	$smt1=$mysqli->query($sql1);
	$counter = $_GET["Numbering"];
	while($row1 = $smt1->fetch_object()) {
		$smt2 = $mysqli->query("SELECT prod_item_desc FROM ".PRODUCT_DETAILS." WHERE prod_detail_id='$row1->prod_id'");

			$row_name = $smt2->fetch_object();
			
			$ProdName = $mysqli -> real_escape_string($row1->prod_name);

		$option = $option . "<tr class=\"td_del_prod\">  <!--<td>
		<span class=\"prod_name_class\">". $counter++." </span> </td>-->
		<td><span onclick=\"product_name_span('$ProdName','$row1->prod_id')\" class=\"prod_name_class\">
		". $row1->prod_name." </span> </td>  <td id=\"item_$row1->prod_id\">". $row_name->prod_item_desc."</td>
		
		<td>
		<!--<img id=\"pdf_img\"  src=\"image/slideshow.png\"  onclick=\"get_pdf('$row1->prod_name')\" style=\"width: 17px;height: 17px;\">
		<img src=\"image/download.png\" onclick=\"get_print('$row1->prod_name')\" title=\"get_print('$row1->prod_name')\" style=\"width: 23px;height: 23px;\">-->
		<img src=\"image/closebox.png\" class=\"del_prod\" onclick=\"get_delete('$row1->prod_id')\">


		</td>

		</tr>"; 


	
	}
	
echo $option;
}

if($_GET['status'] == 'search'){
	
	$Keyword = $_GET['search'];
	
	$sql1 ="SELECT * FROM ".PRODUCT_NAME." where REPLACE(prod_name, ' ', '') LIKE REPLACE('%".$Keyword."%', ' ', '')";
	
	echo $sql1;
	$smt1=$mysqli->query($sql1);
	while($row1 = $smt1->fetch_object()) {
		$smt2 = $mysqli->query("SELECT prod_item_desc FROM ".PRODUCT_DETAILS." WHERE prod_detail_id='$row1->prod_id'");

			$row_name = $smt2->fetch_object();
			
			$ProdName = $mysqli -> real_escape_string($row1->prod_name);

		$option = $option . "<tr class=\"td_del_prod\">  <!--<td>
		<span class=\"prod_name_class\">". $counter++." </span> </td>-->
		<td><span onclick=\"product_name_span('$ProdName','$row1->prod_id')\" class=\"prod_name_class\">
		". $row1->prod_name." </span> </td>  <td id=\"item_$row1->prod_id\">". $mysqli -> real_escape_string($row_name->prod_item_desc)."</td>
		
		<td>
		<!--<img id=\"pdf_img\"  src=\"image/slideshow.png\"  onclick=\"get_pdf('$row1->prod_name')\" style=\"width: 17px;height: 17px;\">
		<img src=\"image/download.png\" onclick=\"get_print('$row1->prod_name')\" title=\"get_print('$row1->prod_name')\" style=\"width: 23px;height: 23px;\">-->
		<img src=\"image/closebox.png\" class=\"del_prod\" onclick=\"get_delete('$row1->prod_id')\">


		</td>

		</tr>"; 


	
	}
	
echo $option;
}

 ?>