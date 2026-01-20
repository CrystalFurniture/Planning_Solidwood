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

 		 $id = unserialize(base64_decode($_GET['id']));
 		 $designation = unserialize(base64_decode($_GET['des']));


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
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>    <!-- <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css"> -->

	  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">
	  <link rel="stylesheet" type="text/css" href="  https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
	  <link rel="stylesheet" type="text/css" href="  https://cdn.datatables.net/buttons/1.5.1/css/buttons.dataTables.min.css">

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
		strong.green {
    color: #3aff9c;
}
    </style>
	

<style>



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




</style>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>


<!--  jQuery -->
<script type="text/javascript" src="https://code.jquery.com/jquery-1.11.3.min.js"></script>

<!--Date Picker-->
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet">  
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.5.0/css/bootstrap-datepicker.css" rel="stylesheet">  
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.5.0/js/bootstrap-datepicker.js"></script>
<!--Date Picker-->

	
</head>
<body>
<div class="container">
<?php include_once('LeftNavigation.php'); ?>
<!--  <form action="" method="post"> -->
<div id="col-md-10" style="margin:  40px 0 0 100px;">

	<?php if(isset($_GET['errmsg'])) { ?>
		<div class="alert alert-error alert-block"> <a class="close" data-dismiss="alert" href="#">×</a>
			<h4 class="alert-heading">Error!</h4>
	<?php echo unserialize(base64_decode($_GET['errmsg']));?></a> </div>
	<?php } 
	if(isset($_GET['infomsg'])) { ?>
		<div class="alert alert-block"> <a class="close" data-dismiss="alert" href="#">×</a>
			<h4 class="alert-heading">Warning!</h4>
	<?php echo unserialize(base64_decode($_GET['infomsg']));?></a> </div>
	<?php } 
	if(isset($_GET['sucmsg'])) {?>
		<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a>
		<h4 class="alert-heading">Success!</h4>
	<?php echo unserialize(base64_decode($_GET['sucmsg']));?></a>  </div>
	<?php } ?>	


<span>&nbsp; </span>

 
		<!--Dispatch Button -->

			
