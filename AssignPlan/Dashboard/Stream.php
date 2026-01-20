<?php
 include('conn.php');
 //error_reporting(E_ALL);
$array = [];
$array1 = [];
$userName = [];

$title;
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


#idModal{
display: none;  
}

iframe {
    overflow: hidden;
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
					
					startDate: moment().startOf('hour').add(-14, 'days'),
					maxDate: moment().startOf('hour'),
					locale: {
					  format: 'YYYY-MM-DD'
					  
					}
				  });
				});
				</script>
  
  <?php
  
	if(isset($_POST['submit'])){
		
		$datepicker = $_POST['daterange'];
		$dates = explode(' - ',$datepicker);

		$start = $dates[0];
		$end = $dates[1];
		
		//echo $start . " = ".$end;
		$date1 = date_create($start);
		$date2 = date_create($end);

		//difference between two dates
		$diff = date_diff($date1,$date2);

		//count days
		$days = $diff->format("%a");

/* 		$diff = abs(strtotime($end) - strtotime($start));

$years = floor($diff / (365*60*60*24));
$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
 */		
		// Declare an empty array 
		$array = array(); 

		// Use strtotime function 
		$Variable1 = strtotime($start); 
		$Variable2 = strtotime($end); 

		// Use for loop to store dates into array 
		// 86400 sec = 24 hrs = 60*60*24 = 1 day 
		for ($currentDate = $Variable1; $currentDate <= $Variable2; 
										$currentDate += (86400)) { 
											
		$Store = date('d/m/Y', $currentDate); 
		$array[] = $Store; 
		$Store1 = date('d/m/y', $currentDate); 
		$array1[] = $Store1; 
		} 
		
		
		
?>

<button class="btn btn-success btn-large right" type="button" id="btnPrint"> Print </button>

				<div id="Assigned" class="tabcontent" style="display: block;">
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-bordered table-hover table-outline table-vcenter text-nowrap card-table" id="assign" data-page-length='100' >
                      <thead>
					<?php $title = "<h3  class='text-center'>Report From " . $start ." - ". $end . " (".($days+1) ."Days)</h3>";
					echo $title;
					?>
                        <tr>
                          <th class="text-center w-1">Sr No</th>
                          <th class="text-center w-1"> </th>
						  <?php
					
					$result = mysqli_query($conn,"SELECT * from users u inner join tbl_plant tp on u.plant_id = tp.p_id where tp.plant = 'Cutting' || tp.plant = 'EdgeBinding' || tp.plant = 'CNC' ORDER BY tp.sequence, u.username ASC");								
							while($row = mysqli_fetch_assoc($result))
						{
							$userName[] = $row['id']; 

							
						?> <th><?php echo $row['username'];?></th>
					<?php
						}					
					?>
						  
                         
                          
                        </tr>
                      </thead>
                      <tbody>
						
						<?php
						$counter = 1;

						foreach ($array as $val)
						
						{
						
									echo "<tr><td><div class='avatar d-block'>
                              <span>" .$counter++. "</span></div></td>
												<td>" .$val. "</td>"; 
									foreach ($userName as $id){
										
									
									$result1 = mysqli_query($conn,"SELECT * from users u inner join tbl_plant tp on u.plant_id = tp.p_id where u.id ='".$id."'");	
									$row1 = mysqli_fetch_assoc($result1);
									
									if($row1['plant'] == "Cutting"){
									
									$area = mysqli_query($conn,"SELECT SUM((tap.tap_width * tap.tap_length) * tap.tap_copies) AS Total  from tbl_assign ta Inner Join tbl_assign_plan tap on tap.tas_id = ta.as_id where ta.cut_user = '".$id."' AND ta.cut_date = '".$val."'");
									
									}
									
									if($row1['plant'] == "EdgeBinding"){
									
									$area = mysqli_query($conn,"SELECT SUM(((CONVERT(SUBSTRING_INDEX(tap_banding,'-',1),UNSIGNED INTEGER) * tap_width) * tap_copies) + ((CONVERT(SUBSTRING_INDEX(tap_banding,'-',-1),UNSIGNED INTEGER) * tap_length) * tap_copies)) AS Total from tbl_assign ta Inner Join tbl_assign_plan tap on tap.tas_id = ta.as_id where ta.bind_user = '".$id."' AND ta.bind_date = '".$val."'");
									

									}
									if($row1['plant'] == "CNC"){
									$area = mysqli_query($conn,"SELECT * from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.cnc_user  = '".$id."' ");
									
									}
									
									$data = mysqli_fetch_array($area);
									
									
									

									$meter = round($data['Total']/1000000, 2);
									
									 if($meter != 0){
									echo "<td  class='text-center'>" .$meter ."</td>"; 
									
									$meter = 0;
									}else{
										echo "<td  class='text-center'> </td>"; 
									} 
								}
									
								
							echo '</tr>';
							
							
						}		?>
                   </tbody>
				   <tfoot>
				   <tr>
				   <th> Avg </th>
				   <th>  </th>
				  <?php foreach ($userName as $id){ ?>
				   <th>
				   <?php
				   $result1 = mysqli_query($conn,"SELECT * from users u inner join tbl_plant tp on u.plant_id = tp.p_id where u.id ='".$id."'");	
					$row1 = mysqli_fetch_assoc($result1);
					
					if($row1['plant'] == "Cutting"){
									
									$area = mysqli_query($conn,"SELECT SUM((tap.tap_width * tap.tap_length) * tap.tap_copies) AS Total  from tbl_assign ta Inner Join tbl_assign_plan tap on tap.tas_id = ta.as_id where ta.cut_user = '".$id."' AND STR_TO_DATE(ta.cut_date,'%d/%m/%Y') BETWEEN '".$start."' AND '".$end."'");
									
									
									}
					if($row1['plant'] == "EdgeBinding"){
									
									$area = mysqli_query($conn,"SELECT SUM(((CONVERT(SUBSTRING_INDEX(tap_banding,'-',1),UNSIGNED INTEGER) * tap_width) * tap_copies) + ((CONVERT(SUBSTRING_INDEX(tap_banding,'-',-1),UNSIGNED INTEGER) * tap_length) * tap_copies)) AS Total from tbl_assign ta Inner Join tbl_assign_plan tap on tap.tas_id = ta.as_id where ta.bind_user = '".$id."' AND STR_TO_DATE(ta.bind_date,'%d/%m/%Y') BETWEEN '".$start."' AND '".$end."'");
									

									}
									if($row1['plant'] == "CNC"){
									$area = mysqli_query($conn,"SELECT * from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.cnc_user  = '".$id."' ");
									
									}
									
									$data = mysqli_fetch_array($area);
									$meter = round($data['Total']/1000000, 2);
									
									echo round($meter/($days +1), 2);
					
					?>
				   <?php } ?>
				   </th>
				   </tr>
							<?php //print_r($Total_3); ?>
                      </tfoot>
                    </table>
 
                 </div>
                </div>
				</div>


  
<?php	}else{

?>

		<button class="btn btn-success btn-large right" type="button" id="btnPrint"> Print </button>

				<div id="Assigned" class="tabcontent" style="display: block;">
                <div class="card">
                  <div class="table-responsive">
                    <table class="table table-bordered table-hover table-outline table-vcenter text-nowrap card-table" id="assign" data-page-length='100' >
                      <thead>
					<?php
					error_reporting(0);
					$now = date('Y-m-d');
					$end = $now;
					$start =  date('Y-m-d',(strtotime ( '-14 day' , strtotime ($end) ) ));
					
					//echo $start . '   =  ' . $end;
		
		$diff = abs(strtotime($end) - strtotime($start));

		$years = floor($diff / (365*60*60*24));
		$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
		$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
		
		// Declare an empty array 
		$array = array(); 

		// Use strtotime function 
		$Variable1 = strtotime($start); 
		$Variable2 = strtotime($end); 

		// Use for loop to store dates into array 
		// 86400 sec = 24 hrs = 60*60*24 = 1 day 
		for ($currentDate = $Variable1; $currentDate <= $Variable2; 
										$currentDate += (86400)) { 
											
		$Store = date('d/m/Y', $currentDate); 
		$array[] = $Store; 
		$Store1 = date('d/m/Y', $currentDate); 
		$array1[] = $Store1; 
		} 
					
					
					
					//echo date('Y-m-d', $start) . '  + 7 days =  ' . date('Y-m-d', $end);
					
					$title = "<h3  class='text-center'>Report From " . $start ." - ". $end . " (".($days+1) ."Days)</h3>"; 
					
					echo $title;
					?>
					<tr>
                          <th class="text-center w-1">Sr No</th>
                          <th class="text-center w-1">	</th>
						  <?php
					
					$result = mysqli_query($conn,"SELECT * from users u inner join tbl_plant tp on u.plant_id = tp.p_id where tp.plant = 'Cutting' || tp.plant = 'EdgeBinding' || tp.plant = 'CNC' ORDER BY tp.sequence, u.username ASC");								
							while($row = mysqli_fetch_assoc($result))
						{
							$userName[] = $row['id']; 

							
						?> <th><?php echo $row['username'];?></th>
					<?php
						}					
					?>
						  
                         
                          
                        </tr>
                      </thead>
                      <tbody>
						
						<?php
						$i = 1;

						foreach ($array as $val)
						
						{
						
									echo "<tr><td><div class='avatar d-block'>
                              <span>" .$i++. "</span></div></td>
									<th class='text-center w-1'>" .$val. "</th>"; 
									foreach ($userName as $id){
										
									
									$result1 = mysqli_query($conn,"SELECT * from users u inner join tbl_plant tp on u.plant_id = tp.p_id where u.id ='".$id."'");	
									$row1 = mysqli_fetch_assoc($result1);
									
									if($row1['plant'] == "Cutting"){
									
									$area = mysqli_query($conn,"SELECT SUM((tap.tap_width * tap.tap_length) * tap.tap_copies) AS Total  from tbl_assign ta Inner Join tbl_assign_plan tap on tap.tas_id = ta.as_id where ta.cut_user = '".$id."' AND ta.cut_date = '".$val."'");
									
									}
									
									if($row1['plant'] == "EdgeBinding"){
									
									$area = mysqli_query($conn,"SELECT SUM(((CONVERT(SUBSTRING_INDEX(tap_banding,'-',1),UNSIGNED INTEGER) * tap_width) * tap_copies) + ((CONVERT(SUBSTRING_INDEX(tap_banding,'-',-1),UNSIGNED INTEGER) * tap_length) * tap_copies)) AS Total from tbl_assign ta Inner Join tbl_assign_plan tap on tap.tas_id = ta.as_id where ta.bind_user = '".$id."' AND ta.bind_date = '".$val."'");
									

									}
									if($row1['plant'] == "CNC"){
									$area = mysqli_query($conn,"SELECT * from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.cnc_user  = '".$id."' ");
									
									}
									
									$data = mysqli_fetch_array($area);
									
									
									

									$meter = round($data['Total']/1000000, 2);
									
									 if($meter != 0){
									echo "<td  class='text-center'>" .$meter ."</td>"; 
									
									$meter = 0;
									}else{
										echo "<td  class='text-center'> </td>"; 
									} 
								}
									
								
							echo '</tr>';
							
							
						}		?>
                   </tbody>
				   <tfoot>
				   <tr>
				   <th> Avg </th>
				   <th>  </th>
				  <?php foreach ($userName as $id){ ?>
				   <th>
				   <?php
				   $result1 = mysqli_query($conn,"SELECT * from users u inner join tbl_plant tp on u.plant_id = tp.p_id where u.id ='".$id."'");	
					$row1 = mysqli_fetch_assoc($result1);
					
					if($row1['plant'] == "Cutting"){
									
									$area = mysqli_query($conn,"SELECT SUM((tap.tap_width * tap.tap_length) * tap.tap_copies) AS Total  from tbl_assign ta Inner Join tbl_assign_plan tap on tap.tas_id = ta.as_id where ta.cut_user = '".$id."' AND STR_TO_DATE(ta.cut_date,'%d/%m/%Y') BETWEEN '".$start."' AND '".$end."'");
									
									
									}
					if($row1['plant'] == "EdgeBinding"){
									
									$area = mysqli_query($conn,"SELECT SUM(((CONVERT(SUBSTRING_INDEX(tap_banding,'-',1),UNSIGNED INTEGER) * tap_width) * tap_copies) + ((CONVERT(SUBSTRING_INDEX(tap_banding,'-',-1),UNSIGNED INTEGER) * tap_length) * tap_copies)) AS Total from tbl_assign ta Inner Join tbl_assign_plan tap on tap.tas_id = ta.as_id where ta.bind_user = '".$id."' AND STR_TO_DATE(ta.bind_date,'%d/%m/%Y') BETWEEN '".$start."' AND '".$end."'");
									

									}
									if($row1['plant'] == "CNC"){
									$area = mysqli_query($conn,"SELECT * from tbl_assign ta inner join plan_tbl pt on ta.pln_id = pt.plan_id where ta.cnc_user  = '".$id."' ");
									
									}
									
									$data = mysqli_fetch_array($area);
									$meter = round($data['Total']/1000000, 2);
									
									echo round($meter/($days +1), 2);
					
					?>
				   <?php } ?>
				   </th>
				   </tr>
							<?php //print_r($Total_3); ?>
                      </tfoot>
 
                   </table>
<!-- Iframe For WC -->

<span 
   id="viewiframe" 
   onclick="DoViewIFRAME('viewiframe','hideiframe','aniframeupstart');" 
   style="line-height: 16px; 
      font-size: 14px; 
      font-weight: bold; 
      font-family: sans-serif; 
      color: brown; 
      background-color: gold;">
<nobr>[Page 1 of 0]</nobr>
</span>
<span 
   id="hideiframe" 
   onclick="DoHideIFRAME('hideiframe','aniframeupstart','viewiframe');" 
   style="display: none; 
      line-height: 16px; 
      font-size: 14px; 
      font-weight: bold; 
      font-family: sans-serif; 
      background-color: brown; 
      color: gold;">
<nobr>[Page 1 of 1]</nobr>
</span>



 <div 
   id="aniframeupstart" 
   align="center" 
   style="display: none; float: right;">
<iframe 
   src="https://sportsala.com/server-2/" 
   margin="10" 
   border="1" 
   scrollbars="auto" 
   width="400" 
   height="250" style="position: fixed; right: 10px; bottom: 10px; z-index:999;"></iframe>
</div>

<!-- Iframe For WC End Here -->


 </div>
                </div>
				</div>


<?php } ?>

<!-- Iframe JS Script -->

<script type="text/javascript" language="JavaScript"><!--
function DoViewIFRAME(tid1,tid2,tid3) {
document.getElementById(tid1).style.display = "none";
document.getElementById(tid2).style.display = "";
document.getElementById(tid3).style.display = "";
}
function DoHideIFRAME(tid1,tid2,tid3) {
document.getElementById(tid1).style.display = "none";
document.getElementById(tid2).style.display = "none";
document.getElementById(tid3).style.display = "";
}
//--></script>

<!-- Iframe JS Script END here-->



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
 "ordering": false,
 dom: 'Bfrtip',
		
        buttons: [
            {
                extend: 'copyHtml5',
				footer: true 
                
            },
            {
                extend: 'excelHtml5',
				title: '<?php echo strip_tags($title); ?>',
				footer: true 
                
            },{
                extend: 'print',
				title: '<?php echo strip_tags($title); ?>',
				footer: true 
				
                
            },
            
            'colvis'
        ]
    } );
} );

</script> 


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