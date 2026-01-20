<?php
/**
 * PHPExcel - Excel data import to MySQL database script example
 * ==============================================================================
 * 
 * @version v1.0: PHPExcel_excel_to_mysql_demo.php 2016/03/03
 * @copyright Copyright (c) 2016, http://www.ilovephp.net
 * @author Sagar Deshmukh <sagarsdeshmukh91@gmail.com>
 * @SourceOfPHPExcel https://github.com/PHPOffice/PHPExcel, https://sourceforge.net/projects/phpexcelreader/
 * ==============================================================================
 *
 */
 include('conn.php');
  include("includes/session.php"); 

$id = unserialize(base64_decode($_GET['Editid']));

	if(isset($_POST['submit'])){
		
		
	$updateQuery  =  mysqli_query($conn,"UPDATE users SET name='".$_POST['name']."',  username='".$_POST['username']."',  password='".$_POST['password']."', plant_id='".$_POST['plant']."' WHERE id='".$id."'");
	if($updateQuery)
	{
		$sucmsg	=	base64_encode(serialize("User updated successfully!"));
		header("Location:users.php?sucmsg=$sucmsg");
		exit;
	}
	else
	{
		$errmsg	=	base64_encode(serialize("Error updating User ! Please Try Again"));
			header("Location:users.php?errmsg=$errmsg&Editid=".$_GET['Editid']);
		exit;
	}	

		
		
	}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Crystal Furniture</title>
	
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap-theme.css"> -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
	
</head>
<body>

<?php include 'nav.php'; ?>

<div class="container">
<!--  <form action="" method="post"> -->
<div id=" col-md-offset-3 col-md-10" style="margin:  40px 200px 0 200px;">


<span>&nbsp; </span>

 					  <?php
							//Edit
							//$id = unserialize(base64_decode($_GET['Editid']));

							$myresult = mysqli_query($conn,"select * from users where id =". $id);
		
							$row = mysqli_fetch_assoc($myresult);
							?>

			
<span>&nbsp; </span>
<span>&nbsp; </span>
	<form class="form-horizontal" method="POST"  action="#" >
    <div class="form-group">
      <label for="name">NAME:</label>
      <input type="text" class="form-control" id="name" placeholder="Enter Name"  name="name" autocomplete="OFF" value="<?php echo $row['name'] ?>">
    </div>
    <div class="form-group">
      <label for="username">USER NAME:</label>
      <input type="text" class="form-control" id="username" placeholder="Enter username" name="username" autocomplete="OFF" value="<?php echo $row['username'] ?>">
    </div>

    <div class="form-group">
      <label for="password">PASSWORD:</label>
      <input type="password" class="form-control" id="password" placeholder="Enter password" name="password" autocomplete="OFF" value="<?php echo $row['password'] ?>">
	  <input type="checkbox" onclick="myFunction()">Show Password
    </div>

	<div class="form-group">
	  <label for="plant">Select Plant:</label>
		  <select class="form-control" id="plant" name="plant">
			<?php $dresult = mysqli_query($conn,"select * from tbl_plant order by p_id");
					while($drow = mysqli_fetch_assoc($dresult))
					{
					?>
					<option value="<?php echo $drow['p_id'];?>" <?php if ($row['plant_id'] == $drow['p_id']) echo "selected='selected'";?>><?php echo $drow['plant'];?></option>
						<?php }?>
		  </select>
	</div>

	
              <div class="form-actions">
			  <button class="btn btn-success" type="submit" name="submit">Update</button>

              </div>
  </form>
</div>
<div class="loading"></div>
</div>

<script type="text/javascript">


$(document).ready(function(){
		// Form Validation
    $("#basic_validate").validate({
		rules:{
			email:{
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

function myFunction() {
    var x = document.getElementById("password");
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}


</script>

</body>
<script src="js/show_order_list.js"></script>
</html>
