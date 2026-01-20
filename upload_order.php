<?php
ini_set('max_execution_time', 0); //0 is infinite

include 'conn.php';


$conn = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);
require_once('vendor/php-excel-reader/excel_reader2.php');
require_once('vendor/SpreadsheetReader.php');

if (isset($_POST["submit"]))
{
    error_reporting(0);
    
  $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
  
  if(!empty($_FILES["file"]["type"])){
  
		

        $targetPath = 'uploads/'.$_FILES['file']['name'];
        move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);
        
        $Reader = new SpreadsheetReader($targetPath);
        
        $sheetCount = count($Reader->sheets());
        for($i = 1; $i <= $sheetCount; $i++)
        {
            
            $Reader->ChangeSheet($i);
            
            foreach ($Reader as $Row)
            { // Start For each
			
					$orderVoucher = $Row[4];

						$partyName = addslashes($Row[0]);
					
					// Query To insert in db Start
					
					//Party Name

                    $party_sql = 'SELECT * FROM '.PARTY_NAME_TBL 
                        ." WHERE party_name = '".$partyName."'";

                        $result=mysqli_query($conn,$party_sql);

                    if (mysqli_num_rows($result) > 0) {
						$party_name_row = mysqli_fetch_assoc($result);

                        $party_id = $party_name_row['party_id'];
                        //echo $Row[20] . " party_id = $party_id </br>";
                    } else {
                        $sql = "INSERT INTO ".PARTY_NAME_TBL
                            ." (party_name) VALUES ('".$partyName."')";
							
							mysqli_query($conn, $sql);
                        $party_id = mysqli_insert_id($conn);
                        //echo $Row[20] . " party_id = $party_id </br>";
                    }

                    /* $UNIX_DATE = ($my_array[1][5] - 25569) * 86400;
                    $ord_date = gmdate('Y-m-d', $UNIX_DATE); */
					
					// Order Query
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
						$color = 'SELECT * FROM '.PRODUCT_COLOR_TBL." WHERE product_color = '".$Row[9]."'";

                    $colorFetched = mysqli_query($conn,$color);

                            if (mysqli_num_rows($colorFetched) > 0) {
								$row_color = mysqli_fetch_assoc($colorFetched);
                                    $color_id = $row_color['product_color_id'];
                                
                            } else {
							   $color_stmt = 'INSERT INTO '.PRODUCT_COLOR_TBL.'(product_color) VALUES ("'.$Row[9].'")';

								mysqli_query($conn, $color_stmt);

								$color_id = mysqli_insert_id($conn);
                            }
							
					// Order Details
						$detail = 'SELECT * FROM '.SALE_ORDER_DETAILS." WHERE order_id = '".$order_id."' AND item_code = '".$Row[5]."' And item_color_id = '".$color_id."' AND item_size = '".$Row[8]."'";

                    $detailFetched = mysqli_query($conn,$detail);

                            if (mysqli_num_rows($detailFetched) > 0) {
									
									$row_detail = mysqli_fetch_assoc($detailFetched);
                                    $detail_id = $row_detail['item_no_id'];
/* 
								$sql = 'UPDATE '.SALE_ORDER_DETAILS." SET item_description='".$Row[6]."', item_qty = '".$Row[20]."' ,item_std = '".$Row[22]."' ,production_qty =  '".$Row[12]."',item_bal_qty = '".$Row[21]."' WHERE order_id = '".$order_id."' AND item_code = '".$Row[5]."' And item_color_id = '".$color_id."' AND item_size = '".$Row[8]."'";

                                mysqli_query($conn, $sql);
 */								
                            } else {
							   $stmt = 'INSERT INTO '.SALE_ORDER_DETAILS
                                .' (order_id,item_code,item_description,item_size,item_color_id,item_qty,production_qty,item_bal_qty,item_std) VALUES ("'.$order_id.'", "'.$Row[5].'", "'.$Row[6].'", "'.$Row[8].'", "'.$color_id.'", "'.$Row[20].'", "'.$Row[12].'", "'.$Row[21].'", "'.$Row[22].'")';

								mysqli_query($conn, $stmt);
								
								$detail_id = mysqli_insert_id($conn);
                            }
		
                       
					// Query To insert in db end
                
             } // End For each
			 
			 
        
         }
		 
             unlink($targetPath);
				$message = "Uploaded Excel File Successfully.";
				echo "<script type='text/javascript'>alert('$message');</script>";

  }
  
  else
  { 
        $type = "error";
		$message = "Invalid File Type. Upload Excel File.";
		echo "<script type='text/javascript'>alert('$message');</script>";
  }
}
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/upload.css">
</head>

<body>
<?php include_once 'LeftNavigation.php'; ?>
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
            <!-- <span id="my_msg">
			<?php 
			/*
			echo $myerr; unset($my_array); $my_array = array(); ?> </span>-->
            <ul id="fileList">
                <?php foreach ($li_tag as $key => $value) {
                    echo "$value";
                } ?>
            </ul>
			*/
			?>

        </form>
        <?php
        if (!empty($overwriteList) && isset($overwriteList)) {?>
            <h3>You have already uploaded following orders, do you want to overwrite it?</h3>
            <form id="overwrite-form" align="left">
                <ul style="list-style: none">
                    <?php
                    foreach ($overwriteList as $key => $singleOrder) {
//                         echo "$key";
                        // echo '<pre>';
                        // print_r($singleOrder);
                        // echo '</pre>';
                        // echo '<br/>';
                        ?>
                        <li> <input type="checkbox" name="item_index[]" value="<?php echo $key; ?>"/> Order No.: <?php echo $singleOrder[1][3]?></li>
                    <?php
                    } ?>
                </ul>
                <input type="submit" value="Overwrite Selected" />
            </form>
        <?php
        }
        ?>
    </div>

</div>
<script src="js/jquery-1.11.1.min.js"></script>
<script>
    var overwriteList = <?php echo !empty($overwriteList) ? json_encode($overwriteList) : "null"; ?>;

    console.log(overwriteList);

    $('#overwrite-form').on('submit', function (e) {
        e.preventDefault();
        var selectedOrderIndexes = $(this).serializeArray();
        var selectedOrders = [];
        for(var index in selectedOrderIndexes) {
            selectedOrders.push(overwriteList[selectedOrderIndexes[index]['value']]);
        }

        $.ajax({
            url: 'handler/overwrite_orders.php',
            data: {overwrite: selectedOrders},
            type: "POST",
            dataType: 'json',
            success: function (result) {
                if (result.status == 200) {
                    alert("done");
                } else {
                    alert ('some error occurred');
                }
            }
        });

        console.log(selectedOrders);
    });

</script>


</body>
</html>
