<?php

ini_set("display_errors", 1);
error_reporting(E_ALL);

include_once('delete_filename_dbHandlerMysqli.php');
$plan_file_name = $_POST['plan_file_name'];


$Biese_ = "Biese";

if (strstr($plan_file_name, $Biese_)) {
    echo "file not provide/showing for lipping";
} 

    $dbHan = new dbHandlerMysqli();
   // $data =  $dbHan->setListFile_binding_list($plan_file_name);

    if ($data) {
        echo "update Successfully ." ;
    }else{
        echo "update failed ." ;
    }












?>