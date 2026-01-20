<?php
//include the following 2 files
ini_set('display_errors', 'on');
session_start();
set_time_limit(0);
include_once('conn.php');
$conn = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname =  'tally_io';
// Create connection
$connectPHP = mysqli_connect($servername, $username, $password, $dbname);



error_reporting(E_ALL);



if(isset($_POST['CreateRequirement'])){

					 // Insert PurchaseFactoryInfo
					 
	foreach($_POST['ItemName'] as $key => $value)
		{
			//<input type="text"  autocomplete="off" class="number OrderQty" name="OrderQty[]"placeholder="Enter Order Qty"  id="OrderQty_"  data-OrderQty=""  style="width: 130px;" disabled/> ProductName


			$Item 			= str_replace("\"","",$value);
			$Item 			= str_replace(" ","",$Item);
			$OldItem 		=  stripslashes($_POST['OldItemName'][$key]);
			if($Item 	!= $OldItem){
			//$stmt = mysqli_query($conn, "UPDATE product_details SET prod_description = '".mysqli_real_escape_string($conn,$value)."' WHERE REPLACE(prod_description, ' ', '') = REPLACE('".mysqli_real_escape_string($conn,$OldItem)."', ' ', '') AND id = 476693 ");
			
			//echo "UPDATE tbl_hardware SET h_Description = '".mysqli_real_escape_string($connectPHP,$value)."' WHERE REPLACE(REPLACE(h_Description, ' ', ''), '\\', '') = '".mysqli_real_escape_string($connectPHP,$OldItem)."', ' ', '') </br>";

			  if($Item != $OldItem){
			$stmt = mysqli_query($conn, "UPDATE product_details SET prod_description = '".mysqli_real_escape_string($conn,$value)."' WHERE REPLACE(NewProductName, ' ', '') = REPLACE('".mysqli_real_escape_string($conn,$OldItem)."', ' ', '') ");
			
			
			 $sql = mysqli_query($connectPHP, "UPDATE tbl_hardware SET h_Description = '".mysqli_real_escape_string($connectPHP,$value)."' WHERE REPLACE(REPLACE(h_Description, ' ', ''), '\\', '') = '".mysqli_real_escape_string($connectPHP,$OldItem)."', ' ', '') ");

			
			
			 $sql = mysqli_query($connectPHP, "UPDATE tbl_hardware SET h_Description = '".mysqli_real_escape_string($connectPHP,$value)."' WHERE REPLACE(REPLACE(h_Description, ' ', ''), '\\', '') = REPLACE('".mysqli_real_escape_string($connectPHP,$OldItem)."', ' ', '') ");

			
			
				}  

			}
		}
}
            
            $sql = mysqli_query($conn, "SELECT prod_name, (prod_description) AS prod_description, NewProductName , prod_copies FROM `product_name` pn INNER JOIN product_details pd on pn.prod_id = pd.prod_detail_id where UPPER(pd.prod_material_type) LIKE '%Hardware%' AND NewProductName  NOT IN (select REPLACE(REPLACE(ItemName, ' ', '') , '\'', '') from tallyitem) AND prod_description != '' GROUP BY prod_description");
			
			//REPLACE(REPLACE(example, '3', 'test') , '2', 'test')
?>


<!DOCTYPE html>
<html>
<head>

		   <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>  
           <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />  
           <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>  
		   <script src="https://use.fontawesome.com/1016ea7b4c.js"></script>
		   
		   
		  <!-- // Datatables // -->
		 
           <script src="js/jquery.dataTables.min.js"></script>  
		 
           <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css" />  


           <script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>  
           <script src="js/jszip.min.js"></script>  
           <script src="js/pdfmake.min.js"></script>  
           <script src="js/vfs_fonts.js"></script>  
           <script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>  


		   <link rel="stylesheet" href="css/select2.min.css" />

</head>
<body>

<div class="col-md-2">
<?php include_once('LeftNavigation.php'); ?>

</div>
<div class="col-md-10" align = "center" id="containt">

		<form  class="form-horizontal" method="POST" >
				<div class="col-md-2" style="padding: 10px; float: right;">
				  <input type="submit"  name="CreateRequirement"   class="btn btn-success" value="Update" />
				 </div>

                    <table class="table table-responsive table-hover table-outline table-vcenter  card-table" id="Consume" data-page-length='100'  style="width: 50% !important;">
                      <thead>
                        <tr>
                          <!--<th class="text-center w-1" data-priority="1">Sr No</th>-->
                          <th  class="text-center" >Hardware Name</th>
                          
                        </tr>
                      </thead>
                      <tbody>
					  <?php
					  
						$i = '1';
						
					  	while($rows= mysqli_fetch_assoc($sql)) {
							
							$productName = stripslashes($rows['prod_description']);
							?>	
                        <tr>


		                <td class="text-center">
							
								<select class="ItemName"  style="width: 100%;"  name="ItemName[]"  data-id=<?= $i; ?> required >
									<option value="<?= htmlspecialchars($productName) ?>"><?=  htmlspecialchars($productName) ?></option>	
									
								</select>
							<input type="hidden"  name="OldItemName[]" value="<?= htmlspecialchars($rows['NewProductName']) ?>" id="ProductName_<?= $i++; ?>" /> 

		                </td>

		                <td class="text-center">
							<span class="btn btn-info ProductName" data-product="<?= htmlentities($rows['NewProductName']) ?>" > View Product</span>
								

		                </td>



                        </tr>
						
						<?php } 
						
							?>

                      </tbody>
                    </table>
					
		</form>

    
</div>

            <!-- Modal -->
            <div class="modal fade" id="HardwareModal" role="dialog">
                <div class="modal-dialog">
                
                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Product Info</h4>
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                          
                        </div>
                        <div class="modal-body">
                          
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                  
                </div>
            </div>



<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.colVis.min.js"></script>
<script src="js/select2.min.js"></script>
				

  <script>

 $(".ItemName").select2({
	placeholder: "Select Item",
	allowClear: true
	} );
 


            $(".ItemName").select2({
				
			//var Item = $(".ItemName").val();
			
			//var id = $(this).attr('id');
			// var id = $(this).select2('data').id;
 			//alert(id); 
               ajax: {
                    url: "ajax/TallyItem.php",
                    type: "post",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            searchTerm: params.term // search term
                        };
                    },
                    processResults: function (response) {
                        return {
                            results: response
                        };
                    },
                    cache: true
                }
            }); 


 

/*
		$(document).ready(function() {
			$('#Consume').DataTable({
				 dom: 'Bfrtip',
				"responsive": true,
				 "paging":   true,

				 order: [[10, 'desc']],

				dom: 'Bfrtip',
					buttons: [
						
						'excelHtml5',
						
						'pdfHtml5',
						'print'
					]
			});
		});

*/	 
            $(document).ready(function(){

                $('.ProductName').click(function(){
                   
                    var Product = $(this).data('product');
					alert(Product);
                    // AJAX request
                    $.ajax({
                        url: 'ajax/ProductDetails.php',
                        type: 'post',
                        data: {Product:Product},
                        success: function(response){ 
                            // Add response in Modal body
                            $('.modal-body').html(response); 

                            // Display Modal
                            $('#HardwareModal').modal('show'); 
                        }
                    });
                });
            });



</script>
</body>
</html>





