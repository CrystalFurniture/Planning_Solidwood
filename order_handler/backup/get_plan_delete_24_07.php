<?php 
include_once('../conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();
	if ($mysqli->connect_errno)
	 {
	 	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
        $mysqli->connect_error;
     }

     if (isset($_POST['plan_id'])) {
        
     $plan_id = $_POST['plan_id'];






//     echo "ord = " .$plan_id;

   
     $sql ="SELECT * FROM plan_tbl as pltb INNER JOIN genrate_cutting_plan as gcp 
     ON pltb.plan_id = gcp.plan_num WHERE pltb.plan_id = 
     (SELECT plan_num FROM genrate_cutting_plan WHERE id = '".$plan_id."')" ;

     $row = $mysqli->query($sql);

     echo "num rows = ".$row->num_rows;


     if ($row->num_rows == 1) {
       
       $result=$row->fetch_assoc(); 
      $plan_num =  $result['plan_num'];


        $delsql = "DELETE pltb,gcp FROM plan_tbl AS pltb
    INNER JOIN genrate_cutting_plan AS gcp ON pltb.plan_id = gcp.plan_num
    WHERE pltb.plan_id = '".$plan_num."'";

        echo $delsql ;

        $row = $mysqli->query($delsql);

        echo "delete all = ".$mysqli->affected_rows; 

     } else {

          $sql = "DELETE gcp FROM genrate_cutting_plan AS gcp WHERE gcp.id = '".$plan_id."'";

          $row = $mysqli->query($sql);


        echo "delete plan = ".$mysqli->affected_rows; 
     }
     

     $mysqli->close();






     }





 ?>