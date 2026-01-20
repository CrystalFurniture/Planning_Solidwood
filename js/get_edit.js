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
  		//	console.log("get prod ajax = "+ result);

   	 	//window.location.assign("show_product_list.php"); 
          location.reload();


         }});

    } else {
        x = "You pressed Cancel!";
    }


} 
//onblur
function get_active(arg){

	console.log("id= "+arg);

	 $('#'+arg).attr('readonly', false);

 $(".delete_item_img").hide();  $(".edit_item_img1").hide();

 $(".edit_item_img").css("visibility","visible");  

};

/*function get_onblur(){

 $(".delete_item_img").show();  $(".edit_item_img1").show();  
}
*/
/*$(function() {

$(".input_tag").blur(function(){
console.log("hello");

/**/




$(document).ready(function() {
    
/*$(".input_tag").click(function() {*/
//  console.log("Handler for .click() called.");
/*});*/
$("#diagram_item_div").hide();


  $("#diagram_content_div").hide();


$("#diagram_div_close").click(function(){
$("#diagram_content_div").hide();
});

$("#diagram_item_close").click(function(){
  console.log("close");
$("#diagram_item_div").hide();
});



$("#prod_submit").click(function(){

//console.log("abc");


});






});



function get_deactive(arg){

	//console.log("id= "+arg);

	 $('#'+arg).attr('readonly', true);
}



/*---------------  create function for add new row in content div                     ----------------------*/


function get_append_row(prod_detail_id,item_name)
{



 $('#content_tbl').append('<tr><td> <input type=\"text\" placeholder=\"Colour\" id=\"insert_color_'+prod_detail_id+'\" class="input_tag"> </td><td> <input type=\"text\" placeholder=\"Part id\" id=\"insert_part_id_'+prod_detail_id+'\"  class="input_tag"> </td> <td> <input type=\"text\" placeholder=\"Sub Assembly\" id=\"insert_sub_assembly_'+prod_detail_id+'\" class="input_tag"> </td> <td> <input type=\"text\"  placeholder=\"Description\" id=\"insert_description_'+prod_detail_id+'\" class="input_tag"> </td> <td> <input type=\"text\" placeholder=\"Copies\"  id=\"insert_copies_'+prod_detail_id+'\" class="input_tag"> </td><td><input type=\"text\" placeholder=\"Thick\"  id=\"insert_thick_'+prod_detail_id+'\" class="input_tag"> </td>  <td><input type=\"text\" placeholder=\"Width\" id=\"insert_width_'+prod_detail_id+'\" class="input_tag"> </td> <td><input type=\"text\" placeholder=\"Length\" id=\"insert_length_'+prod_detail_id+'\" class="input_tag"></td> <td><input type=\"text\" placeholder=\"Material Type\" id=\"insert_material_type_'+prod_detail_id+'\" class="input_tag"> </td>  <td><input type=\"text\" placeholder=\"Material Name\" id=\"insert_material_name_'+prod_detail_id+'\" class="input_tag"> </td>  <td><input type=\"text\" placeholder=\"Can Rotate\" id=\"insert_can_rotate_'+prod_detail_id+'\" class="input_tag"> </td>  <td><input type=\"text\" placeholder=\"Banding\" id=\"insert_banding_'+prod_detail_id+'\" class="input_tag"></td> <td> <img class=\"edit_item_img\"  src=\"image/save.png\" onclick=\"get_product_insert('+prod_detail_id+')\"> </td> </tr>');

$(".edit_item_img").css("visibility","visible");  

$(".edit_item_img1").hide();

}



function get_print(content_name)
{
/*console.log("get print = "+content_name);
*/

$.ajax({url:"handler/get_print_record.php",type:"POST",data:{product_name:content_name},
	success:function(result){
   console.log(result);
   window.open(result);   
    }});
}



function get_product_insert(prod_detail_id)
{
var color = $("#insert_color_"+prod_detail_id).val();
	console.log("abc = "+color);
	var part_id = $("#insert_part_id_"+prod_detail_id).val();
	var sub_assembly= $("#insert_sub_assembly_"+prod_detail_id).val();
	var description= $("#insert_description_"+prod_detail_id).val();
	var copies = $("#insert_copies_"+prod_detail_id).val();
	var thick = $("#insert_thick_"+prod_detail_id).val();
	var width = $("#insert_width_"+prod_detail_id).val();
	var prod_length = $("#insert_length_"+prod_detail_id).val();
	//console.log("abc = "+prod_length);
	var material_type = $("#insert_material_type_"+prod_detail_id).val();
	var material_name = $("#insert_material_name_"+prod_detail_id).val();
	var can_rotate = $("#insert_can_rotate_"+prod_detail_id).val();
	var banding = $("#insert_banding_"+prod_detail_id).val();




	var x;
    if (confirm("Do you sure want to insert product in the database ?") == true) {
      	 $.ajax({url:"handler/get_insert_product.php",type:"POST",data:{prod_detail_id:prod_detail_id,prod_color:color,
      	 	part_id:part_id,
      	 	sub_assembly:sub_assembly,
      	 	description:description,
      	 	copies:copies,
      	 	thick:thick,
      	 	width:width,prod_length:prod_length,material_type:material_type,
      	 	material_name:material_name,can_rotate:can_rotate,banding:banding
      	 	},
      	 	success:function(result)
      	 	{
  			console.log("get prod ajax = "+ result);

  			$(".edit_item_img1").show();
  			$("#containt_list").hide();

   	 	//window.location.assign("show_product_list.php"); 


         }});

    } else {
        x = "You pressed Cancel!";
    }
}



function get_delete_row(row_id) 
{
  console.log("row_id = "+row_id);
 var x;
    if (confirm("Do you sure want to delete product item in the database ?") == true) {
       $.ajax({url:"handler/get_delete_row.php",type:"POST",data:{prod_id:row_id},success:function(result){
       // console.log("get prod_id = "+ result);

   //window.location.assign("show_product_list.php"); 

      $("#containt_list").hide();


         }});

    } else {
        x = "You pressed Cancel!";
    }


};


function get_pdf(prod_name){
$("#diagram_content_div").show();
$("#upload_set_id").val(prod_name);
//console.log("Name " + prod_name)


 $.ajax({url:"handler/get_product_diagram.php",type:"POST",data:{prod_name:prod_name},success:function(result)
 {
    console.log("result = "+ result);  
    if (result)
    {

      $("#show_pdf").attr('data',"prod_diagram/"+result);

    }else{

            $("#show_pdf").attr('data',"prod_diagram/no_image.pdf");
      
    };
     

}});

}


function get_item_pdf(prod_id){
 $("#diagram_item_div").show();
 $("#upload_set_item_id").val(prod_id);

alert(prod_id);

 $.ajax({url:"handler/get_product_diagram.php",type:"POST",data:{prod_item_id:prod_id},success:function(result)
 {
    console.log("result = "+ result); 

if (result)
{   

  $("#show_item_pdf").attr('data',"prod_diagram/"+result); 
      
}else{
    $("#show_item_pdf").attr('data',"prod_diagram/no_image.pdf");
    };

    

}});
 
}
