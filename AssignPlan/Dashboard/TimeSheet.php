<?php
 include('conn.php');


?>

<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <title>Plan Wise Time Sheet</title>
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
               Plan Time Sheet
              </h1>
            </div>

				<div id="Assigned" class="tabcontent" style="display: block;">
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-hover  table-outline table-vcenter card-table" id="assign" data-page-length='50' >
                      <thead>
                        <tr>
                          <th class="text-center w-1">Sr No</th>
                          <th>Plan No</th>
                          <th>Plan Date</th>
                          <th>Start Date</th>
                          
                          <th>Cutting</th>
                          <th>EdgeBinding</th>
                          <th  class="text-center">CNC/MB</th>
                          
                          <th  class="text-center">Assembly</th>
                          
                          
                          <th  class="text-center">Packing</th>
                          <th  class="text-center">Hold Time</th>
                          <th  class="text-center">Work Time</th>
                          <th  class="text-center">Total Time</th>
                          <th  class="text-center">Completion Date</th>
                          <th  class="text-center">Commited Date</th>
                          
                          
                        </tr>
                      </thead>
                      <tbody>
					  	<?php 
					  	// Uncomment

					  	$Working = 0;

							 $query = mysqli_query($conn, "SELECT * from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id  where ta.packing = 1  ORDER BY pt.timestamp DESC");

							$counter = 1;
							error_reporting(0);

							while($row = mysqli_fetch_array($query))
							{
								
					  	$Total = 0;
					  	$Hold = 0;
					  	$Work = 0;
					?>

					  
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="text-transform:Capitalize;font-weight: 800;"><?= $row["plan_num"] ?></div>
                           
                          </td>

						   <td class="text-center"><?= $row["plan_date"]; ?></td>
						   <td class="text-center"><?=  $row["cut_date"]  ?></td>
                           
						   <td class="text-center">
								<div class="text-bar">
	          	<!-- Holding Time -->
							 	<?php 
								$time = $row['complete_cutTime'];
								$NewTime =  date("H:i:s", strtotime($time));

								$input = $row['complete_cutDate'];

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

								// echo $times ;*/ //echo $timestamp .' ---- ----- ----- '. $row['timestamp'];

								$start = new DateTime($row['timestamp']);
								$end = new DateTime($timestamp);
								$diff = $start->diff($end);

								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Total += $timeInHours/60/60;

									echo number_format($timeInHours/60/60, 2) . ' Hrs';
							}

	
	          	/*- Holding Time -->*/
							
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

								// echo $times ;*/ //echo $timestamp .' ---- ----- ----- '. $row['timestamp'];

								$start = new DateTime($row['timestamp']);
								$end = new DateTime($timestamp);
								$diff = $start->diff($end);

								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Hold += $timeInHours/60/60;
									
							}

	
							 
							 ?>
								
 <!-- Working Time -->
							 	<?php 
							 	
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

								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Work += $timeInHours/60/60;
							}

							}			
							?>
							</div>
	                       </td>


              

	             <td>
							 <div class="text-bar">

	          	<!-- Total Time -->
							 	<?php 
								$bindtime = $row['complete_bindTime'];
								$NewBindTime =  date("H:i:s", strtotime($bindtime));

								$BindDate = $row['complete_bindDate'];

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

/*								$daysInSecs = $diff->format('%r%a') ;
								$hoursInSecs = $diff->h;
								$minsInSecs = $diff->i ;

								if($diff->format('%r%a') >= 0){

									echo $daysInSecs .' Days '. $hoursInSecs .' Hrs '. $minsInSecs .' Min '. $diff->s  .' Sec ';
							}
*/
								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Total += $timeInHours/60/60;

									echo number_format($timeInHours/60/60, 2) . ' Hrs';
							}

	
							 ?>
							 	
	          	<!-- Holding Time -->
							 	<?php 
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

