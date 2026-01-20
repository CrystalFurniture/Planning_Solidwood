<?php
//error_reporting(0);

	//database configuration

	$host       = "localhost";
	$user       = "root";
	$pass       = "";
	$database   = "new_csv";
	
	$connect    = mysqli_connect($host, $user, $pass, $database) or die("Error : ".mysql_error());		
	

	
?>
