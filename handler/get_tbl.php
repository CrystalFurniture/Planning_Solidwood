<?php 
include_once('../conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();

	//$cust_id=1;
if ($mysqli->connect_errno) {
	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
	$mysqli->connect_error;
}

$product_name = $_POST['product_name'];


global $option ;
$option = "
<div  id=\"print_list$product_name\">
<table  style=\"width:98%;\"  border=\"1\">
<tr>
<td> <span> Colour </span> </td>
<td> <span>Part id </span> </td>
<td> <span>Sub. Assembly </span> </td>
<td> <span>Description </span> </td>
<td><span>Copies</span></td>
<td><span>Thick</span></td>
<td><span>Width</span></td>
<td><span>Length</span></td>
<td><span>Material Type</span></td>
<td><span>Material Name</span></td>
<td><span>Can Rotate</span></td>
<td><span>Banding</span></td>


</tr>";

$sql1 ="SELECT pd.prod_item_desc,pd.prod_detail_id,pd.id,pd.prod_part_id,pd.prod_sub_assembly,pd.prod_colour,pd.prod_description,pd.prod_copies,pd.prod_thick,pd.prod_width,pd.prod_length,pd.prod_material_type,pd.prod_material_name,pd.prod_can_rotate,pd.prod_banding, pd.prod_pdf_img FROM 
product_name pn INNER JOIN product_details pd on pd.prod_detail_id = pn.prod_id
WHERE pn.prod_name = '$product_name'";
$smt1=$mysqli->query($sql1);
while($row1 = $smt1->fetch_array()) {
	
	$option = $option . "
	<tr class=\"td_del_prod\"> 
	<td ><input type=\"text\" id=\"color_$row1[id]\" class=\"input_tag\"  ondblclick=\"get_active('color_$row1[id]')\" 
	onchange=\"get_deactive('color_$row1[id]')\"  readonly value=\"$row1[prod_colour]\">
	</td>

	<td>
	<input type=\"text\" id=\"part_id_$row1[id]\" class=\"input_tag\" 
	ondblclick=\"get_active('part_id_$row1[id]')\" 
	onchange=\"get_deactive('part_id_$row1[id]')\"  readonly value=\"$row1[prod_part_id]\">
	</td>	


	<td>
	<input type=\"text\"  id=\"sub_assembly_$row1[id]\" class=\"input_tag\" 
	ondblclick=\"get_active('sub_assembly_$row1[id]')\" 
	onchange=\"get_deactive('sub_assembly_$row1[id]')\"  readonly value=\"$row1[prod_sub_assembly]\">
	</td>



	<td>
	<input type=\"text\"  id=\"description_$row1[id]\" class=\"input_tag\" 
	ondblclick=\"get_active('description_$row1[id]')\" 
	onchange=\"get_deactive('description_$row1[id]')\" readonly style=\"width: 100px;\" value=\"$row1[prod_description]\">
	</td>

	<td>
	<input type=\"text\"  id=\"copies_$row1[id]\" class=\"input_tag\" 
	ondblclick=\"get_active('copies_$row1[id]')\" 
	onchange=\"get_deactive('copies_$row1[id]')\" readonly 
	value=\"$row1[prod_copies]\">
	</td>


	<td>
	<input type=\"text\"  id=\"thick_$row1[id]\" class=\"input_tag\" 
	ondblclick=\"get_active('thick_$row1[id]')\" 
	onchange=\"get_deactive('thick_$row1[id]')\" readonly 
	value=\"$row1[prod_thick]\">
	</td>

	<td>
	<input type=\"text\"  id=\"width_$row1[id]\" class=\"input_tag\" 
	ondblclick=\"get_active('width_$row1[id]')\" 
	onchange=\"get_deactive('width_$row1[id]')\" readonly 
	value=\"$row1[prod_width]\">
	</td> 


	<td>
	<input type=\"text\"  id=\"length_$row1[id]\" class=\"input_tag\" 
	ondblclick=\"get_active('length_$row1[id]')\" 
	onchange=\"get_deactive('length_$row1[id]')\" readonly 
	value=\"$row1[prod_length]\">
	</td>
	<td>

	<input type=\"text\"  id=\"material_type_$row1[id]\" class=\"input_tag\" 
	ondblclick=\"get_active('material_type_$row1[id]')\" 
	onchange=\"get_deactive('material_type_$row1[id]')\" readonly 
	value=\"$row1[prod_material_type]\">

	</td>
	<td>
	<input type=\"text\"  id=\"material_name_$row1[id]\" class=\"input_tag\" 
	ondblclick=\"get_active('material_name_$row1[id]')\" 
	onchange=\"get_deactive('material_name_$row1[id]')\" readonly 
	value=\"$row1[prod_material_name]\">
	</td>
	<td>

	<input type=\"text\"  id=\"can_rotate_$row1[id]\" class=\"input_tag\" 
	ondblclick=\"get_active('can_rotate_$row1[id]')\" 
	onchange=\"get_deactive('can_rotate_$row1[id]')\" readonly 
	value=\"$row1[prod_can_rotate]\">

	</td>

	<td>

	<input type=\"text\"  id=\"banding_$row1[id]\" class=\"input_tag\" 
	ondblclick=\"get_active('banding_$row1[id]')\" 
	onchange=\"get_deactive('banding_$row1[id]')\" readonly 
	value=\"$row1[prod_banding]\">

	</td>

	

	
	</tr>"; 


	
}

echo $option. "</table></div></br> <button type=\"button\" onclick=\"javascript:printDiv('print_list$product_name')\"> Print</button>";
//style=\"visibility: hidden;\"

?>