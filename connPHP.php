<?php

 //connection TO PHP to TALLY system - database is set in conn.php (TALLY_DB_NAME)
 include_once __DIR__ . '/conn.php';
 $connectPHP = getTallyConnection();
 error_reporting(E_ALL);
 
