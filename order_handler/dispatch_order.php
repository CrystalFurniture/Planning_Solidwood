<?php 
include_once('../conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();
	if ($mysqli->connect_errno)
	 {
	 	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
        $mysqli->connect_error;
     }

     if (isset($_POST['plan_num_array']))	
{
        
     $plan_num_array = $_POST['plan_num_array'];
   
      echo " After calling Ajax ";
      print_r($plan_num_array);
   
     foreach ($plan_num_array as $key => $plan_id)
	 
    {   	 //  echo $plan_id;

     $sql = "UPDATE purchse SET dispatched = 'yes' WHERE id =".$plan_id;
     echo $sql ;
     $row = $mysqli->query($sql);
     echo "Dispatched all = ".$mysqli->affected_rows; 
    
    }   // END OF LOOP HERE 

     $mysqli->close();

  }  // END OF FUNTION HERE




if (isset($_POST['plan_num_id']))
{
    $order_id = $_POST['plan_num_id'];
//     echo "ord = " .$plan_id;
		

     $sql = "UPDATE purchse SET dispatched = 'yes' WHERE id =".$order_id;
        echo $sql ;
        $row = $mysqli->query($sql);
        echo "Dispatched all = ".$mysqli->affected_rows; 
}   

?>