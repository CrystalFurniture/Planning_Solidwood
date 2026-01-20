<?php
//error_reporting(0);
// include 'include/constant.php';
require_once "cut_handler.php";
$dbHan = new dbHandlerMysqli();
if (isset($_POST['master_id']) && isset($_POST['master_value']))
{
    $master_id = $_POST['master_id'];
    $master_value = $_POST['master_value'];

    // print_r( $master_id);
    // print_r($master_value);
    echo "string";

    $data_array =  $dbHan->setMasterValue($master_id,$master_value);
    if (count($data_array)) {
        echo " Data Inserted Succesfully.";
    } else {
        echo "Query get error.";
    }
}

if (isset($_POST['pending_id']) && isset($_POST['pendingValue']))
{

    $data_array =  $dbHan->set_pending_value($_POST['pending_id'],$_POST['pendingValue']);
    if (count($data_array)) {
        echo " Data Inserted Succesfully.";
    }else{
        echo "Query get error.";
    }
}
