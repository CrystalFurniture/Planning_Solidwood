<?php
/**
 * PHPExcel - Excel data import to MySQL database script example
 * ==============================================================================
 * 
 * @version v1.0: PHPExcel_excel_to_mysql_demo.php 2016/03/03
 * @copyright Copyright (c) 2016, http://www.ilovephp.net
 * @author Sagar Deshmukh <sagarsdeshmukh91@gmail.com>
 * @SourceOfPHPExcel https://github.com/PHPOffice/PHPExcel, https://sourceforge.net/projects/phpexcelreader/
 * ==============================================================================
 *
 */
 include('conn.php');
 
 $servername = HOST_NAME;
$username = USER_NAME;
$password = PASSWORD;
$dbname =  DB_NAME;
// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

 
 if (isset($_POST['submit'])){
require 'Classes/PHPExcel/IOFactory.php';

// Mysql database


$target_dir = "uploads/Tally/";
$file = basename($_FILES["fileToUpload"]["name"]);;
$temp = explode(".", $file);
$inputfilename = 'filename' .'-'.date('d-m-Y'). '.' . end($temp);
//$inputfilename = basename($_FILES["fileToUpload"]["name"]);

$exceldata = array();

$target_file = $target_dir . $inputfilename;

if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        echo "The file ". $inputfilename. " has been uploaded.";
    


//  Read your Excel workbook
try
{
    $inputfiletype = PHPExcel_IOFactory::identify($target_file);
    $objReader = PHPExcel_IOFactory::createReader($inputfiletype);
    $objPHPExcel = $objReader->load($target_file);
}
catch(Exception $e)
{
    die('Error loading file "'.pathinfo($target_file,PATHINFO_BASENAME).'": '.$e->getMessage());
}

//  Get worksheet dimensions
$sheet = $objPHPExcel->getSheet(0); 
$highestRow = $sheet->getHighestRow(); 
$highestColumn = $sheet->getHighestColumn();

//  Loop through each row of the worksheet in turn
for ($row = 10; $row <= $highestRow; $row++)
{ 
    //  Read a row of data into an array
    $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row, NULL, TRUE, FALSE);
	
	$query = "SELECT * FROM purchse WHERE name = '".$rowData[0][0]."' AND  order_no = '".$rowData[0][2]."' AND  item = '".$rowData[0][3]."'";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0) {
               //  Insert row data array into your database of choice here
	$sql = "UPDATE purchse SET name='".$rowData[0][0]."', order_no='".$rowData[0][2]."', item='".$rowData[0][3]."', ordered ='".$rowData[0][14]."', production = '".$rowData[0][10]."', balance = '".$rowData[0][15]."' WHERE name = '".$rowData[0][0]."' AND  order_no = '".$rowData[0][2]."' AND  item = '".$rowData[0][3]."'";
	if (mysqli_query($conn, $sql)) {
		$exceldata[] = $rowData[0];
		} else {
		echo "Error: " . $sql . "<br>" . mysqli_error($conn);
		}
    }
		else{
    //  Insert row data array into your database of choice here
	$sql = "INSERT INTO purchse (name, order_no, item, production, ordered, balance)
			VALUES ('".$rowData[0][0]."', '".$rowData[0][2]."', '".$rowData[0][3]."', '".$rowData[0][10]."', '".$rowData[0][14]."', '".$rowData[0][15]."')";
	
	if (mysqli_query($conn, $sql)) {
		$exceldata[] = $rowData[0];
		} else {
		echo "Error: " . $sql . "<br>" . mysqli_error($conn);
		}
	}
}

// Print excel data
/* echo "<table>";
foreach ($exceldata as $index => $excelraw)
{
	echo "<tr>";
	foreach ($excelraw as $excelcolumn)
	{
		echo "<td>".$excelcolumn."</td>";
	}
	echo "</tr>";
}
echo "</table>";
 */
mysqli_close($conn);

	header("location: purchase.php");
	
	}
	else{
		
		echo "File Not Uploaded";
		
	}
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Crystal Furniture</title>
	
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-theme.css"> -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css"> -->
	  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">

    <style type="text/css">
        /*#menu_id_1{*/
            /*background-color: #1AAE88;*/
        /*}*/
        .menu-items:hover{
            background-color: #1AAE88;
        }
        #content{
            padding-top: 50px;
        }
        .item_description_span {
            margin-left: 0px;
            /*width: 150px;*/
        }
    </style>
</head>
<body>
<div class="container">
<?php include_once('LeftNavigation.php'); ?>
<!--  <form action="" method="post"> -->
<div id="col-md-10" style="margin:  40px 0 0 100px;">

<div class="panel panel-default">
    <div class="panel-body">
	
	
	<form method="post" enctype="multipart/form-data">
  <div class="form-group">
    <label for="fileToUpload">Choose File To Upload</label>
    <input type="file" class="form-control" id="file" name="fileToUpload"/>
  </div>
  
  <button type="submit" class="btn btn-success" name="submit">Submit</button>
</form>
	
	</div>
</div>




<table id="example" class="display" style="width:100%">
        <thead>
            <tr>
	    <th>Party Name</th>
		<th>Order No</th>
		<th>Plan No</th>
		<th>Item</th>
		<th>Ordered Qty</th>
		<th>Produced Qty</th>
		<th>Balance Qty</th>
            </tr>
        </thead>
        <tbody>
<?php
 $sql = "SELECT * FROM purchse where balance > 0";
$result = $conn->query($sql);

    // output data of each row
    while($row = $result->fetch_assoc()) { 
	?>

    <tr>
        <td><?php echo $row["name"] ?></td>
        <td><?php echo $row["order_no"] ?></td>
		<td><?php 
			$plan ="SELECT plan_num ,plan_details FROM plan_tbl" ;

            $stmt = $conn->query($plan);
					while ($row_plan = $stmt->fetch_assoc())
					{

						$plan_list = $row_plan['plan_details'];
					   
						$new = explode(":",$plan_list);
						
						print_r($new);
					
				if (in_array('715', $new))	{
				
					echo "found in the array";

					
				}				
            } // end inner of while

		?>
		</td>
        <td><?php echo $row["item"] ?></td>
        <td><?php echo $row["ordered"] ?></td>
        <td><?php echo $row["production"] ?></td>
        <td><?php echo $row["balance"] ?></td>
    </tr>
	<?php }
	?>
        </tbody>
        <tfoot>
            <tr>
	    <th>Party Name</th>
		<th>Order No</th>
		<th>Plan No</th>
		<th>Item</th>
		<th>Ordered Qty</th>
		<th>Produced Qty</th>
		<th>Balance Qty</th>
            </tr>
        </tfoot>
    </table>	

  <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
  <script>
 $(document).ready(function() {
    $('#example').DataTable();
} );
  </script>

</div>
<div class="loading"></div>
</div>
</body>
<script src="js/show_order_list.js"></script>
</html>
