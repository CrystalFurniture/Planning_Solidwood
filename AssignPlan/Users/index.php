<?php
   include("conn.php");
   @session_start();
   error_reporting(E_ALL);
   
   if(isset($_POST['submit'])) {
      // username and password sent from form 
      
      $myusername = $_POST['username'];
      $mypassword = $_POST['password']; 
      
      $sql = "SELECT * FROM users WHERE username = '".$myusername."' and password = '".$mypassword."'";
      $result = mysqli_query($conn,$sql);
      $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
     
      echo $sql . '</br>';
      $count = mysqli_num_rows($result);
      echo $count;
      // If result matched $myusername and $mypassword, table row must be 1 row
		
      if($count != 0) {
		  
        
         $_SESSION['login_user'] = $myusername;
         $_SESSION['user_id'] = $row['id'];
         $_SESSION['machine_id'] = $row['plant_id'];
		 
		 
		 
		$exce = mysqli_query($conn,"SELECT * FROM tbl_plant WHERE p_id = '".$_SESSION['machine_id']."'");
		$rows = mysqli_fetch_assoc($exce);
		
		$_SESSION['MachineType'] = $rows['plant'];
         
	         header("location: ViewPlans.php");
		 
		 }
			else {
		  $msg	=	base64_encode(serialize("Invalid Username Or Password!"));			
	     //    header("location: index.php?errmsg=$msg");
			}
   }
?>






<!DOCTYPE html>

<html lang="en">

    

<head>
    <title>Crystal ERP</title>

        <link href="css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
        <link href="css/login.css" rel="stylesheet" id="bootstrap-css">
		<script src="js/bootstrap.min.js"></script>
		<script src="js/jquery.min.js"></script>
<!------ Include the above in your HEAD tag ---------->

<!--===============================================================================================-->	
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">

<meta name="apple-mobile-web-app-title" content="Crystal Service App">

<link rel="shortcut icon" sizes="16x16" href="includes/icon-16x16.png">
<link rel="shortcut icon" sizes="196x196" href="includes/icon-196x196.png">
<link rel="apple-touch-icon-precomposed" href="includes/icon-152x152.png">


	

</head>
<div class="wrapper fadeInDown">
  <div id="formContent">
    <!-- Tabs Titles -->

    <!-- Icon -->
    <div class="fadeIn first">
      <img src="../images/logo.png" id="icon" alt="User Icon" />
    </div>

    <!-- Login Form -->
<form class="needs-validation" method="POST" novalidate>
    
    <div class="md-form">
      <label for="validationCustomUsername2"></label>
      <input type="text" class="form-control" id="validationCustomUsername2" aria-describedby="inputGroupPrepend2" name="username" placeholder="Username" required>
      <div class="invalid-feedback">
        Please Enter a username.
    </div>
  </div>
    <div class="md-form">
      <label for="validationCustom032"></label>
      <input type="password" class="form-control" id="validationCustom032" name='password' placeholder="Passowrd" required>
      <div class="invalid-feedback">
        Please Enter a Password.
    </div>
  </div>

  <div class="p-3">
	  <input type="submit" class="btn btn-primary btn-rounded" value="Login"  name="submit"/>
  </div>
</form>
    <!-- Remind Passowrd -->

  </div>
</div>



    </body>
<script>



// Example starter JavaScript for disabling form submissions if there are invalid fields
(function() {
  'use strict';
  window.addEventListener('load', function() {
    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.getElementsByClassName('needs-validation');
    // Loop over them and prevent submission
    var validation = Array.prototype.filter.call(forms, function(form) {
      form.addEventListener('submit', function(event) {
        if (form.checkValidity() === false) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  }, false);
})();</script>



</html>

