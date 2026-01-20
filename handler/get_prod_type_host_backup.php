<?php 
error_reporting(0);

include_once('../conn.php');
	$db= new DbConnect();
	$mysqli=$db->getDbConnection();

	//$cust_id=1;
	if ($mysqli->connect_errno) {
    	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
		$mysqli->connect_error;
	}

global $genrate_num ;

 $prod_id= $_POST['prod_id'];
 $qty= $_POST['qty'];
//  $genrate_num = $_POST['genrate_num'];
/*
$genrate_num = (int)file_get_contents('count.txt');
 $genrate_num = $genrate_num."_";*/

//echo "genrate_php = ". $genrate_num;
// print_r($prod_id);

//  echo "count = " .count($prod_id);

// print_r($qty);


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




$prod_color = array();
$created_file = array();

    $new_index = 0;
    $created_file_index = 0;
    $update_flag = 0 ;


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
           /* ->setCellValue('A1', 'Description')
            ->setCellValue('B1', 'Copies')
            ->setCellValue('C1', 'Thick')
            ->setCellValue('D1', 'Width')
            ->setCellValue('E1', 'Length')
            ->setCellValue('F1', 'Material Type')
            ->setCellValue('G1', 'Can Rotate')
            ->setCellValue('H1', 'Banding');*/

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
            /*->setCellValue('A1', 'Length')
            ->setCellValue('B1', 'Width')
            ->setCellValue('C1', 'Copies')
            ->setCellValue('D1', 'Can Rotate')
            ->setCellValue('E1', 'Description')
            ->setCellValue('F1', 'Banding');*/

             ->setCellValue('A1', 'Part #')
            ->setCellValue('B1', 'Length')
            ->setCellValue('C1', 'Width')
            ->setCellValue('D1', 'Copies')
            ->setCellValue('E1', 'Can Rotate')
            ->setCellValue('F1', 'Description')
            ->setCellValue('G1', 'Banding');
            


$index = 2;
$flag = 0 ;

//echo "print = ".$prod_id;

//for ($i = 0; $i < count($prod_id);$i++)


global $i ;
$i = 0 ;
global $temp_name;

