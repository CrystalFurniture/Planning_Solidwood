<?php
// include class file
 require_once('../../vendor/php-excel-reader/excel_reader2.php');
require_once('../../vendor/SpreadsheetReader.php');

// initialize reader object
$excel = new Spreadsheet_Excel_Reader();

// read spreadsheet data
$excel->read('../../xls_files/58_Homag_CS-101_(DT-90).xls');

// print number of rows, columns and sheets
echo "Number of sheets: " . sizeof($excel->sheets) . "\n";
for ($x=0; $x<sizeof($excel->sheets); $x++) {
  echo "Number of rows in sheet " . ($x+1) . ": " . $excel->sheets[$x]["numRows"] . "\n";
  echo "Number of columns in sheet " . ($x+1) . ": " . $excel->sheets[$x]["numCols"] . "\n";
}
?>