/*								$daysInSecs = $diff->format('%r%a') ;
								$hoursInSecs = $diff->h;
								$minsInSecs = $diff->i ;

								if($diff->format('%r%a') >= 0){

									echo $daysInSecs .' Days '. $hoursInSecs .' Hrs '. $minsInSecs .' Min '. $diff->s  .' Sec ';
							}
*/
								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Hold += $timeInHours/60/60;

							}

	
							 ?>


									 <!-- Working Time -->
							 	<?php 
							 	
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

								$start = new DateTime($CNCtimestamp);
								$end = new DateTime($BindTimestamp);
								$diff = $start->diff($end);

								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Work += $timeInHours/60/60;
									
							}

							}
					 ?> 
							 </div>
               
               </td>




            <td>
							 <div class="text-bar">

	          	<!-- Total Time -->
							 	<?php 
								$CNCtime = $row['complete_cncTime'];
								$NewCNCTime =  date("H:i:s", strtotime($CNCtime));

								$CNCDate = $row['complete_cncDate'];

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

								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Total += $timeInHours/60/60;
									
									echo number_format($timeInHours/60/60, 2) . ' Hrs';
							}

							 ?>
							 	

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

								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Hold += $timeInHours/60/60;
							}

							 ?>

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

								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Work += $timeInHours/60/60;

							}

							}
 ?> 
								</div>
               
               </td>


	          <td class="text-bar">

	          	<!-- Total Time -->
							 	<?php 
								$CNCtime = $row['complete_assemblyTime'];
								$NewCNCTime =  date("H:i:s", strtotime($CNCtime));

								$CNCDate = $row['complete_assemblyDate'];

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

								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Total += $timeInHours/60/60;
									
									echo number_format($timeInHours/60/60, 2) . ' Hrs';
							}
 ?>
		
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

								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Hold += $timeInHours/60/60;

							}
 ?>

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

								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Work += $timeInHours/60/60;

							}

							}
 ?> 

 </td>

						
							

	          <td class="text-bar">
	          	<!-- Total Time -->
							 	<?php 
								$CNCtime = $row['complete_packTime'];
								$NewCNCTime =  date("H:i:s", strtotime($CNCtime));

								$CNCDate = $row['complete_packDate'];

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

								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Total += $timeInHours/60/60;
									
									echo number_format($timeInHours/60/60, 2) . ' Hrs';
							}
 ?>
		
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

								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Hold += $timeInHours/60/60;

							}
 ?>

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

								$timeInHours = $diff->format('%r').( // prepend the sign - if negative, change it to R if you want the +, too
                ($diff->s)+ // seconds (no errors)
                (60*($diff->i))+ // minutes (no errors)
                (60*60*($diff->h))+ // hours (no errors)
                (24*60*60*($diff->d))+ // days (no errors)
                (30*24*60*60*($diff->m))+ // months (???)
                (365*24*60*60*($diff->y)) // years (???)
                );

								if($timeInHours >= 0){

									$Work += $timeInHours/60/60;
									
							}

							}
 ?>

 </td>

                          <td  class="text-bar"><?= number_format($Hold, 2). ' Hrs' ?></td>
              

                          <td  class="text-bar"><?= number_format($Work, 2). ' Hrs' ?></td>
              

                          <td  class="text-bar"><?= number_format($Total, 2). ' Hrs' ?></td>
              
                          <td  class="text-center"><?= $row["complete_packDate"] ?></td>
              
                          <td  class="text-center"><?= $row["commitmentDate"] ?></td>
                        </tr>
						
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
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.colVis.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.6/js/dataTables.responsive.min.js"></script>


  <script>
 $(document).ready(function() {
    $('#assign').DataTable( {
        dom: 'Bfrtip',
		"responsive": false,
		 "autoWidth":true,
		"columnDefs": [
                { "searchable": true, "targets": [1] }
			  ],
        buttons: [
            {
                extend: 'copyHtml5',
                exportOptions: {
                    columns: [ 0, ':visible' ]
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'print',
                exportOptions: {
                     columns: ':visible'
                }
            } ,
            'colvis'
        ]
    } );
} );

  </script>

  </body>
</html>