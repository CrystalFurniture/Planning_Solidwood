function my_function(arg)
{  //console.log("dwld arg =" + arg);

    $.ajax({url:"db_handler/set_delete_plan_files.php",
        type:"POST",
        data : {
            plan_file_name : arg,
        },

        success:function(result){
            console.log("result abcd = "+result);
            window.location.href = "download.php?filename="+arg;
        }
    });

    setTimeout(function(){
        window.location.href = "cutting_module.php";
    },1200);

} // end of function 





function addPendingValue(id)
{
/* 	alert();
	alert();
 */	
    console.log('id= '+id);
    var pendingValue = $('#pending_value_'+id).val();
    console.log('pending_value = '+ pendingValue  + '#td_pending_value_'+id );
    console.log( "td = " + $('#td_pending_value_'+id).html());
    $.ajax({
        url : "cutting_handler/set_cut_master.php",
        type : "POST",
        data:{
			pending_id:id,
			pendingValue:pendingValue
			},
        success : function(result)
        {	
			console.log(result);
			location.reload();
           // window.location.assign("show_cut_detail.php");
            
            //$('#tr_'+id).hide();
            //
            //
            //var complete_list = '<tr> <td>'+  $('#td_pending_value_'+id).html()  +' </td> <td></td> <td><input type=\"text\" readonly=\"true\" value="'+pendingValue+'" class="file_list_input"></td>  </tr>';
            //
            //$('#completed_list_table tr:first').after(complete_list);
            //$('#master_list_table tr:first').after(complete_list);
            ////$('#master_list_table tr:first').after('<tr> <td>'+  $('#td_pending_value_'+id).html()  +' </td> <td><input type=\"text\" readonly=\"true\" value="'+pendingValue+'" class="file_list_input"></td>  </tr>');
            //
           // window.location.assign("show_cut_detail.php");
        }
    });
};