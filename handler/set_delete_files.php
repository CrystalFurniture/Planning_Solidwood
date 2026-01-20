<?php 
error_reporting(0);
$dir    = '../xls_files' ;
$files1 = scandir($dir);
//$files2 = scandir($dir, 1);

//print_r($files1);
//print_r($files2);
foreach ($files1 as $key => $value) {
//echo $value."<br>";

/*chmod('../xls_files/'.$value,0755);   // change mode of file
	unlink('../xls_files/'.$value);	*/  // delete all files in xls folder


}
echo "Delete all files.";


 ?>