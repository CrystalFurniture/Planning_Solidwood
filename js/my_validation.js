function validate_pay(cash_amount,cash_collected,ch_collected,datepicker,
				cash_comment,cheque_bankname,cheque_amount,cheque_num,drawee_bankname,datepicker1,
				pay_rtgs_bank_name,rtgs_utr_num,rtgs_drawee_bank,rtgs_amount,datepicker2,net_amount,pay_net_bank_name)
			{
		
		
			
			var valid_num = 1;

if (net_amount !=="") {

 var numbers = /^[0-9]+$/;  
          if(!net_amount.match(numbers))  
          {   
          $("#validate_span_net").html("Invalid Cash Amount .");
          valid_num = 0;  
          };

    if (pay_net_bank_name == null || pay_net_bank_name =="") {
              $("#validate_span_net").html("Please Select Bank Name. ");
               valid_num = 0;
        }      



};

			
			if (cash_amount !=="") {
      			 if (cash_collected == null || cash_collected =="") {
    	    		$("#validate_span").html("Cash collector name must be filled . ");
       			 valid_num = 0;
    		}
    		//  if (cash_comment == null || cash_comment =="") {
    	 //    		$("#validate_span").html("Cash comment must be filled . ");
      //  				 valid_num = 0;
    		// }
    		 var numbers = /^[0-9]+$/;  
      		if(!cash_amount.match(numbers))  
      		{		
      		$("#validate_span").html("Invalid Cash Amount .");
      		valid_num = 0;  
      		};
      		
      			
      		};
      		
      		
      		if (cheque_amount !=="" ) {
      			
      			var ch_numbers = /^[0-9]+$/;  
      		if(!cheque_num.match(ch_numbers))  
      		{		
      		
      		$("#validate_span_ch").html("Invalid Cheque Number  .");
      		valid_num = 0;  
      		};
      		
      		//var ch_numbers = /^[0-9]+$/;  
      		if(!cheque_amount.match(ch_numbers))  
      		{		
      		
      		$("#validate_span_ch").html("Invalid Cheque Amount .");
      		valid_num = 0;  
      		};
    
    	/*
    		 if (ch_collected == null || ch_collected =="") {
    	    		$("#validate_span_ch").html("Cheque recived name must be filled . ");
       				 valid_num = 0;
    		}
    		*/
    		 if (cheque_bankname == null || cheque_bankname =="") {
    	    		$("#validate_span_ch").html("Please Select Bank Name. ");
       				 valid_num = 0;
    		}
    		
    		//  if (drawee_bankname == null || drawee_bankname =="") {
    	 //    		$("#validate_span_ch").html("Cheque drawee bank name must be filled . ");
      //  				 valid_num = 0;
    		// }
    		
    		 // if (cheque_comment == null || cheque_comment =="") {
    	  //   		$("#validate_span_ch").html("Cheque comment must be filled . ");
       // 				 valid_num = 0;
    			// }
    
      			
      		};
      		
      		
      		if (rtgs_amount !== "") {
      		var rtgs_numbers = /^[0-9]+$/;  
      		
      		if(!rtgs_amount.match(rtgs_numbers))  
      		{		
      		$("#validate_span_rtgs").html("Invalid RTGS Amount.");
      		valid_num = 0;  
      		};
      		if (pay_rtgs_bank_name == null || pay_rtgs_bank_name =="") {
    	    	$("#validate_span_rtgs").html("Please Select Bank Name.");
       			valid_num = 0;
    			}
    		// if(!rtgs_utr_num.match(rtgs_numbers))  
      // 		{		
      // 		$("#validate_span_rtgs").html("Invalid RTGS UTR Number .");
      // 		valid_num = 0;  
      // 		};
      			 
    		// if (rtgs_drawee_bank == null || rtgs_drawee_bank =="") {
    	 //    		$("#validate_span_rtgs").html("RTGS Drawee name must be filled . ");
      //  				 valid_num = 0;
    		// 	}
    		// 	//  if (rtgs_comment == null || rtgs_comment =="") {
    	  //   		$("#validate_span_rtgs").html("RTGS comment must be filled . ");
       // 				 valid_num = 0;
    			// }
      		};
    		return valid_num;
		
			}


