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
 
 $servername = HOST_NAME;
$username = USER_NAME;
$password = PASSWORD;
$dbname =  DB_NAME;
// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = unserialize(base64_decode($_GET['Editid']));

	if(isset($_POST['submit'])){
		
		
	$updateQuery  =  mysqli_query($conn,"UPDATE users SET name='".$_POST['name']."',  username='".$_POST['username']."',  password='".$_POST['password']."', designation='".$_POST['designation']."' WHERE id='".$id."'");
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
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>  

    <style type="text/css">
        /*#menu_id_1{*/
            /*background-color: #1AAE88;*/
        /*}*/
        .menu-items:hover{
            background-color: #1AAE88;
        }
        #content{
            padding-top: 50px;
        }
        .item_description_span {
            margin-left: 0px;
            /*width: 150px;*/
        }


h1,
p,
h2,
button {
  font-family: "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
  font-weight: 100;
  letter-spacing: 0.5px;
}

h1 {
  font-size: 40px;
  text-align: center;
  color: #666666;
  margin: 0 0 30px 0;
}

p {
  color: #666666;
  margin: 30px auto;
  text-align: center;
  font-size: 16px;
}

.popup {
  background: rgba(100, 100, 100, 0.6);
  position: fixed;
  display: none;
  z-index: 5000;
  height: 100%;
  width: 100%;
  left: 0;
  top: 0;
}

.popup>div {
  border-radius: 10px;
  position: fixed;
  background: #FFFFFF;
  box-shadow: 0px 0px 15px 0px rgba(0, 0, 0, 0.3);
  padding: 30px 15px;
  /* Width of popup can be changed */
  width: 90%;
  
  z-index: 5001;
  -moz-transform: translate(-50%, -50%);
  -ms-transform: translate(-50%, -50%);
  -webkit-transform: translate(-50%, -50%);
  transform: translate(-50%, -50%);
  left: 50%;
  top: 50%;
  text-align: left;
  border: 5px solid #f28920;
}

.popup-btn-close {
  position: absolute;
  background-color: #f28920;
  color: white;
  top: -15px;
  right: -15px;
  border-radius: 50%;
  width: 30px;
  height: 30px;
  line-height: 30px;
  text-align: center;
  font-size: 20px;
  font-weight: bold;
  font-family: 'Arial Black', Arial, sans-serif;
  cursor: pointer;
  -webkit-box-shadow: -4px -2px 6px 0px rgba(0, 0, 0, 0.1);
  -moz-box-shadow: -4px -2px 6px 0px rgba(0, 0, 0, 0.1);
  box-shadow: -3px 1px 6px 0px rgba(0, 0, 0, 0.1);
}

.popup-btn-close:hover {
  background-color: #ac5918;
  color: #fff;
}

.popup-text {
	    width: 100%;
    height: 500px;
    overflow: scroll;
  background: #fff;
  color: #333;
  font-size: 19px;
  line-height: 30px;
  z-index: 9999;
}


.col-md-2, .col-md-3, .col-md-1, .col-md-4 {
    border: 1px solid;
	white-space: nowrap; 
    overflow: hidden;
    text-overflow: ellipsis;
}
 .radio input[type=radio], .radio-inline input[type=radio]{
	     margin-left: 0 !important;
 }



</style>
	
</head>
<body>
<div class="container">
<?php include_once('LeftNavigation.php'); ?>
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
	  <label for="designation">Select User:</label>
		  <select class="form-control" id="designation" name="designation">
			<?php $dresult = mysqli_query($conn,"select * from designation order by d_id");
					while($drow = mysqli_fetch_assoc($dresult))
					{
					?>
					<option value="<?php echo $drow['d_id'];?>" <?php if ($row['designation'] == $drow['d_id']) echo "selected='selected'";?>><?php echo $drow['post'];?></option>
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
