<?php
//ini_set('display_errors', 'on');
error_reporting(E_ALL);
session_start();
set_time_limit(0);
include_once('../conn.php');
$conn = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);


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
 
					 $plan_no = 	'plan#'.$genrate;
					 $generate_date = date('d-m-Y');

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
require_once dirname(__FILE__) . '/../Classes/PHPExcel.php';
require_once dirname(__FILE__) . '/../Classes/PHPExcel/IOFactory.php';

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
    ->setCellValue('I1', 'Banding');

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
    ->setCellValue('G1', 'Banding');

// Add HARDWARE data
    $obj_biese_Excel->createSheet(1);
	$obj_biese_Excel->setActiveSheetIndex(1)


    ->setCellValue('A1', 'Part #')
    ->setCellValue('B1', 'Description')
    ->setCellValue('C1', 'Qty');

	//echo date('H:i:s') , " Add some data" , EOL;


// Add HARDWARE data
    $objPHPExcel->createSheet(1);
	$objPHPExcel->setActiveSheetIndex(1)

    ->setCellValue('A1', 'Part #')
    ->setCellValue('B1', 'Description')
    ->setCellValue('C1', 'Qty');

	
// Add PACKING data
    $obj_biese_Excel->createSheet(2);
	$obj_biese_Excel->setActiveSheetIndex(2)


    ->setCellValue('A1', 'Part #')
    ->setCellValue('B1', 'Product Name')
    ->setCellValue('C1', 'Description')
    ->setCellValue('D1', 'Qty')
    ->setCellValue('E1', 'Code')
    ->setCellValue('F1', 'Length')
    ->setCellValue('G1', 'Width')
    ->setCellValue('H1', 'Height')
	;

	//echo date('H:i:s') , " Add some data" , EOL;


// Add PACKING data
    $objPHPExcel->createSheet(2);
	$objPHPExcel->setActiveSheetIndex(2)

    ->setCellValue('A1', 'Part #')
    ->setCellValue('B1', 'Product Name')
    ->setCellValue('C1', 'Description')
    ->setCellValue('D1', 'Qty')
    ->setCellValue('E1', 'Code')
    ->setCellValue('F1', 'Length')
    ->setCellValue('G1', 'Width')
    ->setCellValue('H1', 'Height')
	;

	
	$index = 2;
	
	$sheet = 2;
	$hardware = 2;
	$pack = 2;

	$flag = 0;


	global $i ;
	$i = 0 ;
	global $temp_name;

