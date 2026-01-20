<?php
error_reporting(E_ALL);

include_once('conn.php');
$db= new DbConnect();
$mysqli=$db->getDbConnection();

//$cust_id=1;
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
        $mysqli->connect_error;
}

$qty=50;


require_once 'Classes/PHPExcel.php';
require_once 'Classes/PHPExcel/IOFactory.php';

$objPHPExcel = PHPExcel_IOFactory::load("xls_files/225818.0mm.xls");
$objPHPExcel->setActiveSheetIndex(0);
$row = $objPHPExcel->getActiveSheet()->getHighestRow()+1;
echo "row= ".$row;
$sql = "SELECT * FROM product_details WHERE prod_detail_id ='1'
                                       AND prod_colour = '2258' AND prod_thick = '18.0mm'";
$smt=$mysqli->query($sql);
while($row2 = $smt->fetch_object()) {
    echo $row2->prod_description;

    $objPHPExcel->getActiveSheet()->SetCellValue('A'.$row,$row2->prod_description);
    $objPHPExcel->getActiveSheet()->SetCellValue('B'.$row,$row2->prod_copies * $qty);
    $objPHPExcel->getActiveSheet()->SetCellValue('C'.$row,$row2->prod_thick);
    $objPHPExcel->getActiveSheet()->SetCellValue('D'.$row,$row2->prod_width );
    $objPHPExcel->getActiveSheet()->SetCellValue('E'.$row,$row2->prod_length);
    $objPHPExcel->getActiveSheet()->SetCellValue('F'.$row,$row2->prod_material);
    $objPHPExcel->getActiveSheet()->SetCellValue('G'.$row,$row2->prod_can_rotate);
    $objPHPExcel->getActiveSheet()->SetCellValue('H'.$row,$row2->prod_banding);

    $row++;

}

$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
$objWriter->save('xls_files/225818.0mm.xlsx');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('xls_files/225818.0mm.xls');








// ini_set('display_errors', TRUE);
// ini_set('display_startup_errors', TRUE);
// date_default_timezone_set('Asia/Kolkata');

// define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

// /** Include PHPExcel */
// require_once 'Classes/PHPExcel.php';
// require_once 'Classes/PHPExcel/IOFactory.php';

//                                $objPHPExcel = PHPExcel_IOFactory::load("xls_files/22589.0mm.xls");
//                                $objPHPExcel->setActiveSheetIndex(0);
//                                $row = $objPHPExcel->getActiveSheet()->getHighestRow()+1;
// echo "row= ".$row;
//                                $sql = "SELECT * FROM product_details WHERE prod_detail_id ='1'
//                                       AND prod_colour = '2258' AND prod_thick = '18.0mm'";
//                               $smt=$mysqli->query($sql);
//                               while($row2 = $smt->fetch_object()) { 
//                               	echo $row2->prod_description;

//                               $objPHPExcel->getActiveSheet()->SetCellValue('A'.$row,$row2->prod_description);
//                               $objPHPExcel->getActiveSheet()->SetCellValue('B'.$row,$row2->prod_copies * $qty);
//                               $objPHPExcel->getActiveSheet()->SetCellValue('C'.$row,$row2->prod_thick);
//                               $objPHPExcel->getActiveSheet()->SetCellValue('D'.$row,$row2->prod_width );
//                               $objPHPExcel->getActiveSheet()->SetCellValue('E'.$row,$row2->prod_length);
//                               $objPHPExcel->getActiveSheet()->SetCellValue('F'.$row,$row2->prod_material);
//                               $objPHPExcel->getActiveSheet()->SetCellValue('G'.$row,$row2->prod_can_rotate);
//                               $objPHPExcel->getActiveSheet()->SetCellValue('H'.$row,$row2->prod_banding);

//                               $row++;

//                               }

//                               $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
//                               echo $objWriter->save("xls_files/22589.0mm.xls");




?>
