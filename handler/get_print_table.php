<?php 
include_once('../conn.php');
	$db= new DbConnect();
	$mysqli=$db->getDbConnection();

	//$cust_id=1;
	if ($mysqli->connect_errno) {
    	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . 
		$mysqli->connect_error;
	}

	
	 $prod_id= $_POST['prod_id'];
 	 $qty= $_POST['qty'];

 	// print_r($prod_id);

 	// print_r($qty);

//$my_data = $mysqli->real_escape_string($q);


  $handle = printer_open();
  
  printer_start_doc($handle, "PHP Test");
  printer_start_page($handle);
 
  $pen = printer_create_pen(PRINTER_PEN_SOLID, 2, "000000");
  printer_select_pen($handle, $pen);
  
  $st_x = 500 ;
  $st_y = 800 ;

  $ed_x = 4500 ;
  $ed_y = 800 ;

  $mul_num = 2 ; 

  $txt_x = 250 ;
  $txt_y = 850 ;



  $vr_x = 1500;

  $vr_st_y = 800 ;
  $vr_ed_y = 1000 ;

  $font_ht =  80;
  $font_wd =  30;


 $extend_length_decp = 450;
 $extend_length_qty = 900 ;


 
 
		foreach ($prod_id as $key => $value) {

			$sql="SELECT prod_item_desc,prod_detail_id FROM ".PRODUCT_NAME." pn INNER JOIN ".PRODUCT_DETAILS." pd ON  pd.prod_detail_id = pn.prod_id 
			WHERE pn.prod_name = '".$value."'";

			$result=$mysqli->query($sql) or die(mysqli_error());
 			if($row=mysqli_fetch_array($result))
 			{
 				//		echo $value."   ".  $row['prod_item_desc']."  " .$qty[$key];




 				 $txt_x = 550 ;
      			 $vr_x = 1500;


      	

   printer_draw_line($handle, $st_x, $st_y, $ed_x, $ed_y);
   //printer_delete_pen($pen);
   printer_draw_line($handle, $st_x, $vr_st_y, $st_x, $vr_ed_y);
   
   $font = printer_create_font("Arial", $font_ht, $font_wd, PRINTER_FW_NORMAL, false, false, false,0);
   printer_select_font($handle, $font);
   
   // table heading 

      		/* if ($index == 0) 
      		 {

      		 	printer_draw_text($handle, "Product Name", $txt_x , $txt_y);
  				
  				$txt_x = $vr_x + 50 ;


    			printer_draw_line($handle, $vr_x, $vr_st_y, $vr_x, $vr_ed_y);

    			printer_draw_text($handle, "Item Name" , $txt_x, $txt_y);
   
   				$vr_x = $vr_x * $mul_num + 800 ;
   				// draw vertical line
    			printer_draw_line($handle, $vr_x, $vr_st_y, $vr_x, $vr_ed_y);

       			$txt_x = $vr_x + 50 ;
    			printer_draw_text($handle, "Quantity", $txt_x, $txt_y);

   				$vr_x = 4080;
   				// draw vertical line
    			printer_draw_line($handle, $vr_x, $vr_st_y, $vr_x, $vr_ed_y);
// end of if
      	}
*/



   
   printer_draw_text($handle, $value, $txt_x , $txt_y);
   //draw vertical line

   $txt_x = $vr_x + $extend_length_decp;

   //$vr_x =  $vr_x + 400;
   // for vertical line decrement x value 

   $extend_length_line = $extend_length_decp - 50 ;



    printer_draw_line($handle, $vr_x + $extend_length_line, $vr_st_y, $vr_x + $extend_length_line, $vr_ed_y);

    printer_draw_text($handle, $row['prod_item_desc'] , $txt_x, $txt_y);
   
   $vr_x = $vr_x * $mul_num + $extend_length_qty ;
   // draw vertical line
    printer_draw_line($handle, $vr_x, $vr_st_y, $vr_x, $vr_ed_y);

       $txt_x = $vr_x + 50 ;
    printer_draw_text($handle, $qty[$key], $txt_x, $txt_y);


   $vr_x = 4500;
   // draw vertical line
    printer_draw_line($handle, $vr_x, $vr_st_y, $vr_x, $vr_ed_y);




   
    /*      $vr_x = $vr_x * $mul_num ;
   // draw vertical line
    printer_draw_line($handle, $vr_x, 800, $vr_x, 1000);

     $txt_x = $vr_x + 50 ;
    printer_draw_text($handle, "Hello tacktile ", $txt_x, $txt_y);*/


    $txt_y = $txt_y + 200;

    $vr_st_y = $vr_ed_y;

    $vr_ed_y = $vr_ed_y +200;

    
   // draw next line 
  $st_y = $st_y + 200;
  //$ed_x = 4080 ;
  $ed_y = $ed_y + 200 ;

  printer_draw_line($handle, $st_x, $st_y, $ed_x, $ed_y);
 


 			


 			} // end of if

		} // end of main loop 


   printer_delete_font($font);
   printer_end_page($handle);
   printer_end_doc($handle);
   
   printer_close($handle);









 

 /*$result=$mysqli->query($sql) or die(mysqli_error());
 if($row=mysqli_fetch_array($result))
 {
 	$id = str_replace(' ', '',$q);
   	echo "<span id =\"$id\">" . $row['prod_item_desc'];
 }
*/
 ?>