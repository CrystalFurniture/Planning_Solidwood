<?php
 include("includes/variables.php"); 
 error_reporting(0);
@session_start();
@ob_start();
date_default_timezone_set('Asia/Kolkata');

	// Update
	if(isset($_POST['update'])){
		
		$Color_id = unserialize(base64_decode($_GET['Editid']));
		$updateQuery  =  mysqli_query($connect,"UPDATE tbl_color SET color_code='".$_POST['ColorCode']."' WHERE color_id='".$Color_id."'");
	if($updateQuery)
	{
		$sucmsg	=	base64_encode(serialize("Color Code updated successfully!"));
		header("Location:colors.php?sucmsg=$sucmsg");
		exit;
	}
	else
	{
		$errmsg	=	base64_encode(serialize("Error updating Color Code ! Please Try Again"));
			header("Location:colors.php?errmsg=$errmsg&Editid=".$_GET['Editid']);
		exit;
	}	

}
	
	// Creation
	if(isset($_POST['submit'])){
		
		$result = mysqli_query($connect,"INSERT INTO tbl_color(color_code)values('".$_POST['ColorCode']."')");

			if($result)
			{
			$sucmsg	=	base64_encode(serialize("Color Code Added successfully!"));
			header("Location:colors.php?sucmsg=$sucmsg");
			exit;
			}
			else
			{
			$errmsg	=	base64_encode(serialize("Error Adding Color Code ! Please Try Again"));
			header("Location:colors.php?errmsg=$errmsg&Editid=".$_GET['Editid']);
			exit;
			}
		
	}
?>
<!DOCTYPE html>
<html lang="en"  class="ng-view">
<head>
<title>Plan Records</title>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="css/bootstrap.min.css" />
<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="css/maruti-style.css" />
<link rel="stylesheet" href="css/maruti-media.css" class="skin-color" />
<link rel="stylesheet" type="text/css" href="datatables/datatables.min.css"/>
 
<script type="text/javascript" src="datatables/datatables.min.js"></script>
<style>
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
	</style>

</head>

<?php include("nav.php");
?>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="dashboard.php" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>   <a href="" class="current">Color Code</a> </div>
		<?php if(isset($_GET['Editid'])) { ?>

            <h1>Update Color Code</h1>
		<?php } else{ ?>
            <h1>Color Code</h1>
		<?php } ?>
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
							<?php if(isset($_GET['Editid'])) { 
							//Edit
							$Color_id = unserialize(base64_decode($_GET['Editid']));
							
							$myresult = mysqli_query($connect,"select * from tbl_color where color_id =". $Color_id);
		
							$row = mysqli_fetch_assoc($myresult);
							?>
								<form class="form-horizontal" method="post" action="#" name="basic_validate" id="basic_validate" novalidate="novalidate">
                                    <div class="control-group span12"> 
									<div class="span2"></div>
										<div class="span5">
											<label class="control-label">Update Color Code</label>
											<div class="controls">
												<input type="text" name="ColorCode" value="<?php echo $row['color_code']; ?>" id="required">
											</div>
										</div>
										<div class="span4">
											<div class="form-actions">
											<input type="submit" value="Submit" name="update" class="btn btn-success">
											</div>
										</div>
                                    </div>
                                </form>
								
				
							<?php } else {?>
				
							<!--New Entry -->
								<form class="form-horizontal" method="post" action="#" name="basic_validate" id="basic_validate" novalidate="novalidate">
                                    <div class="control-group span12"> 
									<div class="span2"></div>
										<div class="span5">
											<label class="control-label">Enter Color Code</label>
											<div class="controls">
												<input type="text" name="ColorCode" id="required">
											</div>
										</div>
										<div class="span4">
											<div class="form-actions">
											<input type="submit" value="Submit" name="submit" class="btn btn-success">
											</div>
										</div>
                                    </div>
                                </form>
							
							<?php } ?>


  <div class="container-fluid">
  <div class="col-xs-12">
	 <div class="widget-box">						  
		<div class="widget-title">
            
			<span class="icon"><i class="icon-th"></i></span> 
            <h5>Color Code</h5>
			
          </div>
	<div class="container" style="padding:20px;20px;">
      <div class="">
        <div class="">
		<table id="employee_grid" class="display" width="100%" cellspacing="0">
        <thead>
            <tr>
                <th>Sr. No</th>
                <th>Color Code</th>
				<th>Action</th>
            </tr>
        </thead>
		<?php 
		
		$myresult = mysqli_query($connect,"SELECT * FROM tbl_color ORDER BY color_id ASC");
		$i = 1;
		while($row = mysqli_fetch_assoc($myresult)){
		?>
			  <tr>
                  <td class="center">
			  <?php echo $i++; ?>
				</td>

           
                  <td class="center">
				<?php echo $row['color_code']; ?>
					</td>

                  <td class="center"><a  class="tip-bottom" href="colors.php?Editid=<?php echo base64_encode(serialize($row['color_id']));?>" title="Edit Color Code"><i class="icon-pencil"></i> </a> 
				  | <button onClick="deleteItem(<?php echo $row['color_id']; ?>)" style="border:none; background:#FFFFFF;"> <i class="icon-remove"></i></button> </a> </td>
				  
            </tr>
        
		<?php } ?>
		<tfoot>
            <tr>
                <th>Sr. No</th>
                <th>Color Code</th>
				<th>Action</th>
                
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
           footer: true
       },
       {
           extend: 'print',
           footer: false
       },
       {
           extend: 'excel',
           footer: false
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
			 window.location.href = 'delete_color.php?id='+x;
			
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
 