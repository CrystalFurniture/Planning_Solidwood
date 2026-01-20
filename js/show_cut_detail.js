


$(document).ready(function(){
	$("#completed_list_table").hide();
	$("#master_list_table").hide();

	$.ajax({
  		url : "cutting_handler/show_cut_detail_handler.php",
  		type : "POST",
  		success : function(result)
  		{
  			//console.log("result = " + result);
  			 var obj = jQuery.parseJSON(result);		
  			//console.log(obj.data[0].complete_list);

  			// //$("#product_list_table_main").html(result);
  			$("#pending_list_table").html(obj.data[0].pending_list);
  			$("#completed_list_table").html(obj.data[0].complete_list);
  			$("#master_list_table").html(obj.data[0].master_list);
  			
  			// $("#product_list_table_completed").html(table_column_heading+obj.data[0].product_completed_list);
  			// $("#product_list_table_main").html(table_column_heading+obj.data[0].product_master_list);
  			// $('.product_uncheck').attr("disabled", true);
  		}
  	});
});

function get_item(code)
	{
		console.log("result = "+ code);

		if (code == 'production')
		{
			$("#master_list_table").hide();
			$("#completed_list_table").hide();
			$("#pending_list_table").show();

		};
		if (code == 'completed')
		{
			$("#pending_list_table").hide();
			$("#master_list_table").hide();
			$("#completed_list_table").show();
		};
		if (code == 'master')
		{
			$("#pending_list_table").hide();
			$("#completed_list_table").hide();
			$("#master_list_table").show();

		};
	}

	


