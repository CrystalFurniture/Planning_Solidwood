function get_product_edit(arg){
	var color = $("#color_"+arg).val();
	//console.log("abc = "+color);
	var part_id = $("#part_id_"+arg).val();
	var sub_assembly= $("#sub_assembly_"+arg).val();
	var description= $("#description_"+arg).val();
	var copies = $("#copies_"+arg).val();
	var thick = $("#thick_"+arg).val();
	var width = $("#width_"+arg).val();
	var prod_length = $("#length_"+arg).val();
	//console.log("abc = "+prod_length);
	var material_type = $("#material_type_"+arg).val();
	var material_name = $("#material_name_"+arg).val();
	var can_rotate = $("#can_rotate_"+arg).val();
	var banding = $("#banding_"+arg).val();




	var x;
    if (confirm("Do you sure want to update product in the database ?") == true) {
      	 $.ajax({url:"handler/get_update_product.php",type:"POST",data:{id:arg,prod_color:color,
      	 	part_id:part_id,
      	 	sub_assembly:sub_assembly,
      	 	description:description,
      	 	copies:copies,
      	 	thick:thick,
      	 	width:width,prod_length:prod_length,material_type:material_type,
      	 	material_name:material_name,can_rotate:can_rotate,banding:banding
      	 	},
      	 	success:function(result){
  			console.log("get prod ajax = "+ result);

   	 	//window.location.assign("show_product_list.php"); 


         }});

    } else {
        x = "You pressed Cancel!";
    }


} 

function get_active(arg){

	//console.log("id= "+arg);

	 $('#'+arg).attr('readonly', false);
}

function get_deactive(arg){

	//console.log("id= "+arg);

	 $('#'+arg).attr('readonly', true);
}

