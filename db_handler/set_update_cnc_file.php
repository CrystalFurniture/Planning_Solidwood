<?php
include_once('delete_filename_dbHandlerMysqli.php');
$plan_file_name = $_POST['plan_file_name'];

$dbHan = new dbHandlerMysqli();
echo "update Successfully ." ;

$data =  $dbHan->update_cnc_file($plan_file_name);

echo "data = $data ";
if ($data) {
    echo "update Successfully ." ;
}else{
    echo "update failed ." ;
}
