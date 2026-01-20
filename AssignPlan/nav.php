<nav class="navbar navbar-inverse">
  <div class="container-fluid">
    <div class="navbar-header">
      <a class="navbar-brand" href="#">Admin Panel</a>
    </div>
    <ul class="nav navbar-nav">
      <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Users<span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="users.php">View</a></li>
          <li><a href="add_users.php">Add Users</a></li>
        </ul>
      </li>
	  
		<li><a href="priority.php">Priority</a></li>
		
      <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">Plans<span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="CompletePlan.php">Complete Plan</a></li>
          <li><a href="DeletePlan.php">Delete Plan</a></li>
        </ul>
      </li>

      <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#">MB/CNC<span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="MB-CNC-Plan.php">Regular Plan</a></li>
          <li><a href="MB-CNC-Revise.php">Revised Plan</a></li>
        </ul>
      </li>

      <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#"><?php echo $_SESSION['login_user'];?><span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="profile.php">Update Password</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </li>
	  </ul>
  </div>
</nav>
