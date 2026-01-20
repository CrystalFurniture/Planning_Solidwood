<?php 
session_start();
global $expenses;
$expenses=array();
//$job_id=$_SESSION['cust_id'];

 ?>


<html>
	<head>
		<title>
			Expenses Page
		</title>
			<link rel="stylesheet" type="text/css" href="css/style.css"/>
			<link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>
			<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css"/>
			<link rel="stylesheet" type="text/css" href="css/bootstrap-responsive.min.css"/>		
			<link rel="stylesheet" href="css/jquery-ui.css">
			<script src="js/jquery-1.10.2.js"></script>
			<script src="js/jquery-ui.js"></script>
		

	<script type="text/javascript">
	
	function today_exp_date() {
	 		 var today = new Date();
    		var dd = today.getDate();
    		var mm = today.getMonth()+1; //January is 0!
   			var yyyy = today.getFullYear();
		    if(dd<10){dd='0'+dd} if(mm<10){mm='0'+mm} 
    		var today = dd+'-'+mm+'-'+yyyy;
    		$("#expen_date1").val(today);
    		$("#expen_date2").val(today);
    		$("#expen_date3").val(today);
	

	}

	
   $(function(){	
	//$( "#expen_date1" ).datepicker({ dateFormat: 'dd-mm-yy' });
//		$( "#expen_date2" ).datepicker({ dateFormat: 'dd-mm-yy' });
//	$( "#expen_date3" ).datepicker({ dateFormat: 'dd-mm-yy' });
  });

	$(function(){
    $(".other_comment").hide();
   	$("#exp_cash_table").hide();
    $("#exp_rtgs_table").hide();
    $("#exp_cheque_table").hide();
    
    });
		
		function show_other(argument) {
		  if (argument == "other") {
		  
		  $(".other_comment").show();	
		  	
		  }else{
		  	$(".other_comment").hide();
		  };
		}
		
	function exp_pay1(argument) {
		
		//alert(argument);
		
		if (argument=="null") {
		$("#exp_cash_table").hide();
	  	$("#exp_cheque_table").hide();
	  	$("#exp_rtgs_table").hide();
	  	
		} else{
			
			if (argument == "cash") {
	  	$("#exp_cash_table").show();
	  	$("#exp_cheque_table").hide();
	  	$("#exp_rtgs_table").hide();
	  };
	  if (argument == "cheque" ) {
		$("#exp_cash_table").hide();
	 	$("#exp_cheque_table").show();
	  	$("#exp_rtgs_table").hide();
	  };
	  
	  if (argument == "rtgs") {
	  	$("#exp_rtgs_table").show(); 
	  	$("#exp_cash_table").hide(); 
	  	$("#exp_cheque_table").hide();	  
    };
	
		};

	  
    
     
	}
		
	</script>

	</head>
	
	<body>
		<br />
	<form method="post" action="">
		<div>
			<!--<h4> Expenses Page </h4>
			
			-->
			
			<br />	<br />
			
			
					<select id="exp_pay" name="purpose" onchange="exp_pay1(this.value)" >
						<option value="null">--Select-- </option>
						<option value="cash"> Cash </option>
						<option value="cheque"> Cheque </option>
						<option value="rtgs"> RTGS </option>
					</select>
			
			
			
			</div>
			
		
				
				<div>
				
				<ul id="exp_cash_table">
					<li style="position: absolute;margin-left: -113px;">
						<label> Purpose</label>
						<select name="purpose" id="purpose_cash" onchange="show_other(this.value)" >
						<option value="">Select</option>
						<option value="Proffessional Fees">Proffessional Fees</option>
						<option value="Reg. Fees"> Reg. Fees</option>
						<option value="Stamp Duty">Stamp Duty</option>
						<option value="Legislation Process">Legislative Process</option>
						<option value="other"> Other </option>
						 </select>	

					</li>
					<li class="other_comment" style="position: absolute; margin-left: 108px; margin-top: 54px; display: block;">
						<label>
						Other Comment   
					</label>
						<input type="text" id="other_comment_cash" name="other_comment"></input>
					</li>
					<li style="position: absolute;margin-top: 0px;margin-left: -230px;">
						<label>Amount</label>
						<input type="text" id="expences_amount_cash" name="expences_amount" />
					
					</li>
					<li style="position: absolute; margin-left: 0px;margin-top: 0px;">
								<label> Date and Time</label>
								<input type="text" id="expen_date1"  name="date" value="">
						
					</li>
					<li style="position: absolute;margin-left: 114px;/* margin-top: 0px; */">
						
						<label> Comment </label>
						<textarea id="expenses_comment_cash" name="expenses_comment_cash"></textarea>
					</li>
					<li style="position: absolute;margin-top: 22px;margin-left: 230px;">
						<input type="button" id="exp_save" class="add_button" onclick="set_expenses()" name="exp_save" value="add" />
					</li>
					
				</ul>	
			<ul id="exp_cheque_table" style="display: block;margin-left: -115px;" >
		<!--
				<tr>
				  	<td colspan="2" align="center">Cheque</td>
				  </tr>
				
			-->
		<li style="
    position: absolute;  
    margin-left: -102px;">
			<label> Purpose</label>
			<select id="purpose_cheque" name="purpose" onchange="show_other(this.value)" >
			<option value=""> --- Select --- </option>
			<option value="Proffessional Fees">Proffessional Fees</option>
			<option value="Reg. Fees"> Reg. Fees</option>
			<option value="Stamp Duty">Stamp Duty</option>
			<option value="Legislation Process">Legislative Process</option>
						
						
		<!--	<option value="Liasioning Charges">Liasioning Charges</option>
		-->
			<option value="other"> Other </option>
			</select>	
		</li>
				<li class="other_comment"  style="position: absolute; margin-left: 305px; margin-top: 57px; display: block;"> 
					<label>
					Other Comment   
					</label>
					<input type="text" id="other_comment_cheque" name="other_comment"></input>
				</li>
				<li style="position: absolute;margin-top: 0px;margin-left: -230px;">
						<label>Amount</label>
						<input type="text" id="cheque_amount_expences" name="cheque_amount" />
						
				</li>
				
				<li style="position: absolute;margin-left: 16px;margin-top: 0px;">
				
				<label> Date and Time</label>
				
				<input type="text" name="date" id="expen_date2" value="">
				
				</li>
				
				<li style="position: absolute;margin-top: 0px;margin-left:  133px;">
					<label> Bank Name</label>
					<input type="text" id="cheque_bank_name_expences" name="cheque_bank_name" />
				</li>
				
				<li style="position: absolute;margin-left: 250px;margin-top: 0px;">
					<label> Ch. Num.</label>
					<input type="text" id="ch_number_expences" />
				</li>
				<li style="position: absolute;margin-top: 55px;margin-left: -230px;">
				<label> 
						Comment
				</label>
				<textarea id="expenses_comment_cheque"></textarea>
				</li>
				<li style="position: absolute;margin-top: 78px;margin-left: 19px;">
					<input type="button" class="add_button" onclick="set_expenses()" value="add" />
				</li>
			</ul>
			
			
			
		
			

			
			
			
			<!--	<tr>
				  	<td colspan="2" align="center">RTGS</td>
				  </tr>
			-->	
				<ul id="exp_rtgs_table" style="display: block;margin-left: -115px;" >
				
				<li style="
    position: absolute;
    margin-left: -114px;