//echo "name = ".$temp_name;
while($i < count($prod_id)) 
{ 



$query="SELECT * FROM product_name WHERE prod_name = '$prod_id[$i]'";
$smt1=$mysqli->query($query);
$product_name = $smt1->fetch_object();

$sql = "SELECT * FROM product_details WHERE prod_detail_id = '".$product_name->prod_id."'";
$smt=$mysqli->query($sql);

while($row1 = $smt->fetch_object()) { 

  $rotate ="no" ;
if ($row1->prod_can_rotate == 0) {
  $rotate ="yes";
}

$objPHPExcel->setActiveSheetIndex(0)
           /* ->setCellValue('A'.$index, $row1->prod_description)
            ->setCellValue('B'.$index, $row1->prod_copies * $qty[$i])
            ->setCellValue('C'.$index, $row1->prod_thick)
            ->setCellValue('D'.$index, $row1->prod_width)
            ->setCellValue('E'.$index, $row1->prod_length)
            ->setCellValue('F'.$index, $row1->prod_material_name)
            ->setCellValue('G'.$index, $row1->prod_can_rotate)
            ->setCellValue('H'.$index, $row1->prod_banding);*/
            ->setCellValue('A'.$index, $index-1)
            ->setCellValue('B'.$index, $row1->prod_description)
            ->setCellValue('C'.$index, $row1->prod_copies * $qty[$i])
            ->setCellValue('D'.$index, $row1->prod_thick)
            ->setCellValue('E'.$index, $row1->prod_width)
            ->setCellValue('F'.$index, $row1->prod_length)
            ->setCellValue('G'.$index, $row1->prod_material_name)
            /*->setCellValue('G'.$index, $row1->prod_can_rotate)*/
            ->setCellValue('H'.$index, $rotate)
            ->setCellValue('I'.$index, $row1->prod_banding);




               $obj_biese_Excel->setActiveSheetIndex(0)

            /*->setCellValue('A'.$index, $row1->prod_length)
            ->setCellValue('B'.$index, $row1->prod_width)
            ->setCellValue('C'.$index, $row1->prod_copies * $qty[$i])
            ->setCellValue('D'.$index, $row1->prod_can_rotate)
            ->setCellValue('E'.$index, $row1->prod_description)
            ->setCellValue('F'.$index, $row1->prod_banding);*/
            ->setCellValue('A'.$index, $index-1)
            ->setCellValue('B'.$index, $row1->prod_length)
            ->setCellValue('C'.$index, $row1->prod_width)
            ->setCellValue('D'.$index, $row1->prod_copies * $qty[$i])
            /*->setCellValue('D'.$index, $row1->prod_can_rotate)*/
            ->setCellValue('E'.$index, $rotate)
            ->setCellValue('F'.$index, $row1->prod_description)
            ->setCellValue('G'.$index, $row1->prod_banding);




            
            $index++;
      //   echo "product count = " . count($prod_color) ;  
            if ($flag == 0) {
            //        echo "flag  ";
                  $temp_name = $prod_id[$i];
                  create_new_xls($row1->prod_detail_id,$row1->prod_colour,$row1->prod_thick,$qty[$i],$genrate_num);

                  create_Biese_Format($row1->prod_detail_id,$row1->prod_colour,$row1->prod_thick,$qty[$i],$genrate_num);
                  
                   array_push($created_file,$genrate_num.$row1->prod_colour ."_". $row1->prod_thick."H");
                   array_push($created_file,$genrate_num.$row1->prod_colour ."_". $row1->prod_thick."B");
                

                  $flag = 1;      
                  }

                  if (!in_array($genrate_num.$row1->prod_colour."_".$row1->prod_thick."H", $created_file))
                  {    
                    
                          create_new_xls($row1->prod_detail_id,$row1->prod_colour,$row1->prod_thick,$qty[$i],$genrate_num);
                          create_Biese_Format($row1->prod_detail_id,$row1->prod_colour,$row1->prod_thick,$qty[$i],$genrate_num);
                          
                          array_push($created_file,$genrate_num.$row1->prod_colour ."_". $row1->prod_thick."H");
                          array_push($created_file,$genrate_num.$row1->prod_colour ."_". $row1->prod_thick."B");
                        

                  }elseif($i > 0 && $prod_id[$i] !== $temp_name) {
                 //  echo $prod_id[$i] . " temp_name" . $temp_name;

                    

                    
                    $objPHPExcel_update = PHPExcel_IOFactory::load("../xls_files/".$genrate_num.$row1->prod_colour."_".$row1->prod_thick."H.xls");
                    $objPHPExcel_update->setActiveSheetIndex(0);
                    $row = $objPHPExcel_update->getActiveSheet()->getHighestRow()+1;
                    //    echo "row= ".$row;
                    //    echo " Description = " .$row1->prod_description;
                              $objPHPExcel_update->getActiveSheet()->SetCellValue('A'.$row,$row1->prod_description);
                              $objPHPExcel_update->getActiveSheet()->SetCellValue('B'.$row,$row1->prod_copies * $qty[$i]);
                              $objPHPExcel_update->getActiveSheet()->SetCellValue('C'.$row,$row1->prod_thick);
                              $objPHPExcel_update->getActiveSheet()->SetCellValue('D'.$row,$row1->prod_width );
                              $objPHPExcel_update->getActiveSheet()->SetCellValue('E'.$row,$row1->prod_length);
                              $objPHPExcel_update->getActiveSheet()->SetCellValue('F'.$row,$row1->prod_material_name);
                              $objPHPExcel_update->getActiveSheet()->SetCellValue('G'.$row,$row1->prod_can_rotate);
                             
                    $objWriter_update = new PHPExcel_Writer_Excel2007($objPHPExcel_update);
                    // $objWriter_update->save("../xls_files/".$row1->prod_colour."_".$row1->prod_thick.".xlsx");

                    $objWriter_update = PHPExcel_IOFactory::createWriter($objPHPExcel_update, 'Excel5');
                    $objWriter_update->save("../xls_files/".$genrate_num.$row1->prod_colour."_".$row1->prod_thick."H.xls");

                    /*------------       Biese format append         ------------------------------------*/

                    $objPHPExcel_update_biese = PHPExcel_IOFactory::load("../xls_files/".$genrate_num.$row1->prod_colour."_".$row1->prod_thick."B.xls");
                    $objPHPExcel_update_biese->setActiveSheetIndex(0);
                    $row = $objPHPExcel_update_biese->getActiveSheet()->getHighestRow()+1;
                    //    echo "row= ".$row;
                    //    echo " Description = " .$row1->prod_description;   prod_copies * $qty[$i]
                              $objPHPExcel_update_biese->getActiveSheet()->SetCellValue('A'.$row,$row1->prod_length);
                              $objPHPExcel_update_biese->getActiveSheet()->SetCellValue('B'.$row,$row1->prod_width);
                              $objPHPExcel_update_biese->getActiveSheet()->SetCellValue('C'.$row,$row1->prod_copies * $qty[$i]);
                              $objPHPExcel_update_biese->getActiveSheet()->SetCellValue('D'.$row,$row1->prod_can_rotate);
                              $objPHPExcel_update_biese->getActiveSheet()->SetCellValue('E'.$row,$row1->prod_description);
                             
                    $objWriter_update_biese = new PHPExcel_Writer_Excel2007($objPHPExcel_update_biese);
                    // $objWriter_update->save("../xls_files/".$row1->prod_colour."_".$row1->prod_thick.".xlsx");

                    $objWriter_update_biese = PHPExcel_IOFactory::createWriter($objPHPExcel_update_biese, 'Excel5');
                    $objWriter_update_biese->save("../xls_files/".$genrate_num.$row1->prod_colour."_".$row1->prod_thick."B.xls");

                    unset($objPHPExcel_update_biese);
                    unset($objWriter_update_biese);



                  }

}

$i++;

}
$i = 0 ;
$prod_id= array();

