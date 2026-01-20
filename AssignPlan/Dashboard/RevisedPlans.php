<?php
 include('conn.php');
	
	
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

.p-tb-20 {
    padding: 20px 0;
}

.p-l-20{
	padding-left:20px
}
.m-l-10 {
    margin-left: 10px;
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

              		
		<div class="col-md-4"></div>
			<form class=" form-inline p-tb-20" method="POST"  action="#" >

			<div class="form-group">
			  <label for="plant">Select Machine : </label>
				  <select class="form-control m-l-10" id="plant" name="plant" required>
						<option value="">Select Machine</option>
					<?php 
							$result = mysqli_query($conn,"SELECT * FROM tbl_plant ORDER BY plant");
							while($drow = mysqli_fetch_assoc($result))
						{
					?>
							<option value="<?php echo $drow['p_id'];?>"><?php echo $drow['plant'];?></option>
					<?php
						}
					?>
				  </select>
			</div>

					  <div class="form-actions p-l-20">
					  <button class="btn btn-success" type="submit" name="submit">Submit</button>

					  </div>
			</form>
		
</hr>
            </div>
			<div class="tab">
			</div>

				<div id="Assigned" class="tabcontent" style="display: block;">
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-hover table-outline table-vcenter text-nowrap card-table" id="revise" data-page-length='50'  >
                      <thead>
                        <tr>
                          <th class="text-center w-1">Sr No</th>
                          <th>Plan No</th>
                          <th>Revised From</th>
                          <th>Revised On</th>
                          <th style="width:40%">Reason</th>
                          
                          <th>Current Status</th>
                         
                          
                        </tr>
                      </thead>
                      <tbody>
					  	<?php 
						
						if(isset($_POST['submit'])){
							$query = mysqli_query($conn, "SELECT * from tbl_revise tr inner join revise_plan rp on tr.pln_id = rp.rev_id inner join users u on rp.rev_from = u.username where u.plant_id = '".$_POST['plant']."' ORDER BY tr.pln_id DESC");
						}else{
							$query = mysqli_query($conn, "SELECT * from tbl_revise tr inner join revise_plan rp on tr.pln_id = rp.rev_id  ORDER BY tr.pln_id DESC ");
						}

							$counter = 1;
							error_reporting(E_ALL);

							while ($row = mysqli_fetch_array($query)) {
								
								$bar = 0;
								if($row['packing'] == 1 ){
									$bar = 100;
									$status = 'Packing';
									$next = 'Done';
									$color = "#34a939"; 
								}
								else if($row['assembly'] == 1 ){
									$bar = 80;
									$status="Assembly";
									
									if($row['pack_user'] != "0" ){
									$next = 'Packing in Process';
									$color = "#34a939";
									}else{
										$next = 'Packing  Not Assigned';
										$color = "#ff4a4a";
									}
								}
								else if($row['painting'] == 1 ){
									$bar = 60;
									$status = 'Painting';
									
									if($row['assembly_user'] != "0" ){
									$next = 'Assembly in Process';
									$color = "#34a939";
									}else{
										$next = 'Assembly  Not Assigned ';
										$color = "#ff4a4a";
									}
								}
								else if($row['cnc'] == 1 ){
									$bar = 45;
									$status = 'CNC';
									
									if($row['paint_user'] != "0" ){
									$next = 'Painting in Process';
									$color = "#34a939";
									}else{
										$next = 'Painting  Not Assigned ';
										$color = "#ff4a4a";
									}
								}
								else if($row['binding'] == 1 ){
									$bar = 30;
									$status = 'Edge Binding';
									
									if($row['cnc_user'] != "0" ){
									$next = 'CNC in Process';
									$color = "#34a939";
									}else{
										$next = 'CNC  Not Assigned ';
										$color = "#ff4a4a";
									}
								}
								else if($row['cut'] == 1 ){
									$bar = 15;
									$status = 'Cutting';
									
									if($row['bind_user'] != "0"){
									$next = 'Edge Binding in Process';
									$color = "#34a939";
									}else{
										$next = 'Edge Binding  Not Assigned ';
										$color = "#ff4a4a";
									}
								}
								else {
									$bar = 1;
									$status = 'Cutting';
									
									
										$next = 'Cutting  In Process';
										$color = "#34a939";
									
								}
					?>

					  
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                         <a href="ReviseUser.php?plan=<?php echo base64_encode(serialize($row['plan_num']));?>&Bal=<?php echo base64_encode(serialize($row['rev_num']));?>&id=<?php echo base64_encode(serialize($row['rev_id']));?>">      <div style="text-transform:Capitalize"><?php echo $row["plan_num"] ." - Bal - " .  $row["rev_num"]?></div></a>
                           <!-- <div class="small text-muted">
                              Registered: Mar 19, 2018
                            </div>-->
                          </td>

						   <td class="text-center">			
								  <div><?php echo $row["rev_from"]; ?></div>
                          </td>

						   <td class="text-center">			
								  <div><?php echo $row["rev_date"] ." - ". $row["rev_time"]; ?></div>
                          </td>

						   <td class="text-center" style="white-space: normal;">			
								  <div><?php echo $row["rev_reason"]; ?></div>
                          </td>

                           
						   <td class="text-center">
							  <div class="progress">
								<div class="progress-bar progress-bar-animated progress-bar-striped" role="progressbar" aria-valuenow="<?php echo $bar; ?>" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo $bar; ?>%; background-color:<?php echo $color; ?>">
								  <div class="text-bar"><div   style="font-weight: 700; color: #FFF; padding: 10px; letter-spacing: 2px;"><?php echo $next; ?> </div></div>
								</div>
							  </div>
                          </td>

                         
                        </tr>
						<?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>


			
            <div class="row row-cards row-deck">
          </div>
        </div>
		
		
      </div>

<script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>


  <script>

 $(document).ready(function() {
    $('#revise').DataTable( {
		dom: 'Bfrtip',
        buttons: [
            'excel', 'print'
        ]
        
    } );
} );

  </script>

	  
  </body>
</html>