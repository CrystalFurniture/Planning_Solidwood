<?php
 include("includes/variables.php"); 
// error_reporting(0);
@session_start();
@ob_start();
date_default_timezone_set('Asia/Kolkata');



		
		
								
			$sql = mysqli_query($connect,'SELECT *	FROM tbl_plan p join tbl_color c on p.plan_color = c.color_id	WHERE plan_id Not IN (SELECT plan_id 	FROM tbl_plan	WHERE (plan_9mm != "" AND plan_date_9mm = "")	OR (plan_15mm != "" AND plan_date_15mm = "") OR (plan_17mm != "" AND plan_date_17mm = "") OR (plan_18mm != "" AND plan_date_18mm = "") OR (plan_25mm != "" AND plan_date_25mm = "") OR (plan_35mm != "" AND plan_date_35mm = ""))  ORDER BY p.plan_id ASC');
			
					while($query = mysqli_fetch_assoc($sql)){
						
					echo $query["plan_num"];
					echo "</br>";
					}
					
		
