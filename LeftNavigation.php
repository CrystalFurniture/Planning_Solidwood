
<link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<div class="col-md-2" style="width: 165px; height: 100%; background-color: #000; position: fixed; float: left; left: 0px; top: 0px; margin: 0; opacity: 0.9; font-family: Arial; overflow-y: scroll;">

    <style type="text/css">

    </style>

    <!--<a href="cust.php" style="text-decoration: none;">
        	<div id="job-history-menu" class="menu-items" style=" margin-top:50px;  padding-top: 10px; padding-bottom: 10px;">
                <span style="font-size: 12px; color: #fff;">New Customer</span>


            </div>
        </a>-->


    <br/> <br/><br/>


    <?php echo basename($_SERVER['REQUEST_URI']); ?>

<!--    <a href="reload.php" style="text-decoration: none;">
        <div id="menu_id_1"  class="menu-items" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;"><i class="fa fa-refresh" aria-hidden="true"></i> Reload</span>
        </div>
    </a> -->

    <a href="show_order_list.php" style="text-decoration: none;">
        <div id="menu_id_1"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "show_order_list.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Show Order List</span>
        </div>
    </a>

 <?php /*   <a href="order_factory_list.php" style="text-decoration: none;">
        <div id="menu_id_1"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "order_factory_list.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Factory Order List</span>
        </div>
    </a> */?>

    <!-- <a href="xlsform.php" style="text-decoration: none;" >
        <div id="menu_id_1" class="menu-items" style="margin-top:100px;  padding-top: 10px; padding-bottom: 10px;">
            <span style="font-size: 12px; color: #fff;">Generate Excel</span>
        </div>
    </a>
