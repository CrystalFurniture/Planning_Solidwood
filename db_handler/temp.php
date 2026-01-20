<?php
require_once "dbHandlerMysqli.php";

$dbHan = new dbHandlerMysqli();
$data =  $dbHan->getPlanList();

print_r($data);

/*$foo = new Foo; 

print $foo->getVarName(); // prints "aMemberVar Member Variable" 

print $foo->aMemberFunc();
*/
