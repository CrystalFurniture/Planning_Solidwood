<?php
//generate DB backup
backupDatabaseTables('localhost','root','','new_csv');

/**
 * @function	backupDatabaseTables
 * @author		CodexWorld
 * @link		http://www.codexworld.com
 * @usage		Backup database tables and save in SQL file
 */
function backupDatabaseTables($dbHost,$dbUsername,$dbPassword,$dbName,$tables = '*'){
	$return = '';
    //connect & select the database
    $db = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);
	
	$tables = "plan_tbl, tbl_assign, tbl_assign_plan, tbl_revise, tbl_revise_plan, revise_plan, tbl_plant, users";
    
	//get all of the tables
	if($tables == '*'){
		$tables = array();
		$result = $db->query("SHOW TABLES");
		while($row = $result->fetch_row()){
			$tables[] = $row[0];
		}
	}else{
		$tables = is_array($tables)?$tables:explode(',',$tables);
	}
    
	//loop through the tables
	foreach($tables as $table){
		$result = $db->query("SELECT * FROM $table");
		$numColumns = $result->field_count;
		
		$return .= "DROP TABLE $table;";
        
        $result2 = $db->query("SHOW CREATE TABLE $table");
        $row2 = $result2->fetch_row();
        
		$return .= "\n\n".$row2[1].";\n\n";
		
		for($i = 0; $i < $numColumns; $i++){
			while($row = $result->fetch_row()){
				$return .= "INSERT INTO $table VALUES(";
				for($j=0; $j < $numColumns; $j++){
					$row[$j] = addslashes($row[$j]);
					$row[$j] = ereg_replace("\n","\\n",$row[$j]);
					if (isset($row[$j])) { $return .= '"'.$row[$j].'"' ; } else { $return .= '""'; }
					if ($j < ($numColumns-1)) { $return.= ','; }
				}
				$return .= ");\n";
			}
		}
		$return .= "\n\n\n";
	}
	$date = date("d-m-Y");
	//save file
	$handle = fopen("backup/".'db-backup.sql','w+');
	fwrite($handle,$return);
	fclose($handle);
}