//echo "name = ".$temp_name;
foreach ($prod_id as $i => $value)
{

    //   }
    //     while($i < count($prod_id))
    //    {

    $query="SELECT * FROM product_name WHERE prod_name = '$prod_id[$i]'";
    $smt1=$mysqli->query($query);
    $product_name = $smt1->fetch_object();

    $sql = "SELECT * FROM product_details WHERE prod_detail_id = '".$product_name->prod_id."'";
    $smt= $mysqli->query($sql);

    while($row1 = $smt->fetch_object())
    {
		$prod_material_type = $row1->prod_material_type;
		$prod_material_type = strtolower($prod_material_type);
		$prod_material_type = str_replace(' ', '', $prod_material_type);
		
		
        $rotate ="no" ;
        if($row1->prod_can_rotate == 0) {
            $rotate ="yes";
        }
		
		if(isset($prod_material_type) &&($prod_material_type == 'sheetgood' || $prod_material_type == 'sheet good' ) ) {
        $objPHPExcel->setActiveSheetIndex(0);
		$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A'.$sheet, $sheet-1)
            ->setCellValue('B'.$sheet, $row1->prod_description)
            ->setCellValue('C'.$sheet, $row1->prod_copies * $qty[$i])
            ->setCellValue('D'.$sheet, $row1->prod_thick)
            ->setCellValue('E'.$sheet, $row1->prod_width)
            ->setCellValue('F'.$sheet, $row1->prod_length)
            ->setCellValue('G'.$sheet, $row1->prod_material_name)
            /*->setCellValue('G'.$sheet, $row1->prod_can_rotate)*/
            ->setCellValue('H'.$sheet, $rotate)
            ->setCellValue('I'.$sheet, $row1->prod_banding);


		
        $obj_biese_Excel->setActiveSheetIndex(0);
		$obj_biese_Excel->setActiveSheetIndex(0)
            ->setCellValue('A'.$sheet, $sheet-1)
            ->setCellValue('B'.$sheet, $row1->prod_length)
            ->setCellValue('C'.$sheet, $row1->prod_width)
            ->setCellValue('D'.$sheet, $row1->prod_copies * $qty[$i])
            /*->setCellValue('D'.$sheet, $row1->prod_can_rotate)*/
            ->setCellValue('E'.$sheet, $rotate)
            ->setCellValue('F'.$sheet, $row1->prod_description)
            ->setCellValue('G'.$sheet, $row1->prod_banding);
			
			$sheet++;
		}

		else if($prod_material_type == 'packing') {
        $objPHPExcel->setActiveSheetIndex(2);
		$objPHPExcel->setActiveSheetIndex(2)
            ->setCellValue('A'.$pack, $pack-1)
            ->setCellValue('B'.$pack, $product_name->prod_name)
            ->setCellValue('C'.$pack, $row1->prod_description)
            ->setCellValue('D'.$pack,  $qty[$i])
            ->setCellValue('E'.$pack, $row1->prod_copies  )
            ->setCellValue('F'.$pack, $row1->prod_length )
            ->setCellValue('G'.$pack, $row1->prod_width )
            ->setCellValue('H'.$pack, $row1->prod_thick )
			;

		
        $obj_biese_Excel->setActiveSheetIndex(2);
		$obj_biese_Excel->setActiveSheetIndex(2)
            ->setCellValue('A'.$pack, $pack-1)
            ->setCellValue('B'.$pack, $product_name->prod_name)
            ->setCellValue('C'.$pack, $row1->prod_description)
            ->setCellValue('D'.$pack,  $qty[$i])
            ->setCellValue('E'.$pack, $row1->prod_copies  )
            ->setCellValue('F'.$pack, $row1->prod_length )
            ->setCellValue('G'.$pack, $row1->prod_width )
            ->setCellValue('H'.$pack, $row1->prod_thick )
			;
			
				$my_sql1 = 'INSERT INTO packing_details (plan_no, part_name, product_name, pack_code,pack_qty,pack_length,pack_width, pack_height, generation_date) VALUES ("'.$plan_no.'", "'.mysql_real_escape_string($row1->prod_description).'", "'.mysql_real_escape_string($product_name->prod_name).'", "'.mysql_real_escape_string($row1->prod_copies).'","'.mysql_real_escape_string($qty[$i]).'","'.mysql_real_escape_string($row1->prod_length).'" ,"'.mysql_real_escape_string($row1->prod_width).'" ,"'.mysql_real_escape_string($row1->prod_thick).'" ,"'.mysql_real_escape_string($generate_date).'" )';
							
						mysqli_query($conn, $my_sql1);

						$pack++;
		}

		
			else if($prod_material_type == 'hardware'){	

			/*  
					 $my_sql = 'SELECT * FROM hardware_products WHERE hardware_name = "'.$row1->prod_description.'"';

                        $result=mysqli_query($conn,$my_sql);

                    if (mysqli_num_rows($result) > 0) {
						$hard_name_row = mysqli_fetch_assoc($result);

                        $hard_id = $hard_name_row['hard_id'];
                        
                    } else {
                        $my_sql = "INSERT INTO hardware_products (hardware_name) VALUES ('".$row1->prod_description."')";
							
						mysqli_query($conn, $my_sql);
                        $hard_id = mysqli_insert_id($conn);
                    } */
						
		   $objPHPExcel->setActiveSheetIndex(1);
           $objPHPExcel->setActiveSheetIndex(1)
		    ->setCellValue('A'.$hardware, $hardware-1)
            ->setCellValue('B'.$hardware, $row1->prod_description)
            ->setCellValue('C'.$hardware, $row1->prod_copies * $qty[$i])
            ;


	
        $obj_biese_Excel->setActiveSheetIndex(1);
		$obj_biese_Excel->setActiveSheetIndex(1)
            ->setCellValue('A'.$hardware, $hardware-1)
            ->setCellValue('B'.$hardware, $row1->prod_description)
            ->setCellValue('C'.$hardware, $row1->prod_copies * $qty[$i])
            ;		

				$my_sql = 'INSERT INTO hardware_details (plan_no, hardware_name, hardware_qty,generation_date) VALUES ("'.$plan_no.'", "'.mysql_real_escape_string($row1->prod_description).'", "'.mysql_real_escape_string($row1->prod_copies * $qty[$i]).'","'.mysql_real_escape_string($generate_date).'" )';
							
						mysqli_query($conn, $my_sql);

			$hardware++;
			}
			
			
			
        $index++;
        //   echo "product count = " . count($prod_color) ;
        if ($flag == 0)
        {
            //   echo "flag  ";
			if($row1->prod_material_type == 'Sheet Good'){
            $temp_name = $prod_id[$i];
            create_new_xls($row1->prod_detail_id,$row1->prod_colour,$row1->prod_thick,$qty[$i],$genrate_num);
            create_Biese_Format($row1->prod_detail_id,$row1->prod_colour,$row1->prod_thick,$qty[$i],$genrate_num);

            array_push($created_file,$genrate_num.$row1->prod_colour ."_". $row1->prod_thick."H");
            array_push($created_file,$genrate_num.$row1->prod_colour ."_". $row1->prod_thick."B");

            $flag = 1;
			}
        }

        if (!in_array($genrate_num.$row1->prod_colour."_".$row1->prod_thick."H", $created_file))
        {
			if($row1->prod_material_type == 'Sheet Good'){
            create_new_xls($row1->prod_detail_id,$row1->prod_colour,$row1->prod_thick,$qty[$i],$genrate_num);
            create_Biese_Format($row1->prod_detail_id,$row1->prod_colour,$row1->prod_thick,$qty[$i],$genrate_num);

            array_push($created_file,$genrate_num.$row1->prod_colour ."_". $row1->prod_thick."H");
            array_push($created_file,$genrate_num.$row1->prod_colour ."_". $row1->prod_thick."B");
			}

        }
    }

    // $i++;

}
//  $i = 0 ;
$prod_id= array();

