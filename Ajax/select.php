<?php
//include the following 2 files
error_reporting(0);

include_once '../conn.php';
$db = new DbConnect();
$mysqli = $db->getDbConnection();

if ($mysqli->connect_errno) {
    echo 'Failed to connect to MySQL: ('.$mysqli->connect_errno.') '.
        $mysqli->connect_error;
}

?>
<html>
<head>
<link rel="stylesheet" type="text/css" href="select_style.css">
<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript">
function fetch_select(val)
{
	alert(val);
 $.ajax({
 type: 'post',
 url: 'getorder.php',
 data: {
  party_id:val
 },
 success: function (response) {
  document.getElementById("new_select").innerHTML=response; 
 }
 });
}

</script>

</head>
<body>
<p id="heading">Dynamic Select Option Menu Using Ajax and PHP</p>
<center>
<div id="select_box">
<select name="party" onchange="fetch_select(this.value);"  style="margin-left: 30%;width:  250px;">
<?php
		$user_query = $mysqli->query('SELECT * FROM party_name_tbl');
	
	    while($row = $user_query->fetch_assoc()) {    ?>
  <option value="<?php echo $row['party_id']?>"><?php echo $row['party_name']?></option>

  
		<?php } ?>
  </select>


 <span id="new_select">
 </span>
	  
</div>     
</center>
</body>
</html>