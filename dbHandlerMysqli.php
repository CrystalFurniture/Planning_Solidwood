<?php

/**
 *
 */
class dbHandlerMysqli
{
    public $mysqli;
    public $db ="";
    function __construct()
    {
        include_once('conn.php');
error_reporting(E_ALL);
        //	require "notorm/NotORM.php";
        $db= new DbConnect();
        $this->mysqli=$db->getDbConnection();

        if ($this->mysqli->connect_errno) {
            echo "Failed to connect to MySQL: (" . $this->mysqli->connect_errno . ") " .
                $this->mysqli->connect_error;
        }
    }

    function getPlanList()
    {
        $plan_list = array();
        $plan_tbl =array();
        $index = 0;
		
	            // CONVERT(SUBSTRING_INDEX(p_tbl.plan_num,'-',-1),UNSIGNED INTEGER) AS plan_num
			$query = "SELECT p_tbl.plan_num , p_tbl.plan_id, p_tbl.plan_details, gcp.id,gcp.plan_file_name FROM plan_tbl as p_tbl
					INNER JOIN genrate_cutting_plan as gcp ON gcp.plan_num=p_tbl.plan_id 
					WHERE  gcp.status = 'new' AND plan_file_flag = '0' AND gcp.plan_genrate_date >= (NOW() - INTERVAL 90 day ) AND p_tbl.plan_num LIKE '%plan%' ORDER BY 
				CONVERT(SUBSTRING_INDEX(p_tbl.plan_num,'#',-1),UNSIGNED INTEGER) DESC";

            $stmt = $this->mysqli->query($query);
            $key = 0;

            while ($row = $stmt->fetch_assoc())
            {
                $plan_list[$row['plan_num']]['product_info'] = $row['plan_details'];
                $plan_list[$row['plan_num']][$row['id']] = $row['plan_file_name'];


                $key++;
            }
        return $plan_list ;
    }



    // start here get_liiting_list()
    function get_lipping_list()
    {
        $plan_list = array();
        $index = 0;

		
				
		$sql ="SELECT p_tbl.plan_num , p_tbl.plan_id, p_tbl.plan_details,  gcp.id,gcp.plan_file_name FROM plan_tbl as p_tbl
					INNER JOIN genrate_cutting_plan as gcp ON gcp.plan_num=p_tbl.plan_id 
					WHERE gcp.plan_file_flag = '1' AND gcp.list_file_flag = '1' AND gcp.lipping_plan_flag = '0' ORDER BY production_date DESC" ;

            $stmt = $this->mysqli->query($sql);
            $key = 0;
            while ($row = $stmt->fetch_assoc())
            {

                $plan_list[$row['plan_num']]['product_info'] = $row['plan_details'];
                $plan_list[$row['plan_num']][$key] = $row['plan_file_name'];
                $key++;

            } // end inner of while


        return $plan_list ;

    } // end here of get_litting_list()

    // get the cnc list


    function get_cnc_list()
    {

        $plan_list = array();

        $index = 0;
            //$plan_tbl[$key] = $row['plan_num'];
            $sql ="SELECT p_tbl.plan_num, p_tbl.plan_details , p_tbl.plan_id,gcp.plan_file_name FROM plan_tbl as p_tbl
					INNER JOIN genrate_cutting_plan as gcp ON gcp.plan_num=p_tbl.plan_id 
					WHERE gcp.plan_file_flag = '1' AND gcp.lipping_plan_flag = '1' AND gcp.cnc_plan_flag = '0' ORDER BY production_date DESC" ;

            $stmt = $this->mysqli->query($sql);
            $key = 0;
            while ($row = $stmt->fetch_assoc())
            {
                $plan_list[$row['plan_num']]['product_info'] = $row['plan_details'];
                $plan_list[$row['plan_num']][$key] = $row['plan_file_name'];
                $key++;

                /* $plan_list[$row['plan_num']][$key] = $row['plan_file_name'];
                $key++; */

            } // end inner of while


        return $plan_list;
    }

    function getorder_list()
    {
        $sql = "SELECT pnt.party_name,pnt.address,sot.order_num,sot.ord_date,sot.order_id
		FROM party_name_tbl as pnt INNER JOIN sale_order_tbl as sot ON 
		pnt.party_id = sot.party_id";
        $order_list = array();
        $index = 0 ;

        $flag = "";

        $plan_list = $this->mysqli->query($sql);
        while($row=$plan_list->fetch_assoc())
        {
            $order_list[$row['party_name']][$index]['address'] = $row['address'];
            $order_list[$row['party_name']][$index]['order_id'] = $row['order_id'];
            $order_list[$row['party_name']][$index]['order_num'] = $row['order_num'];
            $order_list[$row['party_name']][$index]['ord_date'] = $row['ord_date'];

            $index++;
        }

        $plan_list->close();

        return json_encode($order_list);
    }



    function get_all_plan_list()
    {
        $sql= "SELECT gcp.id,pltb.plan_id,pltb.plan_num,gcp.plan_file_name,gcp.plan_genrate_date,
		gcp.production_date,gcp.lipping_production_date,gcp.cnc_production_date 
		FROM plan_tbl as pltb INNER JOIN genrate_cutting_plan as gcp 
		ON pltb.plan_id = gcp.plan_num ORDER BY gcp.id DESC";

        $getrow = array();
        $index = 0;
        $plan_list = $this->mysqli->query($sql);

        while ( $rowspan = $plan_list->fetch_assoc())
        {
            $getrow['plan_id'][$index] = $rowspan['id'] ;
            $getrow['plan_num_id'][$index] = $rowspan['plan_id'] ;
            $getrow['plan_num'][$index] = $rowspan['plan_num'];
            $getrow['plan_file_name'][$index] = $rowspan['plan_file_name'] ;
            $getrow['plan_genrate_date'][$index] = $rowspan['plan_genrate_date'];
            $getrow['production_date'][$index] = $rowspan['production_date'];
            $getrow['lipping_production_date'][$index] = $rowspan['lipping_production_date'];
            $getrow['cnc_production_date'][$index] = $rowspan['cnc_production_date'];
            $index++;
        }

        return $getrow;
    }

    function get_party()
    {
        $plan_list = array();
        $index = 0;

		
				
		$sql ="SELECT * from plan_tbl" ;

            $stmt = $this->mysqli->query($sql);
            $key = 0;
            while ($row = $stmt->fetch_assoc())
            {

                $party[$row['plan_details']][$key]= $row['plan_details']. "</br>";
               
                $key++;

            } // end inner of while


        return $party ;

    } // end here of get_litting_list()

	    function get_plan_list()
    {
        $plan_list = array();
        $index = 0;

		
				
		$sql ="SELECT p_tbl.plan_num , p_tbl.plan_id, p_tbl.plan_details, gcp.plan_file_name FROM plan_tbl as p_tbl
					INNER JOIN genrate_cutting_plan as gcp ON gcp.plan_num=p_tbl.plan_id 
					 ORDER BY production_date DESC" ;

            $stmt = $this->mysqli->query($sql);
            $key = 0;
            while ($row = $stmt->fetch_assoc())
            {

                $plan_list[$row['plan_num']]['product_info'] = $row['plan_details'];
                $plan_list[$row['plan_num']][$key] = $row['plan_file_name'];
                $key++;

            } // end inner of while


        return $plan_list ;

    } // end here of get_litting_list()

    // get the cnc list

    // get the cnc list
} // end of class here
