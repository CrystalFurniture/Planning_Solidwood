<?php 
include_once('../conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();
	if ($mysqli->connect_errno)
	 {
	 	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
        $mysqli->connect_error;
     }

     $ord_id = $_POST['order_id'];

     echo "ord = " .$ord_id;

     $sql = "DELETE FROM sale_order_tbl WHERE order_id = '".$ord_id."'";

     $row = $mysqli->query($sql);

     print_r($row);

//     $result = $row->affected_rows();

   //  echo $result;
    // $row->close();




 ?>