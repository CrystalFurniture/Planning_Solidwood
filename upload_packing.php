<?php
ini_set('max_execution_time', 0); //0 is infinite

include 'conn.php';


$conn = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);
require_once('vendor/php-excel-reader/excel_reader2.php');
require_once('vendor/SpreadsheetReader.php');

error_reporting(E_ALL);

if (isset($_POST["submit"]))
{
    
    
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
			

                    $product_sql = "SELECT * FROM product_name WHERE prod_name = '".$Row[0]."'";

                    $result = mysqli_query($conn,$product_sql);

                    if (mysqli_num_rows($result) > 0)
					{
						$product_name_row = mysqli_fetch_assoc($result);

                        $product_id = $product_name_row['prod_id'];
						
						//echo $product_id ."</br>";
						
						$sql = "INSERT INTO product_details(prod_detail_id, prod_item_desc, prod_colour, prod_description, prod_copies, prod_thick, prod_width, prod_length, prod_material_type) VALUES
						('".$product_id."', '".$Row[0]."', '".$Row[1]."', '".$Row[2]."', '".$Row[3]."', '".$Row[4]."', '".$Row[5]."', '".$Row[6]."', '".$Row[1]."')";
						
						mysqli_query($conn, $sql);
						
                    }
					
             } 
        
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
    
</head>

<body>
<?php include_once 'LeftNavigation.php'; ?>
<div align = "center" id="containt">
    <h3> Upload Packing Excel File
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
                        <input type="submit" value="Upload Packing File" name="submit">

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