function validation_expences(purpose_cash_fees,expences_amount_cash_fees,purpose_cash,other_comment_cash,expences_amount_cash,expenses_comment_cash,purpose_cheque,
        other_comment_cheque,cheque_amount_expences,cheque_bank_name_expences,ch_number_expences,expenses_comment_cheque,
        expences_rtgs,other_comment_rtgs,expences_amount_rtgs,purpose_expences_rtgs,exp_rtgs_bank_name,utr_number_exp,expenses_comment_rtgs,
        expences_amount_net,purpose_expences_net,exp_net_bank_name) 
{
  			var valid_num = 1;
			//alert(expenses_comment_cheque);

       if (expences_amount_net!=="") {

         var numbers = /^[0-9]+$/;  
          if(!expences_amount_net.match(numbers))  
          {   
          $("#validate_span_rtgs_exp").html("Invalid Cash Amount .");
          valid_num = 0;  
          };

          if (purpose_expences_net == null || purpose_expences_net =="") {
            $("#validate_span_rtgs_exp").html(" Please select purpose . ");
            valid_num = 0;
          }

          if (exp_net_bank_name == null || exp_net_bank_name =="") {
              $("#validate_span_rtgs_exp").html("Please Select Bank Name.");
               valid_num = 0;
        }



        

       }



      if (expences_amount_cash_fees !=="") {
        
        
          /*   if (purpose_cash_fees == null || purpose_cash_fees =="") {
              $("#validate_span_rtgs_exp").html("Please select cash purpose . ");
             valid_num = 0;
        }
        /*
         if (expenses_comment_cash == null || expenses_comment_cash =="") {
              $("#validate_span_rtgs_exp").html("Cash comment must be filled . ");
               valid_num = 0;
        }
        */
        
         var numbers = /^[0-9]+$/;  
          if(!expences_amount_cash_fees.match(numbers))  
          {   
          $("#validate_span_rtgs_exp").html("Invalid Cash Amount .");
          valid_num = 0;  
          };
          
            
          };
			if (expences_amount_cash !=="") {
				
				
      			 if (purpose_cash == null || purpose_cash =="") {
    	    		$("#validate_span_rtgs_exp").html("Please select cash purpose . ");
       			 valid_num = 0;
    		}
    		/*
         if (expenses_comment_cash == null || expenses_comment_cash =="") {
    	    		$("#validate_span_rtgs_exp").html("Cash comment must be filled . ");
       				 valid_num = 0;
    		}
    		*/
    		
    		 var numbers = /^[0-9]+$/;  
      		if(!expences_amount_cash.match(numbers))  
      		{		
      		$("#validate_span_rtgs_exp").html("Invalid Cash Amount .");
      		valid_num = 0;  
      		};
      		
      			
      		};
      		
      		
      		
      		
      		
      		if (cheque_amount_expences !=="" ) {
      			
      			var ch_numbers = /^[0-9]+$/;  
      		if(!cheque_amount_expences.match(ch_numbers))  
      		{		
      		
      		$("#validate_span_rtgs_exp").html("Invalid Cheque Amount.");
      		valid_num = 0;  
      		};
      		
      		//var ch_numbers = /^[0-9]+$/;  
      		if(!ch_number_expences.match(ch_numbers))  
      		{		
      		
      		$("#validate_span_rtgs_exp").html("Invalid Cheque Number.");
      		valid_num = 0;  
      		};
    
    		/*
    		 if (expenses_comment_cheque == null || expenses_comment_cheque =="") {
    	    		$("#validate_span_rtgs_exp").html("Cheque comment must be filled . ");
       				 valid_num = 0;
    		}
    		*/
    		
    		 if (cheque_bank_name_expences == null || cheque_bank_name_expences =="") {
    	    		$("#validate_span_rtgs_exp").html("Please Select Bank Name.");
       				 valid_num = 0;
    		}
    		
    		
    		
    	 if (purpose_cheque == null || purpose_cheque =="") {
    	    		$("#validate_span_rtgs_exp").html("Please select cheque purpose .");
       				 valid_num = 0;
    			}
    
      			
      		};
      		
      		
      		
      		if (expences_amount_rtgs !== "") {
      		var rtgs_numbers = /^[0-9]+$/;  
      		
      		if(!expences_amount_rtgs.match(rtgs_numbers))  
      		{		
      		$("#validate_span_rtgs_exp").html("Invalid RTGS Amount.");
      		valid_num = 0;  
      		};
      		
      		
      		if (purpose_expences_rtgs == null || purpose_expences_rtgs =="") {
    	    	$("#validate_span_rtgs_exp").html(" Please select rtgs purpose . ");
       			valid_num = 0;
    			}
    		
    		
    		
    		// if(!utr_number_exp.match(rtgs_numbers))  
      // 		{		
      // 		$("#validate_span_rtgs_exp").html("Invalid RTGS UTR Number .");
      // 		valid_num = 0;  
      // 		};
       			 if (exp_rtgs_bank_name == null || exp_rtgs_bank_name =="") {
    	    		$("#validate_span_rtgs_exp").html("Please Select Bank Name.");
       				 valid_num = 0;
    		}
    			
    			/* if (expenses_comment_rtgs == null || expenses_comment_rtgs =="") {
    	    		$("#validate_span_rtgs_exp").html("RTGS comment must be filled . ");
       				 valid_num = 0;
    			}
      */
      };
    		return valid_num;

}    	 

