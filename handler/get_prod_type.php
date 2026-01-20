<?php
ini_set('display_errors', 'on');
error_reporting(E_ALL);
session_start();
set_time_limit(0);
include_once('../conn.php');
include_once('../connPHP.php');


$db= new DbConnect();
$mysqli=$db->getDbConnection();

//$cust_id=1;
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
        $mysqli->connect_error;
}

global $genrate_num;

$prod_id= $_POST['prod_id'];
$qty= $_POST['qty'];
$product_info = $_POST['product_info'];

//  $genrate_num = $_POST['genrate_num'];


/* genrate order num*/

$fp = fopen('count.txt', 'c+');
flock($fp, LOCK_EX);

$count = (int)fread($fp, filesize('count.txt'));
ftruncate($fp, 0);
fseek($fp, 0);
fwrite($fp, $count + 1);

flock($fp, LOCK_UN);
fclose($fp);
$variable_from_file = (int)file_get_contents('count.txt');
//echo $variable_from_file;

/* end here   */
$genrate = (int)file_get_contents('count.txt');
$genrate_num = $genrate."_";

//echo "genrate_php = ". $genrate_num;
// print_r($prod_id);

//  echo "count = " .count($prod_id);

// print_r($qty);


$prod_color = array();
$created_file = array();

$new_index = 0;
$created_file_index = 0;
$update_flag = 0;


ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
date_default_timezone_set('Asia/Kolkata');

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

/** Include PHPExcel */
require_once '../Classes/PHPExcel.php';
require_once '../Classes/PHPExcel/IOFactory.php';

$objPHPExcel = new PHPExcel();
$objPHPExcel->getProperties()->setCreator("Tacktile System")
    ->setLastModifiedBy("Tacksys")
    ->setTitle("PHPExcel Test Document")
    ->setSubject("PHPExcel xls")
    ->setDescription("Test document for PHPExcel, generated using PHP classes.")
    ->setKeywords("office PHPExcel php")
    ->setCategory("Test result file");
//echo date('H:i:s') , " Add some data" , EOL;
$objPHPExcel->setActiveSheetIndex(0)

    ->setCellValue('A1', 'Part #')
    ->setCellValue('B1', 'Description')
    ->setCellValue('C1', 'Copies')
    ->setCellValue('D1', 'Thick')
    ->setCellValue('E1', 'Width')
    ->setCellValue('F1', 'Length')
    ->setCellValue('G1', 'Material Type')
    ->setCellValue('H1', 'Can Rotate')
    ->setCellValue('I1', 'Banding')
    ->setCellValue('J1', 'Cutting')
    ->setCellValue('K1', 'Edge Binding')
    ->setCellValue('L1', 'CNC');
	
// Miscellaneous glyphs, UTF-8
$obj_biese_Excel = new PHPExcel();
$obj_biese_Excel->getProperties()->setCreator("Tacktile System")
    ->setLastModifiedBy("Tacksys")
    ->setTitle("PHPExcel Test Document")
    ->setSubject("PHPExcel xls")
    ->setDescription("Test document for PHPExcel, generated using PHP classes.")
    ->setKeywords("office PHPExcel php")
    ->setCategory("Test result file");
$obj_biese_Excel->setActiveSheetIndex(0)


    ->setCellValue('A1', 'Part #')
    ->setCellValue('B1', 'Length')
    ->setCellValue('C1', 'Width')
    ->setCellValue('D1', 'Copies')
    ->setCellValue('E1', 'Can Rotate')
    ->setCellValue('F1', 'Description')
    ->setCellValue('G1', 'Banding')
    ->setCellValue('H1', 'Cutting')
    ->setCellValue('I1', 'Edge Binding')
    ->setCellValue('J1', 'CNC');

$index = 2;
$flag = 0;

global $i ;
$i = 0 ;
global $temp_name;

