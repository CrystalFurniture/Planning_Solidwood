<?php
include_once('delete_filename_dbHandlerMysqli.php');

$dbHan = new dbHandlerMysqli();
$data =  $dbHan->get_lipping_File_list();
//print_r($data);

foreach ($data['plan_list'][0] as $key => $value) {

    echo "<tr><td class=\"plan_layout_li\">". $value."</td>
	
	<td><span class=\"pro_date\"> ". $data['production_date'][0][$key] ." </span> </td></tr>";
}

?>