<span>&nbsp; </span>
<span>&nbsp; </span>
	
		<table id="employee_grid" class="display" width="100%" cellspacing="0">
        <thead>
            <tr>
                <th>Sr. No</th>
                <th>Plan Num</th>
                <th>Plan Color</th>
                <th>Sheet Details</th>
                <th><!--Assign--> Date  </th>
				<?php /* <th>Action</th> */ ?>
				</tr>
        </thead>
		<?php 

		$myresult = mysqli_query($conn,"SELECT distinct c.p_id, c.user_id, c.creation_date, u.*, p.* from complete_plans c inner join tbl_plan p on c.p_id = p.plan_id inner join users u on c.user_id = u.id where u.id = ". $id);
		$i = 1;
		while($row = mysqli_fetch_assoc($myresult)){
		?>

		
		<?php /*						<!-- Modal Pop Up -->
<div class="modal fade" id="myModal<?php echo $row['plan_id']; ?>" role="dialog" style="   margin-left:  0; left: 5%; width: 90%;">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Sheet Details For Plan No : <?php echo $row['plan_num']; ?> &amp; Color : <?php echo $row['plan_color']; ?></h4>
        </div>
		
		<?php $plan_id = $row['plan_id']; ?>
		<script type="text/javascript">
		function submitForm(cont, Newid)
		{	

			//alert(Newid);
			var assign = document.getElementById('assign_' + Newid).value;
			//alert(assign);

			var sheet_9mm = document.getElementById("sheet_9mm_" + Newid);
			if(sheet_9mm){
				var sheet_9mmValue= sheet_9mm.value;
			}else{
				
				var sheet_9mmValue =' ';
			}
			
			var sheet_15mm = document.getElementById("sheet_15mm_" + Newid);
			if(sheet_15mm){
				var sheet_15mmValue= sheet_15mm.value;
			}else{
				
				var sheet_15mmValue =' ';
			}
			
			var sheet_17mm = document.getElementById("sheet_17mm_" + Newid);
			if(sheet_17mm){
				var sheet_17mmValue= sheet_17mm.value;
			}else{
				
				var sheet_17mmValue =' ';
			}
			
			var sheet_18mm = document.getElementById("sheet_18mm_" + Newid);
			if(sheet_18mm){
				var sheet_18mmValue= sheet_18mm.value;
			}else{
				
				var sheet_18mmValue =' ';
			}
			
			var sheet_25mm = document.getElementById("sheet_25mm_" + Newid);
			if(sheet_25mm){
				var sheet_25mmValue= sheet_25mm.value;
			}else{
				
				var sheet_25mmValue =' ';
			}
			
			var sheet_35mm = document.getElementById("sheet_35mm_" + Newid);
			if(sheet_35mm){
				var sheet_35mmValue= sheet_35mm.value;
			}else{
				
				var sheet_35mmValue =' ';
			}
			
			
			var dataString = 'sheet_9mmValue='+sheet_9mmValue+'&sheet_15mmValue='+sheet_15mmValue+'&sheet_17mmValue='+sheet_17mmValue+'&sheet_18mmValue='+sheet_18mmValue+'&sheet_25mmValue='+sheet_25mmValue+'&sheet_35mmValue='+sheet_35mmValue+'&assign='+assign+'&Newid='+Newid;
		  $.ajax({
			type:'POST',
			data:dataString,
			url:'cut_sheet.php',
			success:function(data) {
			  alert(data);
			  location.reload();
			  
			}
		  }); 
			 
			 
			
		}
		</script>
				
        <div class="modal-body" id="form_<?php echo $plan_id; ?>">
          
		 <!-- POP -->
			<?php 
			if($designation == '3'){
		$mypop = mysqli_query($conn,"SELECT p.*, c.* FROM tbl_plan p inner join tbl_cut c on p.plan_id = c.plan_id where p.plan_id = ".$row['plan_id']);
			}			
			else if($designation == '5'){
		$mypop = mysqli_query($conn,"SELECT p.*, c.* FROM tbl_plan p inner join tbl_cnc c on p.plan_id = c.plan_id where p.plan_id = ".$row['plan_id']);
			}
			
		while($row_pop = mysqli_fetch_assoc($mypop)){
		?>
		
			<?php 
			if(!empty($row_pop['plan_9mm'])){
			echo '<strong> Total 9mm Sheets / '. $row_pop['plan_9mm'].'Sheets  : </strong>';
				?>
				<?php if($row_pop['plan_9mm'] == $row_pop['cut_9mm']){?>
				<input type="text" id="sheet_9mm_<?php echo $plan_id; ?>" name="sheet_9mm" value="<?php echo $row_pop['cut_9mm']; ?>" readonly />
				<strong> <?php echo $row_pop['plan_date_9mm']; ?></strong>
				</br>
				
				<?php }else {?>
				
				<input type="text" id="sheet_9mm_<?php echo $plan_id; ?>" name="sheet_9mm" onchange="changeVal(<?php echo $row_pop['plan_9mm']?>,'9mm',<?php echo $plan_id; ?>)" />
				</br>
				<?php
						}
				}
				if(!empty($row_pop['plan_15mm'])){
				echo '<strong> Total 15mm Sheets  / '. $row_pop['plan_15mm'].'Sheets  : </strong>';
				?>
				<?php if($row_pop['plan_15mm'] == $row_pop['cut_15mm']){?>
				<input type="text" id="sheet_15mm_<?php echo $plan_id; ?>" name="sheet_15mm" value="<?php echo $row_pop['cut_15mm']; ?>" readonly />
				<strong> <?php echo $row_pop['plan_date_15mm']; ?></strong>
				</br>
				
				<?php }else {?>
								
				<input type="text" id="sheet_15mm_<?php echo $plan_id; ?>"  name="sheet_15mm" onchange="changeVal(<?php echo $row_pop['plan_15mm']?>,'15mm',<?php echo $plan_id; ?>)" />
				</br>
				<?php
					}
				}
				
				if(!empty($row_pop['plan_17mm'])){
				echo '<strong> Total 17mm Sheets   / '. $row_pop['plan_17mm'].'Sheets  : </strong>';
				?>
				<?php if($row_pop['plan_17mm'] == $row_pop['cut_17mm']){?>
				<input type="text" id="sheet_17mm_<?php echo $plan_id; ?>" name="sheet_17mm" value="<?php echo $row_pop['cut_17mm']; ?>" readonly />
				<strong> <?php echo $row_pop['plan_date_17mm']; ?></strong>
				</br>
				
				<?php }else {?>
								
				<input type="text" id="sheet_17mm_<?php echo $plan_id; ?>"  name="sheet_17mm" onchange="changeVal(<?php echo $row_pop['plan_17mm']?>,'17mm',<?php echo $plan_id; ?>)" />
				</br>
				<?php
					}
				}
				
				if(!empty($row_pop['plan_18mm'])){
				echo '<strong> Total 18mm Sheets   / '. $row_pop['plan_18mm'].'Sheets  : </strong>';
				?>
				<?php if($row_pop['plan_18mm'] == $row_pop['cut_18mm']){?>
				<input type="text" id="sheet_18mm_<?php echo $plan_id; ?>" name="sheet_18mm" value="<?php echo $row_pop['cut_18mm']; ?>" readonly />
				<strong> <?php echo $row_pop['plan_date_18mm']; ?></strong>
				</br>
				
				<?php }else {?>
								
				<input type="text" id="sheet_18mm_<?php echo $plan_id; ?>" name="sheet_18mm" onchange="changeVal(<?php echo $row_pop['plan_18mm']?>,'18mm',<?php echo $plan_id; ?>)" />
				</br>
				<?php
					}
				}
				
				if(!empty($row_pop['plan_25mm'])){
				echo '<strong> Total 25mm Sheets   / '. $row_pop['plan_25mm'].'Sheets  : </strong>';
				?>
				<?php if($row_pop['plan_25mm'] == $row_pop['cut_25mm']){?>
				<input type="text" id="sheet_25mm_<?php echo $plan_id; ?>" name="sheet_25mm" value="<?php echo $row_pop['cut_25mm']; ?>" readonly />
				<strong> <?php echo $row_pop['plan_date_25mm']; ?></strong>
				</br>
				
				<?php }else {?>
								
				<input type="text" id="sheet_25mm_<?php echo $plan_id; ?>" name="sheet_25mm" onchange="changeVal(<?php echo $row_pop['plan_25mm']?>,'25mm',<?php echo $plan_id; ?>)" />
				</br>
				<?php
					}
				}
				
				if(!empty($row_pop['plan_35mm'])){
				echo '<strong> Total 35mm Sheets  / '. $row_pop['plan_35mm'].'Sheets  : </strong>';
				?>
				<?php if($row_pop['plan_35mm'] == $row_pop['cut_35mm']){?>
				<input type="text" id="sheet_35mm_<?php echo $plan_id; ?>" name="sheet_35mm" value="<?php echo $row_pop['cut_35mm']; ?>" readonly />
				<strong> <?php echo $row_pop['plan_date_35mm']; ?></strong>
				</br>
				
				<?php }else {?>
								
				<input type="text" id="sheet_35mm_<?php echo $plan_id; ?>" name="sheet_35mm" onchange="changeVal(<?php echo $row_pop['plan_35mm']?>,'35mm',<?php echo $plan_id; ?>)" />
				</br>
				<?php
					}
				}
				?>
				
				

		<?php } 
		?>
			

		<!--POP END --> 
		  
        </div>
		
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
				<!-- Modal Pop Up -->
		
		*/?>
		

		
			  <tr>
                  <td class="center">
			  <?php echo $i++; ?>
				</td>
				
<?php /*				<!-- Modal Pop Up -->
<div class="modal fade" id="myModal<?php echo $row['plan_id']; ?>" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"><?php echo $row['plan_num']; ?> &amp; <?php echo $row['plan_color']; ?></h4>
        </div>
        <div class="modal-body">
          <p>Working Model For <?php echo $row['plan_num']; ?> &amp; <?php echo $row['plan_color']; ?>.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
				<!-- Modal Pop Up -->
 */ ?>          
                  <td class="center">
				<a type="button" data-toggle="modal" data-target="#myModal<?php echo $row['plan_id']; ?>"><?php echo $row['plan_num']; ?></a>
					</td>
                  <td class="center">
				<?php echo $row['plan_color']; ?>
					</td>

           
                  <td class="center">
			<?php 
			if($designation == '3'){	
	
		$mypop = mysqli_query($conn,"SELECT p.*, c.* FROM tbl_plan p left join tbl_cut c on p.plan_id = c.plan_id where p.plan_id = ".$row['plan_id']);
			}			
			else if($designation == '5'){
		$mypop = mysqli_query($conn,"SELECT p.*, c.* FROM tbl_plan p left join tbl_cnc c on p.plan_id = c.plan_id where p.plan_id = ".$row['plan_id']);
			}
			
			else if($designation == '7'){
		$mypop = mysqli_query($conn,"SELECT p.*, c.* FROM tbl_plan p left join tbl_lip c on p.plan_id = c.plan_id where p.plan_id = ".$row['plan_id']);
			}
			
	
		while($row_pop = mysqli_fetch_assoc($mypop)){
		?>
		
			<?php 
			if(!empty($row_pop['plan_9mm'])){
			echo '<strong> 9mm: </strong>';
				?>
				<?php if($row['plan_9mm'] == $row_pop['cut_9mm']){?>
				<strong class="green"><?php echo $row_pop['plan_9mm'] .' / '. $row_pop['cut_9mm'];?></strong>
				 <?php //echo $row_pop['plan_date_9mm']; ?>
				</br>
				
				<?php }else {?>
				<strong><?php echo $row_pop['plan_9mm']; ?></strong>
				
				</br>
				<?php
						}
				}
				if(!empty($row_pop['plan_15mm'])){
				echo '<strong>15mm : </strong>';
				?>
				<?php if($row['plan_15mm'] == $row_pop['cut_15mm']){?>
				<strong class="green"> <?php echo $row_pop['plan_15mm'] . '/' . $row_pop['cut_15mm']; ?></strong>
				<?php //echo $row['plan_date_15mm']; ?>
				</br>
				
				<?php }else {?>
				<strong><?php echo $row_pop['plan_15mm']; ?></strong>
				</br>
				<?php
					}
				}
				
				if(!empty($row_pop['plan_17mm'])){
				echo '<strong>17mm: </strong>';
				?>
				<?php if($row['plan_17mm'] == $row_pop['cut_17mm']){?>
				<strong class="green"><?php echo $row['plan_17mm'] . '/' . $row_pop['cut_17mm']; ?>
				 <?php //echo $row['plan_date_17mm']; ?></strong>
				</br>
				
				<?php }else {?>
				<strong><?php echo $row['plan_17mm']; ?></strong>
				</br>
				<?php
					}
				}
				
				if(!empty($row_pop['plan_18mm'])){
				echo '<strong> 18mm : </strong>';
				?>
				<?php if($row['plan_18mm'] == $row_pop['cut_18mm']){?>
			<strong  class="green"><?php echo $row['plan_18mm'] . '/' . $row_pop['cut_18mm']; ?>
			 <?php //echo $row['plan_date_18mm']; ?></strong>
				</br>
				
				<?php }else {?>
				<strong><?php echo $row['plan_18mm']; ?></strong>
				</br>
				<?php
					}
				}
				
				if(!empty($row_pop['plan_25mm'])){
				echo '<strong>  25mm : </strong>';
				?>
				<?php if($row['plan_25mm'] == $row_pop['cut_25mm']){?>
				<strong class="green"><?php echo $row['plan_25mm'] . '/' .  $row_pop['cut_25mm']; ?>
				 <?php //echo $row['plan_date_25mm']; ?></strong>
				</br>
				
				<?php }else {?>
				<strong><?php echo $row['plan_25mm']; ?></strong>
				</br>
				<?php
					}
				}
				
				if(!empty($row_pop['plan_35mm'])){
				echo '<strong> 35mm : </strong>';
				?>
				<?php if($row['plan_35mm'] == $row_pop['cut_35mm']){?>
				<strong class="green"><?php echo $row['plan_35mm'] . '/' . $row_pop['cut_35mm']; ?>
				 <?php //echo $row['plan_date_35mm']; ?></strong>
				</br>
				
				<?php }else {?>
				<strong><?php echo $row['plan_35mm']; ?></strong>
				</br>
				<?php
					}
				}
				?>
				
				
				

		<?php } 
		?>
			
					</td>
					

					<td class="center">
				<?php echo $row['creation_date']; ?>
					</td>

            <?php /*      <td class="center">
				  <a  class="tip-bottom" href="colors.php?Editid=<?php echo base64_encode(serialize($row['color_id']));?>" title="Edit Color Code"><i class="icon-pencil"></i> 
				  </a> 
				  | <button onClick="deleteItem(<?php echo $row['color_id']; ?>)" style="border:none; background:#FFFFFF;"> <i class="icon-remove"></i></button> </a> </td>
				  */ ?>
				  
            </tr>
        
		<?php } ?>
		<tfoot>
            <tr>
                <th>Sr. No</th>
                <th>Plan Num</th>
                <th>Plan Color</th>
                <th>Sheet Details</th>
                <th><!--Assign--> Date  </th>
				<?php /* <th>Action</th> */ ?>
                
            </tr>
        </tfoot>
    </table>



	<span>&nbsp; </span>


			 
		<script>