$objPHPExcel->getActiveSheet()->setTitle('Simple');
$objPHPExcel->setActiveSheetIndex(0);


$obj_biese_Excel->getActiveSheet()->setTitle('Simple');
$obj_biese_Excel->setActiveSheetIndex(0);




$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
//$objWriter->save(str_replace('handler\get_prod_type.php', "xls_files/".$product_name->prod_name.'.xlsx', __FILE__));
/*$callEndTime = microtime(true);
$callTime = $callEndTime - $callStartTime;
*/


$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
chmod(__FILE__, 0755);
$objWriter->save(str_replace('handler/get_prod_type.php', "xls_files/Homag_".$product_name->prod_name.'.xls',__FILE__));
array_push($created_file,"Homag_".$product_name->prod_name.'.xls');
 


$obj_biese_Writer = PHPExcel_IOFactory::createWriter($obj_biese_Excel, 'Excel5');
$obj_biese_Writer->save(str_replace('handler/get_prod_type.php', "xls_files/Biese_".$product_name->prod_name.'.xls',__FILE__));
array_push($created_file,"Biese_".$product_name->prod_name.'.xls');
 




$output_value = array();
$output_value1 = array();



foreach ($created_file as $key => $value) {
  if (strpos($value,'mm') !== false) {
    $value = $value.".xls";
}
  $output_value1['filename'] ="<span  onclick=\"my_function('$value')\">$value</span>";
  $output_value[$key] = $output_value1;
}

unset($created_file);
// echo "*******";
// print_r($created_file);
  require_once '../db_handler/dbHandler.php';
  $plan_num = "plan#".$genrate;
  $dbHan = new dbHandler();
    //  $dbHan->hishow($plan_num);
  $dbHan->insert_plan($output_value,$plan_num);   



 echo json_encode($output_value);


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
            while($row1 = $smt->fetch_object()) { 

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


// Save Excel 2007 file
//echo date('H:i:s') , " Write to Excel2007 format" , EOL;
            $callStartTime = microtime(true);

            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
          //  $objWriter->save(str_replace('handler\get_prod_type.php', "xls_files/".$prod_colour."_".$prod_thick.'.xlsx', __FILE__));
            $callEndTime = microtime(true);
            $callTime = $callEndTime - $callStartTime;

            $callStartTime = microtime(true);
            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
            chmod(__FILE__, 0755);
              $objWriter->save(str_replace('handler/get_prod_type.php', "xls_files/".$genrate_num.$prod_colour."_".$prod_thick.'H.xls',__FILE__));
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
            while($row1 = $smt->fetch_object()) { 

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

            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
          //  $objWriter->save(str_replace('handler\get_prod_type.php', "xls_files/".$prod_colour."_".$prod_thick.'.xlsx', __FILE__));
            $callEndTime = microtime(true);
            $callTime = $callEndTime - $callStartTime;
          
             
            $callStartTime = microtime(true);

            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
              /*     H:\xamp\htdocs\crystal_xls\handler\get_prod_type.php      */

            chmod(__FILE__, 0755);
              $objWriter->save(str_replace('handler/get_prod_type.php', "xls_files/".$genrate_num.$prod_colour."_".$prod_thick.'B.xls',__FILE__));
            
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



