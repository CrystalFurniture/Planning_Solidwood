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

.dataTables_filter, .dataTables_info { display: none; }

</style>

</head>

<?php include("nav.php");
?>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="../" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>   <a href="" class="current">Pending Plans</a> </div>
            <h1>Pending Plans</h1>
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

		<form class="form-horizontal" method="post" action="#" name="search" id="basic_validate" novalidate="novalidate">
                                    <div class="control-group span12"> 
				<div class="span2"></div>
				<div class="span5">
			<div class="control-group">
			<label class="control-label">Color Code</label>
                <div class="controls">
                  <select name="ColorCode" id="ColorCode">
			<?php $result = mysqli_query($connect,"select DISTINCT plan_color from tbl_plan order by plan_color ASC");
			while($row = mysqli_fetch_assoc($result)){
			?>
			<option value="<?php echo $row['plan_color'];?>"><?php echo $row['plan_color'];?></option>
			<?php }?>
                  </select>
                </div>
		</div>
		</div>
			<div class="span4">
			<div class="form-actions">
			<input type="submit" value="search" name="search" class="btn btn-success">
			</div>
			</div>
                        </div>
                   </form>
<?php if(isset($_POST['search'])){ ?>
<div class="container-fluid">
  <div class="col-xs-12">
  
					<h3 align="center"> Search Result For <?php echo $_POST['ColorCode']; ?> </h3>
 <?php /* <a href="add_plan.php" class="btn btn-success btn-large right">Add Plan</a> */ ?>
	 <div class="widget-box">						  
		<div class="widget-title">
            
			<span class="icon"><i class="icon-th"></i></span> 
            <h5>Completed Plans for <?php echo $_POST['ColorCode']; ?></h5>
			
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
		
		$myresult = mysqli_query($connect,"SELECT * 
								FROM tbl_plan
									WHERE plan_color = '".$_POST['ColorCode']."' and ((plan_9mm != '' AND plan_date_9mm = '') 
								OR (plan_15mm != '' AND plan_date_15mm = '') OR (plan_17mm != '' AND plan_date_17mm = '') OR (plan_18mm != '' AND plan_date_18mm = '') OR (plan_25mm != '' AND plan_date_25mm = '') OR (plan_35mm != '' AND plan_date_35mm = '') ) ORDER BY plan_id ASC");
		$i = 1;
		while($row = mysqli_fetch_assoc($myresult)){
		?>
			  <tr>
                  <td class="center">
			  <?php echo $i++; ?>
				</td>

           
                  <td class="center">
				<?php echo $row['plan_date']; ?>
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
				<?php 
					$total = 0;

					if($row['plan_date_9mm'] == ''){
						$total = $total + $row['plan_9mm'];
					}


					if($row['plan_date_15mm'] == ''){
						$total = $total + $row['plan_15mm'];
					}


					if($row['plan_date_17mm'] == ''){
						$total = $total + $row['plan_17mm'];
					}


					if($row['plan_date_18mm'] == ''){
						$total = $total + $row['plan_18mm'];
					}


					if($row['plan_date_25mm'] == ''){
						$total = $total + $row['plan_25mm'];
					}


					if($row['plan_date_35mm'] == ''){
						$total = $total + $row['plan_35mm'];
					}

echo $total; ?>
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
				$sql9 = mysqli_query($connect,"SELECT sum(`plan_9mm`) as Total9mm  FROM `tbl_plan` WHERE plan_color = '".$_POST['ColorCode']."' and ((plan_9mm != '' AND plan_date_9mm = '') 
								)");
				$row9 =  mysqli_fetch_assoc($sql9);
				echo $row9['Total9mm'];
				?>
				</th>
                <th></th>
				<th><?php $sql15 = mysqli_query($connect,"SELECT sum(`plan_15mm`) as Total15mm FROM `tbl_plan` WHERE plan_color = '".$_POST['ColorCode']."' and ((plan_15mm != '' AND plan_date_15mm = ''))");
				$row15 =  mysqli_fetch_assoc($sql15);
			
				echo $row15['Total15mm']; ?></th>
                <th></th>
				
				<th><?php $sql17 = mysqli_query($connect,"SELECT sum(`plan_17mm`) as Total17mm FROM `tbl_plan` WHERE plan_color = '".$_POST['ColorCode']."' and ((plan_17mm != '' AND plan_date_17mm = ''))");
				$row17 =  mysqli_fetch_assoc($sql17);
			
				echo $row17['Total17mm']; ?></th>
                <th></th>
				
				<th><?php $sql18 = mysqli_query($connect,"SELECT sum(`plan_18mm`) as Total18mm FROM `tbl_plan` WHERE plan_color = '".$_POST['ColorCode']."' and ((plan_18mm != '' AND plan_date_18mm = ''))");
				$row18 =  mysqli_fetch_assoc($sql18);
			
				echo $row18['Total18mm']; ?></th>
                <th></th>
				
				<th><?php $sql25 = mysqli_query($connect,"SELECT sum(`plan_25mm`) as Total25mm FROM `tbl_plan` WHERE plan_color = '".$_POST['ColorCode']."' and ((plan_25mm != '' AND plan_date_25mm = ''))");
				$row25 =  mysqli_fetch_assoc($sql25);
			
				echo $row25['Total25mm']; ?></th>
                <th></th>
				
				<th><?php $sql35 = mysqli_query($connect,"SELECT sum(`plan_35mm`) as Total35mm FROM `tbl_plan` WHERE plan_color = '".$_POST['ColorCode']."' and ((plan_35mm != '' AND plan_date_35mm = ''))");
				$row35 =  mysqli_fetch_assoc($sql35);
			
				echo $row35['Total35mm']; ?></th>
                <th></th>
                <th><?php echo $row9['Total9mm'] + $row15['Total15mm']  + $row17['Total17mm']  + $row18['Total18mm']  + $row25['Total25mm']  + $row35['Total35mm']  ; ?></th>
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

<?php } else { ?>
  <div class="container-fluid">
  <div class="col-xs-12">
  
 <?php /* <a href="add_plan.php" class="btn btn-success btn-large right">Add Plan</a> */ ?>
	 <div class="widget-box">						  
		<div class="widget-title">
            
			<span class="icon"><i class="icon-th"></i></span> 
            <h5>Pending Plans</h5>
			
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
		
		$myresult = mysqli_query($connect,"SELECT * 
								FROM tbl_plan
								WHERE (plan_9mm != '' AND plan_date_9mm = '') 
								OR (plan_15mm != '' AND plan_date_15mm = '') OR (plan_17mm != '' AND plan_date_17mm = '') OR (plan_18mm != '' AND plan_date_18mm = '') OR (plan_25mm != '' AND plan_date_25mm = '') OR (plan_35mm != '' AND plan_date_35mm = '')  ORDER BY plan_id ASC");
		$i = 1;
		while($row = mysqli_fetch_assoc($myresult)){
		?>
			  <tr>
                  <td class="center">
			  <?php echo $i++; ?>
				</td>

           
                  <td class="center">
				<?php echo $row['plan_date']; ?>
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
				<?php 
					$total = 0;

					if($row['plan_date_9mm'] == ''){
						$total = $total + $row['plan_9mm'];
					}


					if($row['plan_date_15mm'] == ''){
						$total = $total + $row['plan_15mm'];
					}


					if($row['plan_date_17mm'] == ''){
						$total = $total + $row['plan_17mm'];
					}


					if($row['plan_date_18mm'] == ''){
						$total = $total + $row['plan_18mm'];
					}


					if($row['plan_date_25mm'] == ''){
						$total = $total + $row['plan_25mm'];
					}


					if($row['plan_date_35mm'] == ''){
						$total = $total + $row['plan_35mm'];
					}

echo $total; ?>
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
				$sql9 = mysqli_query($connect,"SELECT sum(`plan_9mm`) as Total9mm  FROM `tbl_plan` WHERE ((plan_9mm != '' AND plan_date_9mm = ''))");
				$row9 =  mysqli_fetch_assoc($sql9);
				echo $row9['Total9mm'];
				?>
				</th>
                <th></th>
				<th><?php $sql15 = mysqli_query($connect,"SELECT sum(`plan_15mm`) as Total15mm FROM `tbl_plan` WHERE ((plan_15mm != '' AND plan_date_15mm = ''))");
				$row15 =  mysqli_fetch_assoc($sql15);
			
				echo $row15['Total15mm']; ?></th>
                <th></th>
				
				<th><?php $sql17 = mysqli_query($connect,"SELECT sum(`plan_17mm`) as Total17mm FROM `tbl_plan` WHERE ((plan_17mm != '' AND plan_date_17mm = ''))");
				$row17 =  mysqli_fetch_assoc($sql17);
			
				echo $row17['Total17mm']; ?></th>
                <th></th>
				
				<th><?php $sql18 = mysqli_query($connect,"SELECT sum(`plan_18mm`) as Total18mm FROM `tbl_plan` WHERE ((plan_18mm != '' AND plan_date_18mm = ''))");
				$row18 =  mysqli_fetch_assoc($sql18);
			
				echo $row18['Total18mm']; ?></th>
                <th></th>
				
				<th><?php $sql25 = mysqli_query($connect,"SELECT sum(`plan_25mm`) as Total25mm FROM `tbl_plan` WHERE ((plan_25mm != '' AND plan_date_25mm = ''))");
				$row25 =  mysqli_fetch_assoc($sql25);
			
				echo $row25['Total25mm']; ?></th>
                <th></th>
				
				<th><?php $sql35 = mysqli_query($connect,"SELECT sum(`plan_35mm`) as Total35mm FROM `tbl_plan` WHERE ((plan_35mm != '' AND plan_date_35mm = ''))");
				$row35 =  mysqli_fetch_assoc($sql35);
			
				echo $row35['Total35mm']; ?></th>
                <th></th>
                <th><?php echo $row9['Total9mm'] + $row15['Total15mm']  + $row17['Total17mm']  + $row18['Total18mm']  + $row25['Total25mm']  + $row35['Total35mm']  ; ?></th>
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
<?php } ?>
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
 