<?php
 include("includes/variables.php"); 

	$plan_id = unserialize(base64_decode($_GET['Editid']));

	if(isset($_POST['update'])){
		
		//$Plan_date = date(d.'.'.m.'.'.Y);
		
	$updateQuery  =  mysqli_query($connect,"UPDATE tbl_plan SET plan_num='".$_POST['PlanNum']."',  plan_color='".$_POST['ColorCode']."',  plan_9mm='".$_POST['Plan_9mm']."', plan_date_9mm='".$_POST['Date_9mm']."',  plan_15mm='".$_POST['Plan_15mm']."', plan_date_15mm='".$_POST['Date_15mm']."',  plan_17mm='".$_POST['Plan_17mm']."', plan_date_17mm='".$_POST['Date_17mm']."',  plan_18mm='".$_POST['Plan_18mm']."', plan_date_18mm='".$_POST['Date_18mm']."',  plan_25mm='".$_POST['Plan_25mm']."', plan_date_25mm='".$_POST['Date_25mm']."',  plan_35mm='".$_POST['Plan_35mm']."',  plan_date_35mm='".$_POST['Date_35mm']."'  WHERE plan_id='".$plan_id."'");
	if($updateQuery)
	{
		$sucmsg	=	base64_encode(serialize("Plan updated successfully!"));
		header("Location:plans.php?sucmsg=$sucmsg");
		exit;
	}
	else
	{
		$errmsg	=	base64_encode(serialize("Error updating Plan ! Please Try Again"));
			header("Location:plans.php?errmsg=$errmsg&Editid=".$_GET['Editid']);
		exit;
	}	

		
		
	}
?>

 <!DOCTYPE html>

<html lang="en">

<head>

<title>Plan Details</title>

<meta charset="UTF-8" />

<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<link rel="stylesheet" href="css/bootstrap.min.css" />
<link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
<link rel="stylesheet" href="css/colorpicker.css" />
<link rel="stylesheet" href="css/datepicker.css" />
<link rel="stylesheet" href="css/uniform.css" />
<link rel="stylesheet" href="css/select2.css" />
<link rel="stylesheet" href="css/maruti-style.css" />
<link rel="stylesheet" href="css/maruti-media.css" class="skin-color" />
<!--date Css -->
    <link href="date/css/bootstrap-datetimepicker.min.css" rel="stylesheet" media="screen">
<style>
.datetimepicker {
    top: 0;
	}
</style>
</head>
</head>

<?php include('nav.php')?>