foreach ($prod_id as $i => $value)
{
		$ProdName = $mysqli -> real_escape_string($prod_id[$i]);
    $query="SELECT * FROM product_name WHERE prod_name = '$ProdName'";
    $smt1=$mysqli->query($query);
	
	if($smt1->num_rows == 1){
		$product_name = $smt1->fetch_object();
	}else{
		$query="SELECT * FROM product_name WHERE prod_name = 'As Per'";
		$smt1=$mysqli->query($query);
		$product_name = $smt1->fetch_object();
	}


    $sql = "SELECT * FROM product_details WHERE  (prod_material_type = 'Sheet Good' OR   prod_material_type = 'Painting') AND prod_detail_id = '".$product_name->prod_id."' ";
    $smt= $mysqli->query($sql);

    while($row1 = $smt->fetch_object())
    {

        $rotate ="no" ;
        if($row1->prod_can_rotate == 0) {
            $rotate ="yes";
        }
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A'.$index, $index-1)
            ->setCellValue('B'.$index, $row1->prod_description)
            ->setCellValue('C'.$index, $row1->prod_copies * $qty[$i])
            ->setCellValue('D'.$index, $row1->prod_thick)
            ->setCellValue('E'.$index, $row1->prod_width)
            ->setCellValue('F'.$index, $row1->prod_length)
            ->setCellValue('G'.$index, $row1->prod_material_name)
            ->setCellValue('H'.$index, $rotate)
            ->setCellValue('I'.$index, $row1->prod_banding);


        $obj_biese_Excel->setActiveSheetIndex(0)
            ->setCellValue('A'.$index, $index-1)
            ->setCellValue('B'.$index, $row1->prod_length)
            ->setCellValue('C'.$index, $row1->prod_width)
            ->setCellValue('D'.$index, $row1->prod_copies * $qty[$i])
            /*->setCellValue('D'.$index, $row1->prod_can_rotate)*/
            ->setCellValue('E'.$index, $rotate)
            ->setCellValue('F'.$index, $row1->prod_description)
            ->setCellValue('G'.$index, $row1->prod_banding);
        $index++;
        
/*         if ($flag == 0)
        {
            $temp_name = $prod_id[$i];
            create_new_xls($row1->prod_detail_id,$row1->prod_colour,$row1->prod_thick,$qty[$i],$genrate_num);
            create_Biese_Format($row1->prod_detail_id,$row1->prod_colour,$row1->prod_thick,$qty[$i],$genrate_num);

            array_push($created_file,$genrate_num.$row1->prod_colour ."_". $row1->prod_thick."H");
            array_push($created_file,$genrate_num.$row1->prod_colour ."_". $row1->prod_thick."B");

            $flag = 1;
        }
 */
        if (!in_array($genrate_num.$row1->prod_colour."_".$row1->prod_thick."H", $created_file))
        {
            create_new_xls($row1->prod_detail_id,$row1->prod_colour,$row1->prod_thick,$qty[$i],$genrate_num);
            create_Biese_Format($row1->prod_detail_id,$row1->prod_colour,$row1->prod_thick,$qty[$i],$genrate_num);

            array_push($created_file,$genrate_num.$row1->prod_colour ."_". $row1->prod_thick."H");
            array_push($created_file,$genrate_num.$row1->prod_colour ."_". $row1->prod_thick."B");


        }
		
 		else{

/* 				$filetype_H = PHPExcel_IOFactory::identify("../xls_files/".$genrate_num.$row1->prod_colour."_".$row1->prod_thick."H.xls");
				$objReader_H = PHPExcel_IOFactory::createReader($filetype_H);
				$objPHPExcel_update = $objReader_H->load("../xls_files/".$genrate_num.$row1->prod_colour."_".$row1->prod_thick."H.xls");
 */
            $objPHPExcel_update = PHPExcel_IOFactory::load("../xls_files/".$genrate_num.$row1->prod_colour."_".$row1->prod_thick."H.xlsx");
			
            $objPHPExcel_update->setActiveSheetIndex(0);
            $row = $objPHPExcel_update->getActiveSheet()->getHighestRow()+1;

            if ($genrate_num.$row1->prod_colour ."_". $row1->prod_thick."H" == $created_file[0]) {
                if ($flag == 1) {
                    $objPHPExcel_update->getActiveSheet()->removeRow(2,1);

                }
            }

            $objPHPExcel_update->getActiveSheet()->SetCellValue('A'.$row,$row1->prod_description);
            $objPHPExcel_update->getActiveSheet()->SetCellValue('B'.$row,$row1->prod_copies * $qty[$i]);
            $objPHPExcel_update->getActiveSheet()->SetCellValue('C'.$row,$row1->prod_thick);
            $objPHPExcel_update->getActiveSheet()->SetCellValue('D'.$row,$row1->prod_width );
            $objPHPExcel_update->getActiveSheet()->SetCellValue('E'.$row,$row1->prod_length);
            $objPHPExcel_update->getActiveSheet()->SetCellValue('F'.$row,$row1->prod_material_name);
            $objPHPExcel_update->getActiveSheet()->SetCellValue('G'.$row,$row1->prod_can_rotate);

            $objWriter_update = new PHPExcel_Writer_Excel2007($objPHPExcel_update);

            $objWriter_update = PHPExcel_IOFactory::createWriter($objPHPExcel_update, 'Excel2007');
            $objWriter_update->save("../xls_files/".$genrate_num.$row1->prod_colour."_".$row1->prod_thick."H.xlsx");

            //------------       Biese format append         ------------------------------------//

/* 				$filetype_B = PHPExcel_IOFactory::identify("../xls_files/".$genrate_num.$row1->prod_colour."_".$row1->prod_thick."B.xls");
				$objReader_B = PHPExcel_IOFactory::createReader($filetype_B);
				$objPHPExcel_update_biese = $objReader_B->load("../xls_files/".$genrate_num.$row1->prod_colour."_".$row1->prod_thick."B.xls");
 */

            $objPHPExcel_update_biese = PHPExcel_IOFactory::load("../xls_files/".$genrate_num.$row1->prod_colour."_".$row1->prod_thick."B.xlsx");
            $objPHPExcel_update_biese->setActiveSheetIndex(0);
            $row = $objPHPExcel_update_biese->getActiveSheet()->getHighestRow()+1;

            if ($genrate_num.$row1->prod_colour ."_". $row1->prod_thick."B" == $created_file[1])
            {
                if ($flag == 1)
                {
                    $objPHPExcel_update_biese->getActiveSheet()->removeRow(2,1);
                }
            }
            $flag = 2;             
			
            $objPHPExcel_update_biese->getActiveSheet()->SetCellValue('A'.$row,$row1->prod_length);
            $objPHPExcel_update_biese->getActiveSheet()->SetCellValue('B'.$row,$row1->prod_width);
            $objPHPExcel_update_biese->getActiveSheet()->SetCellValue('C'.$row,$row1->prod_copies * $qty[$i]);
            $objPHPExcel_update_biese->getActiveSheet()->SetCellValue('D'.$row,$row1->prod_can_rotate);
            $objPHPExcel_update_biese->getActiveSheet()->SetCellValue('E'.$row,$row1->prod_description);

            $objWriter_update_biese = new PHPExcel_Writer_Excel2007($objPHPExcel_update_biese);

            $objWriter_update_biese = PHPExcel_IOFactory::createWriter($objPHPExcel_update_biese, 'Excel2007');
            $objWriter_update_biese->save("../xls_files/".$genrate_num.$row1->prod_colour."_".$row1->prod_thick."B.xlsx");

            unset($objPHPExcel_update_biese);
            unset($objWriter_update_biese);


        }

    }


}

