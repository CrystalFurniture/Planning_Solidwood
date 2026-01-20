<?php
 include('conn.php');
if(isset($_GET['plan'])){
	
	$plan = unserialize(base64_decode($_GET['plan']));
	
}else{
	header("location:index.php");
}
error_reporting(0);
?>

<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <title>Admin Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
   <meta http-equiv="refresh" content="300" />

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,300i,400,400i,500,500i,600,600i,700,700i&amp;subset=latin-ext">
        	
  <link rel="stylesheet" type="text/css" href=" https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">

    <!-- Dashboard Core -->
    <link href="assets/css/dashboard.css" rel="stylesheet" />
    <!-- c3.js Charts Plugin -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>	
	
<!--===============================================================================================-->	
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">

<meta name="apple-mobile-web-app-title" content="Crystal Service App">

<link rel="shortcut icon" sizes="16x16" href="dashboard.png">
<link rel="shortcut icon" sizes="196x196" href="dashboard.png">
<link rel="apple-touch-icon-precomposed" href="dashboard.png">
	
	
	<style>
 /* Style the tab */
.tab {
  overflow: hidden;
  border: 1px solid #ccc;
  background-color: #f1f1f1;
}

/* Style the buttons inside the tab */
.tab button {
  background-color: inherit;
  float: left;
  border: none;
  outline: none;
  cursor: pointer;
  padding: 14px 16px;
  transition: 0.3s;
  font-size: 17px;
}

/* Change background color of buttons on hover */
.tab button:hover {
  background-color: #ddd;
}

/* Create an active/current tablink class */
.tab button.active {
  background-color: #ccc;
}


.tabcontent {
  display: none;
  padding: 6px 12px;
  border: 1px solid #ccc;
  border-top: none;
}
table.dataTable {
    width: 100% !important;
}
tr.table-inactive {
    background-color: #f66d9b73 !important;
}
</style>
  <body class="">
    <div class="page">
      <div class="page-main">
