<?php
//include the following 2 files
error_reporting(0);

include_once 'conn.php';
$db = new DbConnect();
$mysqli = $db->getDbConnection();

if ($mysqli->connect_errno) {
    echo 'Failed to connect to MySQL: ('.$mysqli->connect_errno.') '.
        $mysqli->connect_error;
}

?>
<html>

<head>
    <title>Crystal Furniture</title>
    <!--   // <script type="text/javascript" src="js/jquery-1.7.2.js"></script>
     --><script type="text/javascript" src="js/jquery-1.10.2.js"></script>



    <link rel="stylesheet" type="text/css" href="jquery.autocomplete.css" />
    <script type="text/javascript" src="jquery.js"></script>
    <script type="text/javascript" src="jquery.autocomplete.js"></script>

    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.min.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="css/pop_up.css">
    <script type="text/javascript" src="js/get_edit.js"></script>

	
	<script>
function showOrder(str) {
	alert(str);
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("txtHint").innerHTML = this.responseText;
            }
        };
        xmlhttp.open("GET","Ajax/getorder.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>


</head>
<body>

<?php include_once('LeftNavigation.php'); ?>


<div id="navcontainer">
    <h3 align="center" id="heading" ><span id="genrate_num_span" style="font-size: 11pt;" >  </span>
    </h3>

    <br><br>
<form>
<select name="party" onchange="showOrder(this.value)"  style="margin-left: 30%;width:  250px;">
<?php
		$user_query = $mysqli->query('SELECT * FROM party_name_tbl');
	
	    while($row = $user_query->fetch_assoc()) {    ?>
  <option value="<?php echo $row['party_id']?>"><?php echo $row['party_name']?></option>

  
		<?php } ?>
  </select>

	<span id='txtHint'></span>
  </form>

    <table align="center" style="border:none;" id="genrate_table">
        <tr>
            <td>
                <input type="text" id="product_name" placeholder="Enter Product Name" >
            </td>
            <td>
                <input type="text" id="prod_qty_tble"  placeholder="Enter Quantity " >
            </td>
            <td valign="top">
                <button id="genrate_tble">Add</button>
            </td>
        </tr>
    </table>
    <br/>





    <div align="center">
        <table style="border:none;">
            <tr>
                <td>
                    <button id="genrate" onClick="getvalue()" > Genrate </button>
                    <button id="print_btn_id" class="print_btn_class" > Print </button>

                </td>
                <!-- <td>
                <button id="prod_list">Show List</button>

                </td>
                <td> <button id="add_new_prod" onclick="">Add New</button>
                 </td> -->
            </tr>

        </table>


        <br/><br/>
        <span id="succsess_span" style="color: #1ADC4E"></span>
        <div>
        </div>
    </div>
</div>
</body>

</html>