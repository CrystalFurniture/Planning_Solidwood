<?php
ini_set('max_execution_time', 0); //0 is infinite

include '../conn.php';


$conn = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);
require_once('vendor/php-excel-reader/excel_reader2.php');
require_once('vendor/SpreadsheetReader.php');

if (isset($_POST["submit"]))
{
    
    
  $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
  
  if(in_array($_FILES["file"]["type"],$allowedFileType)){

        $targetPath = '../uploads/'.$_FILES['file']['name'];
        move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);
        
        $Reader = new SpreadsheetReader($targetPath);
        
        $sheetCount = count($Reader->sheets());
        for($i = 1; $i <= $sheetCount; $i++)
        {
            
            $Reader->ChangeSheet($i);
            
            foreach ($Reader as $Row)
            {
					
					// Query To insert in db Start

                    $party_sql = 'SELECT * FROM '.PARTY_NAME_TBL 
                        ." WHERE party_name LIKE '%".$Row[0]."%'";

                        $result=mysqli_query($conn,$party_sql);

                    if (mysqli_num_rows($result) > 0) {
						$party_name_row = mysqli_fetch_assoc($result);

                        $party_id = $party_name_row['party_id'];
                        echo $Row[20] . " party_id = $party_id </br>";
                    } else {
                        $sql = "INSERT INTO ".PARTY_NAME_TBL
                            ." (party_name) VALUES ('".$Row[0]."')";
							
							mysqli_query($conn, $sql);
                        $party_id = mysqli_insert_id($conn);
                        echo $Row[20] . " party_id = $party_id </br>";
                    }

                    /* $UNIX_DATE = ($my_array[1][5] - 25569) * 86400;
                    $ord_date = gmdate('Y-m-d', $UNIX_DATE); */
					
					
                    $queryOrderSql = 'SELECT * FROM '.SALE_ORDER_TBL." WHERE order_num = '".$Row[2]."'";

                    $orderFetched = mysqli_query($conn,$queryOrderSql);

                    if (mysqli_num_rows($orderFetched) > 0) {
						$order_row = mysqli_fetch_assoc($orderFetched);

                        $order_id = $order_row['order_id'];
						} else {
                        // preparing query for inserting order
                        $sql = 'INSERT INTO '.SALE_ORDER_TBL
                            ." (order_num,ord_date,party_id) VALUES('".$Row[2]."','".$Row[3]."','".$party_id."')";

							mysqli_query($conn, $sql);

                        $order_id = mysqli_insert_id($conn);
                    }
					
					// Color Query
						$color = 'SELECT * FROM '.PRODUCT_COLOR_TBL." WHERE product_color = '".$Row[8]."'";

                    $colorFetched = mysqli_query($conn,$color);

                            if (mysqli_num_rows($colorFetched) > 0) {
								$row_color = mysqli_fetch_assoc($colorFetched);
                                    $color_id = $row_color['product_color_id'];
                                
                            } else {
							   $color_stmt = 'INSERT INTO '.PRODUCT_COLOR_TBL.'(product_color) VALUES ("'.$Row[8].'")';

								mysqli_query($conn, $color_stmt);

								$color_id = mysqli_insert_id($conn);
                            }
							
					// Order Details
						$detail = 'SELECT * FROM '.SALE_ORDER_DETAILS." WHERE order_id = '".$order_id."' AND item_code = '".$Row[4]."' And item_color_id = '".$color_id."' AND item_size = '".$Row[7]."'";

                    $detailFetched = mysqli_query($conn,$detail);

                            if (mysqli_num_rows($detailFetched) > 0) {
								
								$sql = 'UPDATE '.SALE_ORDER_DETAILS." SET item_description='".$Row[5]."', item_qty = '".$Row[19]."' ,production_qty =  '".$Row[11]."',item_bal_qty = '".$Row[20]."' WHERE order_id = '".$order_id."' AND item_code = '".$Row[4]."' And item_color_id = '".$color_id."' AND item_size = '".$Row[7]."'";

                                mysqli_query($conn, $sql);
								
                            } else {
							   $stmt = 'INSERT INTO '.SALE_ORDER_DETAILS
                                .' (order_id,item_code,item_description,item_size,item_color_id,item_qty,production_qty,item_bal_qty) VALUES ("'.$order_id.'", "'.$Row[4].'", "'.$Row[5].'", "'.$Row[7].'", "'.$color_id.'", "'.$Row[19].'", "'.$Row[11].'", "'.$Row[20].'")';

								mysqli_query($conn, $stmt);
                            }
							


                            
					// Query To insert in db end
                
             }
        
         }
		 
		             unlink($targetPath);

  }
  
  else
  { 
        $type = "error";
        $message = "Invalid File Type. Upload Excel File.";
  }
}
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../css/upload.css">
</head>

<body>
<?php include_once '../LeftNavigation.php'; ?>
<div align = "center" id="containt">
    <h3> Upload Order Excel File
    </h3>
    <br><br>
    <div id="upload_form">
        <br><br>
        <form action="" method="post"  enctype="multipart/form-data">
            <br>
            <table border="0">
                <tr>
                    <td>
			<input type="file" name="file" id="file" accept=".xls,.xlsx">                    </td>
                </tr>

                <tr>
                    <td style="height: 50px;"></td>
                </tr>
                <tr>
                    <td>
                        <input type="submit" value="Upload Order Excel File" name="submit">

                    </td>

                </tr>

            </table>
            <br>

</body>
</html>
