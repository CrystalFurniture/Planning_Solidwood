<?php



//Our YYYY-MM-DD date string.
$date = '24/02/2019';
					$daysLeft = 0;
					$fromDate = str_replace("/","-",$date);
					$curDate = date('d-M-Y');
					$daysLeft = abs(strtotime($curDate) - strtotime($fromDate));
					$days = $daysLeft/(60 * 60 * 24);
					echo $days;


$str = "CS-127 (127.2 P)";

echo preg_replace('/\(|\)/','',$str);

?>
