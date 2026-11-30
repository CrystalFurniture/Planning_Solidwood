 <?php  
 //cart.php  
 session_start();  
 include_once 'conn.php';
 // Tally database connection (set in conn.php)
$connectPHP = getTallyConnection();
error_reporting(E_ALL);

$PHPsql= '';

if(isset($_POST['submit'])){
	
	foreach($_POST['part_chk'] as $key => $value)
		{
			
			$id 			 =  $value;
			$Qty 			 =  $_POST['Qty'][$key];

			$stmt = mysqli_query($connectPHP,"SELECT * FROM `tbl_carton` where c_id  =  '".$id."'");

			        
			while($rows= mysqli_fetch_assoc($stmt)) { 

			$PHPsql  .=  "UPDATE tbl_carton SET c_BalQty = c_BalQty - '".$Qty."' WHERE c_id  =  '".$id."';";

			$PHPsql .= "INSERT INTO tbl_carton(c_ItemName, c_Size, c_Qty,  c_BalQty, c_Description, c_PlanNum, c_PackCode, c_Date, c_Completed, c_Godown, c_User) VALUES ('".$rows['c_ItemName']."', '".$rows['c_Size']."', '-".$Qty."', '',  '".$rows['c_Description']."',  '".$rows['c_PlanNum']."', '".$rows['c_PackCode']."',  '".date('d-m-Y')."' , '2' , 'Crystal Furniture Industries', '".$_SESSION['login_user']."');";

			}

			
			
		}
			mysqli_multi_query($connectPHP, $PHPsql);
}


 ?>  
<html>  
      <head>  
           <title>Carton Report <?= date("d/m/Y")?></title>  
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>

	  <link rel="stylesheet" type="text/css" href="css/jquery.dataTables.min.css">
	  <link rel="stylesheet" type="text/css" href="css/jquery-ui.css">
	  <link rel="stylesheet" type="text/css" href="css/buttons.dataTables.min.css">

		   
      </head>  

<body>  
	  <div class="loader"></div>
	  
<?php include 'nav.php'; ?>
        <div class="container-fluid">
<form class="form-horizontal" method="POST" >
			<div class="form-group">
			<label class="control-label col-sm-2" for="PlanNo">Plan No : </label>
			<div class="col-md-4">
			 
			  <select  name="PlanNo[]" id="PlanNo"  style='width: 100%;' multiple='multiple'>
					<option value="">--- Select Plan ---</option>
					<?php 
					$sql = mysqli_query($connectPHP,"SELECT DISTINCT (c_PlanNum) FROM `tbl_carton` where  c_Size !='' AND c_Completed ='1' AND deleted = '0'   AND c_BalQty != '0' AND c_BalQty != '' AND c_Godown = 'Crystal Furniture Industries' AND `c_PlanNum` NOT LIKE '%s%' ");
					while($rows= mysqli_fetch_assoc($sql)) { 
					
					echo "<option value='".$rows['c_PlanNum']."'>".$rows['c_PlanNum']."</option>";
					}
					?>
					
				</select>
			  
			</div>
			<div class="col-md-2">
			  <input type="submit"  name="Plansubmit"   class="btn btn-default" value="Submit" />
			 </div>

		  </div>
</form>
        <div id="messages"></div>
	<hr>

		<h1 class="page_title">Carton Report</h1>
		
		
<form  class="form-horizontal" method="POST" >
			<div class="col-md-2" style="padding: 10px; float: right;">
			  <input type="submit"  name="submit"   class="btn btn-success" value="Update" />
			 </div>

	<table id="SaleOrderTable" class="display" style="width:100%"  data-page-length='25'>
        <thead>
            <tr>
                <th width='5%'>Packed</th>
                <th width='5%'>Sr No</th>
                <th width='10%'>Plan No</th>
                <th width='15%'>item name</th>
                <th width='5%'>Packet No</th>
                <th width='25%'>Packet Name</th>
                <th style="display: none;">Size Hidden</th>
                <th width='10%'>Length</th>
                <th width='10%'>Width</th>
                <th width='10%'>Height</th>
                <th width='10%'>Quantity</th>
             
            </tr>
        </thead>
        <tbody>
				<?php
				if(isset($_POST['Plansubmit'])){
					
					
					
					$PlanNo = implode("', '", $_POST['PlanNo']);
         
					$stmt = "SELECT * FROM `tbl_carton` where  c_Size !='' AND c_Completed ='1' AND deleted = '0'  AND c_BalQty != '0' AND c_BalQty != '' AND c_PlanNum IN ('".$PlanNo."' )";
					
					$result=mysqli_query($connectPHP,$stmt);
        
					$i  = 1;
					while($rows= mysqli_fetch_assoc($result)) { 
					
					$Sizes = explode("*",$rows['c_Size']);
						
					?>
            <tr>
					<td class="center">
					
								
							<input type="checkbox" onclick='funCheckBox(this,<?= $rows["c_id"]; ?>, <?= $rows["c_BalQty"]; ?>)'  id="check_<?= $rows["c_id"]; ?>" name="part_chk[]" value="<?php echo $rows["c_id"]; ?>" >	
						
						

					</td>
                <td><?=$i++?></td>
				
                <td><?=$rows['c_PlanNum']; ?></td>
                <td><?=$rows['c_ItemName']; ?></td>
                <td><?=$rows['c_PackCode']; ?></td>
                <td><?=$rows['c_Description']; ?></td>
                <td style="display: none;"><?php //  $rows['c_Size']; ?></td>
				
				<td class="form-holder">
					<?=  $Sizes[0]; ?></span>
				</td>
				
				<td class="form-holder">
					<?=  $Sizes[1]; ?></span>
				</td>
				
				<td class="form-holder">
					<?=  $Sizes[2]; ?></span>
				</td>
				
                <td><input type="text" id="Qty_<?= $rows["c_id"]; ?>"   name="Qty[]" value="0" disabled/>	
 </td>
                
            </tr>
			
			<?php 
    
				} 
			  }
    ?>
			
        </tbody>
        <tfoot>
            <tr>
                <th>Packed</th>
                <th>Sr No</th>
                <th>Plan No</th>
				<th>item name</th>
                <th>Packet No</th>
                <th>Packet Name</th>
                <th style="display: none;">Size Hidden</th>
                <th>Length</th>
                <th>Width</th>
                <th>Height</th>
                <th>Quantity</th>
                
            </tr>
        </tfoot>
    </table>		
</form>
        </div>  


<div class="loading"></div>
<!-- Modal Pop up Ends -->
				
				
				
<script src="js/select2.min.js"></script>

	<script>
		$(document).ready(function() {
			$('#SaleOrderTable').DataTable({
				 "paging":   false,
				dom: 'Bfrtip',
					buttons: [
						
						'excelHtml5',
						
						'pdfHtml5'
					]
			});
		} );



// Check funCheckBox

function funCheckBox(check_id, item_id, Balance) { // start function here
    //console.log($(check_id).is(":checked"));
	

    if ($(check_id).is(":checked")) {
        $("#Qty_" + item_id).prop('disabled', false);
        $("#Qty_" + item_id).val(Balance);


    } else  {
			
      $("#Qty_" + item_id).prop('disabled', true);
      $("#Qty_" + item_id).val(0);
    };
    //item_id_array[index]  = item_id;
} // function end here

	</script>

		
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>

  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>


  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>


  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/dataTables.jqueryui.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.colVis.min.js"></script>

		


</body>
</html>