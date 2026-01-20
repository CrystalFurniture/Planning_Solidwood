<?php
 include("includes/variables.php"); 
 error_reporting(0);
@session_start();
@ob_start();
date_default_timezone_set('Asia/Kolkata');

?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Plan Records</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="css/bootstrap.min.css" />
<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="css/maruti-style.css" />
<link rel="stylesheet" href="css/maruti-media.css" class="skin-color" />

<link rel="stylesheet" href="css/bootstrap-3.3.7.min.css">
<link rel="stylesheet" type="text/css" href="datatables/datatables.min.css"/>
 
<script type="text/javascript" src="datatables/datatables.min.js"></script>
<style>
.right {
    float: right;
    margin: 5px;
}


td.left {
    text-align: left;
}
td.center {
    text-align: center;
}

.dataTables_filter {
   
    position: unset;
}
.dataTables_length {
    
 position: unset; 
   
}select {
    width: 60px;
	}
a.dt-button{
	background-color: #407691;
    background-image: -webkit-linear-gradient(top, #fff 0%, #407691 100%);
	}
	a.dt-button:hover{
	background-color: #70c13f !important;
    background-image: -webkit-linear-gradient(top, #f9f9f9 0%, #70c13f 100%)  !important;	
	}	
.control-group.success select, .form-horizontal select{
	width:100% !important;
}	
	</style>

</head>

<?php include("nav.php");
?>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="../" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>   <a href="" class="current">Plans</a> </div>
            <h1>Plans</h1>
  </div>
    <div class="container-fluid">
  <div class="col-xs-12">
							<?php if(isset($_GET['errmsg'])) { ?>
							  	 <div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a>
								<h4 class="alert-heading">Error!</h4>
								<?php echo unserialize(base64_decode($_GET['errmsg']));?></a> </div>
							  <?php } 
							  if(isset($_GET['infomsg'])) { ?>
									<div class="alert alert-block"> <a class="close" data-dismiss="alert" href="#">×</a>
									<h4 class="alert-heading">Warning!</h4>
								  <?php echo unserialize(base64_decode($_GET['infomsg']));?></a> </div>
							  <?php } 
							  if(isset($_GET['sucmsg'])) {?>
							  <div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a>
							  <h4 class="alert-heading">Success!</h4>
							  <?php echo unserialize(base64_decode($_GET['sucmsg']));?></a>  </div>
							  
							  <?php } ?>
</div>
</div>
  <div class="container-fluid">
  <div class="col-xs-12">
  
 <!-- <a href="add_plan.php" class="btn btn-success btn-large right">Add Plan</a> -->
	 <div class="widget-box">						  
		<div class="widget-title">
            
			<span class="icon"><i class="icon-th"></i></span> 
            <h5>Plans</h5>
			
          </div>
	<div class="container-fluid">
      <div class="">
        <div class="table-responsive">
<table id="employee_grid" class="table table-striped table-bordered" cellspacing="0">
        <thead>
             <tr>
                <th>Sr. No</th>
                <th>Date</th>
                <th>Plan No.</th>
				<th>Color</th>
                <th>9mm</th>
                <th>Date</th>
				<th>15mm</th>
                <th>Date</th>
                <th>17mm</th>
                <th>Date</th>
				<th>18mm</th>
                <th>Date</th>
                <th>25mm</th>
                <th>Date</th>
				<th>35mm</th>
                <th>Date</th>
                <th>Total Sheets</th>
				<th class="not-export-col">Action</th>
            </tr>
        </thead>
        <tbody>
		<?php 
		
		$myresult = mysqli_query($connect,"SELECT * FROM tbl_plan  ORDER BY plan_id ASC");
		$i = 1;
		while($row = mysqli_fetch_assoc($myresult)){
		?>
			  <tr>
                  <td class="center">
			  <?php echo $i++; ?>
				</td>
                  <td class="center">
				<?php 
				$php_timestamp_date = date("d/m/Y", strtotime($row['plan_date']));
				echo $php_timestamp_date; ?>
					</td>

           
                  <td class="center">
				<?php echo $row['plan_num']; ?>
					</td>

           
                  <td class="center">
				<?php echo $row['plan_color']; ?>
					</td>

           
                  <td class="center">
				<?php  if(empty($row['plan_9mm'])){
				echo '-'; }else
					{ echo $row['plan_9mm'];}?>
					</td>

           
                  <td class="center">
				<?php if(empty($row['plan_date_9mm'])){
				echo '-'; }else
					{ echo $row['plan_date_9mm'];}?>
					</td>

           
                  <td class="center">
				<?php if(empty($row['plan_15mm'])){
				echo '-'; }else
					{ echo $row['plan_15mm'];}?>
					</td>

           
                  <td class="center">
				<?php if(empty($row['plan_date_15mm'])){
				echo '-'; }else
					{ echo $row['plan_date_15mm'];}?>
					</td>

           
                  <td class="center">
				<?php if(empty($row['plan_17mm'])){
				echo '-'; }else
					{ echo $row['plan_17mm'];}?>
					</td>

           
                  <td class="center">
				<?php if(empty($row['plan_date_17mm'])){
				echo '-'; }else
					{ echo $row['plan_date_17mm'];}?>
					</td>

           
                  <td class="center">
				<?php if(empty($row['plan_18mm'])){
				echo '-'; }else
					{ echo $row['plan_18mm'];}?>
					</td>

           
                  <td class="center">
				<?php if(empty($row['plan_date_18mm'])){
				echo '-'; }else
					{ echo $row['plan_date_18mm'];}?>
					</td>

           
           
                  <td class="center">
				<?php if(empty($row['plan_25mm'])){
				echo '-'; }else
					{ echo $row['plan_25mm'];}?>
					</td>

           
                  <td class="center">
				<?php if(empty($row['plan_date_25mm'])){
				echo '-'; }else
					{ echo $row['plan_date_25mm'];}?>
					</td>

           
           
                  <td class="center">
				<?php if(empty($row['plan_35mm'])){
				echo '-'; }else
					{ echo $row['plan_35mm'];}?>
					</td>

           
                  <td class="center">
				<?php if(empty($row['plan_date_35mm'])){
				echo '-'; }else
					{ echo $row['plan_date_35mm'];}?>
					</td>

                  <td class="center">
				<?php echo $row['plan_9mm'] + $row['plan_15mm']  + $row['plan_17mm']  + $row['plan_18mm']  + $row['plan_25mm']  + $row['plan_35mm']  ; ?>
					</td>

           

                  <td class="center"><a  class="tip-bottom" href="edit_plan.php?Editid=<?php echo base64_encode(serialize($row['plan_id']));?>" title="Edit Plan"><i class="icon-pencil"></i> </a> 
				  | <button onClick="deleteItem(<?php echo $row['plan_id']; ?>)" style="border:none; background:#FFFFFF;" class="tip-top" title="Delete Plan"> <i class="icon-remove"></i></button> </a> </td>
				  
            </tr>
        
		<?php } ?>
                
  </tbody>
  
  		<tfoot>
            <tr>
                <th>Total</th>
                <th></th>
                <th></th>
				<th></th>
                <th><?php 
				$sql = mysqli_query($connect,"SELECT sum(`plan_9mm`) as Total9mm, sum(`plan_15mm`) as Total15mm, sum(`plan_17mm`) as Total17mm, sum(`plan_18mm`) as Total18mm, sum(`plan_25mm`) as Total25mm, sum(`plan_35mm`) as Total35mm  FROM `tbl_plan`");
				$row =  mysqli_fetch_assoc($sql);
				echo $row['Total9mm'];
				?>
				</th>
                <th></th>
				<th><?php echo $row['Total15mm']; ?></th>
                <th></th>
                <th><?php echo $row['Total17mm']; ?></th>
                <th></th>
				<th><?php echo $row['Total18mm']; ?></th>
                <th></th>
                <th><?php echo $row['Total25mm']; ?></th>
                <th></th>
				<th><?php echo $row['Total35mm']; ?></th>
                <th></th>
                <th><?php echo $row['Total9mm'] + $row['Total15mm']  + $row['Total17mm']  + $row['Total18mm']  + $row['Total25mm']  + $row['Total35mm']  ; ?></th>
				<th></th>
                
            </tr>
        </tfoot>

    </table>               
    </div>
      </div>

    </div>
</div>
<script type="text/javascript">


$(document).ready(function(){
		// Form Validation
    $("#basic_validate").validate({
		rules:{
			ColorCode:{
				required:true
			}
		},
		errorClass: "help-inline",
		errorElement: "span",
		highlight:function(element, errorClass, validClass) {
			$(element).parents('.control-group').addClass('error');
		},
		unhighlight: function(element, errorClass, validClass) {
			$(element).parents('.control-group').removeClass('error');
			$(element).parents('.control-group').addClass('success');
		}
	});
	
});



$( document ).ready(function() {
$('#employee_grid').DataTable({

dom: 'Blfrtip',
        buttons: [
       {
           extend: 'pdf',
           footer: true,
		   exportOptions: {
                columns: [0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16]
            }
       },
       {
           extend: 'print',
           footer: true,
		   exportOptions: {
                columns: [0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16]
            }
       },
       {
           extend: 'excel',
           footer: true,
		   exportOptions: {
                columns: [0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15]
            }
       }         
    ]        

	});
});
</script>
 </div>
</div>


<?php include("footer.php"); ?>

		<script type="text/javascript">
		

			function deleteItem(x){

			var checkstr =  confirm('Are you sure you want to delete this?');
			if(checkstr == true){
			 window.location.href = 'delete_plan.php?id='+x;
			
			}else{
			return false;
			}
		  }
		</script>


            <script src="js/jquery.ui.custom.js"></script>
            <script src="js/bootstrap.min.js"></script>
            <script src="js/jquery.uniform.js"></script>
            <script src="js/select2.min.js"></script>
            <script src="js/jquery.validate.js"></script>
            <script src="js/maruti.js"></script>
	</body>
</html>
 