function popupOpenClose(popup) {
  /* Add div inside popup for layout if one doesn't exist */
  if ($(".wrapper", popup).length == 0) {
    $(popup).wrapInner("<div class='wrapper'></div>");
  }

  /* Open popup */
  $(popup).show();

  /* Close popup if user clicks on background */
  $(popup).click(function(e) {
    if (e.target == this) {
      if ($(popup).is(':visible')) {
		  	e.stopPropagation();

        $(popup).hide();
      }
    }
  });

  /* Close popup and remove errors if user clicks on cancel or close buttons */
  $(popup).find(".popup-btn-close").on("click", function() {
    if ($(".formElementError").is(':visible')) {
      $(".formElementError").remove();
    }
    $(popup).hide();
  });
}

$(document).ready(function() {
  $(".popup-trigger").on("click", function() {
    var target = $(this).data('target');
    popupOpenClose($(target));
  });
});
</script>
	 



  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>

  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>


  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>


  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/dataTables.jqueryui.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.colVis.min.js"></script>

  <script>
$( document ).ready(function() {
$('#employee_grid').DataTable({

dom: 'Blfrtip',
        buttons: [
       {
           extend: 'pdf',
           footer: true
       },
       {
           extend: 'print',
           footer: false
       },
       {
           extend: 'excel',
           footer: false
       }         
    ]

        });
});

  </script>
  
  		<script type="text/javascript">
		

			function status(x, y){
			var checkstr =  confirm('Are you sure you want to Change this?');
			if(checkstr == true){
			 window.location.href = 'update_status.php?id='+x+'&status='+y;
			
			}else{
			return false;
			}
		  }
		</script>


  		<script type="text/javascript">
		

			function delete_user(d){
			var checkstr =  confirm('Are you sure you want to Delete this?');
			if(checkstr == true){
			 window.location.href = 'delete_user.php?id='+d;
			
			}else{
			return false;
			}
		  }
		</script>


  
</div>
<div class="loading"></div>
</div>
</body>
<script src="js/show_order_list.js"></script>
</html>