$prod_id= array();

$objPHPExcel->getActiveSheet()->setTitle('Simple');
$objPHPExcel->setActiveSheetIndex(0);


$obj_biese_Excel->getActiveSheet()->setTitle('Simple');
$obj_biese_Excel->setActiveSheetIndex(0);


$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');

   header('Content-Type: application/vnd.ms-excel');
   header('Content-Disposition: attachment;filename="excel.xlsx"');
   header('Cache-Control: max-age=0');

chmod(__FILE__, 0777);
 $replace_product = str_replace(" ","_",$product_name->prod_name);

$objWriter->save("../xls_files/".$genrate_num."Homag_".$replace_product.'.xlsx');
array_push($created_file,$genrate_num."Homag_".$replace_product.'.xlsx'); 

$obj_biese_Writer = PHPExcel_IOFactory::createWriter($obj_biese_Excel, 'Excel2007');

   header('Content-Type: application/vnd.ms-excel');
   header('Content-Disposition: attachment;filename="excel.xlsx"');
   header('Cache-Control: max-age=0');

$obj_biese_Writer->save("../xls_files/".$genrate_num."Biese_".$product_name->prod_name.'.xlsx');
array_push($created_file,$genrate_num."Biese_".$product_name->prod_name.'.xlsx');

$output_value = array();
$output_value1 = array();

foreach ($created_file as $key => $value) {
    if (strpos($value,'mm') !== false) {
        $value = $value.".xlsx";
    }

		$output_value1['filename'] ='<span  onclick=\"my_function('.$value.')\">'.$value.'</span>';

	    $output_value[$key] = $output_value1;
	
}

