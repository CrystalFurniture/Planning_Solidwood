<?php 
error_reporting(0);
$dir    = '../xls_files' ;
$files1 = scandir($dir);
//$files2 = scandir($dir, 1);

//print_r($files1);
//print_r($files2);
foreach ($files1 as $key => $value) {
//echo $value."<br>";

chmod('../xls_files/'.$value,0755);
	unlink('../xls_files/'.$value);	


}
echo "Delete all files.";


 ?>