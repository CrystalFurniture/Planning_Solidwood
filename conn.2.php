
<?php
 ini_set('max_execution_time', 0);

ERROR_REPORTING(0);
class DbConnect
{

    public $mysqli;

    public function getDbConnection()
    {

        date_default_timezone_set("Asia/Kolkata");
		$mysqli = new mysqli("localhost", "root", "", "new_csv_2021");
      //   $mysqli = new mysqli("localhost", "root", "", "");
        //	$mysqli = new mysqli("localhost", "mithilas", "anirudha123","mithilas_csv_db");
        if ($mysqli->connect_errno)
        {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
                $mysqli->connect_error;
        }
        return $mysqli;
    }

}

/* local database configation*/
define("HOST_NAME", "localhost");
define("DB_NAME", "new_csv_2021");
//define("DB_NAME", "");
define('USER_NAME', 'root');
define("PASSWORD", "");


/* local database configation*/


/* host database configation*/
// define("HOST_NAME", "localhost");
// define("DB_NAME", "mithilas_csv_db");
// define('USER_NAME', 'mithilas');
// define("PASSWORD", "anirudha123");


/* host database configation */


define("PRODUCT_NAME", "product_name");
define("PRODUCT_DETAILS", "product_details");

define('PARTY_NAME_TBL', 'party_name_tbl');

define("SALE_ORDER_TBL", "sale_order_tbl");
define("SALE_ORDER_DETAILS", "sale_order_details");
define("ORDER_TAX_TOTAL_TBL", "order_tax_total_tbl");
define("PRODUCT_COLOR_TBL", "product_color_tbl");

define("CUTTING_PLAN_PROCESS", "cutting_plan_process");
define("TABLE_DISPATCH", "tbl_dispatch");

	//error_reporting(0);
$dbHost = "localhost";
$dbDatabase = "test_phpsamples";
//$dbDatabase = "tally_io";
$dbPasswrod = "";
$dbUser = "root";

 define("HOSTNAME", "localhost");
 define("DBNAME", "tally_io");
 define('USERNAME', 'root');
 define("PASS", "");




//$connect = mysqli_connect($dbHost, $dbUser, $dbPasswrod, $dbDatabase) or die("Error : ".mysql_error());
 // Create connection Planning
 $connect = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);	
 
 // Create connection tally_io
 $connect_io = mysqli_connect(HOSTNAME,USERNAME,PASS,DBNAME);	
 



function filter_text($data) {
  $data = trim($data);
  $data = addslashes($data);
  //$data = htmlspecialchars($data);
  $data = str_replace("\n","",$data);
 // $data = str_replace(" ","",$data);
  return $data;
}

