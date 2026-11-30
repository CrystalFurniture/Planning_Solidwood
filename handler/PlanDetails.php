<?php
        include_once('../conn.php');
$conn = mysqli_connect(HOST_NAME,USER_NAME,PASSWORD,DB_NAME);

	$planNum = "SW-plan#".$_POST['plan'];
	
	error_reporting(0);
	
		$sql = mysqli_query($conn, "SELECT * FROM `plan_tbl` WHERE plan_num = '".$planNum."'");
						
						//echo "SELECT * FROM `plan_tbl` WHERE plan_num = '".$planNum."'";
 
		$row = mysqli_fetch_assoc($sql);

	
?>
                    <div class="field-wrap " style="padding: 5px;">
					<label class= "form-inline">Commitment Date  : </label>
					<input class="form-control datepicker" type="text" name="Date" value="<?= ($row['commitmentDate'] != '')? $row['commitmentDate'] : date('d-m-Y'); ?>" style="width: unset; display: inline;" id="<?= $row["plan_id"]; ?>"/>
					</div>

				<div  id="print_list">


                    <table class="prod_info_table_class planTable" id="testTable">
					<?php
                        $prod_info = json_decode($row['plan_details'],true);
						
                        // echo "<pre>"; print_r($prod_info); echo "</pre>";

							  $result = [];
							foreach($prod_info as $v) {
								if(!isset($result[$v["product_name"]])) {
									$result[$v["product_name"]]["product_name"] = $v["product_name"];
									$result[$v["product_name"]]["product_qty"] = $v["product_qty"];
								} else {
									$result[$v["product_name"]]["product_qty"] = $result[$v["product_name"]]["product_qty"] + $v["product_qty"];
								}
							}

							$result = array_values($result);
							//print_r($result);

							//echo "<pre>"; print_r($result); echo "</pre>";

						
?>
					 
					
					 
					
						 <tr>
						 <td colspan="9"style="font-size: 14px; font-weight: 900;  text-align: center;">
						 <?= $planNum?>
						 </td>
						 </tr>
 <tr>
                            <td> Party Name</td>
                            <td> Order Id </td>
                            <td> Product Name </td>
                            <td> Product description </td>
                            <td> Color </td>
                            <td> Polish </td>
                            <td> Wood </td>
                            <td> Fabric </td>
                            <td> Product QTY </td>
                        </tr>

                        <?php
                        foreach ($prod_info as $prod_info_key => $prod_info_value) { 
							if($prod_info_value['party_name'] != ''){
								
						?>
                            <tr>
                                <td> <?php echo $prod_info_value['party_name']; ?></td>
                                <td> <?php echo $prod_info_value['order_id']; ?> </td>
                                <td> <?php echo $prod_info_value['product_name']; ?> </td>
                                <td> <?php echo $prod_info_value['prod_des']; ?> </td>
                                <td> <?php echo $prod_info_value['color']; ?> </td>
                                <td> <?php echo isset($prod_info_value['polish']) ? htmlspecialchars($prod_info_value['polish']) : ''; ?> </td>
                                <td> <?php echo isset($prod_info_value['wood']) ? htmlspecialchars($prod_info_value['wood']) : ''; ?> </td>
                                <td> <?php echo isset($prod_info_value['fabric']) ? htmlspecialchars($prod_info_value['fabric']) : ''; ?> </td>
                                <td> <?php echo $prod_info_value['product_qty']; ?> </td>
                            </tr>
 

					<?php } 
							}
							?>
                         <tr>
                            <td colspan="9"style=" text-align: right;"> <?= ($row['commitmentDate'] != '')? 'Commited Date : '.$row['commitmentDate'] : '' ?> </td>
                        </tr>
                         <tr>
                            <td colspan="9"style="font-size: 14px; font-weight: 900;  text-align: center;"></td>
                        </tr>
                         <tr>
                            <td colspan="9"style="font-size: 14px; font-weight: 900;  text-align: center;">Packing Details</td>
                        </tr>
                        <?php
						foreach ($result as $keys => $values) { 
								
								
						?>
                            <tr>
                            <td colspan="9"style="font-size: 14px; font-weight: 900;  text-align: center;padding: 0px!important;margin: 0px !important;"><?= $values['product_name'] ?> </td>
							</tr>
							<tr>
                            <td colspan="9"style="font-size: 14px; font-weight: 900;  text-align: center; padding: 0px!important;margin: 0px !important;">
                            <table class="prod_info_table_class" width="100%">
                                <tr>
                                    <td style="width: 60%;">Packet Name</td>
                                    <td style="width: 10%;">No. of Packets</td>
                                    <td style="width: 10%;">Length</td>
                                    <td style="width: 10%;">Width</td>
                                    <td style="width: 10%;">Height</td>
                                </tr>
								<?php  
									$prod = str_replace(' ','',$values['product_name']);
									$prod = mysqli_real_escape_string($conn, $prod);
									
								$stmt = mysqli_query($conn, "SELECT pd.* FROM `product_details` pd INNER JOIN product_name pn ON pd.prod_detail_id = pn.prod_id WHERE pd.prod_material_type LIKE '%PACKING%' AND REPLACE(prod_name,' ', '') = '".$prod."'ORDER BY pd.prod_copies ASC");
 

                                // echo "SELECT pd.* FROM `product_details` pd INNER JOIN product_name pn ON pd.prod_detail_id = pn.prod_id WHERE pd.prod_material_type LIKE '%PACKING%' AND REPLACE(prod_name,' ', '') = '".$prod."'ORDER BY pd.prod_copies ASC";
									 while($rows = mysqli_fetch_assoc($stmt)){
									?>
                                <tr>
                                    <td style="height: 15px !important;padding: 0px!important;margin: 0px !important; "><?= $rows['prod_description']; ?></td>
                                    <td style="height: 15px !important;padding: 0px!important;margin: 0px !important;  text-align: center;"><?=  $values['product_qty']; ?></td>
                                    <td style="height: 15px !important;padding: 0px!important;margin: 0px !important;  text-align: center;"><?= $rows['prod_length']; ?></td>
                                    <td style="height: 15px !important;padding: 0px!important;margin: 0px !important;  text-align: center;"><?= $rows['prod_width']; ?></td>
                                    <td style="height: 15px !important;padding: 0px!important;margin: 0px !important;  text-align: center;"><?= $rows['prod_thick']; ?></td>
                                </tr>
								
									 <?php } ?>


                            </table>
                        </td>
                            </tr>
 

					<?php } 
							?>
                      