$objPHPExcel->setActiveSheetIndex(2);
$objPHPExcel->getActiveSheet()->setTitle('PACKING');

$objPHPExcel->setActiveSheetIndex(1);
$objPHPExcel->getActiveSheet()->setTitle('HARDWARE');

$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()->setTitle('Sheet Good');


$obj_biese_Excel->setActiveSheetIndex(2);
$obj_biese_Excel->getActiveSheet()->setTitle('PACKING');


$obj_biese_Excel->setActiveSheetIndex(1);
$obj_biese_Excel->getActiveSheet()->setTitle('HARDWARE');


$obj_biese_Excel->setActiveSheetIndex(0);
$obj_biese_Excel->getActiveSheet()->setTitle('Sheet Good');


$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
//chmod(__FILE__, 0755);
$objWriter->save("../xls_files/".$genrate_num."Homag_".$product_name->prod_name.'.xls');
array_push($created_file,$genrate_num."Homag_".$product_name->prod_name.'.xls');

$obj_biese_Writer = PHPExcel_IOFactory::createWriter($obj_biese_Excel, 'Excel5');
$obj_biese_Writer->save("../xls_files/".$genrate_num."Biese_".$product_name->prod_name.'.xls');
array_push($created_file,$genrate_num."Biese_".$product_name->prod_name.'.xls');

$output_value = array();
$output_value1 = array();

foreach ($created_file as $key => $value) {
    if (strpos($value,'mm') !== false) {
        $value = $value.".xls";
    }
//class=\"file_span_class\"
    $output_value1['filename'] ="<span  onclick=\"my_function('$value')\">$value</span>";
    $output_value[$key] = $output_value1;

    //var_dump($output_value);
}
//var_dump($output_value);
echo json_encode($output_value);
require_once '../db_handler/dbHandler.php';
$plan_num = "plan#".$genrate;

$dbHan = new dbHandler();

//  $dbHan->hishow($plan_num);


$dbHan->insert_plan($output_value,$plan_num,$product_info);
unset($created_file);
// print_r($created_file);

//echo json_encode($output_value);

// print output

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
		
	$objPHPExcel->createSheet(0);
    $objPHPExcel->setActiveSheetIndex(0);
	$objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A1', 'Description')
        ->setCellValue('B1', 'Copies')
        ->setCellValue('C1', 'Thick')
        ->setCellValue('D1', 'Width')
        ->setCellValue('E1', 'Length')
        ->setCellValue('F1', 'Material Type')
        ->setCellValue('G1', 'Can Rotate');


	$objPHPExcel->createSheet(1);
    $objPHPExcel->setActiveSheetIndex(1);
	$objPHPExcel->setActiveSheetIndex(1)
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

	$objPHPExcel->createSheet(0);
    $objPHPExcel->setActiveSheetIndex(0);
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


    if($row1 = $smt->fetch_object()) {

	$objPHPExcel->createSheet(1);
    $objPHPExcel->setActiveSheetIndex(1);
	$objPHPExcel->setActiveSheetIndex(1)
            ->setCellValue('A'.$new_index, $row1->prod_description)
            ->setCellValue('B'.$new_index, $row1->prod_copies * $qty)
            ->setCellValue('C'.$new_index, $row1->prod_thick)
            ->setCellValue('D'.$new_index, $row1->prod_width)
            ->setCellValue('E'.$new_index, $row1->prod_length)
            ->setCellValue('F'.$new_index, $row1->prod_material_name)
            ->setCellValue('G'.$new_index, $row1->prod_can_rotate);

        $new_index++;

    }
    $objPHPExcel->getActiveSheet()->setTitle('HARDWARE');
    $objPHPExcel->setActiveSheetIndex(1);


