	<div id="popup<?php echo $row['order_no'];?>" class="popup">
	<style>
	@import url('https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css');
	</style>
	
	  <div class="popup-text" id="content<?php echo $row['order_no']; ?>" style="display:block;">

	  <div id="container">
  <div id="row">

  	<div class="col-md-12">

  	<div class="col-md-6">
		<span style="text-decoration:  underline;">Party : <?php echo $row['name']; ?> </span>
	</div>
  	<div class="col-md-6">
		<span style="text-decoration:  underline;float:  right;">Order No : <?php echo $row['order_no']; ?> </span>
	</div>
	</div>
	<span>&nbsp; </span>
	
  	<div class="col-md-12">
		<div class="col-md-1">
  		<strong>Sr. No</strong>
		
		</div>
		
		<div class="col-md-2">
  		<strong>Ordered date</strong>
		
		</div>
		
		<div class="col-md-3">
  		<strong>Item Name</strong>
		
		</div>
		
		<div class="col-md-2">
  		<strong>Ordered</strong>
		
		</div>
		
		<div class="col-md-2">
  		<strong>Produced</strong>
		
		</div>
		
		<div class="col-md-2">
  		<strong>Balance</strong>
		
		</div>
		
  	</div>

  	

	</div>
	<span>&nbsp;</span>
</div>

	  <?php 
	  			$sql1 = "SELECT  * FROM purchse where order_no ='".$row['order_no']."'";			
			$result1 = mysqli_query($conn, $sql1);
			$i = 1;
			while ($row1 = mysqli_fetch_array($result1)){ 
			
						//echo $row1['id']. "</br>";


	  ?>
	  
	  
	  <div id="container">
  <div id="row">

  	<div class="col-md-12">
		<div class="col-md-1">
  		<?php echo $i++; ?>
		
		</div>
		
		<div class="col-md-2">
  		<?php echo $row1["order_date"] ?>
		
		</div>
		
		<div class="col-md-3">
  		<?php echo $row1["item"] ?>
		
		</div>
		
		<div class="col-md-2">
  		<?php echo $row1["ordered"] ?>
		
		</div>
		
		<div class="col-md-2">
  		<?php echo $row1["production"] ?>
		
		</div>
		
		<div class="col-md-2">
  		<?php echo $row1["balance"] ?>
		
		</div>
		
  	</div>

  	

	</div>
</div>
<script>
	  var doc = new jsPDF();
var specialElementHandlers = {
    '#editor': function (element, renderer) {
        return true;
    }
};

$('#cmd').click(function () {
    doc.fromHTML($('#content<?php echo $row['order_no']; ?>').html(), 15, 15, {
        'width': 170,
            'elementHandlers': specialElementHandlers
    });
    doc.save('sample-file.pdf');
});
</script>	  
	 <?php 
		}
	?>
			<button type="button" id="cmd"> Print</button>
			
 
	 </div>

	  <span class="popup-btn-close">&times;</span>
	 	
 
	</div>
	 

