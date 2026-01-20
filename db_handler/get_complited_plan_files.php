<?php

ini_set('display_errors', 1);
include_once('../conn.php');
include_once('../connPHP.php');


$db= new DbConnect();
$mysqli=$db->getDbConnection();
error_reporting(E_ALL);


include_once('delete_filename_dbHandlerMysqli.php');

$dbHan = new dbHandlerMysqli();
$data =  $dbHan->getPlanFile_list();
$url = 'http://'.$_SERVER['SERVER_NAME'].'/crystal-20-21/xls_files/';

/* echo "<pre>";
print_r($data);
echo "</pre>"; */

foreach ($data['plan_list'][0] as $key => $value) {
	$value =  strip_tags($value); 
    echo "<tr><td class=\"plan_layout_li\">
	<span onclick=\"window.location.href='".$url."".$value."'\"> ". strip_tags($value)."</span></td>

	
	<td><span class=\"pro_date\"> ". $data['production_date'][0][$key] ." </span> </td></tr>";
}


 //onclick="window.location.href='".$url."".$value."';"


//$url = 'http://'.$_SERVER['SERVER_NAME'].'/crystal-20-21/xls_files/';