<?php
 include('conn.php');

?>

<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <title>Admin Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,300i,400,400i,500,500i,600,600i,700,700i&amp;subset=latin-ext">
        	

    <!-- Dashboard Core -->
    <link href="assets/css/dashboard.css" rel="stylesheet" />
    <!-- c3.js Charts Plugin -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />


<!--===============================================================================================-->	
  <link rel="stylesheet" type="text/css" href=" https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">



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
#btnPrint {
    float: right;
    margin: 20px;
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
				<form method="post">
				  <div class="form-row">
					<div class="col-5">
					<select  class="form-control"  id="user" name="user" >
					
					<?php
					
					$result = mysqli_query($conn,"SELECT * from users where username != 'admin'");								
													
							while($row = mysqli_fetch_assoc($result))
						{
					?>
							<option value="<?php echo $row['id'];?>"><?php echo $row['username'];?></option>
					<?php
						}
					?>
					<select>
					
					</div>
					<div class="col">
						<input type="text" class="form-control"  name="daterange" readonly />
					</div>
					<div class="col">
					  <input type="submit" name="submit" class="form-control" value="Submit">
					</div>
				  </div>
				</form>
			
            <div class="row row-cards row-deck">
          </div>
        </div>
      </div>
				<script>
				$(function() {
				  $('input[name="daterange"]').daterangepicker({
					
					startDate: moment().startOf('hour').add(-7, 'days'),
					endDate: moment().startOf('hour'),
					locale: {
					  format: 'YYYY-MM-DD'
					  
					}
				  });
				});
				</script>
  
  <?php
	if(isset($_POST['submit'])){
		
		$datepicker = $_POST['daterange'];
		$user = $_POST['user'];
		
		
		
		$dates = explode(' - ',$datepicker);

		$start = $dates[0];
		$end = $dates[1];
		
		
?>

<button class="btn btn-success btn-large right" type="button" id="btnPrint"> Print </button>

				<div id="Assigned" class="tabcontent" style="display: block;">
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-bordered table-hover table-outline table-vcenter text-nowrap card-table" id="assign" data-page-length='100' >
                      <thead>
					<?php echo "<h3  class='text-center'>Report From " . $start ." - ". $end . "</h3>"; ?>
                        <tr>
                          <th class="text-center w-1">Sr No</th>
                          <th>Plan No</th>
                          <th>Start Date</th>
                          <th>Complete Dates</th>
                           <th>Plan Details</th>
                         
                          
                        </tr>
                      </thead>
                      <tbody>
					  	<?php 
						
						//echo "SELECT * from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.cut_user  = '".$user."' AND  (STR_TO_DATE(ta.cut_date,'%d/%m/%Y') BETWEEN '".$start."' AND '".$end."')";
						
							$counter = 1;

			$query = mysqli_query($conn,"SELECT * FROM users u inner join tbl_plant tp
												on u.plant_id = tp.p_id WHERE id = '".$user."'");
			$sql = mysqli_fetch_assoc($query);

			if($sql["plant"] == 'Cutting'){
				$result = mysqli_query($conn,"SELECT plan_num, plan_details, cut_date As startDate,  cut_time As startTime, complete_cutDate As endDate, complete_cutTime As endTime from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.cut_user  = '".$user."' AND  (STR_TO_DATE(ta.cut_date,'%d/%m/%Y') BETWEEN '".$start."' AND '".$end."') ORDER BY STR_TO_DATE(startDate,'%d/%m/%Y') ASC");
				
//				$area = mysqli_query($conn,"SELECT * from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id Inner Join tbl_assign_plan tap on tap.tas_id = ta.as_id where ta.cut_user  = '".$user."' AND  (STR_TO_DATE(ta.cut_date,'%d/%m/%Y') BETWEEN '".$start."' AND '".$end."') ORDER BY STR_TO_DATE(startDate,'%d/%m/%Y') ASC");
				
				
				}
							
			else if($sql["plant"] == 'EdgeBinding'){
				$result = mysqli_query($conn,"SELECT plan_num, plan_details, bind_date As startDate,  bind_time As startTime, complete_bindDate As endDate, complete_bindTime As endTime from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.bind_user  = '".$user."' AND  (STR_TO_DATE(ta.bind_date,'%d/%m/%Y') BETWEEN '".$start."' AND '".$end."') ORDER BY STR_TO_DATE(startDate,'%d/%m/%Y') ASC");
				}
													
			else if($sql["plant"] == 'Painting'){
				$result = mysqli_query($conn,"SELECT plan_num, plan_details, paint_date As startDate,  paint_time As startTime, complete_paintDate As endDate, complete_paintTime As endTime from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.paint_user  = '".$user."' AND  (STR_TO_DATE(ta.paint_date,'%d/%m/%Y') BETWEEN '".$start."' AND '".$end."') ORDER BY STR_TO_DATE(startDate,'%d/%m/%Y') ASC");
				}
													
			else if($sql["plant"] == 'CNC'){
				$result = mysqli_query($conn,"SELECT plan_num, plan_details, cnc_date As startDate,  cnc_time As startTime, complete_cncDate As endDate, complete_cncTime As endTime from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.cnc_user  = '".$user."' AND  (STR_TO_DATE(ta.cnc_date,'%d/%m/%Y') BETWEEN '".$start."' AND '".$end."') ORDER BY STR_TO_DATE(startDate,'%d/%m/%Y') ASC");
				}
													
			else if($sql["plant"] == 'Assembly'){
				$result = mysqli_query($conn,"SELECT plan_num, plan_details, assembly_date As startDate, assembly_time As startTime, complete_assemblyDate As endDate, complete_assemblyTime As endTime from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.assembly_user  = '".$user."' AND  (STR_TO_DATE(ta.assembly_date,'%d/%m/%Y') BETWEEN '".$start."' AND '".$end."') ORDER BY STR_TO_DATE(startDate,'%d/%m/%Y') ASC");								
				}
													
			else if($sql["plant"] == 'Packing'){
				$result = mysqli_query($conn,"SELECT plan_num, plan_details, pack_date As startDate, pack_time As startTime, complete_packDate As endDate, complete_packTime As endTime  from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.pack_user  = '".$user."' AND  (STR_TO_DATE(ta.pack_date,'%d/%m/%Y') BETWEEN '".$start."' AND '".$end."')  ORDER BY STR_TO_DATE(startDate,'%d/%m/%Y') ASC");								
				}
													
													
													
							while($row = mysqli_fetch_assoc($result))
						{
								if($row["endDate"] == ""){
									
									echo '<tr class="pending" style="background-color: #efb48c38 !important; font-weight: 800;">';
								}else{
									
									echo '<tr>';
								}
					?>

					  
                        
                          <td class="text-center">
                            <div class="avatar d-block">
                              <span><?php echo $counter++; ?></span>
                            </div>
                          </td>
                          <td>
                            <a href="PlanUser.php?plan=<?php echo base64_encode(serialize($row['plan_num']));?>">  <div style="text-transform:Capitalize"><?php echo $row["plan_num"] ?></div> </a>
                          
                          </td>
                           
                          <td>
                             <div style="text-transform:Capitalize"><?php echo $row["startDate"]. " - ". $row['startTime'] ?></div> 
                          
                          </td>

						  <td>
							  <?php echo $row["endDate"] . " - ". $row['endTime'] ?>
								
                          </td>
                          <td>
						  <!-- Another Table -->
						<table class="table table-bordered">
						  <tbody>
                     
					  <?php
					  $i = 1;
					  $result1 = mysqli_query($conn,"SELECT * FROM plan_tbl WHERE plan_num ='".$row['plan_num']."'");
						
						$sql = mysqli_fetch_array($result1);
						$details = explode(':', $sql['plan_details']);
						$details = json_decode($sql['plan_details'],true);
					
						//print_r($details);
						
						foreach ($details as $key => $value) { 	

					?>
                        <tr>
                          
                          <td style="width:30%">
                             <div style="font-weight: 800;"><?php echo $value['party_name'];?></div>
                          </td>
                           
                          <td style="width:10%">
                             <div style="font-weight: 800;"><?php echo $value['order_id'];?></div>
                          </td>
                           
                          <td  style="width:30%">
                             <div style="font-weight: 800;"><?php echo $value['product_name'];?></div>
                          </td>
                           
                          <td  style="width:20%">
                             <div style="font-weight: 800;"><?php echo $value['color'];?></div>
                          </td>
                           
                          <td style="width:10%">
                             <div style="font-weight: 800;"><?php echo $value['product_qty'];?></div>
                          </td>
                           
						  
                        </tr>
						<?php } ?>
						
							</tbody>
							</table>
                          
                          </td>
                          

                        </tr>
							<?php } ?>
                      </tbody>
                    </table>
 
                 </div>
                </div>
				</div>


<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.colVis.min.js"></script>
  
  

  <script>
 $(document).ready(function() {
    $('#assign').DataTable( {
        dom: 'Bfrtip',
		"columnDefs": [
				{ "searchable": false, "targets": [0,1,2,4] }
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
            },{
                extend: 'print',
                exportOptions: {
                    columns: [ 0, 1, 2, 3]
                }
            },
            
            'colvis'
        ]
    } );
} );

</script> 
  
<?php	}

?>
<script type="text/javascript">
$(function () {
    $("#btnPrint").click(function () {
        var contents = $("#Assigned").html();
        var frame1 = $('<iframe />');
        frame1[0].name = "frame1";
        frame1.css({ "position": "absolute", "top": "-1000000px" });
        $("body").append(frame1);
        var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
        frameDoc.document.open();
        //Create a new HTML document.
        frameDoc.document.write('<html><head><title>Plan Details</title>');
        //Append the external CSS file.
        frameDoc.document.write('<link rel="stylesheet" type="text/css" href=" https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">');
        frameDoc.document.write('<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">');
        frameDoc.document.write('<link href="assets/css/dashboard.css" rel="stylesheet" />');
        frameDoc.document.write('<link href="assets/css/print.css" rel="stylesheet" />');

        frameDoc.document.write('</head><body><table class="table table-bordered table-hover table-outline table-vcenter text-nowrap card-table">');
        //Append the DIV contents.
        frameDoc.document.write(contents);
        frameDoc.document.write('</table></body></html>');
        frameDoc.document.close();
        setTimeout(function () {
            window.frames["frame1"].focus();
            window.frames["frame1"].print();
            frame1.remove();
        }, 500);
    });
});
</script>


  </body>
</html>
</html>