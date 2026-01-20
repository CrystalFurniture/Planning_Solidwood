/* 
	author: istockphp.com
*/
jQuery(function($) {
	
	$("a.topopup").click(function() {
			loading(); // loading
			setTimeout(function(){ // then show popup, deley in .5 second
				loadPopup(); // function show popup 
			}, 500); // .5 second
	return false;
	});
	
	$("a.topopup1").click(function() {
			loading(); // loading
			setTimeout(function(){ // then show popup, deley in .5 second
				loadPopup1(); // function show popup 
			}, 500); // .5 second
	return false;
	});
	
	
	
	/* event for close the popup */
	$("div.close").hover(
					function() {
						$('span.ecs_tooltip').show();
					},
					function () {
    					$('span.ecs_tooltip').hide();
  					}
				);
	$(".exp_save").click(function() {
		disablePopup();
		disablePopup1();
		alert("hi");
	//	window.location.reload();
		  // function close pop up
	});
	
	$(".add_button").click(function() {
		disablePopup();
		disablePopup1(); 
		//window.location.reload();
		
		 // function close pop up
	});
	
	
	$("div.close").click(function() {
		disablePopup();
		disablePopup1(); 
		
			 $("#div_add_pay").hide();
	 $("#div_add_exp").hide();
	
	//	window.location.reload();
		 // function close pop up
	});
	
	$(".pay_save_button").click(function() {
		disablePopup();
		disablePopup1();
		//window.location.reload();
		
		  // function close pop up
	});
	
	
	
	
	
	$(this).keyup(function(event) {
		if (event.which == 27) { // 27 is 'Ecs' in the keyboard
			disablePopup();
			disablePopup1(); 
			window.location.reload();
			 // function close pop up
		}  	
	});
	
	$("div#backgroundPopup").click(function() {
		disablePopup(); 
		disablePopup1(); 
		window.location.reload();
		
		// function close pop up
	});
	
	$('a.livebox').click(function() {
		alert('Hello World!');
	return false;
	});
	

	 /************** start: functions. **************/
	function loading() {
		$("div.loader").show();  
	}
	function closeloading() {
		$("div.loader").fadeOut('normal');  
	}
	
	var popupStatus = 0; // set value
	var popupStatus1 = 0; // set value
	
	function loadPopup() { 
		if(popupStatus == 0) { // if value is 0, show popup
			closeloading(); // fadeout loading
			$("#toPopup").fadeIn(0500); // fadein popup div
			
			$("#backgroundPopup").css("opacity", "0.2"); // css opacity, supports IE7, IE8
			$("#backgroundPopup").fadeIn(0001); 
			popupStatus = 1; // and set value to 1
		}	
	}

function loadPopup1() { 
		if(popupStatus1 == 0) { // if value is 0, show popup
			closeloading(); // fadeout loading
			$("#toPopup1").fadeIn(0500); // fadein popup div
			
			$("#backgroundPopup").css("opacity", "0.2"); // css opacity, supports IE7, IE8
			$("#backgroundPopup").fadeIn(0001); 
			popupStatus1 = 1; // and set value to 1
		}	
	}

	

		
	function disablePopup() {
		if(popupStatus == 1) { // if value is 1, close popup
			$("#toPopup").fadeOut("normal");  
			$("#backgroundPopup").fadeOut("normal");  
			popupStatus = 0;  // and set value to 0
		}
	}
	
	function disablePopup1() {
		if(popupStatus1 == 1) { // if value is 1, close popup
			$("#toPopup1").fadeOut("normal");  
			$("#backgroundPopup").fadeOut("normal");  
			popupStatus1 = 0;  // and set value to 0
		}
	}
	
	/************** end: functions. **************/
}); // jQuery End