// Save Excel 2007 file
//echo date('H:i:s') , " Write to Excel2007 format" , EOL;
    $callStartTime = microtime(true);

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    //  $objWriter->save(str_replace('handler\get_prod_type.php', "xls_files/".$prod_colour."_".$prod_thick.'.xlsx', __FILE__));
    $callEndTime = microtime(true);
    $callTime = $callEndTime - $callStartTime;

    $callStartTime = microtime(true);
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
    //chmod(__FILE__, 0755);
    $objWriter->save("../xls_files/".$genrate_num.$prod_colour."_".$prod_thick.'H.xls');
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

	$objPHPExcel->createSheet(0);
	$objPHPExcel->setActiveSheetIndex(0);
    $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A1', 'Length')
        ->setCellValue('B1', 'Width')
        ->setCellValue('C1', 'Copies')
        ->setCellValue('D1', 'Can Rotate')
        ->setCellValue('E1', 'Description');


	$objPHPExcel->createSheet(1);
    $objPHPExcel->setActiveSheetIndex(1);
    $objPHPExcel->setActiveSheetIndex(1)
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

	$objPHPExcel->createSheet(0);
	$objPHPExcel->setActiveSheetIndex(0);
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



    if($row1 = $smt->fetch_object()) {

	$objPHPExcel->createSheet(1);
    $objPHPExcel->setActiveSheetIndex(1);
    $objPHPExcel->setActiveSheetIndex(1)
            ->setCellValue('A'.$new_index, $row1->prod_length)
            ->setCellValue('B'.$new_index, $row1->prod_width)
            ->setCellValue('C'.$new_index, $row1->prod_copies * $qty)
            ->setCellValue('D'.$new_index, $row1->prod_can_rotate)
            ->setCellValue('E'.$new_index, $row1->prod_description);




        $new_index++;

    }
    $objPHPExcel->getActiveSheet()->setTitle('HARDWARE');
    $objPHPExcel->setActiveSheetIndex(1);



    $callStartTime = microtime(true);

    //$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    //  $objWriter->save(str_replace('handler\get_prod_type.php', "xls_files/".$prod_colour."_".$prod_thick.'.xlsx', __FILE__));
    $callEndTime = microtime(true);
    $callTime = $callEndTime - $callStartTime;


    $callStartTime = microtime(true);

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
    /*     H:\xamp\htdocs\crystal_xls\handler\get_prod_type.php      */

    //chmod(__FILE__, 0755);
    $objWriter->save("../xls_files/".$genrate_num.$prod_colour."_".$prod_thick.'B.xls');

    $callEndTime = microtime(true);
    $callTime = $callEndTime - $callStartTime;

    unset($objPHPExcel);
    unset($objWriter);
}






























//echo date('H:i:s') , " File written to " , str_replace('.php', '.xls', pathinfo(__FILE__, "abc")) , EOL;
// echo 'Call time to write Workbook was ' , sprintf('%.4f',$callTime) , " seconds" , EOL;
// // Echo memory usage
// echo date('H:i:s') , ' Current memory usage: ' , (memory_get_usage(true) / 1024 / 1024) , " MB" , EOL;


// echo date('H:i:s') , " Peak memory usage: " , (memory_get_peak_usage(true) / 1024 / 1024) , " MB" , EOL;

// // Echo done
// echo date('H:i:s') , " Done writing files" , EOL;
// echo 'Files have been created in ' , getcwd() , EOL;










/**
 * PHPExcel
 *
 * Copyright (C) 2006 - 2014 PHPExcel
 *
 * This library is free software; you can redistribute it and/or
 * modify it under the terms of the GNU Lesser General Public
 * License as published by the Free Software Foundation; either
 * version 2.1 of the License, or (at your option) any later version.
 *
 * This library is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the GNU
 * Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public
 * License along with this library; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301  USA
 *
 * @category   PHPExcel
 * @package    PHPExcel
 * @copyright  Copyright (c) 2006 - 2014 PHPExcel (http://www.codeplex.com/PHPExcel)
 * @license    http://www.gnu.org/licenses/old-licenses/lgpl-2.1.txt	LGPL
 * @version    1.8.0, 2014-03-02
 */

/** Error reporting */






?>



