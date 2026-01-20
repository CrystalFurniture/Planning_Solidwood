<?php
header('Location: show_order_list.php');
// # define file array
// $files = array(
//     'http://google.com/images/logo.png',
//     'http://upload.wikimedia.org/wikipedia/commons/thumb/5/53/Wikipedia-logo-en-big.png/220px-Wikipedia-logo-en-big.png'
// );

// # create new zip opbject
// $zip = new ZipArchive();

// # create a temp file & open it
// $tmp_file = tempnam('.','');
// $zip->open($tmp_file, ZipArchive::CREATE);

// # loop through each file
// foreach($files as $file){

//     # download file
//     $download_file = file_get_contents($file);

//     #add it to the zip
//     $zip->addFromString(basename($file),$download_file);

// }

// # close zip
// $zip->close();

// # send the file to the browser as a download
// header('Content-disposition: attachment; filename=download.zip');
// header('Content-type: application/zip');
// readfile($tmp_file);





// $objPHPExcel_update = PHPExcel_IOFactory::load("../xls_files/".$row1->prod_colour."_".$row1->prod_thick."_B.xls");
// $objPHPExcel_update->setActiveSheetIndex(0);
// $row = $objPHPExcel_update->getActiveSheet()->getHighestRow()+1;
// //    echo "row= ".$row;
// //    echo " Description = " .$row1->prod_description;   prod_copies * $qty[$i]
//           $objPHPExcel_update->getActiveSheet()->SetCellValue('A'.$row,$row1->prod_length);
//           $objPHPExcel_update->getActiveSheet()->SetCellValue('B'.$row,$row1->prod_width);
//           $objPHPExcel_update->getActiveSheet()->SetCellValue('C'.$row,$row1->prod_copies * $qty[$i]);
//           $objPHPExcel_update->getActiveSheet()->SetCellValue('D'.$row,$row1->prod_can_rotate);
//           $objPHPExcel_update->getActiveSheet()->SetCellValue('E'.$row,$row1->prod_description);

// $objWriter_update = new PHPExcel_Writer_Excel2007($objPHPExcel_update);
// // $objWriter_update->save("../xls_files/".$row1->prod_colour."_".$row1->prod_thick.".xlsx");

// $objWriter_update = PHPExcel_IOFactory::createWriter($objPHPExcel_update, 'Excel5');
// $objWriter_update->save("../xls_files/".$row1->prod_colour."_".$row1->prod_thick."_B.xls");






$file = Array();
$files = Array();

$file['file_name']  = "Student.txt";
$files[0] = $file;

$file['file_name']  = "Emp.txt";
$files[1] = $file;

echo json_encode($files);



?>