">
					 <label> Purpose</label>
					<select id="purpose_expences_rtgs" name="purpose" onchange="show_other(this.value)" >
						<option value="">---Select--- </option>
						<option value="Proffessional Fees">Proffessional Fees</option>
						<option value="Reg. Fees"> Reg. Fees</option>
						<option value="Stamp Duty">Stamp Duty</option>
						<option value="Legislation Process">Legislative Process</option>
						
						<!-- <option value="liasioning">Liasioning Charges</option>
						-->
						<option value="other"> Other </option>
						 </select>	
				</li>
				
				
				<li class="other_comment" style="display: block; position: absolute; margin-left: 285px; margin-top: 60px;"> 
					<label>
						Other Comment   
					</label>
					<input type="text" id="other_comment_rtgs"></input>
				</li>
				
				
				
				<li style="
    position: absolute;
    margin-left: -230px;">
						<label>Amount  </label>
						<input type="text" id="expences_amount_rtgs" name="expences_amount_rtgs" />
				</li>
				
				<li style="
    position: absolute;
    margin-left: 0px;
    margin-top: 0px;
">
				<label> Date and Time</label>
					
				<input type="text" id="expen_date3" name="date" value="">
				</li>
				
				<li style="
    position: absolute;
    margin-top: 0px;
    margin-left: 114px;
">
					
					<label> Bank Name</label>
					<input type="text" id="exp_rtgs_bank_name" />
				
				</li>
				
				<li style="
    position: absolute;
    margin-top: 0px;
    margin-left: 228px;
">
					
					<label> UTR Number</label>
					<input type="text" id="utr_number_exp" />
			
				</li>
				
				<li style="
    position: absolute;
    margin-top: 60px;
    margin-left: -230px;
">
					 <label> 
						Comment
						</label>
					<textarea id="expenses_comment_rtgs"></textarea>
				</li>
				
				<li style="position: absolute;margin-top: 82px;margin-left: 0px;">
				
					<input type="button" class="add_button" onclick="set_expenses()" value="add" />
				</li>
				
				
					
			</ul>		
			<span style="color: rgb(255, 0, 0); margin-left: -91px; margin-top: -83px; position: absolute;" id="validate_span_rtgs_exp"> </span>
			
			
	</div>
			
			
		
		
		
	</form>
		
	</body>
</html>