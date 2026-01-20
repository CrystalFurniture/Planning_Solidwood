<?php 

error_reporting(0);
/**
* 
*/


class dbHandlerMysqli 
{
	public $mysqli;
	public $db ="";
	function __construct()
	{
		include_once('../conn.php');
	//	require "notorm/NotORM.php";
                $db= new DbConnect();
                $this->mysqli=$db->getDbConnection();
            
                if ($this->mysqli->connect_errno) {
                    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
                    $this->mysqli->connect_error;
                }
               /* $dsn = "mysql:dbname=".DB_NAME.";host=".HOST_NAME;
				$username = USER_NAME;
				$password = PASSWORD;
				$pdo = new PDO($dsn, $username, $password);
				$this->db = new NotORM($pdo);
*/
				
		}   //end of constructor
		
		function setPlanFile_binding_list($plan_file_name){


			$plan_list = array();
			$plan_tbl =array(); 
			
			$index = 0;
			$insert_date = date("Y-m-d H:i:s");

			$plan_stmt  =$this->mysqli->query("UPDATE genrate_cutting_plan SET plan_file_flag = '1',
				production_date = '".$insert_date."' WHERE plan_file_name LIKE '%$plan_file_name%'");
		//	$affected_rows = $plan_stmt->affected_rows;
			$plan_stmt->close(); 
			
			return $plan_stmt ;
	} // end of setPlanFile_binding_list Function 

		function getPlanFile_list(){

			$plan_list = array();
			$production_date = array();

			$plan_stmt = $this->mysqli->query("SELECT gcp.plan_file_name,gcp.production_date FROM 
				genrate_cutting_plan as gcp WHERE plan_file_flag = '1' ORDER BY gcp.production_date DESC");
			$key = 0 ; 
			while ($plan_row = $plan_stmt->fetch_assoc())
			{
			$plan_list[$key] = $plan_row['plan_file_name'];
			$production_date[$key] = $plan_row['production_date'];	
			$key++;
			}
			 $ret['plan_list'][]=$plan_list;
			 $ret['production_date'][]=$production_date;

			 $plan_stmt->close();

			 return $ret;

		}// end of getPlanFile_list() function






		 function update_lipping_file($plan_file_name)
		 {

		 	$insert_date = date("Y-m-d H:i:s");

			$plan_stmt  =$this->mysqli->query("UPDATE genrate_cutting_plan SET lipping_plan_flag = '1',
				lipping_production_date = '".$insert_date."' WHERE plan_file_name LIKE '%$plan_file_name%'");
		//	$affected_rows = $plan_stmt->affected_rows;
			$plan_stmt->close(); 
			
			return $plan_stmt ;

		 }// end of function



		 function get_lipping_File_list(){

			$plan_list = array();
			$production_date = array();

			$plan_stmt = $this->mysqli->query("SELECT gcp.plan_file_name,gcp.lipping_production_date FROM 
				genrate_cutting_plan as gcp WHERE lipping_plan_flag = '1' ORDER BY gcp.lipping_production_date DESC");
			$key = 0 ; 
			while ($plan_row = $plan_stmt->fetch_assoc())
			{
			$plan_list[$key] = $plan_row['plan_file_name'];
			$production_date[$key] = $plan_row['lipping_production_date'];	
			$key++;
			}
			 $ret['plan_list'][]=$plan_list;
			 $ret['production_date'][]=$production_date;

			 $plan_stmt->close();

			 return $ret;

		}// end of get_lipping_File_list() function






	} // end of class here



 ?>