<?php
//error_reporting(0);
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
        //	echo "yes";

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

    function setMasterValue($master_id,$master_value)
    {  // start function here
        //echo "hey";
        $return_id = array();
        foreach ($master_id as $key => $id)
        {  // start loop here
            $cut_master_date =date("Y-m-d h:i:s");
            $condition_sql = "SELECT cut_complet_value FROM ".CUTTING_PLAN_PROCESS."
				WHERE genrate_plan_id='$id'";
            if ($this->mysqli->query($condition_sql)->fetch_assoc())
            {
                echo $master_value[$key];

                //$sql= "UPDATE ".CUTTING_PLAN_PROCESS." SET cut_master_value=?,cut_master_date=? WHERE genrate_plan_id='$id'";
                $plan_stmt = $this->mysqli->query("UPDATE ".CUTTING_PLAN_PROCESS." SET cut_planned_value='".$master_value[$key]."',
						cut_master_date='".$cut_master_date."' WHERE genrate_plan_id='".$id."'");
                // $plan_stmt->bind_param("isi",$master_value[$key],$cut_master_date,$id);
                // $plan_stmt->execute();
                $return_id[$key] =$plan_stmt->affected_rows;
				
								 if ($plan_stmt->errno)
				{
					echo "FAILURE!!! " . $plan_stmt->error;
				}
				else{
						$sql_g = "SELECT c.genrate_plan_id, g.plan_file_name
						FROM cutting_plan_process as c
						INNER JOIN genrate_cutting_plan as g  ON c.genrate_plan_id = g.id
						WHERE genrate_plan_id='$id'";
						$result = $this->mysqli->query($sql_g);

					
					    $row = $result->fetch_assoc();

							$array = (explode("_",$row["plan_file_name"]));
							print_r($array);
						
								$text = "function(\'\\";
								$str = $array[1];
									
								$plan =  trim($str,$text);
								
								$color = $array[2];
								$color =  trim($color);

								$thickness = $array[3];
								$thickness = strtok($thickness, '.');
								
								
								

							// Working Fine... :)
							
							/*$plan_sql = mysqli_query($this->mysqli->query,"SELECT * FROM tbl_plan WHERE plan_num='$plan' AND plan_color='$color'");
							 $stmt_plan = $this->mysqli->query($plan_sql);
							$stmt_plan->bind_param("is",$plan,$color);	
							$stmt_plan->execute(); */
							
							$query = $this->mysqli->prepare("SELECT * FROM tbl_plan WHERE plan_num='$plan' AND plan_color='$color'");
							$query->execute();
							$query->store_result();
							$rows = $query->num_rows;
							
							if ($rows > 0){
								
								//Plan n Date Formate
								
								$mm_plan = "plan_".$thickness."mm";
								$plan_date = "plan_date_".$thickness."mm";
								$date = date("d/m/Y");
								
								if($master_value[$key] != ''){

							 $sql1 = $this->mysqli->prepare("UPDATE tbl_plan SET ".$mm_plan."='".$master_value[$key]."',plan_date = '".$date."' WHERE plan_num='".$plan."' AND plan_color = '".$color."'");
							$sql1->execute();
							$sql1->execute();          
							/*$sql1 = "INSERT INTO tbl_plan
								(".$plan_date.",plan_num,".$mm_plan.",plan_color) VALUES ('$date',?,?,?)";
								$plan_stmt1  =$this->mysqli->prepare($sql1);
								$plan_stmt1->bind_param("iis",$plan,$master_value[$key],$color);
								$plan_stmt1->execute();*/
								}
							
							}
						else{
							
								//Plan n Date Formate
								if($master_value[$key] != ''){
								$mm_plan = "plan_".$thickness."mm";
								$plan_date = "plan_date_".$thickness."mm";
								$date = date("d/m/Y");
								
								$sql1 = "INSERT INTO tbl_plan
								(plan_date,plan_num,".$mm_plan.",plan_color) VALUES ('$date',?,?,?)";
								$plan_stmt1  =$this->mysqli->prepare($sql1);
								$plan_stmt1->bind_param("iis",$plan,$master_value[$key],$color);
								$plan_stmt1->execute();
								}
								
							}	
					}
				
				
                echo "$sql = ".$return_id[$key];
            }else{

                $sql= "INSERT INTO ".CUTTING_PLAN_PROCESS."
					(genrate_plan_id,cut_planned_value,cut_master_date) VALUES (?,?,?)";
                $plan_stmt  =$this->mysqli->prepare($sql);
                $plan_stmt->bind_param("iis",$id,$master_value[$key],$cut_master_date);
                $plan_stmt->execute();
                $return_id[$key] =$plan_stmt->insert_id;
				
			
            
				 if ($plan_stmt->errno)
				{
					echo "FAILURE!!! " . $plan_stmt->error;
				}
				else{
						$sql_g = "SELECT c.genrate_plan_id, g.plan_file_name
						FROM cutting_plan_process as c
						INNER JOIN genrate_cutting_plan as g  ON c.genrate_plan_id = g.id
						WHERE genrate_plan_id='$id'";
						$result = $this->mysqli->query($sql_g);

					
					    $row = $result->fetch_assoc();

							$array = (explode("_",$row["plan_file_name"]));
							print_r($array);
						
								$text = "function(\'\\";
								$str = $array[1];
									
								$plan =  trim($str,$text);
								
								$color = $array[2];
								$color =  trim($color);

								$thickness = $array[3];
								$thickness = strtok($thickness, '.');
								
								
								

							// Working Fine... :)
							
							/*$plan_sql = mysqli_query($this->mysqli->query,"SELECT * FROM tbl_plan WHERE plan_num='$plan' AND plan_color='$color'");
							 $stmt_plan = $this->mysqli->query($plan_sql);
							$stmt_plan->bind_param("is",$plan,$color);	
							$stmt_plan->execute(); */
							
							$query = $this->mysqli->prepare("SELECT * FROM tbl_plan WHERE plan_num='$plan' AND plan_color='$color'");
							$query->execute();
							$query->store_result();
							$rows = $query->num_rows;
							
							if ($rows > 0){
								
								//Plan n Date Formate
								
								$mm_plan = "plan_".$thickness."mm";
								$plan_date = "plan_date_".$thickness."mm";
								$date = date("d/m/Y");
								
								if($master_value[$key] != ''){

							 $sql1 = $this->mysqli->prepare("UPDATE tbl_plan SET ".$mm_plan."='".$master_value[$key]."',plan_date = '".$date."' WHERE plan_num='".$plan."' AND plan_color = '".$color."'");
							$sql1->execute();
							$sql1->execute();          
							/*$sql1 = "INSERT INTO tbl_plan
								(".$plan_date.",plan_num,".$mm_plan.",plan_color) VALUES ('$date',?,?,?)";
								$plan_stmt1  =$this->mysqli->prepare($sql1);
								$plan_stmt1->bind_param("iis",$plan,$master_value[$key],$color);
								$plan_stmt1->execute();*/
								}
							
							}
						else{
							
								//Plan n Date Formate
								if($master_value[$key] != ''){
								$mm_plan = "plan_".$thickness."mm";
								$plan_date = "plan_date_".$thickness."mm";
								$date = date("d/m/Y");
								
								$sql1 = "INSERT INTO tbl_plan
								(plan_date,plan_num,".$mm_plan.",plan_color) VALUES ('$date',?,?,?)";
								$plan_stmt1  =$this->mysqli->prepare($sql1);
								$plan_stmt1->bind_param("iis",$plan,$master_value[$key],$color);
								$plan_stmt1->execute();
								}
								
							}	
					}			
			}

        } // end of loop

        return $return_id;
    } // end of set master value function

// function created for getting master list 
    function get_master_file_list()
    { // start function here
        //echo "string function";
        $plan_list = array();
        $plan_tbl =array();
        $index = 0;
        $plan_stmt  =$this->mysqli->query("SELECT p_tbl.plan_num ,
				p_tbl.plan_id,p_tbl.plan_details FROM plan_tbl as p_tbl ORDER BY 
				p_tbl.plan_id DESC");
        while ($pl_row = $plan_stmt->fetch_assoc())
        {
            //$plan_tbl[$key] = $row['plan_num'];

            $get_list_sql = "SELECT gcp.id,gcp.plan_file_name
				FROM genrate_cutting_plan as gcp 
				WHERE gcp.plan_num = '".$pl_row['plan_id']."' AND plan_file_flag = '0'";

            $stmt = $this->mysqli->query($get_list_sql);
            $key = 0;
            //	echo $get_list_sql;

            // echo "SELECT gcp.id,gcp.plan_file_name
            // 	FROM genrate_cutting_plan as gcp
            // 	WHERE gcp.plan_num = '".$pl_row['plan_id']."' AND plan_file_flag = '0'";

            //$plan_list['product_info'][$key] = $pl_row['plan_details'];
            while ($row = $stmt->fetch_assoc())
            {
                if ($this->mysqli->query("SELECT * FROM cutting_plan_process WHERE genrate_plan_id = '".$row['id']."'")->fetch_assoc())
                {

                }else{
                    $plan_list[$pl_row['plan_num']]['product_info'] = $pl_row['plan_details'];
                    $plan_list[$pl_row['plan_num']][$row['id']] = $row['plan_file_name'];
                    $key++;
                }
            } // end inner of while
        } // end outer of while
        return $plan_list;
    } // end function here

    function set_pending_value($pending_id,$pending_value)
    { // function start here
        echo "id= $pending_id and value = $pending_value";
        $return_id="";
        $cut_master_date =date("Y-m-d h:i:s");
        $condition_sql = "SELECT cut_complet_value FROM ".CUTTING_PLAN_PROCESS."
			WHERE genrate_plan_id='$pending_id'";
        if ($cut_value = $this->mysqli->query($condition_sql)->fetch_assoc())
        {	
			//$pending_value = ($pending_value + $cut_value['cut_complet_value']);
            $sql = "UPDATE ".CUTTING_PLAN_PROCESS." SET cut_complet_value=?, cut_master_date=? WHERE genrate_plan_id=?";
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param('isi',$pending_value,$cut_master_date,$pending_id);
            //$stmt->execute();
			if($stmt->execute()){
								$sql_d = "SELECT c.genrate_plan_id, g.plan_file_name
						FROM cutting_plan_process as c
						INNER JOIN genrate_cutting_plan as g  ON c.genrate_plan_id = g.id
						WHERE c.genrate_plan_id=".$pending_id;
						$result12 = $this->mysqli->query($sql_d);

					
					    $row12 = $result12->fetch_assoc();

							$array = (explode("_",$row12["plan_file_name"]));
							print_r($array);
						
								$text = "function(\'\\";
								$str = $array[1];
									
								$plan =  trim($str,$text);
								
								$color = $array[2];
								$color =  trim($color);

								$thickness = $array[3];
								$thickness = strtok($thickness, '.');
								
								
								
							// Working Fine... :)
							
							/*$plan_sql = mysqli_query($this->mysqli->query,"SELECT * FROM tbl_plan WHERE plan_num='$plan' AND plan_color='$color'");
							 $stmt_plan = $this->mysqli->query($plan_sql);
							$stmt_plan->bind_param("is",$plan,$color);	
							$stmt_plan->execute(); */
							
							
								//Plan n Date Formate
								
								$mm_plan = "plan_".$thickness."mm";
								$mm_date = "plan_date_".$thickness."mm";
								//$plan_date = "plan_date_".$thickness."mm";
								$date = date("d/m/Y");
								
								

							 $sql1 = $this->mysqli->prepare("UPDATE tbl_plan SET ".$mm_date." = '".$date."' WHERE plan_num='".$plan."' AND ".$mm_plan."!='' AND plan_color = '".$color."'");
							$sql1->execute();
							$sql1->execute();          
							/*$sql1 = "INSERT INTO tbl_plan
								(".$plan_date.",plan_num,".$mm_plan.",plan_color) VALUES ('$date',?,?,?)";
								$plan_stmt1  =$this->mysqli->prepare($sql1);
								$plan_stmt1->bind_param("iis",$plan,$master_value[$key],$color);
								$plan_stmt1->execute();*/
							
						

			}
			
			
			
            if ($stmt->errno)
            {
                echo "FAILURE!!! " . $stmt->error;
            }
            else{
				$insert_date = date("Y-m-d H:i:s");
				$flag = 1;
				$sql1 = "UPDATE genrate_cutting_plan SET list_generate_date=?, list_file_flag=? WHERE id=?";
				$stmt1 = $this->mysqli->prepare($sql1);
				$stmt1->bind_param('ssi',$insert_date,$flag,$pending_id);
				$stmt1->execute();
				 
			}
				 echo "Updated {$stmt->affected_rows} rows";

            $stmt->close();
        }else{

            $sql= "INSERT INTO ".CUTTING_PLAN_PROCESS."
				(genrate_plan_id,cut_complet_value,cut_master_date) VALUES (?,?,?)";
            $plan_stmt  =$this->mysqli->prepare($sql);
            $plan_stmt->bind_param("iis",$pending_id,$pending_value,$cut_master_date);
            $plan_stmt->execute();
            $return_id =$plan_stmt->insert_id;
        }

        return $return_id;

    }  // function end here

    function set_planned_value($planned_id, $planned_value)
    { // function start here
        echo "id= $planned_id and value = $planned_value";
        $return_id="";
        $cut_master_date =date("Y-m-d h:i:s");
        $condition_sql = "SELECT cut_complet_value FROM ".CUTTING_PLAN_PROCESS."
			WHERE genrate_plan_id='$planned_id'";
        if ($this->mysqli->query($condition_sql)->fetch_assoc())
        {
            $sql = "UPDATE ".CUTTING_PLAN_PROCESS." SET cut_planned_value=?, cut_master_date=? WHERE genrate_plan_id=?";
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param('isi',$planned_value,$cut_master_date,$planned_id);
            $stmt->execute();
            if ($stmt->errno)
            {
                echo "FAILURE!!! " . $stmt->error;
            }
            else {
				
				
				echo "Updated {$stmt->affected_rows} rows";
			}

            $stmt->close();
        }else{

            $sql= "INSERT INTO ".CUTTING_PLAN_PROCESS."
				(genrate_plan_id,cut_complet_value,cut_master_date) VALUES (?,?,?)";
            $plan_stmt  =$this->mysqli->prepare($sql);
            $plan_stmt->bind_param("iis",$planned_id,$planned_value,$cut_master_date);
            $plan_stmt->execute();
            $return_id =$plan_stmt->insert_id;
        }

        return $return_id;

    }
    // get cutting file lidt details
    function get_cutting_list_detail()
    {  // function start here
        $plan_tbl =array();
        $index=0;

        global $pending_list, $complete_list , $master_list,$pending_list_td,$complete_list_td;

        $pending_list="<tr class=\"product_list_table\">
        <td>Plan #</td>
		<td>Pending File List</td>
		<td>Planned</td>
		<td>Values</td> 
		</tr> ";
        $complete_list = "<tr class=\"product_list_table\">
        <td>Plan #</td>
		<td>Completed File List</td>
		<td>Planned</td>
		<td>Values</td> 
		<td>Difference</td> 
		</tr> ";
        $master_list = "<tr class=\"product_list_table\">
        <td>Plan #</td>
		<td>Completed File List</td>
		<td>Planned</td>
		<td>Values</td> 
		<td>Difference</td> 
		</tr> ";
        $plan_stmt = $this->mysqli->query("SELECT gcp.id, gcp.plan_file_name, pt.plan_num as plnum, cpp.cut_planned_value, cpp.cut_pending_value,cpp.cut_complet_value," .
            "(" .
            "SELECT COUNT(cplp.id) " .
            "FROM cutting_plan_process cplp " .
            "INNER JOIN genrate_cutting_plan AS gctp ON gctp.id=cplp.genrate_plan_id " .
            "INNER JOIN plan_tbl AS ptt ON ptt.plan_id=gctp.plan_num WHERE ptt.plan_id=pt.plan_id AND cplp.cut_planned_value != 0 " .
            "AND cplp.cut_complet_value =0" .
            ") AS count_pending " .
            "FROM cutting_plan_process cpp " .
            "LEFT JOIN genrate_cutting_plan AS gcp ON gcp.id=cpp.genrate_plan_id " .
            "LEFT JOIN plan_tbl AS pt ON pt.plan_id=gcp.plan_num " .
            "WHERE cpp.cut_planned_value != 0 AND cpp.cut_complet_value = 0 " .
            "ORDER BY gcp.id DESC");
        $plan_number_text = "";
        while ($pl_row = $plan_stmt->fetch_assoc())
        {   
			
			/*	//start while loop here
				$plan_tbl[$key] = $row['plan_num'];

			if ($this->mysqli->query("SELECT * FROM cutting_plan_process WHERE genrate_plan_id = '".$pl_row['id']."' AND cut_complet_value = cut_planned_value")->fetch_assoc())
			{
	
			}else{
				$plan_tbl['pending_list'][$index]['id'] = $pl_row['id'];
				$plan_tbl['pending_list'][$index]['plan_file_name'] = $pl_row['plan_file_name'];
				$index++;*/
				
				
            $pending_list_td .= "<tr id=\"tr_".$pl_row['id']."\">";
            if($plan_number_text != $pl_row['plnum']) {
                $plan_number_text = $pl_row['plnum'];
                $pending_list_td .= "<td rowspan='" . $pl_row['count_pending'] . "'>" . $pl_row['plnum'] . "</td>";
            }
			$cut_planned_value = $pl_row['cut_planned_value'];
			$cut_complet_value = $pl_row['cut_complet_value'];
			
            $pending_list_td .= "<td id=\"td_pending_value_".$pl_row['id']."\" >".$pl_row['plan_file_name']."</td>";
            $pending_list_td .= "<td><strong>" .$cut_planned_value . "</strong></td>";
            $pending_list_td .= "<td>
				<input type=\"text\" class=\"file_list_input myform\" onchange=\"addPendingValue('".$pl_row['id']."');\" 
				id=\"pending_value_".$pl_row['id']."\" value=\" \" maxlength=\"3\" >
				</td></tr>";
//            }
			
        } // end outer of while
		
        $get_list_sql = "SELECT gcp.plan_file_name ,cpp.genrate_plan_id,cpp.cut_complet_value,cpp.cut_planned_value,cpp.cut_pending_value,cpp.cut_master_date,
		cpp.cut_complet_date, pt.plan_num AS plnum, (SELECT COUNT(gctp.id) FROM genrate_cutting_plan AS gctp INNER JOIN cutting_plan_process AS cpp ON cpp.genrate_plan_id=gctp.id WHERE gctp.plan_num=gcp.plan_num AND cpp.cut_planned_value != 0 AND cpp.cut_complet_value != 0) AS count_not_pending_plan FROM cutting_plan_process AS cpp JOIN genrate_cutting_plan AS gcp
		ON gcp.id = cpp.genrate_plan_id JOIN plan_tbl AS pt ON pt.plan_id=gcp.plan_num WHERE cpp.cut_planned_value != 0 AND cpp.cut_complet_value != 0 ORDER BY gcp.id DESC";
        $stmt = $this->mysqli->query($get_list_sql);
        $key = 0;
        $plan_number_text = "";
        while($com_row = $stmt->fetch_assoc())
        {
            // $plan_tbl['completed_list'][$key]['genrate_plan_id'] = $com_row['genrate_plan_id'];
            // $plan_tbl['completed_list'][$key]['plan_file_name'] = $com_row['plan_file_name'];
            // $plan_tbl['completed_list'][$key]['cut_complet_value'] = $com_row['cut_complet_value'];
            // //$plan_tbl['completed_list'][$key]['cut_pending_value'] = $com_row['cut_pending_value'];
            // $plan_tbl['completed_list'][$key]['cut_master_date'] = $com_row['cut_master_date'];
            // //$plan_tbl['completed_list'][$key]['cut_complet_date'] = $com_row['cut_complet_date'];
            // $key++;

            $complete_list_td .= "<tr>";

            if($plan_number_text != $com_row['plnum']) {
                $plan_number_text = $com_row['plnum'];
                $complete_list_td .= "<td rowspan='" . $com_row['count_not_pending_plan'] . "'>" . $com_row['plnum'] . "</td>";
            }

            $complete_list_td .= "<td>".$com_row['plan_file_name']."</td>";
            $complete_list_td .= "<td><strong>" . $com_row['cut_planned_value'] . "</strong></td>";
            $complete_list_td .= "<td>
			<input type=\"text\" class=\"file_list_input\" readonly=\"true\" id=\"pending_value_".$com_row['genrate_plan_id']."\"
			value=\" ".$com_row['cut_complet_value']."\" >
			</td>";
            $complete_list_td .= "<td>
			<input type=\"text\" class=\"file_list_input\" readonly=\"true\" id=\"pending_value_".$com_row['genrate_plan_id']."\"
			value=\" ".($com_row['cut_planned_value']-$com_row['cut_complet_value'])."\" >
			</td></tr>";
			
			
			
        } 	
		//end inner of while
        $pending_list = $pending_list.$pending_list_td;
        $complete_list = $complete_list.$complete_list_td;
        $master_list =$master_list.$complete_list_td.$pending_list_td;
        $data['data'][] =  array('pending_list' =>$pending_list,'complete_list'=>$complete_list,'master_list'=>$master_list);
        echo json_encode($data);
        $this->mysqli->close();
        //return $plan_tbl ;
    }  
	
// function end here
} // end of class here
