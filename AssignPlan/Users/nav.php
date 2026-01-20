<script type="text/javascript">
/* var auto_refresh = setInterval(
function () {
    $('#reload').load(location.href + ' #refresh');
}, 10000); */
</script>

<style>
#currentTime {
  font-size: 1.5em;
  text-align: center;
  
  font-weight: 300;
  color: #000;
  margin: 10px auto;
}

.loader {
    position: absolute;
    display: none;
    height: 100%;
    width: 100%;
    background-color: rgba(0,0,0,0.2);
    top: 0;
    /* background-repeat: no-repeat; */
    /* background-attachment: fixed; */
    /* background-position: center; */
    background-size: 80px 80px;
    vertical-align: middle;
    z-index: 999;
}
#img {
    width: 100px;
    margin: 20% 50%;
    /* left: 40%; */
}



.navbar-default .dropdown-menu.notify-drop {
  min-width: 330px;
  background-color: #fff;
  min-height: 360px;
  max-height: 360px;
}
.navbar-default .dropdown-menu.notify-drop .notify-drop-title {
  border-bottom: 1px solid #e2e2e2;
  padding: 5px 15px 10px 15px;
}
.navbar-default .dropdown-menu.notify-drop .drop-content {
  min-height: 280px;
  max-height: 280px;
  overflow-y: scroll;
}
.navbar-default .dropdown-menu.notify-drop .drop-content::-webkit-scrollbar-track
{
  background-color: #F5F5F5;
}

.navbar-default .dropdown-menu.notify-drop .drop-content::-webkit-scrollbar
{
  width: 8px;
  background-color: #F5F5F5;
}

