<?php 
error_reporting(0);
$dir    = '../sticker_files' ;
$files1 = scandir($dir);
//$files2 = scandir($dir, 1);

//print_r($files1);
//print_r($files2);
foreach ($files1 as $key => $value) {
//echo $value."<br>";

chmod('../sticker_files/'.$value,0755);   // change mode of file
	unlink('../sticker_files/'.$value);	  // delete all files in xls folder


}
echo "Delete all files.";


?>