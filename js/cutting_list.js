function my_function(arg)
{  //console.log("dwld arg =" + arg);

    $.ajax({
        url:"db_handler/set_delete_list_files.php",
        type:"POST",
        data : {
            plan_file_name : arg
        },
        success: function (result) {
           // console.log("result abcd = "+result);
            window.location.href = "download.php?filename="+arg;
        } 
		
    });
	setTimeout(function(){
    window.location.href = 'cutting_list_detail.php';
  },120);
}

$(document).ready(function()
{
    $("#complit_task_list_box").hide();
    $.ajax({url:"db_handler/get_complited_plan_files.php",
        type:"GET",
        success:function(result)
        {
             console.log("result = " +result);
            $("#complit_task_list_ul").html(result);
        }
    });

    $('#del_plan').click(function(){
        window.location.assign("edit_plan_list.php");
    });

});