// JavaScript Document


//var clicked_tab = [0, [0, 0, 0]];
var clicked_tab = [0, [[], [], []]];

$(document).ready(function(){
	tmp_mem_controls([0, []], "tmp_mems");
	
	$("section#tmp-mem-container button").click(function(){
		//alert("Hello!");
		var req_num = 0;
		$("section#tmp-mem-container input.req").each(function(){
			if($(this).val() == ""){
				$(this).addClass('invalid');
				req_num += 1;
			}
		}).keyup(function(){
			if($(this).val() != ""){
				$(this).removeClass('invalid');
				req_num -= 1;
			}
		});
		
		if(req_num == 0){
			var fn = $("section#tmp-mem-container #fn");
			var on = $("section#tmp-mem-container #on");
			var ln = $("section#tmp-mem-container #ln");
			var textarea = $("section#tmp-mem-container textarea");
			var gender = $("section#tmp-mem-container select");
			var raw_num = $("section#tmp-mem-container #num");
			var user = $("section#tmp-mem-container div#add-tmp-mem");
			var num = raw_num.val().replace(/\s+/g, '')*1; // Clear all spaces & preceding zeros
			num = num.toString();
			var proceed = true;
			
			//var validate_num = (num != "" && num.length == 10 || num.length == 9) ? true : false ;
			// After preceding zeros cleared from 10 digits received 9 is remained
			var validate_num = (num != "" && num.length == 9) ? true : false ;
			if(!validate_num || isNaN(num)){
				$("section#tmp-mem-container #num").addClass('invalid');
				proceed = false;
			}else{
				//console.log(fn+", "+on+", "+ln+", "+textarea+", "+num);
				$("section#tmp-mem-container #num").removeClass('invalid');
			}
			
			if(proceed){
				window.clicked_tab[0] = 0;
				//console.log(user.attr("uid"));
				var arr = [1, [fn.val(), on.val(), ln.val(), gender.val(), num, textarea.val(), user.attr("uid")]];
				tmp_mem_controls(arr, "tmp_mems");
				fn.val("");
				on.val("");
				ln.val("");
				textarea.val("");
				raw_num.val("");
			}
		}
	});
});

