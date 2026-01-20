<?php
//include_once('../conn.php');
//require "notorm/NotORM.php";
//ini_set('display_errors', 'on');
error_reporting(0);
/**
 *
 */


class dbHandler
{
    public $mysqli;
    public $db ="";
    function __construct()
    {
        include_once('../conn.php');
        require "notorm/NotORM.php";
        /* $db= new DbConnect();
         $this->mysqli=$db->getDbConnection();

         if ($this->mysqli->connect_errno) {
             echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
             $this->mysqli->connect_error;
         }*/
        $dsn = "mysql:dbname=".DB_NAME.";host=".HOST_NAME;
        $username = USER_NAME;
        $password = PASSWORD;
        $pdo = new PDO($dsn, $username, $password);
        $this->db = new NotORM($pdo);


    }

    function hishow()
    {

        foreach ($this->db->genrate_cutting_plan() as $application)
        { // get all applications ordered by title

            print_r($application);

        }
    }

    function insert_plan($plan_file_name,$plan_num , $product_info)
    {
        //print_r($product_info);
        //echo "product_info function == " . $product_info  ."  end";

        $insert_date = date("Y-m-d H:i:s");

        $app = $this->db->plan_tbl()->insert(array(
            "plan_num" => $plan_num ,
            "plan_details" => json_encode($product_info),
            "plan_date" => date('d-m-Y'),
        ));

        //$insert_id = $this->db->$plan_tbl()->insert_id();


        foreach ($plan_file_name as $key => $value)
        {
            $application = $this->db->genrate_cutting_plan()->insert(array(
                "plan_num" => $app , // omit or null for auto_increment
                "plan_file_name" => $value['filename'],
                "plan_genrate_date" => $insert_date,
                "plan_file_flag" => '0',
            ));
        } // end of  loop
    }

    function get_genrate_plan() {
        $genrate_table = array();

        foreach ($this->db->genrate_cutting_plan() as $key =>$application) { // get all applications
            echo $application['plan_id'];
            $genrate_table['plan_id'][$key] = $application['plan_id'];
            $genrate_table['plan_num'][$key] = $application['plan_num'];
            $genrate_table['plan_file_name'][$key] = $application['plan_file_name'];
            $genrate_table['plan_genrate_date'][$key] = $application['plan_genrate_date'];
        }
        return $genrate_table;
    }





} // end of class here








/*class Foo { 
    public $aMemberVar = 'aMemberVar Member Variable'; 
    public $aFuncName = 'aMemberFunc'; 
    public $conn = "";
    function __construct(){
     $aFuncName = "hi";	
     $this->conn="hello ";
    }
    
    function aMemberFunc() { 
        print 'Inside `aMemberFunc()`';
        return $this->conn;


    } 

	function getVarName() 
	{ return $this->aFuncName.'aMemberVar'; } 


} */


?>