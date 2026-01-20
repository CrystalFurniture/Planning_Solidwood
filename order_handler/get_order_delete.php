<?php 
include_once('../conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();
	if ($mysqli->connect_errno)
	 {
	 	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
        $mysqli->connect_error;
     }

     if (isset($_POST['order_num_array']))
     {
         $order_num_array = $_POST['order_num_array'];
         
         print_r($order_num_array);

         foreach ($order_num_array as $key => $ord_id)
         {

            echo "ord  = " .$ord_id  ."  <= ";
            $sql = "DELETE sod ,sot FROM sale_order_details AS sod
            INNER JOIN sale_order_tbl AS sot ON sod.order_id = sot.order_id
            WHERE sot.order_id = '".$ord_id."'";
            $row = $mysqli->query($sql);
            print_r($row);

        }

         
     }

//     $result = $row->affected_rows();

   //  echo $result;
    // $row->close();

     if (isset($_POST['party_name']))
     {
        $party_name = $_POST['party_name'];
        // query pending  
        $sql = "DELETE sot,sod FROM sale_order_tbl AS sot JOIN sale_order_details AS sod 
        ON sod.order_id = sot.order_id
        WHERE sot.party_id = (SELECT pnt.party_id FROM party_name_tbl AS pnt 
            WHERE pnt.party_name ='".$party_name."')";

$mysqli->query($sql);

$row = $mysqli->affected_rows;

if ($row !== null || $row !== 0) {
    $sql = "DELETE pnt FROM party_name_tbl AS pnt 
    WHERE pnt.party_name = '".$party_name."'";
    $mysqli->query($sql);
    if ($mysqli->affected_rows)
    {

        echo "Success";

    }
}

$mysqli->close();


}




 ?>