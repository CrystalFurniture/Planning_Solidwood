<?php
 include('conn.php');
if(isset($_GET['plan'])){
	
	$plan = unserialize(base64_decode($_GET['plan']));
	
	$Bal = unserialize(base64_decode($_GET['Bal']));
	
	$id = unserialize(base64_decode($_GET['id']));
	
	
	
}else{
	header("location:index.php");
}

?>

<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <title>Admin Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
   <meta http-equiv="refresh" content="300" />

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,300i,400,400i,500,500i,600,600i,700,700i&amp;subset=latin-ext">
        	
  <link rel="stylesheet" type="text/css" href=" https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">

    <!-- Dashboard Core -->
    <link href="assets/css/dashboard.css" rel="stylesheet" />
    <!-- c3.js Charts Plugin -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>	
	
<!--===============================================================================================-->	
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">

<meta name="apple-mobile-web-app-title" content="Crystal Service App">

<link rel="shortcut icon" sizes="16x16" href="dashboard.png">
<link rel="shortcut icon" sizes="196x196" href="dashboard.png">
<link rel="apple-touch-icon-precomposed" href="dashboard.png">
	
	
	<style>
 /* Style the tab */
.tab {
  overflow: hidden;
  border: 1px solid #ccc;
  background-color: #f1f1f1;
}

/* Style the buttons inside the tab */
.tab button {
  background-color: inherit;
  float: left;
  border: none;
  outline: none;
  cursor: pointer;
  padding: 14px 16px;
  transition: 0.3s;
  font-size: 17px;
}

/* Change background color of buttons on hover */
.tab button:hover {
  background-color: #ddd;
}

/* Create an active/current tablink class */
.tab button.active {
  background-color: #ccc;
}


.tabcontent {
  display: none;
  padding: 6px 12px;
  border: 1px solid #ccc;
  border-top: none;
}
table.dataTable {
    width: 100% !important;
}

</style>
  <body class="">
    <div class="page">
      <div class="page-main">