function new_update()
	{
  			var new_num = 1;
			
		/*	if (up_expences_amount_cash !=="") {
				
				
      			 if (purpose_cash == null || purpose_cash =="") {
    	    		$("#up_validate_span_rtgs_exp").html("Please select cash purpose . ");
       			 valid_num = 0;
    		}
    		 if (expenses_comment_cash == null || expenses_comment_cash =="") {
    	    		$("#up_validate_span_rtgs_exp").html("Cash comment must be filled . ");
       				 valid_num = 0;
    		}
    		
    		
    		 var numbers = /^[0-9]+$/;  
      		if(!expences_amount_cash.match(numbers))  
      		{		
      		$("#up_validate_span_rtgs_exp").html("Invalid Cash Amount .");
      		valid_num = 0;  
      		};
      		
      			
      		};
      		
      		
      		
      		
      		
      		if (cheque_amount_expences !=="" ) {
      			
      			var ch_numbers = /^[0-9]+$/;  
      		if(!cheque_amount_expences.match(ch_numbers))  
      		{		
      		
      		$("#up_validate_span_rtgs_exp").html("Invalid Cheque Amount.");
      		valid_num = 0;  
      		};
      		
      		//var ch_numbers = /^[0-9]+$/;  
      		if(!ch_number_expences.match(ch_numbers))  
      		{		
      		
      		$("#up_validate_span_rtgs_exp").html("Invalid Cheque Number.");
      		valid_num = 0;  
      		};
    
    		
    		 if (expenses_comment_cheque == null || expenses_comment_cheque =="") {
    	    		$("#up_validate_span_rtgs_exp").html("Cheque comment must be filled . ");
       				 valid_num = 0;
    		}
    		
    		
    		 if (cheque_bank_name_expences == null || cheque_bank_name_expences =="") {
    	    		$("#up_validate_span_rtgs_exp").html("Cheque bank name must be filled . ");
       				 valid_num = 0;
    		}
    		
    		
    		
    		 if (purpose_cheque == null || purpose_cheque =="") {
    	    		$("#up_validate_span_rtgs_exp").html("Please select cheque purpose .");
       				 valid_num = 0;
    			}
    
      			
      		};
      		
      		
      		
      		if (expences_amount_rtgs !== "") {
      		var rtgs_numbers = /^[0-9]+$/;  
      		
      		if(!expences_amount_rtgs.match(rtgs_numbers))  
      		{		
      		$("#up_validate_span_rtgs_exp").html("Invalid RTGS Amount.");
      		valid_num = 0;  
      		};
      		
      		
      		if (purpose_expences_rtgs == null || purpose_expences_rtgs =="") {
    	    	$("#up_validate_span_rtgs_exp").html(" Please select rtgs purpose . ");
       			valid_num = 0;
    			}
    		
    		
    		
    		if(!utr_number_exp.match(rtgs_numbers))  
      		{		
      		$("#up_validate_span_rtgs_exp").html("Invalid RTGS UTR Number .");
      		valid_num = 0;  
      		};
      			 if (exp_rtgs_bank_name == null || exp_rtgs_bank_name =="") {
    	    		$("#up_validate_span_rtgs_exp").html("RTGS bank name must be filled . ");
       				 valid_num = 0;
    		}
    			
    			 if (expenses_comment_rtgs == null || expenses_comment_rtgs =="") {
    	    		$("#up_validate_span_rtgs_exp").html("RTGS comment must be filled . ");
       				 valid_num = 0;
    			}
      		};
    	*/
    		return new_num;

	
}

				

