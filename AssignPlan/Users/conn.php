<?php 
include_once '../../conn.php';
 $servername = HOST_NAME;
$username = USER_NAME;
$password = PASSWORD;
$dbname =  DB_NAME;

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


?>