function tmp_mem_controls(action, mode){
	var postData = {action: action, mode: mode};
	$.ajax({
		url: "../core/ajax/async_request_5.php",
		type: "POST",
		data: postData,
		dataType : "json",
		beforeSend: function() {
			//message_div(duration=false);
		},
		success: successFn_2,
		error: errorFn_2,
		
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			//console.log("The request is complete!");
		}
	});
	
	function successFn_2(result){
		message_div(false);
		//console.log(result.result);
		
		if(result.return_mode == "tmp_mems"){
			var data = result.result;
			
			var cats_elem = "";
			if(window.clicked_tab[0] == 0){
				window.clicked_tab[1][0] = data[0].length;
			}
			cats_elem += "<li id='cat-main' class='cat'>";
				cats_elem += "<ul>";
					cats_elem += "<li>";
					for(var i=0; i<data[0].length; i++){
					//$.each(data[0], function(key, val){
						var index = i+1;
						
						cats_elem += "<a id='"+index+"' class='";
						//cats_elem += (i == 0) ? "selected" : "";
						cats_elem += "' href='#'>"+data[0][i]+"</a>";
					//});
					}
					cats_elem += "<li>";
				cats_elem += "</ul>";
				cats_elem += "<br style='clear: both;' />";
			cats_elem += "</li>";
			
			cats_elem += "<li id='cat-sub' class='cat'>";
			for(var i=0; i<data[1].length; i++){
			//$.each(data[1], function(key, val){
				var index = 0;
				if(window.clicked_tab[0] == 0){
					window.clicked_tab[1][1][i] = data[1][i].length;
				}
				cats_elem += "<ul>";
					cats_elem += "<li>";
					for(var j=0; j<data[1][i].length; j++){
						index += 1;

						cats_elem += "<a id='"+index+"' class='";
						//cats_elem += (i == 0) ? "selected" : "";
						//cats_elem += "' href='#'>"+val[i]+"</a>";
						cats_elem += "' href='#'>"+data[1][i][j]+"</a>";
					}
					cats_elem += "<li>";
				cats_elem += "</ul>";
			//});
			}
			cats_elem += "<br style='clear: both;' />";
			cats_elem += "</li>";
			
			cats_elem += "<li id='cat-content' class='cat'>";
			var mnths_num = [];
			for(var i=0; i<data[2].length; i++){
			//$.each(data[2], function(key, val){
				cats_elem += "<ul class='each-yr'>";
				cats_elem += "<li>";
				for(var j=0; j<data[2][i].length; j++){
					cats_elem += "<ul class='all-mnths'>";
					cats_elem += "<li id='mem-tmp-info'>Total: <strong></strong>";
					cats_elem += "</li>";
					cats_elem += "<li>";
					for(var k=0; k<data[2][i][j].length; k++){
						cats_elem += "<ul class='each-mnth'>";
						cats_elem += "<li>";
						for(var l=0; l<data[2][i][j][k].length; l++){
							cats_elem += "<ul class='cont-div-parent'>";
							cats_elem += "<li class='cont-div'>";
							//cats_elem += "<li>";
								//cats_elem += "<div class='cont-div'>";
									var name = data[2][i][j][k][l][0][0];
									name += (data[2][i][j][k][l][0][1] != "") ? " "+data[2][i][j][k][l][0][1] : "";
									name += " "+data[2][i][j][k][l][0][2];
									var contact = "0"+data[2][i][j][k][l][1][1];
									var note = data[2][i][j][k][l][1][2];
									var date = data[2][i][j][k][l][1][3][1];
									cats_elem += "<label class='checkboxLarge r-page' title='Remove this member..'>";
									cats_elem += "<input type='checkbox' value='' />";
									cats_elem += "<span class='pos_norm'></span>";
									cats_elem += "</label>";
								//cats_elem += "</div>";
							cats_elem += "</li>";
							cats_elem += "<li class='cont-div'>";
								//cats_elem += "<div class='cont-div'>";
									cats_elem += "<ul>";
										cats_elem += "<li>";
											cats_elem += "<span>"+name+"</span>";
											cats_elem += "<span>"+contact+"</span>";
											cats_elem += "<span>"+date+"</span>";
										cats_elem += "</li>";
										cats_elem += "<li>"+note+"</li>";
										cats_elem += "<li>";
											cats_elem += "<a href='#' class='track selected'>Change/Update</a>";
											cats_elem += "<a href='#' class='track selected'>Make Permanent</a>";
										cats_elem += "</li>";
									cats_elem += "</ul>";
								//cats_elem += "</div>";
							cats_elem += "</li>";
							cats_elem += "</ul>";
						}
						cats_elem += "</li>";
						cats_elem += "</ul>";
					}
					cats_elem += "</li>";
					cats_elem += "</ul>";
				}
				cats_elem += "</li>";
				cats_elem += "</ul>";
			//});
			}
			cats_elem += "<br style='clear: both;' />";
			cats_elem += "</li>";
			//cats_elem += "<br style='clear: both;' />";
			
			$("section#tmp-mem-container ul#categories").html(cats_elem);
			
			/*$("section#tmp-mem-container li#cat-main a").removeClass("selected");
			$("section#tmp-mem-container li#cat-main a:nth-child("+window.clicked_tab[1][0]+")").addClass("selected");
			//$("section#tmp-mem-container li#cat-sub ul:first").css("display", "block");
			$("section#tmp-mem-container li#cat-sub ul:nth-child("+window.clicked_tab[1][0]+")").css("display", "block");
			$("section#tmp-mem-container li#cat-sub ul:nth-child("+window.clicked_tab[1][0]+") a:nth-child("+window.clicked_tab[1][0]+")").addClass("selected");
			
			$("section#tmp-mem-container li#cat-content ul.each-mnth li.each-rec").css("display", "none");
			//$("section#tmp-mem-container li#cat-content ul.each-mnth:first li.each-rec:first").css("display", "block");
			$("section#tmp-mem-container li#cat-content ul.each-mnth:nth-child("+window.clicked_tab[1][0]+") li.each-rec:nth-child("+window.clicked_tab[1][1][window.clicked_tab[1][1].length-1]+")").css("display", "block");*/
			$("section#tmp-mem-container li#cat-main a").removeClass("selected");
			$("section#tmp-mem-container li#cat-main a:nth-child("+window.clicked_tab[1][0]+")").addClass("selected");
			
			$("section#tmp-mem-container li#cat-sub ul").css("display", "none");
			$("section#tmp-mem-container li#cat-sub ul:nth-child("+window.clicked_tab[1][0]+")").css("display", "block");
			$("section#tmp-mem-container li#cat-sub ul a").removeClass("selected");
			$("section#tmp-mem-container li#cat-sub ul:nth-child("+window.clicked_tab[1][0]+") a:nth-child("+window.clicked_tab[1][0]+")").addClass("selected");
			
			$("section#tmp-mem-container li#cat-content ul.each-yr").css("display", "none");
			$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+window.clicked_tab[1][0]+")").css("display", "block");
			$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+window.clicked_tab[1][0]+") ul.all-mnths").css("display", "none");
			$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+window.clicked_tab[1][0]+") ul.all-mnths:nth-child("+window.clicked_tab[1][1][1]+")").css("display", "block");
			
			var num_yr = 0;
			var num_mnth = 0;
			$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+window.clicked_tab[1][0]+") ul.all-mnths ul.each-mnth").each(function(){
				//$(this).find("ul.cont-div-parent").css("border", "1px solid red");
				num_yr += $(this).find("ul.cont-div-parent").length;
			});
			$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+window.clicked_tab[1][0]+") ul.all-mnths:nth-child("+window.clicked_tab[1][1][1]+")").each(function(){
				//$(this).find("ul.cont-div-parent").css("border", "1px solid yellow");
				num_mnth += $(this).find("ul.cont-div-parent").length;
			});
			//console.log(num_yr+", "+num_mnth);
			$("section#tmp-mem-container li#cat-content ul:nth-child("+window.clicked_tab[1][0]+") ul.all-mnths li#mem-tmp-info strong").text(num_mnth+" Of "+num_yr+" Members");
			
			$("section#tmp-mem-container li#cat-main a").click(function(){
				window.clicked_tab[0] = 1;
				$("section#tmp-mem-container li#cat-main a").removeClass("selected");
				$(this).addClass("selected");
				
				$("section#tmp-mem-container li#cat-sub ul").css("display", "none");
				$("section#tmp-mem-container li#cat-sub ul:nth-child("+$(this).attr("id")+")").css("display", "block");
				$("section#tmp-mem-container li#cat-sub ul:nth-child("+$(this).attr("id")+") li a").removeClass("selected");
				$("section#tmp-mem-container li#cat-sub ul:nth-child("+$(this).attr("id")+") li a:first").addClass("selected");
				
				$("section#tmp-mem-container li#cat-content ul.each-yr").css("display", "none");
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+$(this).attr("id")+")").css("display", "block");
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+$(this).attr("id")+") ul.all-mnths").css("display", "none");
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+$(this).attr("id")+") ul.all-mnths:first").css("display", "block");
				
				var num_yr = 0;
				var num_mnth = 0;
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+$(this).attr("id")+") ul.all-mnths ul.each-mnth").each(function(){
					num_yr += $(this).find("ul.cont-div-parent").length;
				});
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+$(this).attr("id")+") ul.all-mnths:first").each(function(){
					num_mnth += $(this).find("ul.cont-div-parent").length;
				});
				$("section#tmp-mem-container li#cat-content ul:nth-child("+$(this).attr("id")+") ul.all-mnths li#mem-tmp-info strong").text(num_mnth+" Of "+num_yr+" Members");
					
				return false;
			});
			$("section#tmp-mem-container li#cat-sub a").click(function(){
				window.clicked_tab[0] = 1;
				$("section#tmp-mem-container li#cat-sub a").removeClass("selected");
				$(this).addClass("selected");
				
				
				
				var cat_sub_index = $("section#tmp-mem-container li#cat-main a.selected").attr("id");
				
				$("section#tmp-mem-container li#cat-content ul.each-yr").css("display", "none");
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+cat_sub_index+")").css("display", "block");
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+cat_sub_index+") ul.all-mnths").css("display", "none");
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+cat_sub_index+") ul.all-mnths:nth-child("+$(this).attr("id")+")").css("display", "block");
				
				var num_yr = 0;
				var num_mnth = 0;
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+cat_sub_index+") ul.all-mnths ul.each-mnth").each(function(){
					num_yr += $(this).find("ul.cont-div-parent").length;
				});
				$("section#tmp-mem-container li#cat-content ul.each-yr:nth-child("+cat_sub_index+") ul.all-mnths:nth-child("+$(this).attr("id")+")").each(function(){
					num_mnth += $(this).find("ul.cont-div-parent").length;
				});
				$("section#tmp-mem-container li#cat-content ul:nth-child("+cat_sub_index+") ul.all-mnths li#mem-tmp-info strong").text(num_mnth+" Of "+num_yr+" Members");
				
				window.clicked_tab[1][0] = cat_sub_index;
				//window.clicked_tab[1][1] = $(this).attr("id");
				
				return false;
			});
		}
	}
	
	function errorFn_2(xhr, status, strErr){
		console.log("This error happened: "+strErr);
	}
}