<?php include 'nav.php'; ?>

	  <div class="my-3 my-md-5">
          <div class="container-fluid">
            <div class="page-header">
						  
							<a href="index.php" >
							 	<h1 class="page-title" style="padding-right: 20px;">
									<i class="fa fa-home" aria-hidden="true"></i>
			          </h1>
						  </a>
			
              <h1 class="page-title">
                Details For - <?php echo $plan; ?>
              </h1>
            </div>
			<div class="tab">
				<button class="tablinks" onclick="planTab(event, 'Assigned')">Users</button>
				<button class="tablinks" onclick="planTab(event, 'Unassigned')">Plan Details</button>
				<button class="tablinks" onclick="planTab(event, 'PartList')">Part List</button>
			</div>
				<div id="Assigned" class="tabcontent" style="display: block;">
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-hover table-responsive table-outline table-vcenter text-nowrap card-table" id="assign" data-page-length='50' >
                      <thead>
                        <tr>
                          <th class="text-center w-1">Sr No</th>
                          <th>Machine</th>
                          
                          <th>User</th>
                          <th>Holding Time</th>
                          <th  class="text-center">Accepted On</th>
                          
                          <th  class="text-center">Completed On</th>
                          
                          
                          <th  class="text-center">Working Time</th>
                          
                          
                        </tr>
                      </thead>
                      <tbody>
					  	<?php 
							$query = mysqli_query($conn, "SELECT * from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where pt.plan_num = '".$plan."'  ORDER BY ta.pln_id ASC ");

							$counter = 1;
							error_reporting(0);

							$row = mysqli_fetch_array($query);
								
					?>

					  
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="text-transform:Capitalize;font-weight: 800;"><?php echo "Cutting" ?></div>
                           
                          </td>
                           
						   <td class="text-center">
								<div class="text-bar">
								<?php $cut = mysqli_query($conn, "SELECT * from users where id = '".$row['cut_user']."'");		
									$cut_user = mysqli_fetch_array($cut);						

								echo $cut_user['username'] ?>
								
								</div>
	                       </td>

						   <td>								
							 <div class="text-bar">

	          	<!-- Holding Time -->
							 	<?php 
								$time = $row['cut_time'];
								$NewTime =  date("H:i:s", strtotime($time));

								$input = $row['cut_date'];

								$d = str_replace('/', ',', $input);
								$t = str_replace(':', ',', ':'.$NewTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$timestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));


							/*	$ts1 = strtotime($timestamp);
								$ts2 = strtotime($row['timestamp']);     
								$seconds_diff = $ts1 - $ts2;                            
								$times = ($seconds_diff/3600);

								echo $times ;*/

								$start = new DateTime($row['timestamp']);
								$end = new DateTime($timestamp);
								$diff = $start->diff($end);
								$daysInSecs = $diff->format('%r%a') ;
								$hoursInSecs = $diff->h;
								$minsInSecs = $diff->i ;

								if($diff->format('%r%a') >= 0){

									echo $daysInSecs .' Days '. $hoursInSecs .' Hrs '. $minsInSecs .' Min '. $diff->s  .' Sec ';
							}

							 ?>
							 	
							 </div>
               
               </td>


						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['cut_date'] ." - ". $row['cut_time'] ;?></div>
                          </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['complete_cutDate'] ." - ". $row['complete_cutTime'] ;?></div>
                          </td>
              
						   <td class="text-bar">								
									 <!-- Working Time -->
							 	<?php 
							 	$CNCtimestamp = '0';
							 	$BindTimestamp = '0';

								if($row['complete_cutTime'] != ''){


								$CNCtime = $row['cut_time'];
								$NewCNCTime =  date("H:i:s", strtotime($CNCtime));

								$CNCDate = $row['cut_date'];

								$d = str_replace('/', ',', $CNCDate);
								$t = str_replace(':', ',', ':'.$NewCNCTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$CNCtimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));

								$BindTime = $row['complete_cutTime'];
								$NewBindTime =  date("H:i:s", strtotime($BindTime));

								$CutDate = $row['complete_cutDate'];

								$d = str_replace('/', ',', $CutDate);
								$t = str_replace(':', ',', ':'.$NewBindTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$BindTimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));


								/*$ts1 = strtotime($CNCtimestamp);
								$ts2 = strtotime($BindTimestamp);     
								$seconds_diff = $ts1 - $ts2;                            
								$times = ($seconds_diff/3600);

								echo $times ;*/

								$start = new DateTime($CNCtimestamp);
								$end = new DateTime($BindTimestamp);
								$diff = $start->diff($end);

								$daysInSecs = $diff->format('%r%a') ;
								$hoursInSecs = $diff->h;
								$minsInSecs = $diff->i ;


									echo $daysInSecs .' Days '. $hoursInSecs .' Hrs '. $minsInSecs .' Min '. $diff->s  .' Sec ';
							}
 ?> 
 
     
               </td>
              
              </tr>
						
							
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="text-transform:Capitalize;font-weight: 800;"><?php echo "EdgeBinding" ?></div>
                           
                          </td>
                           
						   <td class="text-center">
								<div class="text-bar">
								<?php $bind = mysqli_query($conn, "SELECT * from users where id = '".$row['bind_user']."'");		
									$bind_user = mysqli_fetch_array($bind);						

								echo $bind_user['username'] ?></div>
	                       </td>

	             <td>
							 <div class="text-bar">

	          	<!-- Holding Time -->
							 	<?php 

							 	$CutTimestamp = '0';
							 	$Bindtimestamp = '0';

								$bindtime = $row['bind_time'];
								$NewBindTime =  date("H:i:s", strtotime($bindtime));

								$BindDate = $row['bind_date'];

								$d = str_replace('/', ',', $BindDate);
								$t = str_replace(':', ',', ':'.$NewBindTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$Bindtimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));

								$CutTime = $row['complete_cutTime'];
								$NewCutTime =  date("H:i:s", strtotime($CutTime));

								$CutDate = $row['complete_cutDate'];

								$d = str_replace('/', ',', $CutDate);
								$t = str_replace(':', ',', ':'.$NewCutTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$CutTimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));


