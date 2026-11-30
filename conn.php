
<?php
 ini_set('max_execution_time', 0);

ERROR_REPORTING(0);
class DbConnect
{

    public $mysqli;

    public function getDbConnection()
    {

        date_default_timezone_set("Asia/Kolkata");
		$mysqli = new mysqli(HOST_NAME, USER_NAME, PASSWORD, DB_NAME);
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
define("HOST_NAME", "192.168.1.111");
define("DB_NAME", "crystal_solidwood");
//define("DB_NAME", "");
define('USER_NAME', 'RemoteUser');   // 'root' is refused by 192.168.1.111 when connecting from another PC
define("PASSWORD", "");


/* local database configation*/


/* tally database configuration - the ONLY place to change the tally database.
   Every page connects to it through getTallyConnection() (connPHP.php uses it too). */
define("TALLY_HOST_NAME", HOST_NAME);
define("TALLY_DB_NAME", "tally_io");
define("TALLY_USER_NAME", USER_NAME);
define("TALLY_PASSWORD", PASSWORD);

if (!function_exists('getTallyConnection')) {
    /** New mysqli connection to the tally database (tbl_finishedgoods, ordereport, tbl_carton, ...). */
    function getTallyConnection()
    {
        $tally = mysqli_connect(TALLY_HOST_NAME, TALLY_USER_NAME, TALLY_PASSWORD, TALLY_DB_NAME);
        if (!$tally) {
            die("Tally database connection failed: " . mysqli_connect_error());
        }
        return $tally;
    }
}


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
$dbHost = HOST_NAME;
$dbDatabase = "test_phpsamples";
//$dbDatabase = "tally_io";
$dbPasswrod = PASSWORD;
$dbUser = USER_NAME;

$connect = mysqli_connect($dbHost, $dbUser, $dbPasswrod, $dbDatabase) or die("Error : ".mysqli_connect_error());



function filter_text($data) {
  $data = trim($data);
  $data = addslashes($data);
  //$data = htmlspecialchars($data);
  $data = str_replace("\n","",$data);
 // $data = str_replace(" ","",$data);
  return $data;
}

