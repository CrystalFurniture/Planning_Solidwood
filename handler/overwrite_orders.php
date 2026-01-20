<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include_once('../conn.php');
$db= new DbConnect();
$mysqli = $db->getDbConnection();
if ($mysqli->connect_errno)
{
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " .
        $mysqli->connect_error;
}
//
//var_dump($_POST['']);

if (!empty($_POST) && isset($_POST['overwrite']) && !empty($_POST['overwrite'])) {

    foreach ($_POST['overwrite'] as $my_array) {

        $partySql = "SELECT * FROM " . PARTY_NAME_TBL . " WHERE party_name LIKE '%" . $my_array[1][1] . "%'";

        $result = $mysqli->query($partySql)->fetch_assoc();

        $party_id = $result['party_id'];

        $UNIX_DATE = ($my_array[1][5] - 25569) * 86400;
        $ord_date = gmdate('Y-m-d', $UNIX_DATE);

        // preparing query for querying order
        $queryOrderSql = 'SELECT * FROM '.SALE_ORDER_TBL." WHERE order_num = '".$my_array[1][3]."' ORDER BY order_id DESC LIMIT 1";

        $orderFetched = $mysqli->query($queryOrderSql);

        if ($orderFetched->num_rows > 0) {

            // preparing query for inserting order
            $sql = 'UPDATE '. SALE_ORDER_TBL . ' SET '
                . "ord_date = ?, party_id = ? WHERE order_num= ?" ;

            $stmt = $mysqli->prepare($sql);

            $stmt->bind_param('sss', $ord_date, $party_id, $my_array[1][3]);

            $stmt->execute();

            $order = $orderFetched->fetch_assoc();

            $order_id = $order['order_id'];

        } else {

            // preparing query for inserting order
            $sql = 'INSERT INTO '.SALE_ORDER_TBL
                ." (order_num,ord_date,party_id) VALUES('".$my_array[1][3]."','".$ord_date."','".$party_id."')";

            $mysqli->query($sql);

            $order_id = $mysqli->insert_id;
        }

        $ord_date = date("$ord_date h:i:s");

//        echo 'ord_date = '.$ord_date;

        $row_count = 4;

        while ($row_count < count($my_array)) {
            $sql = 'SELECT * FROM '.PRODUCT_COLOR_TBL." WHERE product_color = '".$my_array[$row_count][5]."'";

            $get_color_stmt = $mysqli->query($sql);

            if ($get_color_stmt->num_rows == 0) {
                $color_stmt = $mysqli->prepare('INSERT INTO '.PRODUCT_COLOR_TBL.'(product_color) VALUES (?)');
                $color_stmt->bind_param('s', $my_array[$row_count][5]);
                $color_stmt->execute();
                $color_id = $color_stmt->insert_id;
            } else {

                while ($row_color = $get_color_stmt->fetch_assoc()) {
                    $color_id = $row_color['product_color_id'];
                }
            }

            $temp = 0;

            $queryOrderItem = "SELECT * FROM " . SALE_ORDER_DETAILS . " WHERE order_id='$order_id' AND item_code = '". $my_array[$row_count][1] ."' ORDER BY item_no_id DESC LIMIT 1";

            $resultOrders = $mysqli->query($queryOrderItem);


            // checking if the product already exists if yes then overwrite it
            if ($resultOrders->num_rows > 0) {
                $orderItem = $resultOrders->fetch_assoc();
                $stmt = $mysqli->prepare('UPDATE ' . SALE_ORDER_DETAILS
                    . ' SET order_id = ?, item_code = ?, item_std = ?, item_description = ?, item_size = ?, item_color_id = ?, item_qty = ?, production_qty = ?, item_bal_qty = ? WHERE item_no_id = ?');

                $stmt->bind_param('sssssssssi', $order_id, $my_array[$row_count][1], $my_array[$row_count][2], $my_array[$row_count][3], $my_array[$row_count][4], $color_id, $my_array[$row_count][6], $temp, $my_array[$row_count][6], $orderItem['item_no_id']);
                $stmt->execute();
            } else {
                $stmt = $mysqli->prepare('INSERT INTO ' . SALE_ORDER_DETAILS
                    . ' (order_id,item_code,item_std,item_description,item_size,item_color_id,item_qty,production_qty,item_bal_qty) VALUES (?,?,?,?,?,?,?,?,?)');

                $stmt->bind_param('sssssssss', $order_id, $my_array[$row_count][1], $my_array[$row_count][2], $my_array[$row_count][3], $my_array[$row_count][4], $color_id, $my_array[$row_count][6], $temp, $my_array[$row_count][6]);
                $stmt->execute();
            }

            ++$row_count;

            // checking if order's product list is ended or not
            if (($my_array[$row_count][0] == ' ' || empty($my_array[$row_count][0])) && ($my_array[$row_count][1] == ' ' || empty($my_array[$row_count][1]))) {
                $stmt = $mysqli->prepare('INSERT INTO '.ORDER_TAX_TOTAL_TBL
                    .'(order_id,cenvat_duty_rate,cst_rate,item_grand_total) VALUES (?,?,?,?)');
                $stmt->bind_param('ssss', $order_id, $my_array[$row_count + 1][7], $my_array[$row_count + 2][7], $my_array[$row_count + 3][8]);
                $stmt->execute();
                break;
            }
        }
    }

    echo json_encode(['status' => 200]);
    exit;
}
echo json_encode(['status' => 204]);
exit;