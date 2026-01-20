    function my_function(arg)
    {  //console.log("dwld arg =" + arg);

        $.ajax({url:"db_handler/set_update_cnc_file.php",
        type:"POST",
        data :{
             plan_file_name : arg,
            },

        success:function(result){
      console.log("result cnc = "+result);
        window.location.href = "download.php?filename="+arg;
    }
  });

  setTimeout(function()
  {
    window.location.href = "CNC_module.php";
  },1200);

} // end of function 


  $(document).ready(function() {
           $("#complit_task_list_box").hide(); 
  
           $.ajax({url:"db_handler/get_cnc_proccess_files.php",
    type:"GET",
    success:function(result){
     // console.log("result = " +result);

      $("#complit_task_list_ul").html(result);



    }});




/*
            $('.button-show').click(function(){
                $("#complit_task_list_box").show("drop", {direction: "up" }, 1000 ); 

            });*/
  $('#del_plan').click(function(){
        window.location.assign("edit_plan_list.php"); 
        });

            $('.button-hide').click(function(){
               /**
                 * when show button is clicked we call the show plugin
                 * which scales the box to default size
                 * You can try other effects from here: http://jqueryui.com/effect/
                 */
                //same thing happens except in this case we hide the element
                
                var showBtn = $('.button-hide').val();
                //console.log("show = "+ showBtn);
                if(showBtn == 'Show Complit Task') {
                  $('.button-hide').val('Hide Complit Task');
                }else{
                  $('.button-hide').val('Show Complit Task');
                };
                $("#complit_task_list_box").toggle("drop", { direction: "up"  }, 1000 ); 

            });
        });
