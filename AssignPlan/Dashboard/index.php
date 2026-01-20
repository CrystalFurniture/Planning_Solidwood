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
 
		<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.dataTables.min.css" />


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

table.dataTable>tbody>tr.child ul.dtr-details {
	width : 100%;
}

</style>
	
	
  </head>
  <body class="">
    <div class="page">
      <div class="page-main">

<!--- NAV BAR -->

<?php include 'nav.php'; ?>

<!--- NAV BAR END-->


	  <div class="my-3 my-md-5">
          <div class="container">
            <div class="page-header">
			  
			 <a href="index.php" >
			 <h1 class="page-title" style="padding-right: 20px;">
					<i class="fa fa-home" aria-hidden="true"></i>
              </h1>
			  </a>

              <h1 class="page-title">
                Dashboard
              </h1>
            </div>
			<div class="tab">
				<button class="tablinks" onclick="planTab(event, 'Assigned')">Assigned</button>
				<button class="tablinks" onclick="planTab(event, 'Unassigned')">Unassigned</button>
				<button class="tablinks" onclick="planTab(event, 'Completed')">Completed</button>
			</div>
				<div id="Assigned" class="tabcontent" style="display: block;">
                <div class="card">
                  <div class="">
                    <table class="table table-hover table-outline table-vcenter text-nowrap card-table" id="assign" data-page-length='100'  style="width: 100% !important;">
                      <thead>
                        <tr>
                          <th class="text-center w-1" style="width: 10% !important;" data-priority="1">Sr No</th>
                          <th  style="width: 15% !important; " data-priority="1">Plan No</th>
                          <th  style="width: 15% !important; " data-priority="1">Plan Date</th>
                          <th  style="width: 15% !important;" data-priority="1">Start Date</th>
                          <th  style="width: 15% !important;" data-priority="1">Commitement Date</th>
                           <th  style="display: none !important;">Plan Details</th>
                         
                          <th  style="width: 30% !important;" data-priority="1">Current Status</th>
                          <th class="text-center" style="width: 15% !important;" data-priority="1">No. Of Revised</th>
                          <th class="text-center" style="width: 15% !important;" data-priority="1">Days In Process</th>
                          
                        </tr>
                      </thead>
                      <tbody>
					  	<?php 
							$query = mysqli_query($conn, "SELECT DISTINCT(plan_num), plan_date, plan_details, commitmentDate, pln_id, cut, cut_user, binding, bind_user, painting, paint_user, cnc, cnc_user, assembly, assembly_user, packing, pack_user, cut_date from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.packing != 1 ORDER BY STR_TO_DATE('ta.cut_date','%d-%m-%Y') ASC"); 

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
									$next = 'Packing  Not Assigned';
									$color = "#34a939";
									}else{
										$next = 'Packing  Not Assigned ';
										$color = "#ff4a4a";
									}
								}
								else if($row['cnc'] == 1 ){
									$bar = 45;
									$status = 'CNC';
									
									if($row['paint_user'] != "0" ){
									$next = 'Packing  Not Assigned';
									$color = "#34a939";
									}else{
										$next = 'Packing  Not Assigned ';
										$color = "#ff4a4a";
									}
								}
								else if($row['binding'] == 1 ){
									$bar = 30;
									$status = 'Edge Binding';
									
									if($row['cnc_user'] != "0" ){
									$next = 'Packing  Not Assigned';
									$color = "#34a939";
									}else{
										$next = 'Packing  Not Assigned ';
										$color = "#ff4a4a";
									}
								}
								else if($row['cut'] == 1 ){
									$bar = 30;
									$status = 'Polish';
									
									if($row['bind_user'] != "0"){
									$next = 'Polish in Process';
									$color = "#34a939";
									}else{
										$next = 'Polish  Not Assigned ';
										$color = "#ff4a4a";
									}
								}
								else {
									$bar = 1;
									$status = 'Cutting';
									
									
										$next = 'Wood Work  In Process';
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
                            <a target="_blank" href="PlanUser.php?plan=<?php echo base64_encode(serialize($row['plan_num']));?>">  <div style="text-transform:Capitalize"><?php echo $row["plan_num"] ?></div> </a>
                          
                          </td>
                           
                          <td>
                             <div style="text-transform:Capitalize"><?php echo $row["plan_date"] ?></div> 
                          
                          </td>
                          <td>
                             <div style="text-transform:Capitalize"><?php echo $row["cut_date"] ?></div> 
                          
                          </td>
                          <td>
                             <div style="text-transform:Capitalize"><?php echo $row["commitmentDate"] ?></div> 
                          
                          </td>
                          <td  style="display: none;">
							 <div >
							 <?php
							 $plan_update = '';
								$details = explode(':', $row['plan_details']);
								$details = json_decode($row['plan_details'],true);
								
								/* echo "<pre>";
								print_r($details);
								echo "</pre>";
								 */
								$tables = '';
								
								$tables .=  '<table  class="table table-hover table-outline table-vcenter text-nowrap card-table" style="width: 100% !important;">
								
									 <tr>
									  <th class="w-1">Sr. No</th>
									  <th class="w-1">Party Name</th>
									  <th class="w-1">Order No</th>
									  <th class="w-1">Product Name</th>
									  <th class="w-1">Quantity</th>
                          
									</tr>';
									$count = 1;
								foreach ($details as $key => $value) {
									
									$party_name = ($value['party_name'] == 'Factory Stock ( Finished Goods )') ? "Factory Stock" : $value['party_name'];
									
									$plan_update .= $party_name . ':'. $value['order_id'] .' : ' . $value['product_name'] . '   ';
									
									if($party_name != '' ){
										
									
									 $tables .='<tr>
									  <td><div class="avatar d-block">
										  <span>'. $count++.'</span>
										</div></td>
									  <td>'. $party_name.'</th>
									  <td>'. $value["order_id"].'</th>
									  <td>'. $value["product_name"].'</th>
									  <td>'. $value["product_qty"].'</th>
                          
									</tr>';
									}
									
								}
								$tables .= '</table>';
								echo $tables ;
								?>
								</div>
                          
                          </td>
                          
						   <td class="text-center">
							  <div class="progress">
								<div class="progress-bar progress-bar-animated progress-bar-striped" role="progressbar" aria-valuenow="<?php echo $bar; ?>" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo $bar; ?>%; background-color:<?php echo $color; ?>">
								  <div class="text-bar"><div   style="font-weight: 700; color: #FFF; padding: 10px; letter-spacing: 2px;"><?php echo $next; ?> </div></div>
								</div>
							  </div>
                          </td>

						   
                          <td class="text-center">
						  <?php
							$sql=mysqli_query($conn,"SELECT * FROM revise_plan where plan_num = '".$row['plan_num']."'");
					
							$rowcount=mysqli_num_rows($sql);
							  ?>
							<a target="_blank" href="RevisedView.php?plan=<?php echo base64_encode(serialize($row['plan_num'])); ?>">  
							<div class="mx-auto chart-circle chart-circle-xs" data-value="1" data-thickness="2" data-color="blue">
                              <div class="chart-circle-value"><?php echo $rowcount; ?></div>
                            </div>
							</a>
							
                          </td>
						  
						  <td class="text-center">
							 <div style="font-weight: 700; color: #000; padding: 10px; letter-spacing: 1px;">
							 <?php 
								$days = '';
								$daysLeft = 0;
								$fromDate = str_replace("/","-",$row['cut_date']);
								$curDate = date('d-M-Y');
								$daysLeft = abs(strtotime($curDate) - strtotime($fromDate));
								$days = $daysLeft/(60 * 60 * 24);
								echo round($days);
							?>
							</div>
                          
                          </td>

						  
                        </tr>
							<?php } ?>
                      </tbody>
                    </table>
 
                 </div>
                </div>
				</div>

				<div id="Unassigned" class="tabcontent">
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-hover table-outline table-vcenter text-nowrap card-table" id="unassign" data-page-length='100' >
                      <thead>
                        <tr>
                          <th class="text-center w-1">Sr No</th>
                          <th>Plan No</th>
                          <th  style="display: none;">Plan Details</th>
                          <th>Created On</th>
                          
                        </tr>
                      </thead>
                      <tbody>
					  <?php
					  $i = 1;
					  $result = mysqli_query($conn,"SELECT * FROM plan_tbl WHERE plan_id NOT IN (SELECT pln_id FROM tbl_assign) order by plan_id DESC");
						
						while ($sql = mysqli_fetch_array($result)) {
					?>
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $i++; ?></span>
                            </div>
                          </td>
                          <td>
                             <a target="_blank" href="PlanUser.php?plan=<?php echo base64_encode(serialize($sql['plan_num']));?>">  <div style="text-transform:Capitalize"><?php echo $sql["plan_num"] ?></div> </a>
                          </td>
                          <td style="display: none;">
							 <div > <?php echo $sql["plan_details"] ?></div>
                          
                          </td>
                          
                          
						   <td>
							  <div style="text-transform:Capitalize"><?php echo $sql['plan_date'];?></div>
                          </td>

                        </tr>
						
						<?php } ?>

                      </tbody>
                    </table>
                  </div>
                </div>
 				</div>

				<div id="Completed" class="tabcontent">
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-hover table-outline table-vcenter text-nowrap card-table" id="complete" data-page-length='100' >
                      <thead>
                        <tr>
                          <th class="text-center w-1">Sr No</th>
                          <th>Plan No</th>
                          <th  style="display: none;">Plan Details</th>
                         
                          <th>Current Status</th>
                          <th class="text-center">No. Of Revised</th>
                          <th class="text-center">Days To Complete</th>
                          <th class="text-center">Plan Date</th>
                          <th class="text-center">Completion Date</th>
                          <th class="text-center">Commited Date</th>
                          
                        </tr>
                      </thead>
                      <tbody>
					  	<?php 
							$query = mysqli_query($conn, "SELECT * from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.packing = 1 ORDER BY ta.pln_id DESC ");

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
					?>

					  
                        <tr>
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                            <a target="_blank" href="PlanUser.php?plan=<?php echo base64_encode(serialize($row['plan_num']));?>">  <div style="text-transform:Capitalize"><?php echo $row["plan_num"] ?></div> </a>
                          
                          </td>
                           
                          <td style="display: none;">
							 <div > <?php echo $row["plan_details"] ?></div>
                          
                          </td>
                          
                           
						   <td class="text-center">
							  <div class="progress">
								<div class="progress-bar progress-bar-animated progress-bar-striped" role="progressbar" aria-valuenow="<?php echo $bar; ?>" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo $bar; ?>%; background-color:<?php echo $color; ?>">
								  <div class="text-bar"><div   style="font-weight: 700; color: #FFF; padding: 10px; letter-spacing: 2px;"><?php echo $next; ?> </div></div>
								</div>
							  </div>
                          </td>

						   
                          <td class="text-center">
						  <?php
							$sql=mysqli_query($conn,"SELECT * FROM revise_plan where plan_num = '".$row['plan_num']."'");
					
							$rowcount=mysqli_num_rows($sql);
							  ?>
							<a target="_blank" href="RevisedView.php?plan=<?php echo base64_encode(serialize($row['plan_num'])); ?>">  
							<div class="mx-auto chart-circle chart-circle-xs" data-value="1" data-thickness="2" data-color="blue">
                              <div class="chart-circle-value"><?php echo $rowcount; ?></div>
                            </div>
							</a>
							
                          </td>
						  
						  <td class="text-center">
							 <div style="font-weight: 700; color: #000; padding: 10px; letter-spacing: 1px;">
							 <?php 
								$days = '';
								$daysLeft = 0;
								$fromDate = str_replace("/","-",$row['cut_date']);
								$curDate = str_replace("/","-",$row['update_date']);
								$daysLeft = abs(strtotime($curDate) - strtotime($fromDate));
								$days = $daysLeft/(60 * 60 * 24);
								echo $days;
							?>
							</div>
                          
                          </td>
                          <td>
							 <div > <?php echo $row["plan_date"] ?></div>
                          
                          </td>

                          <td>
							 <div > <?php echo $row["complete_packDate"] ?></div>
                          
                          </td>

                          <td>
							 <div > <?php echo $row["commitmentDate"] ?></div>
                          
                          </td>


						  
                        </tr>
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
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.colVis.min.js"></script>
 		<script src="https://cdn.datatables.net/responsive/2.2.6/js/dataTables.responsive.min.js"></script>  
		 
 
  

  <script>
 $(document).ready(function() {
    $('#assign').DataTable( {
        dom: 'Bfrtip',
		"responsive": true,
		 "autoWidth":false,
		"columnDefs": [
                { "searchable": false, "targets": [0,2,3,7] }
			  ],
        buttons: [
            {
                extend: 'copyHtml5',
                exportOptions: {
                    columns: [ 0, ':visible' ]
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'print',
                exportOptions: {
                    columns: [ 0, 1, 2,3, 5, 6 ]
                }
            } ,
            'colvis'
        ]
    } );
} );

 $(document).ready(function() {
    $('#unassign').DataTable( {
        dom: 'Bfrtip',
		"columnDefs": [
				{ "searchable": false, "targets": [0,1,3] }
			  ],
        buttons: [
            {
                extend: 'copyHtml5',
                exportOptions: {
                    columns: [ 0, ':visible' ]
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'print',
                exportOptions: {
                    columns: [ 0, 1, 3 ]
                }
            }/* ,
            'colvis' */
        ]
    } );
} );

 $(document).ready(function() {
    $('#complete').DataTable( {
        dom: 'Bfrtip',
		"columnDefs": [
				{ "searchable": false, "targets": [0,1,3,4] }
			  ],
        buttons: [
            {
                extend: 'copyHtml5',
                exportOptions: {
                    columns: [ 0, ':visible' ]
                }
            },
            {
                extend: 'excelHtml5',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'print',
                exportOptions: {
                    columns: [ 0, 1, 3, 4 ]
                }
            } ,
            'colvis' 
        ]
    } );
} );

 setTimeout(function(){
   window.location.reload();
}, 300000);

  </script>

  </body>
</html>
</html>