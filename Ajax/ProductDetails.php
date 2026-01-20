<?php
ini_set('display_errors', 'on');
session_start();
set_time_limit(0);
include_once('../conn.php');
$conn = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);


$Hardware = stripslashes($_POST['Product']);

$Hardware = mysqli_real_escape_string($conn, $Hardware);


$sql = mysqli_query($conn, "SELECT prod_name, prod_description, prod_copies FROM `product_name` pn INNER JOIN product_details pd on pn.prod_id = pd.prod_detail_id where UPPER(pd.prod_material_type) LIKE '%Hardware%' AND REPLACE(NewProductName, ' ','') = REPLACE('".$Hardware."', ' ', '')"); 



$response = "<span style='font-weight: 900;'>".$Hardware." </span> ";

$response .= "<table class='display dataTable' width='100%'>
                
                <tr>
                    <th  style='text-decoration: underline;text-align: center;'>Product Name </th>
                </tr>";


while( $row = mysqli_fetch_array($sql) ){
    $response .= "<tr>";
    $response .= "<td style='padding: 10px;text-align: center;'>".$row['prod_name']."</td>";
    $response .= "</tr>";


}
$response .= "</table>";

echo $response;
exit;