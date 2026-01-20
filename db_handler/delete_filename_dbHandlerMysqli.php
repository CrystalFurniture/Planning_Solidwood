<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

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
            echo "Failed to connect to MySQL: (" . $this->mysqli->connect_errno . ") " .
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

        $plan_stmt  = $this->mysqli->query("UPDATE genrate_cutting_plan SET plan_file_flag = 1,
				production_date = '".$insert_date."' WHERE plan_file_name LIKE '%$plan_file_name%'");
        //	$affected_rows = $plan_stmt->affected_rows;
//        $plan_stmt->close();

        return $plan_stmt;
    } // end of setPlanFile_binding_list Function

 
    function setListFile_binding_list($plan_file_name){


        $plan_list = array();
        $plan_tbl =array();

        $index = 0;
        $insert_date = date("Y-m-d H:i:s");

        $plan_stmt  = $this->mysqli->query("UPDATE genrate_cutting_plan SET list_file_flag = 1,
				list_generate_date = '".$insert_date."' WHERE plan_file_name LIKE '%$plan_file_name%'");
        //	$affected_rows = $plan_stmt->affected_rows;
//        $plan_stmt->close();

        return $plan_stmt;
    } // end of setPlanFile_binding_list Function

 

 function getPlanFile_list() {

        $plan_list = array();
        $production_date = array();

        $today =  date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime($today . " - 3 day"));

        $sql = "SELECT gcp.plan_file_name, gcp.production_date FROM genrate_cutting_plan AS gcp
			WHERE plan_file_flag =  '1' AND gcp.production_date BETWEEN  '$yesterday' AND  '$today'
			LIMIT 0 , 30";

        $old_sql ="SELECT plan_file_name, production_date FROM
				genrate_cutting_plan WHERE plan_file_flag = '1' AND plan_genrate_date >= (NOW() - INTERVAL 3 MONTH) ORDER BY production_date DESC";

        $plan_stmt = $this->mysqli->query($old_sql);
        $key = 0;

        while ($plan_row = $plan_stmt->fetch_assoc())
        {
            $plan_list[$key] = $plan_row['plan_file_name'];
            $production_date[$key] = $plan_row['production_date'];
            $key++;
        }

        $ret['plan_list'][] = $plan_list;
        $ret['production_date'][] = $production_date;

        $plan_stmt->close();

        return $ret;

    }


    function update_lipping_file($plan_file_name)
    {

        $insert_date = date("Y-m-d H:i:s");

        $plan_stmt  =$this->mysqli->query("UPDATE genrate_cutting_plan SET lipping_plan_flag = '1',
				lipping_production_date = '".$insert_date."' WHERE plan_file_name LIKE '%$plan_file_name%'");
        //	$affected_rows = $plan_stmt->affected_rows;
        $plan_stmt->close();

        return $plan_stmt ;

    }// end of function



    function update_cnc_file($plan_file_name)
    {

        $insert_date = date("Y-m-d H:i:s");

        $plan_stmt  =$this->mysqli->query("UPDATE genrate_cutting_plan SET cnc_plan_flag = '1',
				cnc_production_date = '".$insert_date."', status='done' WHERE plan_file_name LIKE '%$plan_file_name%'");

        $rows = $this->mysqli->affected_rows;

        $plan_stmt->close();
        echo "test".$rows;
        return $rows ;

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


    function get_cnc_file_list(){
        $plan_list = array();
        $production_date = array();

        $plan_stmt = $this->mysqli->query("SELECT gcp.plan_file_name,gcp.cnc_production_date FROM
				genrate_cutting_plan as gcp WHERE cnc_plan_flag = '1' ORDER BY gcp.cnc_production_date DESC");
        $key = 0 ;
        while ($plan_row = $plan_stmt->fetch_assoc())
        {
            $plan_list[$key] = $plan_row['plan_file_name'];
            $production_date[$key] = $plan_row['cnc_production_date'];
            $key++;
        }
        $ret['plan_list'][]=$plan_list;
        $ret['production_date'][]=$production_date;

        $plan_stmt->close();

        return $ret;
    }






} // end of class here



?>