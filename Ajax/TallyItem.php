<?php
include_once '../conn.php';
$conn = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);
 
 // Create connection
try{
   $conn = new PDO("mysql:host=".HOST_NAME.";dbname=".DB_NAME,USER_NAME,PASSWORD);
   $conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
   die('Unable to connect with the database');
}
 
error_reporting(E_ALL);
// Number of records fetch
$numberofrecords = 250;


if(!isset($_POST['searchTerm'])){

	// Fetch records
	$stmt = $conn->prepare("SELECT * FROM tallyitem ORDER BY ItemName LIMIT :limit");
	$stmt->bindValue(':limit', (int)$numberofrecords, PDO::PARAM_INT);
	$stmt->execute();
	$usersList = $stmt->fetchAll();

}else{

	$search =  preg_replace("/[^a-z0-9A-Z]/i", "", $_POST['searchTerm']);
	
	if($search != ''){
		$searchQuery = " and (REPLACE(ItemName, ' ', '') like '%".$search."%' or 
		
		REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE
                (ItemName, ' ', ''),  '/', ''), '.', ''), '\"', ''),  '\'',''), '.', ''), '+', ''), '-', '') like '".$search."%' 
		) ";
}

	

	// Fetch records
	$stmt = $conn->prepare("SELECT * FROM tallyitem Where 1  ".$searchQuery. " ORDER BY ItemName ASC  LIMIT 0,250");
	/* $stmt->bindValue(':name', '%'.$search.'%', PDO::PARAM_STR);
	$stmt->bindValue(':limit', (int)$numberofrecords, PDO::PARAM_INT); */
	$stmt->execute();
	$usersList = $stmt->fetchAll();

}
	
$response = array();

// Read Data
foreach($usersList as $user){
	$response[] = array(
		"id" => trim($user['ItemName']),
		"text" => trim($user['ItemName'])
	);
}

echo json_encode($response);
exit();


