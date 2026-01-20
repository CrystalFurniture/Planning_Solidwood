var item_id_array = new Array();
var product_value_array = new Array();

var table_column_heading = "<tr class=\"product_list_table\"> <td>Party Name</td> <td>Order No.</td> <td class=\"item_desc_td\">Item Code</td><td>Size</td> <td> Color </td><td>Bal</td> <td>Prod</td> </tr>";
var index = 0;
var orignal_item_value;
var obj;
var orignal_val_flag = 0;

var party_name_array = new Array();
var order_id_array = new Array();
var product_color_array = new Array();

$(document).ready(function() {
    $("#product_list_table_completed").hide();
    $("#product_list_table_main").hide();
});

function funCheckBox(check_id, item_id) { // start function here
    console.log("value id = ", check_id);
    //console.log($(check_id).is(":checked"));

    var product_val;
    product_val = $("#product_" + item_id).val();
    if ($(check_id).is(":checked")) {
        $("#btnprocess").attr('disabled', false);
        $("#product_" + item_id).prop('readonly', false);

        item_id_array[index] = item_id;
        //console.log("party_name = "+ $('#party_name_'+item_id).html());
        party_name_array[index] = $('#party_name_' + item_id).html();
        order_id_array[index] = $('#order_id_' + item_id).html();
        product_color_array[index] = $('#product_color_' + item_id).html();





        //console.log("order_id = " + order_id_array[index]);

        index++;
        console.log("product = " + product_val);
    } else {
        $("#product_" + item_id).prop('readonly', true);
        $("#product_" + item_id).val(product_val);
    };
    //item_id_array[index]  = item_id;
} // function end here

/*--------	End function --------------   */

function proccessBtn() {

    for (var i = item_id_array.length - 1; i >= 0; i--) {
        product_value_array[i] = $("#product_" + item_id_array[i]).val();
        //console.log("item_id" + item_id_array[i]);
        //console.log("product_val = " + value);
    };
    $('.loading').show();
    $.ajax({
        url: "order_handler/product_to_procced.php",
        type: "POST",
        data: {
            product_value_array: product_value_array,
            item_id_array: item_id_array,
            party_name_array: party_name_array,
            order_id_array: order_id_array,
            product_color_array: product_color_array
        },
        success: function(result) {
            $('.loading').hide();
            if (result) {
                console.log("result = " + result);
                $("#no_item_span").html(result);
                setTimeout(function() {
                    window.location.href = "show_order_list.php";
                }, 1200);
            } else {
                window.location.assign("xlsform.php");
            }
            //$("#select_order_date").html(result);
        }
    });
}



/*   tab view function  start here */

function get_item(code) {
    //console.log("result = "+ code);

    if (code == 'production') {
        $("#product_list_table_completed").hide();
        $("#product_list_table_main").hide();
        $("#product_list_table_production").show();

    };
    if (code == 'completed') {
        $("#product_list_table_main").hide();
        $("#product_list_table_production").hide();
        $("#product_list_table_completed").show();
    };
    if (code == 'master') {
        $("#product_list_table_production").hide();
        $("#product_list_table_completed").hide();
        $("#product_list_table_main").show();

    };
}
/*    tab view function end here         */
function changeVal(val, item_id) {
    //if(orignal_val_flag == 0)
    //	{
    //		console.log("orignal_val_flag = " + orignal_val_flag);
    orignal_item_value = val;
    //		orignal_val_flag = 1;
    //	};

    var product_val = $("#product_" + item_id).val();
    console.log("orignal_item_value = " + orignal_item_value);
    console.log("product_val = " + product_val);
    orignal_item_value = parseInt(orignal_item_value);
    product_val = parseInt(product_val);

    if (orignal_item_value < product_val) {
        alert("Insert value less than balance value .");
        $("#product_" + item_id).val(orignal_item_value);
    };
}
/*
$(document).ready(function()
{

});
*/
$("#edit_ord_btn").click(function() {
    window.location.assign("edit_order_list.php");
});

//  ------  date filter code here -------

$("#select_order_date").change(function() {
    var order_id = $(this).val();
    $('.loading').show();
    $.ajax({
        url: "order_handler/date_filter.php",
        type: "POST",
        data: {
            order_id: order_id
        },
        success: function(result) {
            $('.loading').hide();
            //	console.log("date result = " + result);
            //$("#product_list_table_main").html(result);
            var obj = jQuery.parseJSON(result);
            //$("#product_list_table_main").html(result);
            $("#product_list_table_production").html(table_column_heading + obj.data[0].product_bal_list);
            $("#product_list_table_completed").html(table_column_heading + obj.data[0].product_completed_list);
            $("#product_list_table_main").html(table_column_heading + obj.data[0].product_master_list);
            $('.product_uncheck').attr("disabled", true);
        }
    });
});