-->
    <!--<a href="cust_job_entry.php" style="text-decoration: none;">
        	
				<div id="" class="menu-items" style="  padding-top: 10px; padding-bottom: 10px;">
                <span style="font-size: 12px; color: #fff;">Add New Entry</span>
				</div>
        </a>-->
		
    <a href="users.php" style="text-decoration: none;">
        <div id="menu_id_26"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "users.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Users</span>
        </div>
    </a>


    <a href="show_product_list.php" style="text-decoration: none;">
        <div id="menu_id_2"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "show_product_list.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Show Product List</span>
        </div>
    </a>

    <a href="upload_xls.php" style="text-decoration: none;">
        <div id="menu_id_3"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "upload_xls.php" ? "active-menu" : ""; ?>" style="  padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Upload New Product</span>
        </div>
    </a>
	
    <a href="hardwaremismatch.php" style="text-decoration: none;">
        <div id="menu_id_33"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "hardwaremismatch.php" ? "active-menu" : ""; ?>" style="  padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Check Hardware Mismatch</span>
        </div>
    </a>
	
	
    <a href="ToPlanSheet.php" style="text-decoration: none;">
        <div id="menu_id_34"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "ToPlanSheet.php" ? "active-menu" : ""; ?>" style="  padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">To Plan Sheet</span>
        </div>
    </a>
	
	<!-- Import Order -->

    <a href="ImportOrder.php" style="text-decoration: none;">
        <div id="menu_id_14"   class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "ImportOrder.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Import Order</span>
        </div>
    </a>


    <a href="upload_order.php" style="text-decoration: none;">
        <div id="menu_id_4"   class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "upload_order.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Upload New Order</span>
        </div>
    </a>

    <a href="xlsform_add_manually.php" style="text-decoration: none;">
        <div id="menu_id_7"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "xlsform_add_manually.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Add Item Manually</span>
        </div>
    </a>
    <a href="cutting_module.php" style="text-decoration: none;">
        <div id="menu_id_8"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "cutting_module.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Part Details</span>
        </div>
    </a>

    <a href="cutting_list_detail.php" style="text-decoration: none;">
        <div id="menu_id_12"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "cutting_list_detail.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Combined Part list</span>
        </div>
    </a>

    <a href="show_cut_detail.php" style="text-decoration: none;">
        <div id="menu_id_13"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "show_cut_detail.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Pending / Complete List</span>
        </div>
    </a>




    <a href="lipping_module.php" style="text-decoration: none;">
        <div id="menu_id_9"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "lipping_module.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Lipping Details</span>
        </div>
    </a>

    <a href="CNC_module.php" style="text-decoration: none;">
        <div id="menu_id_10"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "CNC_module.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">CNC Details</span>
        </div>
    </a>


    <a href="sticker.php" style="text-decoration: none;">
        <div id="menu_id_11"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "sticker.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Generate Stickers</span>
        </div>
    </a>

    <a href="sheet/" style="text-decoration: none;">
        <div id="menu_id_21"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "/sheet" ? "" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Sheet Details </span>
        </div>
    </a>
    <a href="summerized_view.php" style="text-decoration: none;">
        <div id="menu_id_6"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "summerized_view.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Production Pending</span>
        </div>
    </a>

    <a href="reschedule.php" style="text-decoration: none;">
        <div id="menu_id_6"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "reschedule.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Re-Scheduling</span>
        </div>
    </a>

    <a href="purchase_complete.php" style="text-decoration: none;">
        <div id="menu_id_6"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "purchase_complete.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Ready Order</span>
        </div>
    </a>
	
    <a href="dispatch.php" style="text-decoration: none;">
        <div id="menu_id_6"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "dispatch.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Dispatch Details</span>
        </div>
    </a>
	

    <a href="upload_packing.php" style="text-decoration: none;">
        <div id="menu_id_6"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "upload_packing.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Upload Packing</span>
        </div>
    </a>
	
    <a href="ExportOrder.php" style="text-decoration: none;">
        <div id="menu_id_6"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "ExportOrder.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Export Order</span>
        </div>
    </a>
	

  <!--    <a href="log_details.php" style="text-decoration: none;">
        <div id="menu_id_6"  class="menu-items <?php echo basename($_SERVER['REQUEST_URI']) == "log_details.php" ? "active-menu" : ""; ?>" style="padding-top: 12px; padding-bottom: 12px; padding-left: 8px;">
            <span style="font-size: 12px; color: #fff;">Log Details</span>
        </div>
    </a>

  
        <a href="cheque_status.php" style="text-decoration: none;">
            <div id="menu_id_4"   class="menu-items" style="  padding-top: 12px; padding-bottom: 12px;">
                <span style="font-size: 12px; color: #fff;">Cheque Status</span>
            </div>
        </a>


        <a href="agreement_list.php" style="text-decoration: none;"  >
            <div id="menu_id_5"  class="menu-items" style="  padding-top: 12px; padding-bottom: 12px;">
                <span style="font-size: 12px; color: #fff;">Agreement List</span>
            </div>
        </a>



        <a href="inner_transaction.php" style="text-decoration: none;"  >
            <div id="menu_id_6"  class="menu-items" style="  padding-top: 10px; padding-bottom: 10px;">
                <span style="font-size: 12px; color: #fff;">Associate</span>
            </div>
        </a>

        <a href="partner_login.php" style="text-decoration: none;"  >
            <div id="menu_id_7"  class="menu-items" style="  padding-top: 10px; padding-bottom: 10px;">
                <span style="font-size: 12px; color: #fff;">Associate login</span>
            </div>
        </a>




        <a href="registration_doc.php" style="text-decoration: none;"  >
            <div id="menu_id_8"  class="menu-items" style="  padding-top: 10px; padding-bottom: 10px;">
                <span style="font-size: 12px; color: #fff;">Add Document</span>
            </div>
        </a>
    -->
<span>&nbsp; </span>

</div>

<script>
    var link = document.createElement('link');
    link.setAttribute('rel', 'stylesheet');
    link.setAttribute('type', 'text/css');
    link.setAttribute('href', 'css/common.css');
    document.getElementsByTagName('head')[0].appendChild(link)
</script>