<?php include 'nav.php'; ?>

	  <div class="my-3 my-md-5">
          <div class="container">
            <div class="page-header">
			  
			 <a href="index.php" >
			 <h1 class="page-title" style="padding-right: 20px;">
					<i class="fa fa-home" aria-hidden="true"></i>
              </h1>
			  </a>

			
              <h1 class="page-title">
                Details For - <?php echo $plan ." - Bal -". $Bal ; ?>
              </h1>
            </div>
			<div class="tab">
				<button class="tablinks" onclick="planTab(event, 'Assigned')">Users</button>
				<button class="tablinks" onclick="planTab(event, 'Unassigned')">Plan Details</button>
				<button class="tablinks" onclick="planTab(event, 'PartList')">Part List</button>
			</div>
				<div id="Assigned" class="tabcontent" style="display: block;">
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-hover table-outline table-vcenter text-nowrap card-table" id="assign" data-page-length='50' >
                      <thead>
                        <tr>
                          <th class="text-center w-1">Sr No</th>
                          <th>Machine</th>
                          
                          <th>User</th>
                          <th  class="text-center">Accepted On</th>
                          
                          <th  class="text-center">Completed On</th>
                          
                          
                          
                        </tr>
                      </thead>
                      <tbody>
					  	<?php 
							$query = mysqli_query($conn, "SELECT * from tbl_revise tr inner join revise_plan rp on tr.pln_id = rp.rev_id where rp.rev_id = '".$id."'  ORDER BY tr.pln_id ASC ");

							$counter = 1;
							error_reporting(E_ALL);

							$row = mysqli_fetch_array($query);
								
					?>

					  
					  
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="text-transform:Capitalize;font-weight: 800;"><?php echo "Cutting" ?></div>
                           
                          </td>
                           
						   <td class="text-center">
								<div class="text-bar">
								<?php $cut = mysqli_query($conn, "SELECT * from users where id = '".$row['cut_user']."'");		
									$cut_user = mysqli_fetch_array($cut);						

								echo $cut_user['username'] ?></div>
	                       </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['cut_date'] ." - ". $row['cut_time'] ;?></div>
                          </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['complete_cutDate'] ." - ". $row['complete_cutTime'] ;?></div>
                          </td>
                        </tr>
						
							
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="text-transform:Capitalize;font-weight: 800;"><?php echo "EdgeBinding" ?></div>
                           
                          </td>
                           
						   <td class="text-center">
								<div class="text-bar">
								<?php $bind = mysqli_query($conn, "SELECT * from users where id = '".$row['bind_user']."'");		
									$bind_user = mysqli_fetch_array($bind);						

								echo $bind_user['username'] ?></div>
	                       </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['bind_date']  ." - ". $row['bind_time'] ;?></div>
                          </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['complete_bindDate'] ." - ". $row['complete_bindTime'] ;?></div>
                          </td>
                        </tr>
							
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="text-transform:Capitalize;font-weight: 800;"><?php echo "CNC" ?></div>
                           
                          </td>
                           
						   <td class="text-center">
								<div class="text-bar">
								<?php $cnc = mysqli_query($conn, "SELECT * from users where id = '".$row['cnc_user']."'");		
									$cnc_user = mysqli_fetch_array($cnc);						

								echo $cnc_user['username'] ?></div>
	                       </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['cnc_date'] ." - ". $row['cnc_time'] ; ?></div>
                          </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['complete_cncDate'] ." - ". $row['complete_cncTime'] ;?></div>
                          </td>
                        </tr>
						
							
							
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="text-transform:Capitalize;font-weight: 800;"><?php echo "Painting" ?></div>
                           
                          </td>
                           
						   <td class="text-center">
								<div class="text-bar">
								<?php $paint = mysqli_query($conn, "SELECT * from users where id = '".$row['paint_user']."'");		
								$num_paint = mysqli_num_rows($paint);
								// No painting material
								if ($num_paint == 0){
									echo "NA";
								}else{
										$paint_user = mysqli_fetch_array($paint);						

										echo $paint_user['username'];
								} 
								?>
									</div>
	                       </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['paint_date']  ." - ". $row['paint_time'] ;?></div>
                          </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['complete_paintDate'] ." - ". $row['complete_paintTime'] ;?></div>
                          </td>
                        </tr>
							
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="text-transform:Capitalize;font-weight: 800;"><?php echo "Assembly" ?></div>
                           
                          </td>
                           
						   <td class="text-center">
								<div class="text-bar">
								<?php $assembly = mysqli_query($conn, "SELECT * from users where id = '".$row['assembly_user']."'");		
								
								$num_assembly = mysqli_num_rows($assembly);
								// No painting material
								if ($num_assembly == 0){
									echo "NA";
								}else{
										$assembly_user = mysqli_fetch_array($assembly);						

										echo $assembly_user['username'];
								} 
								?>
									</div>
	                       </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['assembly_date'] ." - ". $row['assembly_time'] ; ?></div>
                          </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['complete_assemblyDate'] ." - ". $row['complete_assemblyTime'] ;?></div>
                          </td>
                        </tr>
						
							
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="text-transform:Capitalize;font-weight: 800;"><?php echo "Packing" ?></div>
                           
                          </td>
                           
						   <td class="text-center">
								<div class="text-bar">
								<?php $pack = mysqli_query($conn, "SELECT * from users where id = '".$row['pack_user']."'");		
									$pack_user = mysqli_fetch_array($pack);						

								echo $pack_user['username'] ?></div>
	                       </td>

						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['pack_date'] ." - ". $row['pack_time'] ; ?></div>
                          </td>
 
						   <td class="text-center">								
							 <div class="text-bar"><?php echo $row['complete_packDate'] ." - ". $row['complete_packTime'] ;?></div>
                          </td>
                       </tr>
						
							
                      </tbody>
                    </table>
 
                 </div>
                </div>
				</div>
												
												<!-- Plan Details -->
												
				<div id="Unassigned" class="tabcontent">
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-hover table-outline table-vcenter text-nowrap card-table" id="unassign" data-page-length='50' >
                      <thead>
                        <tr>
                          <th class="text-center w-1">Sr No</th>
                          <th>Party Name</th>
                          <th>Order No</th>
                          <th>Product Name</th>
                          <th>Color</th>
                          <th>Qty</th>
                          
                          
                        </tr>
                      </thead>
                      <tbody>
					  <?php
					  $i = 1;
					  $result = mysqli_query($conn,"SELECT * FROM plan_tbl WHERE plan_num ='".$plan."'");
						
						$sql = mysqli_fetch_array($result);
						$details = explode(':', $sql['plan_details']);
						$details = json_decode($sql['plan_details'],true);
					
						//print_r($details);
						
						foreach ($details as $key => $value) { 	

					?>
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $i++; ?></span>
                            </div>
                          </td>
                          <td>
                             <div style="font-weight: 800;"><?php echo $value['party_name'];?></div>
                          </td>
                           
                          <td>
                             <div style="font-weight: 800;"><?php echo $value['order_id'];?></div>
                          </td>
                           
                          <td>
                             <div style="font-weight: 800;"><?php echo $value['product_name'];?></div>
                          </td>
                           
                          <td>
                             <div style="font-weight: 800;"><?php echo $value['color'];?></div>
                          </td>
                           
                          <td>
                             <div style="font-weight: 800;"><?php echo $value['product_qty'];?></div>
                          </td>
                           
						  
                        </tr>
						<?php } ?>
						


                      </tbody>
                    </table>
                  </div>
                </div>
 				</div>

												<!-- Part Details -->

				<div id="PartList" class="tabcontent">
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-hover table-outline table-vcenter text-nowrap card-table" id="partList" data-page-length='50' >
                      <thead>
                        <tr>
							<th>Sr. No.</th>
							<th>Description</th>
							<th>Copies</th>
							<th>Thick</th>
							<th>Width</th>
							<th>Length</th>
							<th>Material Type</th>
							<th>Can Rotate</th>
							<th>Banding</th>

                          
                          
                        </tr>
                      </thead>
                      <tbody>
					  	<?php 
							$query1 = mysqli_query($conn, "SELECT * from tbl_revise tr inner join revise_plan rp on tr.pln_id = rp.rev_id INNER JOIN tbl_revise_plan trp on tr.trev_id = trp.tas_id where rp.rev_id = '".$id."'   ORDER BY tr.pln_id ASC  ");

							$counter1 = 1;
							error_reporting(E_ALL);

									while ($row1 = mysqli_fetch_array($query1)) {
								
					?>

					  
				<tr>
					<td><?php echo $counter1++; ?></td>
			 
					
					<td><?php echo $row1["tap_desc"] ?></td>

					
					<td><?php echo $row1["tap_copies"] ?></td>


					<td><?php echo $row1["tap_thick"] ?></td>


					<td><?php echo $row1["tap_width"] ?></td>


					<td><?php echo $row1["tap_length"] ?></td>


					<td><?php echo $row1["tap_material"] ?></td>


					<td><?php echo $row1["tap_rotate"] ?></td>


					<td><?php echo $row1["tap_banding"]; ?></td>

						
									<?php } ?>			
                      </tbody>
                    </table>
 
                 </div>
                </div>
				</div>
												

			<script>
			function planTab(evt, status) {
			  var i, tabcontent, tablinks;
			  tabcontent = document.getElementsByClassName("tabcontent");
			  for (i = 0; i < tabcontent.length; i++) {
				tabcontent[i].style.display = "none";
			  }
			  tablinks = document.getElementsByClassName("tablinks");
			  for (i = 0; i < tablinks.length; i++) {
				tablinks[i].className = tablinks[i].className.replace(" active", "");
			  }
			  document.getElementById(status).style.display = "block";
			  evt.currentTarget.className += " active";
			}
			</script>
			   

			
            <div class="row row-cards row-deck">
          </div>
        </div>
      </div>

  <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.3.1.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>

  <script>
 $(document).ready(function() {
    $('#assign').DataTable( {
        
		"lengthChange": false
    } );
} );

 $(document).ready(function() {
    $('#unassign').DataTable( {
       
		"lengthChange": false
    } );
} );

 $(document).ready(function() {
    $('#partList').DataTable( {
       
		"lengthChange": false
    } );
} );

  </script>

  </body>
</html>