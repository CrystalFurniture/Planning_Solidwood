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
   
     // echo " After calling Ajax ";
     // print_r($plan_num_array);
   
     foreach ($plan_num_array as $key => $plan_id)
    {   // START LOOP HERE
        //     echo "ord = " .$plan_id;
   $sql ="SELECT * FROM plan_tbl as pltb INNER JOIN genrate_cutting_plan as gcp 
   ON pltb.plan_id = gcp.plan_num WHERE pltb.plan_id = 
   (SELECT plan_num FROM genrate_cutting_plan WHERE id = '".$plan_id."')" ;
    $row = $mysqli->query($sql);
    echo "num rows = ".$row->num_rows;
    if ($row->num_rows == 1)
    {
     $result=$row->fetch_assoc(); 
     $plan_num =  $result['plan_num'];
     $delsql = "DELETE pltb,gcp FROM plan_tbl AS pltb
     INNER JOIN genrate_cutting_plan AS gcp ON pltb.plan_id = gcp.plan_num
     WHERE pltb.plan_id = '".$plan_num."'";
     echo $delsql ;
     $row = $mysqli->query($delsql);
     echo "delete all = ".$mysqli->affected_rows; 
    } else{

     $sql = "DELETE gcp FROM genrate_cutting_plan AS gcp WHERE gcp.id = '".$plan_id."'";
     $row = $mysqli->query($sql);
     echo "delete plan = ".$mysqli->affected_rows; 
    }

    }   // END OF LOOP HERE 

     $mysqli->close();

  }  // END OF FUNTION HERE




if (isset($_POST['plan_num_id']))
{
    $plan_id = $_POST['plan_num_id'];
//     echo "ord = " .$plan_id;
        $delsql = "DELETE plt,gcp,hw_details, pack From plan_tbl AS plt
		INNER JOIN genrate_cutting_plan AS gcp ON plt.plan_id = gcp.plan_num
		INNER JOIN hardware_details AS hw_details ON plt.plan_num = hw_details.plan_no
		INNER JOIN packing_details AS pack ON plt.plan_num = pack.plan_no
		 WHERE plt.plan_id='".$plan_id."'";
        echo $delsql ;
        $row = $mysqli->query($delsql);
        echo "delete all = ".$mysqli->affected_rows; 
}   

?>