.navbar-default .dropdown-menu.notify-drop .drop-content::-webkit-scrollbar-thumb
{
  background-color: #ccc;
}
.navbar-default .dropdown-menu.notify-drop .drop-content > li {
  border-bottom: 1px solid #e2e2e2;
  padding: 10px 0px 5px 0px;
}
.navbar-default .dropdown-menu.notify-drop .drop-content > li:nth-child(2n+0) {
  background-color: #fafafa;
}
.navbar-default .dropdown-menu.notify-drop .drop-content > li:after {
  content: "";
  clear: both;
  display: block;
}
.navbar-default .dropdown-menu.notify-drop .drop-content > li:hover {
  background-color: #fcfcfc;
}
.navbar-default .dropdown-menu.notify-drop .drop-content > li:last-child {
  border-bottom: none;
}
.navbar-default .dropdown-menu.notify-drop .drop-content > li .notify-img {
  float: left;
  display: inline-block;
  width: 45px;
  height: 45px;
  margin: 0px 0px 8px 0px;
}
.navbar-default .dropdown-menu.notify-drop .allRead {
  margin-right: 7px;
}
.navbar-default .dropdown-menu.notify-drop .rIcon {
  float: right;
  color: #999;
}
.navbar-default .dropdown-menu.notify-drop .rIcon:hover {
  color: #333;
}
.navbar-default .dropdown-menu.notify-drop .drop-content > li a {
  font-size: 12px;
  font-weight: normal;
}
.navbar-default .dropdown-menu.notify-drop .drop-content > li {
  font-weight: bold;
  font-size: 11px;
}
.navbar-default .dropdown-menu.notify-drop .drop-content > li hr {
  margin: 5px 0;
  width: 70%;
  border-color: #e2e2e2;
}
.navbar-default .dropdown-menu.notify-drop .drop-content .pd-l0 {
  padding-left: 0;
}
.navbar-default .dropdown-menu.notify-drop .drop-content > li p {
  font-size: 11px;
  color: #666;
  font-weight: normal;
  margin: 3px 0;
}
.navbar-default .dropdown-menu.notify-drop .drop-content > li p.time {
  font-size: 10px;
  font-weight: 600;
  top: -6px;
  margin: 8px 0px 0px 0px;
  padding: 0px 3px;
  border: 1px solid #e2e2e2;
  position: relative;
  background-image: linear-gradient(#fff,#f2f2f2);
  display: inline-block;
  border-radius: 2px;
  color: #B97745;
}
.navbar-default .dropdown-menu.notify-drop .drop-content > li p.time:hover {
  background-image: linear-gradient(#fff,#fff);
}
.navbar-default .dropdown-menu.notify-drop .notify-drop-footer {
  border-top: 1px solid #e2e2e2;
  bottom: 0;
  position: relative;
  padding: 8px 15px;
}
.navbar-default .dropdown-menu.notify-drop .notify-drop-footer a {
  color: #777;
  text-decoration: none;
}
.navbar-default .dropdown-menu.notify-drop .notify-drop-footer a:hover {
  color: #333;
}

hr.style5 {
	background-color: #fff;
	border-top: 2px dashed #8c8b8b;
}



</style>

<div class="loader" style="display:none">
<img src="loader.gif" id="img" / >
</div>


<nav class="navbar navbar-default">
  <div class="container-fluid"  id="reload">
	<div id="refresh">
    <div class="navbar-header">
      <a class="navbar-brand" href="#" style="text-transform: uppercase;"><?php echo $_SESSION['login_user']?></a>
    </div>


<?php


						
	$sessionUser = mysqli_query($conn,"SELECT * FROM tbl_plant WHERE p_id = '".$_SESSION['machine_id']."'");
	$User = mysqli_fetch_assoc($sessionUser);
						
	if($User["plant"] == 'Wood Work'){
		$query1 = mysqli_query($conn,"SELECT * FROM plan_tbl WHERE plan_id NOT IN
											    	(SELECT pln_id FROM tbl_assign) ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");

		$query2 = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE a.cut = '0' AND a.cut_user = '0'  ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");
		}

		else if($User["plant"] == 'Polish'){
		$query1 = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_assign a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE cut = '1' AND bind_user = '0' AND binding = '0' ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");

		$query2 = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE a.cut = '1' AND a.bind_user = '0' AND binding = '0'  ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");

		}
/*
		else if($User["plant"] == 'CNC'){
		$query1 = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_assign a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE binding = '1' AND cnc_user = '0' AND cnc = '0'  AND a.mb_cnc = '0' ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");

		$query2 = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE a.binding = '1' AND a.cnc_user = '0' AND a.cnc = '0' AND a.mb_cnc = '0'  ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");

		}

		else if($User["plant"] == 'MB'){
		$query1 = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_assign a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE binding = '1' AND cnc_user = '0' AND cnc = '0' AND mb_cnc = '1' ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");

		$query2 = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE a.binding = '1' AND a.cnc_user = '0' AND a.cnc = '0'  AND a.mb_cnc = '1' ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");

		}

		else if($User["plant"] == 'Painting'){
		$query1 = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_assign a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE CNC = '1' AND paint_user = '0' AND painting = '0' ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");

		$query2 = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE CNC = '1' AND paint_user = '0' AND painting = '0' ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");

		}
		else if($User["plant"] == 'Assembly'){
		$query1 = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_assign a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE cnc = '1' AND assembly_user = '0' AND assembly = '0' ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");				

		$query2 = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE a.cnc = '1' AND a.assembly_user = '0' AND a.assembly = '0'  ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");				

		} */
						
	else if($User["plant"] == 'Packing'){
		 $query1 = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_assign a inner join plan_tbl p
								on p.plan_id = a.pln_id WHERE binding = '1' AND pack_user = '0' AND packing = '0' ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");				
		
		 $query2 = mysqli_query($conn,"SELECT a.*, p.* FROM tbl_revise a inner join revise_plan p
								on p.rev_id = a.pln_id WHERE a.binding = '1' AND a.pack_user = '0' AND a.packing = '0'  ORDER BY CONVERT(SUBSTRING_INDEX(plan_num,'#',-1),UNSIGNED INTEGER) ASC");				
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
	  
	  <?php if($_SESSION['MachineType'] == 'Packing') { ?>
		<li><a href="CartonUpdate.php">Update Carton</a></li>
		
		<?php } ?>
      <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Revised Plans
	  <span class="btn-danger badge"> <?php echo $rev_count; ?></span>   <span class="caret"></span></a>
	  
        <ul class="dropdown-menu">
          <li><a href="ViewRevised.php">View Revised Plans</a></li>
          <li><a href="AcceptRevised.php">Accept Revised Plans</a></li>
        </ul>
      </li>

      <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#"><?php echo $_SESSION['login_user'];?> <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="profile.php">Update Password</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </li>
	  </ul>
  
	 
	 <div style="float: right;">
      <div id="currentTime"></div>
    </div>

  </div>

  </div>

</nav>
