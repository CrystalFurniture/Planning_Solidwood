<?php
include_once('delete_filename_dbHandlerMysqli.php');
$plan_file_name = $_POST['plan_file_name'];

$dbHan = new dbHandlerMysqli();
$data =  $dbHan->update_lipping_file($plan_file_name);

if ($data) {
    echo "update Successfully ." ;
}else{
    echo "update failed ." ;
}