<!---------------------------------------Edgebanding-------------------------------------------->
                         <tr>
                            <td colspan="9"style="font-size: 14px; font-weight: 900;  text-align: center;"></td>
                        </tr>
                         <tr>
                            <td colspan="9"style="font-size: 14px; font-weight: 900;  text-align: center;">Edgebanding Details</td>
                        </tr>
                        <?php
						foreach ($result as $keys => $values) {
								
								
						?>
                            <tr>
                            <td colspan="9"style="font-size: 14px; font-weight: 900;  text-align: center;padding: 0px!important;margin: 0px !important;"><?= $values['product_name'] ?> </td>
							</tr>
							<tr>
                            <td colspan="9"style="font-size: 14px; font-weight: 900;  text-align: center; padding: 0px!important;margin: 0px !important;">
                            <table class="prod_info_table_class" width="100%">
                                <tr>
                                    <td style="width: 50%;">Edgebanding Name</td>
                                    <td style="width: 15%;">Prod Qty</td>
                                    <td style="width: 10%;">EB Qty</td>
									<td style="width: 15%;">Total EB</td>
                                </tr>
								<?php  
									$prod = str_replace(' ','',$values['product_name']);
									$prod = mysqli_real_escape_string($conn, $prod);
									
								$stmt = mysqli_query($conn, "SELECT pd.* FROM `product_details` pd INNER JOIN product_name pn ON pd.prod_detail_id = pn.prod_id WHERE pd.prod_material_type LIKE '%Edgebanding%' AND REPLACE(prod_name,' ', '') = '".$prod."'ORDER BY pd.prod_copies ASC");
 

									 while($rows = mysqli_fetch_assoc($stmt)){
									?>
                                <tr>
                                    <td style="height: 15px !important;padding: 0px!important;margin: 0px !important; "><?= $rows['prod_description']; ?></td>
                                    <td style="height: 15px !important;padding: 0px!important;margin: 0px !important;  text-align: center;"><?=  $values['product_qty']; ?></td>
                                    <td style="height: 15px !important;padding: 0px!important;margin: 0px !important;  text-align: center;"><?= $rows['prod_copies']; ?></td>
                                    <td style="height: 15px !important;padding: 0px!important;margin: 0px !important;  text-align: center;"><?= $rows['prod_copies'] * $values['product_qty']; ?></td>
                                </tr>
								
									 <?php } ?>


                            </table>
                        </td>
                            </tr>
 

					<?php } 
							?>
                      

                        <tr>
                            <td colspan="9"style="font-size: 14px; font-weight: 900;  text-align: center;">
                            <table class="prod_info_table_class" width="100%">
                                <tr>
                                    <td>Cutting</td>
                                    <td>Zari</td>
                                    <td>EdgeBinding</td>
                                    <td>CNC</td>
                                    <td>Assembly</td>
                                    <td>Metal</td>
                                    <td>Packing</td>
                                </tr>
                                <tr>
                                    <td style="height: 50px; "></td>
                                    <td style="height: 50px; "></td>
                                    <td style="height: 50px; "></td>
                                    <td style="height: 50px; "></td>
                                    <td style="height: 50px; "></td>
                                    <td style="height: 50px; "></td>
                                    <td style="height: 50px; "></td>
                                </tr>

                                <tr>
                                    <td style="height: 50px; "></td>
                                    <td style="height: 50px; "></td>
                                    <td style="height: 50px; "></td>
                                    <td style="height: 50px; "></td>
                                    <td style="height: 50px; "></td>
                                    <td style="height: 50px; "></td>
                                    <td style="height: 50px; "></td>
                                </tr>

                            </table>
                        </td>
                        </tr>

                    </table>
				</div>