print_r ($output_value);
require_once '../db_handler/dbHandler.php';
$plan_num = "SW-plan#".$genrate;

$dbHan = new dbHandler();

$dbHan->insert_plan($output_value,$plan_num,$product_info);
unset($created_file);
/*  print_r($created_file);

echo json_encode($output_value);
 */

function create_new_xls($prod_id,$prod_colour,$prod_thick ,$qty,$genrate_num)
{
    $new_index = 2 ;

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->getProperties()->setCreator("Tacktile System")
        ->setLastModifiedBy("Tacksys")
        ->setTitle("PHPExcel Test Document")
        ->setSubject("PHPExcel xls")
        ->setDescription("Test document for PHPExcel, generated using PHP classes.")
        ->setKeywords("office PHPExcel php")
        ->setCategory("Test result file");
    $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A1', 'Description')
        ->setCellValue('B1', 'Copies')
        ->setCellValue('C1', 'Thick')
        ->setCellValue('D1', 'Width')
        ->setCellValue('E1', 'Length')
        ->setCellValue('F1', 'Material Type')
        ->setCellValue('G1', 'Can Rotate');


    $db= new DbConnect();
    $mysqli=$db->getDbConnection();
    $sql = "SELECT * FROM product_details WHERE prod_detail_id ='$prod_id'
  AND prod_colour = '$prod_colour' AND prod_thick = '$prod_thick'";
    $smt=$mysqli->query($sql);
    if($row1 = $smt->fetch_object()) {

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A'.$new_index, $row1->prod_description)
            ->setCellValue('B'.$new_index, $row1->prod_copies * $qty)
            ->setCellValue('C'.$new_index, $row1->prod_thick)
            ->setCellValue('D'.$new_index, $row1->prod_width)
            ->setCellValue('E'.$new_index, $row1->prod_length)
            ->setCellValue('F'.$new_index, $row1->prod_material_name)
            ->setCellValue('G'.$new_index, $row1->prod_can_rotate);

        $new_index++;

    }
    $objPHPExcel->getActiveSheet()->setTitle('Simple');
    $objPHPExcel->setActiveSheetIndex(0);


    $callStartTime = microtime(true);

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $callEndTime = microtime(true);
    $callTime = $callEndTime - $callStartTime;

    $callStartTime = microtime(true);
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');

   header('Content-Type: application/vnd.ms-excel');
   header('Content-Disposition: attachment;filename="excel.xlsx"');
   header('Cache-Control: max-age=0');

    chmod(__FILE__, 0777);
    $objWriter->save("../xls_files/".$genrate_num.$prod_colour."_".$prod_thick.'H.xlsx');
    $callEndTime = microtime(true);
    $callTime = $callEndTime - $callStartTime;

}

function create_Biese_Format($prod_id,$prod_colour,$prod_thick ,$qty,$genrate_num)
{

    $new_index = 2 ;

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->getProperties()->setCreator("Tacktile System")
        ->setLastModifiedBy("Tacksys")
        ->setTitle("PHPExcel Test Document")
        ->setSubject("PHPExcel xls")
        ->setDescription("Test document for PHPExcel, generated using PHP classes.")
        ->setKeywords("office PHPExcel php")
        ->setCategory("Test result file");
    $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A1', 'Length')
        ->setCellValue('B1', 'Width')
        ->setCellValue('C1', 'Copies')
        ->setCellValue('D1', 'Can Rotate')
        ->setCellValue('E1', 'Description');


    $db= new DbConnect();
    $mysqli=$db->getDbConnection();
    $sql = "SELECT * FROM product_details WHERE prod_detail_id ='$prod_id'
 AND prod_colour = '$prod_colour' AND prod_thick = '$prod_thick'";
    $smt=$mysqli->query($sql);
    if($row1 = $smt->fetch_object()) {

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A'.$new_index, $row1->prod_length)
            ->setCellValue('B'.$new_index, $row1->prod_width)
            ->setCellValue('C'.$new_index, $row1->prod_copies * $qty)
            ->setCellValue('D'.$new_index, $row1->prod_can_rotate)
            ->setCellValue('E'.$new_index, $row1->prod_description);




        $new_index++;

    }
    $objPHPExcel->getActiveSheet()->setTitle('Simple');
    $objPHPExcel->setActiveSheetIndex(0);



    $callStartTime = microtime(true);

    $callEndTime = microtime(true);
    $callTime = $callEndTime - $callStartTime;


    $callStartTime = microtime(true);

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');


   header('Content-Type: application/vnd.ms-excel');
   header('Content-Disposition: attachment;filename="excel.xlsx"');
   header('Cache-Control: max-age=0');

    chmod(__FILE__, 0777);
    $objWriter->save("../xls_files/".$genrate_num.$prod_colour."_".$prod_thick.'B.xlsx');

    $callEndTime = microtime(true);
    $callTime = $callEndTime - $callStartTime;

    unset($objPHPExcel);
    unset($objWriter);
}

