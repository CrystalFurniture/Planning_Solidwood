<?php 
include_once('../conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();
	if ($mysqli->connect_errno)
	 {
	 	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
        $mysqli->connect_error;
     }

// Reschedule According to Order
     if (isset($_POST['order_num_array']))
     {
         $order_num_array = $_POST['order_num_array'];
         
         print_r($order_num_array);

          foreach ($order_num_array as $key => $ord_id)
         {

            echo "ord  = " .$ord_id ;
            $sql = "UPDATE reschedule SET delete_flag='yes'
            WHERE order_no = '".$ord_id."'";
            $row = $mysqli->query($sql);
            print_r($row);

        } 

         
     }

// Reschedule According to product
     if (isset($_POST['order_id_array']))
     {
         $order_id_array = $_POST['order_id_array'];
         
         print_r($order_id_array);

          foreach ($order_id_array as $key => $ord_id)
         {

            echo "ord  = " .$ord_id ;
            $sql = "UPDATE reschedule SET delete_flag='yes'
            WHERE id = '".$ord_id."'";
            $row = $mysqli->query($sql);
            print_r($row);

        } 

         
     }

// Ready According to Order

      if (isset($_POST['ready_num_array']))
     {
         $ready_num_array = $_POST['ready_num_array'];
         
         print_r($ready_num_array);

          foreach ($ready_num_array as $key => $ord_id)
         {

            echo "ord  = " .$ord_id ;
            $sql = "UPDATE ready SET delete_flag='yes'
            WHERE order_no = '".$ord_id."'";
            $row = $mysqli->query($sql);
            print_r($row);

        } 

         
     }

// Ready According to product
     if (isset($_POST['ready_id_array']))
     {
         $ready_id_array = $_POST['ready_id_array'];
         
         print_r($ready_id_array);

          foreach ($ready_id_array as $key => $ord_id)
         {

            echo "ord  = " .$ord_id ;
            $sql = "UPDATE ready SET delete_flag='yes'
            WHERE id = '".$ord_id."'";
            $row = $mysqli->query($sql);
            print_r($row);

        } 

         
     }




 ?>