/*								$ts1 = strtotime($Bindtimestamp);
								$ts2 = strtotime($CutTimestamp);     
								$seconds_diff = $ts1 - $ts2;                            
								$times = ($seconds_diff/3600);

								echo $times ;

*/
								$start = new DateTime($CutTimestamp);
								$end = new DateTime($Bindtimestamp);
								$diff = $start->diff($end);

								$daysInSecs = $diff->format('%r%a') ;
								$hoursInSecs = $diff->h;
								$minsInSecs = $diff->i ;

								if($diff->format('%r%a') >= 0){

									echo $daysInSecs .' Days '. $hoursInSecs .' Hrs '. $minsInSecs .' Min '. $diff->s  .' Sec ';
							}
							 ?>
							 	
							 </div>
               
               </td>


						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['bind_date']  ." - ". $row['bind_time'] ;?></div>
                          </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['complete_bindDate'] ." - ". $row['complete_bindTime'] ;?></div>
                          </td>
              
						   <td class="text-bar">								
									 <!-- Working Time -->
							 	<?php 
							 	

							 	$CutTimestamp = '0';
							 	$BindTimestamp = '0';

								if($row['complete_bindTime'] != ''){

								$CNCtime = $row['bind_time'];
								$NewCNCTime =  date("H:i:s", strtotime($CNCtime));

								$CNCDate = $row['bind_date'];

								$d = str_replace('/', ',', $CNCDate);
								$t = str_replace(':', ',', ':'.$NewCNCTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$CNCtimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));

								$BindTime = $row['complete_bindTime'];
								$NewBindTime =  date("H:i:s", strtotime($BindTime));

								$CutDate = $row['complete_bindDate'];

								$d = str_replace('/', ',', $CutDate);
								$t = str_replace(':', ',', ':'.$NewBindTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$BindTimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));


								/*$ts1 = strtotime($CNCtimestamp);
								$ts2 = strtotime($BindTimestamp);     
								$seconds_diff = $ts1 - $ts2;                            
								$times = ($seconds_diff/3600);

								echo $times ;*/

								$start = new DateTime($BindTimestamp);
								$end = new DateTime($CNCtimestamp);
								$diff = $start->diff($end);

								$daysInSecs = $diff->format('%r%a') ;
								$hoursInSecs = $diff->h;
								$minsInSecs = $diff->i ;


									echo $daysInSecs .' Days '. $hoursInSecs .' Hrs '. $minsInSecs .' Min '. $diff->s  .' Sec ';
							}
 ?> 
 
            
               </td>
              
                        </tr>
							



						<tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="text-transform:Capitalize;font-weight: 800;"><?php echo "CNC / MB" ?></div>
                           
                          </td>
                           
						   <td class="text-center">
								<div class="text-bar">
								<?php $cnc = mysqli_query($conn, "SELECT * from users where id = '".$row['cnc_user']."'");		
									$cnc_user = mysqli_fetch_array($cnc);						

								echo $cnc_user['username'] ?></div>
	                       </td>


	             <td>
							 <div class="text-bar">

	          	<!-- Holding Time -->
							 	<?php 
								$CNCtime = $row['cnc_time'];
								$NewCNCTime =  date("H:i:s", strtotime($CNCtime));

								$CNCDate = $row['cnc_date'];

								$d = str_replace('/', ',', $CNCDate);
								$t = str_replace(':', ',', ':'.$NewCNCTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$CNCtimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));

								$BindTime = $row['complete_bindTime'];
								$NewBindTime =  date("H:i:s", strtotime($BindTime));

								$CutDate = $row['complete_bindDate'];

								$d = str_replace('/', ',', $CutDate);
								$t = str_replace(':', ',', ':'.$NewBindTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$BindTimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));


								/*$ts1 = strtotime($CNCtimestamp);
								$ts2 = strtotime($BindTimestamp);     
								$seconds_diff = $ts1 - $ts2;                            
								$times = ($seconds_diff/3600);

								echo $times ;*/

								$start = new DateTime($BindTimestamp);
								$end = new DateTime($CNCtimestamp);
								$diff = $start->diff($end);

								$daysInSecs = $diff->format('%r%a') ;
								$hoursInSecs = $diff->h;
								$minsInSecs = $diff->i ;

								if($diff->format('%r%a') >= 0){

									echo $daysInSecs .' Days '. $hoursInSecs .' Hrs '. $minsInSecs .' Min '. $diff->s  .' Sec ';
							}

							 ?>
							 	
							 </div>
               
               </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['cnc_date'] ." - ". $row['cnc_time'] ; ?></div>
                          </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['complete_cncDate'] ." - ". $row['complete_cncTime'] ;?></div>
                          </td>
              
						   <td class="text-bar">								
									 <!-- Working Time -->
							 	<?php 

							 	
								if($row['complete_cncTime'] != ''){

								$CNCtime = $row['cnc_time'];
								$NewCNCTime =  date("H:i:s", strtotime($CNCtime));

								$CNCDate = $row['cnc_date'];

								$d = str_replace('/', ',', $CNCDate);
								$t = str_replace(':', ',', ':'.$NewCNCTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$CNCtimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));

								$BindTime = $row['complete_cncTime'];
								$NewBindTime =  date("H:i:s", strtotime($BindTime));

								$CutDate = $row['complete_cncDate'];

								$d = str_replace('/', ',', $CutDate);
								$t = str_replace(':', ',', ':'.$NewBindTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$BindTimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));


								/*$ts1 = strtotime($CNCtimestamp);
								$ts2 = strtotime($BindTimestamp);     
								$seconds_diff = $ts1 - $ts2;                            
								$times = ($seconds_diff/3600);

								echo $times ;*/

								$start = new DateTime($CNCtimestamp);
								$end = new DateTime($BindTimestamp);
								$diff = $start->diff($end);

								$daysInSecs = $diff->format('%r%a') ;
								$hoursInSecs = $diff->h;
								$minsInSecs = $diff->i ;


									echo $daysInSecs .' Days '. $hoursInSecs .' Hrs '. $minsInSecs .' Min '. $diff->s  .' Sec ';
							}
 ?> 
 
               </td>
              
                        </tr>
						
							<?php /*
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="text-transform:Capitalize;font-weight: 800;"><?php echo "Painting" ?></div>
                           
                          </td>
                           
						   <td class="text-center">
								<div class="text-bar">
								<?php $paint = mysqli_query($conn, "SELECT * from users where id = '".$row['paint_user']."'");		
								$num_paint = mysqli_num_rows($paint);
							// No painting material
							if ($num_paint == 0){
								echo "NA";
							}else{
									$paint_user = mysqli_fetch_array($paint);						

									echo $paint_user['username'];
							} ?>
							</div>
	          
	          </td>

	          <td>

	          </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['paint_date']  ." - ". $row['paint_time'] ;?></div>
                          </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['complete_paintDate'] ." - ". $row['complete_paintTime'] ;?></div>
                          </td>
                   */ ?>     </tr>
							
							
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="text-transform:Capitalize;font-weight: 800;"><?php echo "Assembly" ?></div>
                           
                          </td>
                           
						   <td class="text-center">
								<div class="text-bar">
								<?php $assembly = mysqli_query($conn, "SELECT * from users where id = '".$row['assembly_user']."'");		
								
								$num_assembly = mysqli_num_rows($assembly);
								// No painting material
								if ($num_assembly == 0){
									echo "NA";
								}else{
										$assembly_user = mysqli_fetch_array($assembly);						

										echo $assembly_user['username'];
								} 
								?>
								</div>
	                       </td>

	          <td class="text-bar">

	          	<!-- Holding Time -->
							 	<?php 
								$CNCtime = $row['assembly_time'];
								$NewCNCTime =  date("H:i:s", strtotime($CNCtime));

								$CNCDate = $row['assembly_date'];

								$d = str_replace('/', ',', $CNCDate);
								$t = str_replace(':', ',', ':'.$NewCNCTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$CNCtimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));

								$BindTime = $row['complete_cncTime'];
								$NewBindTime =  date("H:i:s", strtotime($BindTime));

								$CutDate = $row['complete_cncDate'];

								$d = str_replace('/', ',', $CutDate);
								$t = str_replace(':', ',', ':'.$NewBindTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$BindTimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));


								/*$ts1 = strtotime($CNCtimestamp);
								$ts2 = strtotime($BindTimestamp);     
								$seconds_diff = $ts1 - $ts2;                            
								$times = ($seconds_diff/3600);

								echo $times ;*/

								$start = new DateTime($BindTimestamp);
								$end = new DateTime($CNCtimestamp);
								$diff = $start->diff($end);

								$daysInSecs = $diff->format('%r%a') ;
								$hoursInSecs = $diff->h;
								$minsInSecs = $diff->i ;

								if($diff->format('%r%a') >= 0){

									echo $daysInSecs .' Days '. $hoursInSecs .' Hrs '. $minsInSecs .' Min '. $diff->s  .' Sec ';
							}
 ?>
		
	          </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['assembly_date'] ." - ". $row['assembly_time'] ; ?></div>
                          </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['complete_assemblyDate'] ." - ". $row['complete_assemblyTime'] ;?></div>
                          </td>
              
						   <td class="text-bar">								
									 <!-- Working Time -->
							 	<?php 

								if($row['complete_assemblyTime'] != ''){

								$CNCtime = $row['assembly_time'];
								$NewCNCTime =  date("H:i:s", strtotime($CNCtime));

								$CNCDate = $row['assembly_date'];

								$d = str_replace('/', ',', $CNCDate);
								$t = str_replace(':', ',', ':'.$NewCNCTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$CNCtimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));

								$BindTime = $row['complete_assemblyTime'];
								$NewBindTime =  date("H:i:s", strtotime($BindTime));

								$CutDate = $row['complete_assemblyDate'];

								$d = str_replace('/', ',', $CutDate);
								$t = str_replace(':', ',', ':'.$NewBindTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$BindTimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));


								/*$ts1 = strtotime($CNCtimestamp);
								$ts2 = strtotime($BindTimestamp);     
								$seconds_diff = $ts1 - $ts2;                            
								$times = ($seconds_diff/3600);

								echo $times ;*/

								$start = new DateTime($CNCtimestamp);
								$end = new DateTime($BindTimestamp);
								$diff = $start->diff($end);

								$daysInSecs = $diff->format('%r%a') ;

								$hoursInSecs = $diff->h;
								$minsInSecs = $diff->i ;


									echo $daysInSecs .' Days '. $hoursInSecs .' Hrs '. $minsInSecs .' Min '. $diff->s  .' Sec ';
							}
 ?> 
               </td>
              
                        </tr>
						
							
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="text-transform:Capitalize;font-weight: 800;"><?php echo "Packing" ?></div>
                           
                          </td>
                           
						   <td class="text-center">
								<div class="text-bar">
								<?php $pack = mysqli_query($conn, "SELECT * from users where id = '".$row['pack_user']."'");		
									$pack_user = mysqli_fetch_array($pack);						

								echo $pack_user['username'] ?></div>
	                       </td>

	          <td class="text-bar">
	          	<!-- Holding Time -->
							 	<?php 
								$CNCtime = $row['pack_time'];
								$NewCNCTime =  date("H:i:s", strtotime($CNCtime));

								$CNCDate = $row['pack_date'];

								$d = str_replace('/', ',', $CNCDate);
								$t = str_replace(':', ',', ':'.$NewCNCTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$CNCtimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));

								$BindTime = $row['complete_assemblyTime'];
								$NewBindTime =  date("H:i:s", strtotime($BindTime));

								$CutDate = $row['complete_assemblyDate'];

								$d = str_replace('/', ',', $CutDate);
								$t = str_replace(':', ',', ':'.$NewBindTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$BindTimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));


								/*$ts1 = strtotime($CNCtimestamp);
								$ts2 = strtotime($BindTimestamp);     
								$seconds_diff = $ts1 - $ts2;                            
								$times = ($seconds_diff/3600);

								echo $times ;*/

								$start = new DateTime($BindTimestamp);
								$end = new DateTime($CNCtimestamp);
								$diff = $start->diff($end);
								$daysInSecs = $diff->format('%r%a') ;
								$hoursInSecs = $diff->h;
								$minsInSecs = $diff->i ;

								if($diff->format('%r%a') >= 0){

									echo $daysInSecs .' Days '. $hoursInSecs .' Hrs '. $minsInSecs .' Min '. $diff->s  .' Sec ';
							}
 ?>
		
	          </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['pack_date'] ." - ". $row['pack_time'] ; ?></div>
                          </td>
 
						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['complete_packDate'] ." - ". $row['complete_packTime'] ;?></div>
                          </td>
              
						   <td class="text-bar">			
						   					<!-- Working Time -->
 
							 	<?php 

								if($row['complete_packTime'] != ''){

								$CNCtime = $row['pack_time'];
								$NewCNCTime =  date("H:i:s", strtotime($CNCtime));

								$CNCDate = $row['pack_date'];

								$d = str_replace('/', ',', $CNCDate);
								$t = str_replace(':', ',', ':'.$NewCNCTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$CNCtimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));

								$BindTime = $row['complete_packTime'];
								$NewBindTime =  date("H:i:s", strtotime($BindTime));

								$CutDate = $row['complete_packDate'];

								$d = str_replace('/', ',', $CutDate);
								$t = str_replace(':', ',', ':'.$NewBindTime);
								$date = $d.' '.$t;
								$fulldate = explode(',',$date);

								$d = $fulldate[0];
								$m = $fulldate[1];
								$y = $fulldate[2];
								$h = $fulldate[3];
								$i = $fulldate[4];
								$s = $fulldate[5];


								@$BindTimestamp =  date("d-m-Y H:i:s",mktime($h,$i,$s,$m,$d,$y));


								/*$ts1 = strtotime($CNCtimestamp);
								$ts2 = strtotime($);     
								$seconds_diff = $ts1 - $ts2;                            
								$times = ($seconds_diff/3600);

								echo $times ;*/

								$start = new DateTime($CNCtimestamp);
								$end = new DateTime($BindTimestamp);
								$diff = $start->diff($end);

								$daysInSecs = $diff->format('%r%a') ;
								$hoursInSecs = $diff->h;
								$minsInSecs = $diff->i ;


									echo $daysInSecs .' Days '. $hoursInSecs .' Hrs '. $minsInSecs .' Min '. $diff->s  .' Sec ';
							}
 ?>
		               </td>
              
                       </tr>
						
							
                      </tbody>
                    </table>

                 </div>
                </div>
				</div>
												
												<!-- Plan Details -->
												
				<div id="Unassigned" class="tabcontent">
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-hover table-outline table-vcenter text-nowrap card-table" id="unassign" data-page-length='50' >
                      <thead>
                        <tr>
                          <th class="text-center w-1">Sr No</th>
                          <th>Party Name</th>
                          <th>Order No</th>
                          <th>Product Name</th>
                          <th>Color</th>
                          <th>Qty</th>
                          
                          
                        </tr>
                      </thead>
                      <tbody>
					  <?php
					  $i = 1;
					  $result = mysqli_query($conn,"SELECT * FROM plan_tbl WHERE plan_num ='".$plan."'");
						
						$sql = mysqli_fetch_array($result);
						$details = explode(':', $sql['plan_details']);
						$details = json_decode($sql['plan_details'],true);
					
						//print_r($details);
						
						foreach ($details as $key => $value) { 	

					?>
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $i++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="font-weight: 800;"><?php echo $value['party_name'];?></div>
                          </td>
                           
                          <td>
                             <div style="font-weight: 800;"><?php echo $value['order_id'];?></div>
                          </td>
                           
                          <td>
                             <div style="font-weight: 800;"><?php echo $value['product_name'];?></div>
                          </td>
                           
                          <td>
                             <div style="font-weight: 800;"><?php echo $value['color'];?></div>
                          </td>
                           
                          <td>
                             <div style="font-weight: 800;"><?php echo $value['product_qty'];?></div>
                          </td>
                           
						  
                        </tr>
						<?php } ?>
						


                      </tbody>
                    </table>
                  </div>
                </div>
 				</div>

												<!-- Part Details -->

				<div id="PartList" class="tabcontent">
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-hover table-outline table-vcenter text-nowrap card-table" id="partList" data-page-length='50' >
                      <thead>
                        <tr>
							<th>Sr. No.</th>
							<th>Description</th>
							<th>Copies</th>
							<th>Thick</th>
							<th>Width</th>
							<th>Length</th>
							<th>Material Type</th>
							<th>Can Rotate</th>
							<th>Banding</th>

                          
                          
                        </tr>
                      </thead>
                      <tbody>
					  	<?php 
							$query1 = mysqli_query($conn, "SELECT tap.* from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id INNER join tbl_assign_plan tap on ta.as_id = tap.tas_id where pt.plan_num = '".$plan."'  ORDER BY tap.tap_revised desc ");

							$counter1 = 1;
							error_reporting(E_ALL);

									while ($row1 = mysqli_fetch_array($query1)) {
								
					?>

					  
			<?php if($row1['tap_revised'] == 1) {
				
				echo '<tr class="table-inactive">';
			}else{
				echo '<tr>';
			}
				
			 ?>     <td><?php echo $counter1++; ?></td>
			 
					
					<td><?php echo $row1["tap_desc"] ?></td>

					
					<td><?php echo $row1["tap_copies"] ?></td>


					<td><?php echo $row1["tap_thick"] ?></td>


					<td><?php echo $row1["tap_width"] ?></td>


					<td><?php echo $row1["tap_length"] ?></td>


					<td><?php echo $row1["tap_material"] ?></td>


					<td><?php echo $row1["tap_rotate"] ?></td>


					<td><?php echo $row1["tap_banding"]; ?></td>

						
									<?php } ?>			
                      </tbody>
                    </table>
 
                 </div>
                </div>
				</div>
												


			<script>
			function planTab(evt, status) {
			  var i, tabcontent, tablinks;
			  tabcontent = document.getElementsByClassName("tabcontent");
			  for (i = 0; i < tabcontent.length; i++) {
				tabcontent[i].style.display = "none";
			  }
			  tablinks = document.getElementsByClassName("tablinks");
			  for (i = 0; i < tablinks.length; i++) {
				tablinks[i].className = tablinks[i].className.replace(" active", "");
			  }
			  document.getElementById(status).style.display = "block";
			  evt.currentTarget.className += " active";
			}
			</script>
			   

			
            <div class="row row-cards row-deck">
          </div>
        </div>
      </div>

  <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.3.1.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>

  <script>
 $(document).ready(function() {
    $('#assign').DataTable( {
        
		"lengthChange": false
    } );
} );

 $(document).ready(function() {
    $('#unassign').DataTable( {
       
		"lengthChange": false
    } );
} );

 $(document).ready(function() {
    $('#partList').DataTable( {
       
		"lengthChange": false
    } );
} );

  </script>

  </body>
</html>