function validate_pay_update(cash_amount,cash_collected,ch_collected,datepicker,
        cash_comment,cheque_bankname,cheque_amount,cheque_num,drawee_bankname,datepicker1,
        pay_rtgs_bank_name,rtgs_utr_num,rtgs_drawee_bank,rtgs_amount,datepicker2,pay_net_bank_name,net_amount){
			
			
			var new_valid_num = 1;
			var temp = 0 ; 
			
    if (net_amount !=="") {

       var numbers = /^[0-9]+$/;  
          if(!net_amount.match(numbers))  
          {   
          $("#up_validate_span_net").html("Invalid Cash Amount .");
          new_valid_num = 0;  
          };

    if (pay_net_bank_name == null || pay_net_bank_name =="") {
              $("#up_validate_span_net").html("Please Select Bank Name. ");
               new_valid_num = 0;
        }      
};  
			
			if (cash_amount !=="") {
				temp = 1 ;
      			 
      			 if (cash_collected == null || cash_collected =="") {
    	    		$("#up_validate_span").html("Cash collector name must be filled . ");
       			 new_valid_num = 0;
    		}
    		//  if (cash_comment == null || cash_comment =="") {
    	 //    		$("#up_validate_span").html("Cash comment must be filled . ");
      //  				 new_valid_num = 0;
    		// }
    		 var numbers = /^[0-9]+$/;  
      		if(!cash_amount.match(numbers))  
      		{		
      		$("#up_validate_span").html("Invalid Cash Amount .");
      		new_valid_num = 0;  
      		};
      		
      			
      		};
      		
      		
      		if (cheque_amount !=="" ) {
      			temp = 1 ;
      			var ch_numbers = /^[0-9]+$/;  
      		if(!cheque_num.match(ch_numbers))  
      		{		
      		
      		$("#up_validate_span_ch").html("Invalid Cheque Number  .");
      		new_valid_num = 0;  
      		};
      		
      		//var ch_numbers = /^[0-9]+$/;  
      		if(!cheque_amount.match(ch_numbers))  
      		{		
      		
      		$("#up_validate_span_ch").html("Invalid Cheque Amount .");
      		new_valid_num = 0;  
      		};
    
    	/*
    		 if (ch_collected == null || ch_collected =="") {
    	    		$("#validate_span_ch").html("Cheque recived name must be filled . ");
       				 valid_num = 0;
    		}
    		*/
    		 if (cheque_bankname == null || cheque_bankname =="") {
    	    		$("#up_validate_span_ch").html("Please Select Bank Name.");
       				 new_valid_num = 0;
    		}
    		
    		//  if (drawee_bankname == null || drawee_bankname =="") {
    	 //    		$("#up_validate_span_ch").html("Cheque drawee bank name must be filled . ");
      //  				 new_valid_num = 0;
    		// }
    		
    		 // if (cheque_comment == null || cheque_comment =="") {
    	  //   		$("#up_validate_span_ch").html("Cheque comment must be filled . ");
       // 				 new_valid_num = 0;
    			// }
    
      			
      		};
      		
      		
      		if (rtgs_amount !== "") {
      			
      			temp = 1 ;
      		var rtgs_numbers = /^[0-9]+$/;  
      		
      		if(!rtgs_amount.match(rtgs_numbers))  
      		{		
      		$("#up_validate_span_rtgs").html("Invalid RTGS Amount.");
      		new_valid_num = 0;  
      		};
      		if (pay_rtgs_bank_name == null || pay_rtgs_bank_name =="") {
    	    	$("#up_validate_span_rtgs").html("Please Select Bank Name. ");
       			new_valid_num = 0;
    			}
    		// if(!rtgs_utr_num.match(rtgs_numbers))  
      // 		{		
      // 		$("#up_validate_span_rtgs").html("Invalid RTGS UTR Number .");
      // 		new_valid_num = 0;  
      // 		};
      			 
    		// if (rtgs_drawee_bank == null || rtgs_drawee_bank =="") {
    	 //    		$("#up_validate_span_rtgs").html("RTGS Drawee name must be filled . ");
      //  				 new_valid_num = 0;
    		// 	}
    	 	//  if (rtgs_comment == null || rtgs_comment =="") {
    	  //   		$("#up_validate_span_rtgs").html("RTGS comment must be filled . ");
       // 				 new_valid_num = 0;
    			// }
      		}
    		
    		
    	// if (new_valid_num == temp ) {
      		return new_valid_num;
      	// }else{
      	// 	new_valid_num = 0 ;
      	// 	return new_valid_num ;
      	// }	
   				
}
