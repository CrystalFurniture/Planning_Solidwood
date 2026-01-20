<?php
include 'conn.php';
 include("includes/session.php"); 

if(!empty($_POST["plant_id"])){

		   $query = mysqli_query($conn, "SELECT u.*, d.* from users u inner join tbl_plant d on u.plant_id = d.p_id where u.plant_id = ". $_POST['plant_id']);
    
			$count = mysqli_num_rows($query);    
    if($count > 0){
       
	   $counter = 1;

        while ($row = mysqli_fetch_array($query)) {
            echo '<option style="font-weight: 600;padding: 5px;" value="'.$row['id'].'" >'.$counter++.'. '.$row['name'].' - '.$row['plant'].'</option>';
        }
    }else{
        echo '<option value="">Machines not available</option>';
    }
}
?>