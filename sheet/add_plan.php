<?php
 include("includes/variables.php");
	if(isset($_POST['submit'])){

		$Plan_date = date('d/m/Y');

		$result = mysqli_query($connect,"INSERT INTO tbl_plan(plan_num, plan_color, plan_9mm, plan_15mm, plan_17mm, plan_18mm, plan_25mm, plan_35mm, plan_date)
		values('".$_POST['PlanNum']."', '".$_POST['ColorCode']."', '".$_POST['Plan_9mm']."', '".$_POST['Plan_15mm']."', '".$_POST['Plan_17mm']."', '".$_POST['Plan_18mm']."', '".$_POST['Plan_25mm']."', '".$_POST['Plan_35mm']."', '".$Plan_date."')");

			if($result)
			{
			$sucmsg	=	base64_encode(serialize("Plan Added successfully!"));
			header("Location:plans.php?sucmsg=$sucmsg");
			exit;
			}
			else
			{
			$errmsg	=	base64_encode(serialize("Error Adding Plan ! Please Try Again"));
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

				<form class="form-horizontal" method="post" action="#" name="basic_validate" id="basic_validate" novalidate="novalidate">


              <div class="control-group">
							<label class="control-label">Enter Plan Number</label>
								<div class="controls">
								<input type="text" name="PlanNum" id="PlanNum">
								</div>
              </div>

              <div class="control-group">
                <label class="control-label">Color Code</label>
                <div class="controls">
                  <select name="ColorCode" id="ColorCode">
				  	<?php $result = mysqli_query($connect,"select * from tbl_color order by color_id");
					while($row = mysqli_fetch_assoc($result)){
					?>
					<option value="<?php echo $row['color_id'];?>"><?php echo $row['color_code'];?></option>
						<?php }?>
                  </select>
                </div>
              </div>

              <div class="control-group">
							<label class="control-label">Number Of 9mm Sheets</label>
								<div class="controls">
								<input type="text" name="Plan_9mm" id="Plan_9mm">
							</div>
						</div>

              <div class="control-group">
							<label class="control-label">Number Of 15mm Sheets</label>
								<div class="controls">
								<input type="text" name="Plan_15mm" id="Plan_15mm">
							</div>
						</div>

              <div class="control-group">
							<label class="control-label">Number Of 17mm Sheets</label>
								<div class="controls">
								<input type="text" name="Plan_17mm"  id="Plan_17mm" >
							</div>
						</div>

              <div class="control-group">
							<label class="control-label">Number Of 18mm Sheets</label>
								<div class="controls">
								<input type="text" name="Plan_18mm" id="Plan_18mm">
							</div>
						</div>

              <div class="control-group">
							<label class="control-label">Number Of 25mm Sheets</label>
								<div class="controls">
								<input type="text" name="Plan_25mm" id="Plan_25mm">
							</div>
						</div>

              <div class="control-group">
							<label class="control-label">Number Of 35mm Sheets</label>
								<div class="controls">
								<input type="text" name="Plan_35mm" id="Plan_35mm" >
							</div>
						</div>

<!--			<div class="control-group">
                <label class="control-label">From Date</label>
                <div class="controls date form_date" data-date="" data-date-format="dd-mm-yyyy" data-link-field="dtp_input1" data-link-format="yyyy-mm-dd">
                    <input name="FromDate" type="text" value="<?php echo date("d-m-Y"); ?>" readonly>
                    <span class="add-on"><i class="icon-remove"></i></span>
					<span class="add-on"><i class="icon-th"></i></span>
                </div>
            </div>


			<div class="control-group">
                <label class="control-label">To Date</label>
                <div class="controls date form_date" data-date="" data-date-format="dd-mm-yyyy" data-link-field="dtp_input2" data-link-format="yyyy-mm-dd">
                    <input name="ToDate" type="text" value="<?php echo date("d-m-Y"); ?>" readonly>
                    <span class="add-on"><i class="icon-remove"></i></span>
					<span class="add-on"><i class="icon-th"></i></span>
                </div>
            </div>

-->
              <div class="form-actions">
			  <button class="btn btn-success" type="submit" name="submit">Submit</button>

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
<script type="text/javascript" src="date/jquery/jquery-1.8.3.min.js" charset="UTF-8"></script>
<script type="text/javascript" src="date/bootstrap/js/bootstrap.min.js"></script>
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

