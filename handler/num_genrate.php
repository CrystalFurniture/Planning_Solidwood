<?php 
error_reporting(0);
$fp = fopen('count.txt', 'c+');
flock($fp, LOCK_EX);

$count = (int)fread($fp, filesize('count.txt'));
ftruncate($fp, 0);
fseek($fp, 0);
fwrite($fp, $count + 1);

flock($fp, LOCK_UN);
fclose($fp);
$variable_from_file = (int)file_get_contents('count.txt');
echo $variable_from_file;