<div id="content">

  <div id="content-header">
    <div id="breadcrumb"> <a href="dashboard.php" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a> <a href="#" class="current">Party Reports</a> </div>
    <h1>Party Reports</h1>
  </div>


  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span2"></div>
      <div class="span8">
        <div class="widget-box">
          <div class="widget-content nopadding">
		  
					  <?php
							//Edit
							
							$myresult = mysqli_query($connect,"select * from tbl_plan where plan_id =". $plan_id);
		
							$row = mysqli_fetch_assoc($myresult);
							?>
								
				<form class="form-horizontal" method="post" action="#" name="basic_validate" id="basic_validate" novalidate="novalidate">
                    
					
              <div class="control-group">
							<label class="control-label">Enter Plan Number</label>
								<div class="controls">
								<input type="text" name="PlanNum" id="PlanNum" value="<?php echo $row['plan_num']; ?>">
								</div>
              </div>
             
              <div class="control-group">
                <label class="control-label">Color Code</label>
                <div class="controls">
                  <select name="ColorCode" id="ColorCode">
				  	<?php $result = mysqli_query($connect,"select * from tbl_color order by color_id");
					while($ColorRow = mysqli_fetch_assoc($result))
					{
					?>
					<option value="<?php echo $ColorRow['color_code'];?>" <?php if (strtolower($row['plan_color']) == strtolower($ColorRow['color_code']) ) echo "selected='selected'";?>><?php echo $ColorRow['color_code'];?></option>
						<?php }?>
                  </select>
                </div>
              </div>
                    
              <div class="control-group">
							<label class="control-label">Number Of 9mm Sheets</label>
								<div class="controls">
								<input type="text" name="Plan_9mm" id="Plan_9mm" value="<?php echo $row['plan_9mm']; ?>">
							</div>
						</div>
	  
			<div class="control-group">
                <label class="control-label">9mm Cutting Date</label>
                <div class="controls date form_date" data-date="" data-date-format="dd/mm/yyyy" data-link-field="dtp_input1" data-link-format="yyyy-mm-dd">
                    <input name="Date_9mm" type="text" <?php if(isset($row['plan_date_9mm'])){?> value="<?php echo $row['plan_date_9mm'] ?>" <?php } ?> readonly>
                    <span class="add-on"><i class="icon-remove"></i></span>
					<span class="add-on"><i class="icon-th"></i></span>
                </div>
            </div>
			  
	  
              <div class="control-group">
							<label class="control-label">Number Of 15mm Sheets</label>
								<div class="controls">
								<input type="text" name="Plan_15mm" id="Plan_15mm" value="<?php echo $row['plan_15mm']; ?>">
							</div>
						</div>
	  
			<div class="control-group">
                <label class="control-label">15mm Cutting Date</label>
                <div class="controls date form_date" data-date="" data-date-format="dd/mm/yyyy" data-link-field="dtp_input2" data-link-format="yyyy-mm-dd">
                    <input name="Date_15mm" type="text"  <?php if(isset($row['plan_date_15mm'])){?> value="<?php echo $row['plan_date_15mm'] ?>" <?php } ?> readonly>
                    <span class="add-on"><i class="icon-remove"></i></span>
					<span class="add-on"><i class="icon-th"></i></span>
                </div>
            </div>
			  
           
              <div class="control-group">
							<label class="control-label">Number Of 17mm Sheets</label>
								<div class="controls">
								<input type="text" name="Plan_17mm"  id="Plan_17mm" value="<?php echo $row['plan_17mm']; ?>">
							</div>
						</div>
	  
 			<div class="control-group">
                <label class="control-label">17mm Cutting Date</label>
                <div class="controls date form_date" data-date="" data-date-format="dd/mm/yyyy" data-link-field="dtp_input2" data-link-format="yyyy-mm-dd">
                    <input name="Date_17mm" type="text"  <?php if(isset($row['plan_date_17mm'])){?> value="<?php echo $row['plan_date_17mm'] ?>" <?php } ?> readonly>
                    <span class="add-on"><i class="icon-remove"></i></span>
					<span class="add-on"><i class="icon-th"></i></span>
                </div>
            </div>
			  
           
             <div class="control-group">
							<label class="control-label">Number Of 18mm Sheets</label>
								<div class="controls">
								<input type="text" name="Plan_18mm" id="Plan_18mm" value="<?php echo $row['plan_18mm']; ?>">
							</div>
						</div>
	  
			<div class="control-group">
                <label class="control-label">18mm Cutting Date</label>
                <div class="controls date form_date" data-date="" data-date-format="dd/mm/yyyy" data-link-field="dtp_input2" data-link-format="yyyy-mm-dd">
                    <input name="Date_18mm" type="text"  <?php if(isset($row['plan_date_18mm'])){?> value="<?php echo $row['plan_date_18mm'] ?>" <?php } ?> readonly>
                    <span class="add-on"><i class="icon-remove"></i></span>
					<span class="add-on"><i class="icon-th"></i></span>
                </div>
            </div>
			  
           
              <div class="control-group">
							<label class="control-label">Number Of 25mm Sheets</label>
								<div class="controls">
								<input type="text" name="Plan_25mm" id="Plan_25mm" value="<?php echo $row['plan_25mm']; ?>">
							</div>
						</div>
	  
			<div class="control-group">
                <label class="control-label">25mm Cutting Date</label>
                <div class="controls date form_date" data-date="" data-date-format="dd/mm/yyyy" data-link-field="dtp_input2" data-link-format="yyyy-mm-dd">
                    <input name="Date_25mm" type="text"  <?php if(isset($row['plan_date_25mm'])){?> value="<?php echo $row['plan_date_25mm'] ?>" <?php } ?> readonly>
                    <span class="add-on"><i class="icon-remove"></i></span>
					<span class="add-on"><i class="icon-th"></i></span>
                </div>
            </div>
			  
           
              <div class="control-group">
							<label class="control-label">Number Of 35mm Sheets</label>
								<div class="controls">
								<input type="text" name="Plan_35mm" id="Plan_35mm" value="<?php echo $row['plan_35mm']; ?>">
							</div>
						</div>
	  
			<div class="control-group">
                <label class="control-label">35mm Cutting Date</label>
                <div class="controls date form_date" data-date="" data-date-format="dd/mm/yyyy" data-link-field="dtp_input2" data-link-format="yyyy-mm-dd">
                    <input name="Date_35mm" type="text"  <?php if(isset($row['plan_date_35mm'])){?> value="<?php echo $row['plan_date_35mm'] ?>" <?php } ?> readonly>
                    <span class="add-on"><i class="icon-remove"></i></span>
					<span class="add-on"><i class="icon-th"></i></span>
                </div>
            </div>
			  
           
              <div class="form-actions">
			  <button class="btn btn-success" type="submit" name="update">Update</button>
												
              </div>
            </form>
			
								
          </div>
        </div>
      </div>
    </div>
	<div class="span4">
	
	
  </div>
</div>

</div>

<?php include("footer.php");

?>
<script src="http://code.jquery.com/jquery-1.11.1.min.js"></script>
<script type="text/javascript">


$(document).ready(function(){
		// Form Validation
    $("#basic_validate").validate({
		rules:{
			PlanNum:{
				required:true
			},
			ColorCode:{
				required:true
			},
			Plan_9mm:{
				number:true
			},
			Plan_15mm:{
				number:true
			},
			Plan_17mm:{
				number:true
			},
			Plan_18mm:{
				number:true
			},
			Plan_25mm:{
				number:true
			},
			Plan_35mm:{
				number:true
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

</script>

<!--Date Js -->
<script type="text/javascript" src="date/js/jquery-1.8.3.min.js" charset="UTF-8"></script>
<script type="text/javascript" src="date/js/bootstrap.min.js"></script>
<script type="text/javascript" src="date/js/bootstrap-datetimepicker.js" charset="UTF-8"></script>
<script type="text/javascript">
   
	$('.form_date').datetimepicker({
        weekStart: 1,
        todayBtn:  1,
		autoclose: 1,
		todayHighlight: 1,
		startView: 2,
		minView: 2,
		forceParse: 0
    });
	
</script>
<!--Date Js -->


            <script src="js/jquery.min.js"></script>

            <script src="js/jquery.ui.custom.js"></script>

            <script src="js/bootstrap.min.js"></script>

            <script src="js/jquery.uniform.js"></script>

            <script src="js/select2.min.js"></script>

            <script src="js/jquery.validate.js"></script>

            <script src="js/maruti.js"></script>

            <script src="js/maruti.form_validation.js"></script>



</body>



</html>