?>
<!-- Changes Insert in database And Add Session destroy -->

<?php

$Packing = strtoupper('Packing');
$Hardware = strtoupper('Hardware');


   foreach ($product_info as $key => $value) {	
	   
			$date = date('Y-m-d');
			$ProductName = $mysqli -> real_escape_string($value['product_name']);
			$sql1 = $mysqli->query("SELECT * FROM `product_name` pn INNER JOIN product_details pd
									on pn.prod_id = pd.prod_detail_id where pn.prod_name = '".$ProductName."' AND  UPPER(pd.prod_material_type) LIKE '%".$Packing."%'");
			
		if($sql1->num_rows > 0){
			
			while ($rows = $sql1->fetch_assoc()) {
					
			$prodDetails=$mysqli->query("INSERT INTO packing_details(party_name, product_name, order_no, order_qty, pack_name, pack_length, pack_width, pack_height, order_string, pack_date) VALUES ('".addslashes($value['party_name'])."', '".$ProductName."', '".$value['order_id']."', '".$value['product_qty']."', '".$rows['prod_copies']."', '".addslashes($rows['prod_length'])."', '".addslashes($rows['prod_width'])."', '".addslashes($rows['prod_thick'])."',  '".$plan_num."', '".$date."')");	
			

			}
		}
		else{
			
			$prodDetails=$mysqli->query("INSERT INTO packing_details(party_name, product_name, order_no, order_qty, pack_name, pack_length, pack_width, pack_height, order_string, pack_date) VALUES ('".addslashes($value['party_name'])."', '".$ProductName."', '".$value['order_id']."', '".$value['product_qty']."', '', '', '', '',  '".$plan_num."', '".$date."')");	
			
		}
		
		 $sql1 = $mysqli->query("SELECT * FROM `product_name` pn INNER JOIN product_details pd
									on pn.prod_id = pd.prod_detail_id where pn.prod_name = '".$ProductName."' AND  UPPER(pd.prod_material_type) LIKE '%".$Hardware."%'");
			
			
		while ($rows = $sql1->fetch_assoc()) {
				
		$prodDetails=$mysqli->query("INSERT INTO hardware_details(party_name, product_name, order_no, order_qty, hardware_name, hardware_qty, order_string, hardware_date) VALUES ('".addslashes($value['party_name'])."', '".$ProductName."', '".$value['order_id']."', '".$value['product_qty']."', '".addslashes($rows['prod_description'])."', '".$rows['prod_copies']."', '".$plan_num."', '".$date."')");	

		} 
				
				
   }


   foreach ($_SESSION["ProductInfo"] as $keys => $values) {
       
            $date = date('Y-m-d');
            $ProductName = $mysqli -> real_escape_string($values['product_name']);
            $sql1 = $mysqli->query("SELECT * FROM `product_name` pn INNER JOIN product_details pd
                                    on pn.prod_id = pd.prod_detail_id where REPLACE(pn.prod_name, ' ', '') = REPLACE('".$ProductName."', ' ', '')  AND  UPPER(pd.prod_material_type) LIKE '%".$Packing."%'");
            
        if($sql1->num_rows > 0){
            
            while ($rows = $sql1->fetch_assoc()) {
                    
            
            $size = $rows['prod_length'] . "*" . $rows['prod_width'] . "*" . $rows['prod_thick'];
            
            $PHPsql = mysqli_query($connectPHP, "INSERT INTO tbl_carton(c_ItemName, c_Size, c_Qty,  c_BalQty, c_Description, c_PlanNum, c_PackCode, c_Date, c_Completed, c_Godown) VALUES ('".addslashes($values['product_name'])."', '".addslashes($size)."', '-".$values['product_qty']."', '".$values['product_qty']."',  '".addslashes($rows['prod_description'])."',  '".$plan_num."', '".$rows['prod_copies']."',  '".date('d-m-Y')."' , '1', 'Crystal Furniture Industries')");
            

            }
        }
        else{
            
            
            $PHPsql = mysqli_query($connectPHP, "INSERT INTO tbl_carton(c_ItemName,  c_Qty, c_Description, c_PlanNum,  c_Date, c_Completed, c_Completed, c_Godown) VALUES ('".addslashes($values['product_name'])."',  '-".$values['product_qty']."',   '','".$plan_num."',  '".date('d-m-Y')."' , '1', 'Crystal Furniture Industries')");
        }
        
                
            $sql1 = $mysqli->query("SELECT * FROM `product_name` pn INNER JOIN product_details pd
									on pn.prod_id = pd.prod_detail_id where pn.prod_name = '".$ProductName."' AND  UPPER(pd.prod_material_type) LIKE '%".$Hardware."%'");
            
      //  if($sql1->num_rows > 0){
            
            
            $PHPhp = mysqli_query($connectPHP, "INSERT INTO tbl_hardware_plan(hp_PlanNo, hp_ProductName, hp_Qty,  hp_BalQty, hp_Godown, hp_Date) VALUES ('".$plan_num."', '".addslashes($values['product_name'])."', '-".$values['product_qty']."', '".$values['product_qty']."', 'Crystal Furniture Industries', '".date('d-m-Y')."' )");
            
			$id =	mysqli_insert_id($connectPHP);

            while ($rows = $sql1->fetch_assoc()) {
                    
            
            
            $PHPsql = mysqli_query($connectPHP, "INSERT INTO tbl_hardware(h_hp_Id, h_ItemName, h_Qty,  h_BalQty, h_Description, h_PlanNum, h_Date, h_Completed, h_Godown) VALUES ('".$id."', '".addslashes($values['product_name'])."', '-".$rows['prod_copies']."', '".$rows['prod_copies']."',  '".addslashes($rows['prod_description'])."',  '".$plan_num."', '".date('d-m-Y')."' , '1', 'Crystal Furniture Industries')");
            

           // }
        }
        
        
                
   }


 //error_reporting(E_ALL);
		print_r($_SESSION['item_id']);
	foreach ($_SESSION['item_id'] as $key => $item_id)
	{
        $production_date = date("Y-m-d h:i:s");
		
		echo $_SESSION['ProdQty'][$key];
		
			$sqls = $mysqli->query("SELECT * FROM sale_order_details WHERE item_no_id= '".$item_id."'");
			$row1 = $sqls->fetch_assoc();
			
			$Bal = ($row1['item_bal_qty'] - $_SESSION['ProdQty'][$key]) > 0 ? ($row1['item_bal_qty'] - $_SESSION['ProdQty'][$key]) : 'Completed.';
		
        $insert_stmt= $mysqli->prepare("UPDATE sale_order_details SET item_bal_qty=?	WHERE item_no_id=?");
        $insert_stmt->bind_param('si',$Bal, $item_id);
        $insert_stmt->execute();

	}	
 

// Plan Deatils

                $plansql = $mysqli->query("SELECT * FROM `plan_tbl` WHERE plan_num= '".$plan_num."'");
            $planrow = $plansql->fetch_assoc();
            
            $PlanId = ($planrow['plan_id']);


  
    foreach($_SESSION['prod_info'] as $key => $value){
    
            
    
    $PartyName = $mysqli -> real_escape_string($value['party_name']);
    $ProductName = $mysqli -> real_escape_string($value['product_name']);
    $Desc = $mysqli -> real_escape_string($value['prod_des']);
    $OrderNo = $mysqli -> real_escape_string($value['order_id']);
    $Color = $mysqli -> real_escape_string($value['color']);
    $Qty = $mysqli -> real_escape_string($value['product_qty']);
    
        $production_date = date("Y-m-d h:i:s");
        

        
            
                $PlanDetail =$mysqli->query("INSERT INTO `plan_details`(`PD_PlanId`, `PD_Party`, `PD_Product`, `PD_Desc`, `PD_Order`, `PD_Color`, `PD_Qty`, `PD_Date`) VALUES ('".$PlanId."', '".$PartyName."', '".$ProductName."','".$Desc."','".$OrderNo."','".$Color."', '".$Qty."', '".$production_date."')");  



/*         $insert_stmt= $mysqli->prepare("UPDATE processtable SET Balance=?    WHERE ID=?");
        $insert_stmt->bind_param('si',$Bal, $item_id);
        $insert_stmt->execute();
 */
    }   
  session_destroy();

?>




