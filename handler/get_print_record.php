<?php 
include_once('../conn.php');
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

	if (isset($_POST['product_name'])) {
		
	//header("location:http://google.co.in")
		$prod_name = $_POST['product_name'];
?>

<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo $prod_name; ?></title>
	
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-theme.css"> -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css"> -->

	  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">
	  <link rel="stylesheet" type="text/css" href="  https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
</head>


<body> 
<div class="container-fluid">
<div id="col-md-12">


<span>&nbsp; </span>
	<h2 style="text-align: center;"><?php echo $prod_name; ?></h2>
<span>&nbsp; </span>
<span>&nbsp; </span>
<table id="example" class="display table" style="width:100%" data-page-length="200" >
        <thead>
			<tr>
				<th>Description</th>
				<th>Color</th>
				<th>No. of Copies</th>
				<th>Thickness</th>
				<th>Width</th>
				<th>Length</th>
				<th>Rotate</th>
				<th>Edgebinding</th>
			</tr>
		</thead>
	<tbody>

<?php
	$sql ="SELECT * FROM product_name pn INNER JOIN product_details pd ON
			pn.prod_id = pd.prod_detail_id
			WHERE prod_name = '$prod_name' AND prod_material_type = 'Sheet Good'";
	$result = mysqli_query($conn, $sql);
	while ($row = mysqli_fetch_array($result)){
		?>
  <tr>
    <td><?php echo $row['prod_description']; ?></td>
    <td><?php echo $row['prod_colour']; ?></td>
    <td><?php echo $row['prod_copies']; ?></td>
    <td><?php echo $row['prod_thick']; ?></td>
    <td><?php echo $row['prod_width']; ?></td>
    <td><?php echo $row['prod_length']; ?></td>
    <td><?php echo $row['prod_can_rotate']; ?></td>
    <td><?php echo $row['prod_banding']; ?></td>
  </tr>
	
		
	<?php
	}
echo '</tbody></table>';
echo '</div></div>';
	
	}
	else {
		echo "#";
	}
		
 ?>
 
 	
  <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>

  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>


  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>


  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/dataTables.jqueryui.min.js"></script>

  <script>

	$(document).ready(function() {
    $('#example').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'excel', 'pdf', 'print'
        ]
    } );
} );


  </script>

</body>

</html>
 
 