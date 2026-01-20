<?php
 include_once('conn.php');
  include_once("includes/session.php"); 
?>
    <div class="navbar-header">
      <a class="navbar-brand" href="#" style="text-transform: uppercase;"><?php echo $_SESSION['login_user']?></a>
    </div>


<?php


						
	$sessionUser = mysqli_query($conn,"SELECT * FROM tbl_plant WHERE p_id = '".$_SESSION['machine_id']."'");
	$User = mysqli_fetch_assoc($sessionUser);
						
	if($User["plant"] == 'Cutting'){
		$query1 = mysqli_query($conn,"SELECT * FROM tbl_assign WHERE cut_user = '0'");

		$query2 = mysqli_query($conn,"SELECT * FROM tbl_revise WHERE cut_user = '0'");
		}

		else if($User["plant"] == 'EdgeBinding'){
		$query1 = mysqli_query($conn,"SELECT * FROM tbl_assign WHERE complete_cutDate != '' AND bind_user = '0' AND binding = '0'");

		$query2 = mysqli_query($conn,"SELECT * FROM tbl_revise WHERE complete_cutDate != '' AND bind_user = '0' AND binding = '0'");

		}

		else if($User["plant"] == 'CNC'){
		$query1 = mysqli_query($conn,"SELECT * FROM tbl_assign WHERE complete_bindDate != '' AND cnc_user = '0' AND cnc = '0'");

		$query2 = mysqli_query($conn,"SELECT * FROM tbl_revise WHERE complete_bindDate != '' AND cnc_user = '0' AND cnc = '0'");

		}

		else if($User["plant"] == 'Painting'){
		$query1 = mysqli_query($conn,"SELECT * FROM tbl_assign WHERE complete_cncDate != '' AND paint_user = '0' AND painting = '0'");

		$query2 = mysqli_query($conn,"SELECT * FROM tbl_revise WHERE complete_cncDate != '' AND paint_user = '0' AND painting = '0'");

		}
		else if($User["plant"] == 'Assembly'){
		$query1 = mysqli_query($conn,"SELECT * FROM tbl_assign WHERE complete_paintDate != '' AND assembly_user = '0' AND assembly = '0'");				

		$query2 = mysqli_query($conn,"SELECT * FROM tbl_revise WHERE complete_paintDate != '' AND assembly_user = '0' AND assembly = '0'");				

		}
						
	else if($User["plant"] == 'Packing'){
		 $query1 = mysqli_query($conn,"SELECT * FROM tbl_assign WHERE complete_assemblyDate != '' AND pack_user = '0' AND packing = '0'");				
		
		 $query2 = mysqli_query($conn,"SELECT * FROM tbl_revise WHERE complete_assemblyDate != '' AND pack_user = '0' AND packing = '0'");				
		}
			
		$plan_count=mysqli_num_rows($query1);	
		$rev_count=mysqli_num_rows($query2);	
?>





    <ul class="nav navbar-nav">

	<li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Plans <span class="btn-danger badge"> <?php echo $plan_count; ?></span>   <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="ViewPlans.php">View</a></li>
          <li><a href="AcceptPlan.php">Accept Plan</a></li>
        </ul>
      </li>

      <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Revised Plans
	  <span class="btn-danger badge"> <?php echo $rev_count; ?></span>   <span class="caret"></span></a>
	  
        <ul class="dropdown-menu">
          <li><a href="ViewRevised.php">View Revised Plans</a></li>
          <li><a href="AcceptRevised.php">Accept Revised Plans</a></li>
        </ul>
      </li>

      <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#"><?php echo $_SESSION['login_user'];?>  <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="profile.php">Update Password</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </li>
	  </ul>
  
	 
	 <div style="float: right;">
      <div id="currentTime"></div>
    </div>

