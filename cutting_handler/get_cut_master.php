<?php
//error_reporting(0);
/**
 *
 */
 ini_set('max_execution_time', 300); 
class dbHandlerMysqli
{
    public $mysqli;
    public $db ="";
    function __construct()
    {
        include_once('conn.php');
        //	include '/../conn.php';
        //	require "notorm/NotORM.php";
        $db= new DbConnect();
        $this->mysqli=$db->getDbConnection();
        if ($this->mysqli->connect_errno) {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
                $this->mysqli->connect_error;
        }
        
    }   

    function setMasterValue($master_id,$master_value)
    {  // start function here
        echo "hey";
       
    } // end of set master value function
// function created for getting master list 
    function get_master_file_list()
    { // start function here
        //echo "string function";
        $plan_list = array();
        $plan_tbl =array();
        $complet_plan_list = array();
        $index = 0;
        
            //$plan_tbl[$key] = $row['plan_num'];

            $get_list_sql = "SELECT p_tbl.plan_num ,
				p_tbl.plan_id,p_tbl.plan_details, gcp.id,gcp.plan_file_name
				FROM genrate_cutting_plan as gcp Inner Join plan_tbl as p_tbl ON gcp.plan_num = p_tbl.plan_id
				WHERE  plan_file_flag = '1' AND list_file_flag != '1' Order by gcp.plan_num desc";
            $stmt = $this->mysqli->query($get_list_sql);
            $key = 0;
            
            while ($row = $stmt->fetch_assoc())
            {
                // checking if the complete plan exists or not
                $cutting_plan_sql = "SELECT * FROM cutting_plan_process WHERE genrate_plan_id = '".$row['id']."' AND cut_planned_value !=0";
                if ($this->mysqli->query($cutting_plan_sql)->fetch_assoc())
                {
                    $stmt_row = $this->mysqli->query($cutting_plan_sql);
                    if ($row_val = $stmt_row->fetch_assoc())
                    {
                        $complet_plan_list[$row['plan_num']]['product_info'] = $pl_row['plan_details'];
                        $complet_plan_list[$row['plan_num']][$row['id']] = $row['plan_file_name'];
                        $complet_plan_list[$row['plan_num']][$row['id'].'val'] = $row_val['cut_planned_value'];
                        $key++;
                    }
                }else{
                    $plan_list[$row['plan_num']]['product_info'] = $row['plan_details'];
                    $plan_list[$row['plan_num']][$row['id']] = $row['plan_file_name'];
                    $key++;
                }
            } // end inner of while
         // end outer of while

        //$plan_list=$complet_plan_list;
        $plan_list['complet'] = $complet_plan_list; // Complete list
        return $plan_list ;
    } // end function here
} // end of class here
