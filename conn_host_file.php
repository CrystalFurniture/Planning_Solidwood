<?php
class DbConnect
{

    public $mysqli;

    public function getDbConnection()
    {

        date_default_timezone_set("Asia/Kolkata");
        //	$mysqli = new mysqli("localhost", "root", "", "csv_db");
        $mysqli = new mysqli("localhost", "mithilas", "anirudha123","mithilas_csv_db");
        if ($mysqli->connect_errno)
        {
            echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
                $mysqli->connect_error;
        }
        return $mysqli;
    }

}

/* local database configation*/
// define("HOST_NAME", "localhost");
// define("DB_NAME", "csv_db");
// define('USER_NAME', 'root');
// define("PASSWORD", "");


/* local database configation*/


/* host database configation*/
define("HOST_NAME", "localhost");
define("DB_NAME", "mithilas_csv_db");
define('USER_NAME', 'mithilas');
define("PASSWORD", "anirudha123");


/* host database configation*/


define("PRODUCT_NAME", "product_name");
define("PRODUCT_DETAILS", "product_details");

define('PARTY_NAME_TBL', 'party_name_tbl');

define("SALE_ORDER_TBL", "sale_order_tbl");
define("SALE_ORDER_DETAILS", "sale_order_details");
define("ORDER_TAX_TOTAL_TBL", "order_tax_total_tbl");
define("PRODUCT_COLOR_TBL", "product_color_tbl");

define("CUTTING_PLAN_PROCESS", "cutting_plan_process");

?>