// ------  order number filter ------
$("#order_number").change(function() {
    var order_id = $(this).val();
	//alert(order_id);
    //console.log("order num = "+ order_id);
    $("#product_list_table_main").html("");
    $('.loading').show();
    $.ajax({
        url: "order_handler/show_product_order_num_list.php",
        type: "POST",
        data: {
            order_id: order_id
        },
        success: function(result) {
            $('.loading').hide();
            console.log("result = " + result);
            var obj = jQuery.parseJSON(result);
            //$("#product_list_table_main").html(result);
            $("#product_list_table_production").html(table_column_heading + obj.data.product_bal_list);
            $("#product_list_table_completed").html(table_column_heading + obj.data.product_completed_list);
            $("#product_list_table_main").html(table_column_heading + obj.data.product_master_list);
            $("#select_product_color").html(obj.data.color_list);
            $('.product_uncheck').attr("disabled", true);
        }
    });
});

$("#select_party_name").change(function() { //var party_name = $(this).val();

    console.log($(this).prop('selectedIndex'));

    if ($(this).prop('selectedIndex') === 0) {
        $("#select_party_name :selected").each(function(i, selected) {
            if (i !== 0)
                $(selected).prop('selected', false);
        });
    }

	var party_name = $("#select_party_name").val();

	console.log('party name: ', party_name);

    if (party_name == null) {

    } else {

        //console.log("not null = " + party_name);
        if (party_name.length > 1) {
            $('#select_order_date').attr('disabled', true);
        } else {
            $('#select_order_date').attr('disabled', false);
        }

    }
    $('.loading').show();
    $.ajax({
        url: "order_handler/get_party.php",
        type: "POST",
        data: {
            party_name: party_name
        },
        success: function(result) {
            $('.loading').hide();
            //console.log(result);
            var obj = jQuery.parseJSON(result);

            $("#select_order_date").html(obj.data[0].order_date_list);
            $("#select_product_color").html(obj.data[0].color_list);
            $("#order_number").html(obj.data[0].order_num_list);

            $("#product_list_table_production").html(table_column_heading + obj.data[0].product_bal_list);
            $("#product_list_table_completed").html(table_column_heading + obj.data[0].product_completed_list);
            $("#product_list_table_main").html(table_column_heading + obj.data[0].product_list);
            $('.product_uncheck').attr("disabled", true);

            $("#product_list_table_completed").show();
            $("#product_list_table_production").hide();
            $("#product_list_table_main").hide();

        }
    });


    /*    var str = "";
        $( "#select_temp option:selected" ).each(function() {
          str += $( this ).val() + " ";
        });
    $( "#opt" ).text( str );*/


}).change();
/*
  $( "#order_number" ).change(function()
  {
  	alert("hello");
  }); */

$("#select_product_color").change(function() {
    var party_name = $("#select_party_name").val();
    if (party_name == null) {
        //console.log("party name array = " + party_name);
    } else {
        //console.log("not null = " + party_name);
        if (party_name.length > 1) {
            $('#select_order_date').attr('disabled', true);
            var color_id = $(this).val();
            //var order_id = $('#select_order_date' ).val();
            //console.log("date = "+order_color);
            $('.loading').show();
            $.ajax({
                url: "order_handler/get_product_color.php",
                type: "POST",
                data: {
                    color_id: color_id,
                    party_name: party_name
                },
                success: function(result) {
                    $('.loading').hide();
                    console.log("result = " + result);
                    //	$("#product_list_table_main").html(result);
                    var obj = jQuery.parseJSON(result);

                    $("#product_list_table_production").html(table_column_heading + obj.data[0].product_bal_list);
                    $("#product_list_table_completed").html(table_column_heading + obj.data[0].product_completed_list);
                    $("#product_list_table_main").html(table_column_heading + obj.data[0].product_master_list);
                    $('.product_uncheck').attr("disabled", true);
                }
            });

        } else {
            $('#select_order_date').attr('disabled', false);
            var color_id = $(this).val();
            var order_id = $('#select_order_date').val();
            //console.log("date = "+order_color);
            $('.loading').show();
            $.ajax({
                url: "order_handler/get_product_color.php",
                type: "POST",
                data: {
                    color_id: color_id,
                    order_id: order_id
                },
                success: function(result) {
                    $('.loading').hide();
                    console.log("result = " + result);
                    //$("#product_list_table_main").html(result);
                    var obj = jQuery.parseJSON(result);
                    $("#product_list_table_production").html(table_column_heading + obj.data[0].product_bal_list);
                    $("#product_list_table_completed").html(table_column_heading + obj.data[0].product_completed_list);
                    $("#product_list_table_main").html(table_column_heading + obj.data[0].product_master_list);
                    $('.product_uncheck').attr("disabled", true);
                }
            });

        };

    }

}).change();
