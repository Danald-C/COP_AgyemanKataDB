// JavaScript Document


$(document).ready(function(){
	let gen_data = [[], [], [0, []]];
	grps_multi_processor([["", [2, [""]]], 0], "grp_lvl_prcssor");
	
	var reset_data = [1];
	reset_display(reset_data);
	
	$("div#grp-multi-dim div#new-lvl input[type=text]").change(function(key){
		let ok_exp = /^[A-Za-z0-9]*$/;
		if($(this).val() != "" && ok_exp.test($(this).val())){
			grps_multi_processor([[$(this).val(), [0, [""]]], 1], "grp_lvl_prcssor");
			
			$(this).val("").focus();
		}
	});
	$("div#grp-multi-dim div#new-lvl input[type=button]").click(function(){
		let ok_exp = /^[A-Za-z0-9]*$/;
		let lvl = $(this).closest("div#new-lvl").find("input[type=text]");
		if(lvl.val() != "" && ok_exp.test(lvl.val())){
			//var this_arr = treat_empty_arrs(window.entry_mode_data, true);
			grps_multi_processor([[lvl.val(), [0, [""]]], 1], "grp_lvl_prcssor");
			
			lvl.val("").focus();
		}
	});
		let tab_container = $("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps"), sel_tab_index = $("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps section#universal-tabs a.selected").index()+1, sel_tab = tab_container.find("section#universal-data div.universal-data:nth-child("+sel_tab_index+")");
		$("div#grp-multi-dim div#sel-lvl select").change(function(event){
			event.preventDefault();
			event.stopImmediatePropagation();
			
			var reset_data = [sel_tab_index];
			reset_display(reset_data);
		/* let sel_lvl = gen_data[0].length;
		sel_lvl = (gen_data[2][0] == 1) ? sel_lvl-2 : sel_lvl-1; */
		
		// Headquarters, Worldwide
		// Haatso, Achimota, Nsawam, Suhum
			
			gen_data[2][1][0] = Number($(this).val());
			if(sel_tab_index == 2){
				let valid_lvl = valid_sel_state(gen_data[2][1]);
				if(gen_data[2][1][0] > valid_lvl){
					sel_tab.find("span").text("Please first add a group here. Each Level needs at least 1 group.");
					gen_data[2][1][0] = valid_lvl;
				}
				sel_tab.find("span").text("Please first add a group here. Each Level needs at least 1 group.");
				sel_tab.find("div input[type=text]").focus();
			}
								console.log("Change: "+gen_data[2][1][0]);
			grps_multi_processor([["", [(gen_data[2][1][0]+2), [""]]], 0], "grp_lvl_prcssor");
		});
	
function grps_multi_processor(action, mode){
	var postData = {action: action, mode: mode};
	
	$.ajax({
		url: "../core/ajax/async_request_5.php",
		type: "POST",
		data: postData,
		dataType : "json",
		beforeSend: function() {
			//message_div(duration=false);
		},
		success: successFn,
		error: errorFn,
		
		// code to run regardless of success or failure
		complete: function( xhr, status ) {
			//console.log("The request is complete!");
		}
	});
	
	function successFn(result){
		message_div(-1);
		gen_data = result.result;
		
		let struct = ["", ""], cnt = 0;
		for(let i=0; i<gen_data[0].length; i++){
			struct[0] += "<option value="+i+">"+gen_data[0][i][0]+"</option>";
			// struct[0] += "<option value="+(i+1)+">"+gen_data[0][i][0]+"</option>";
			
			if(gen_data[2][0] == 1){ // More levels ahead
				if(i < gen_data[0].length-1){
					struct[1] += (cnt > 0) ? " => " : "";
					struct[1] += (cnt+1 == gen_data[0].length-1) ? "<strong>" : "";
					struct[1] += gen_data[0][i][0];
					struct[1] += (cnt+1 == gen_data[0].length-1) ? "</strong>" : "";
					
					cnt ++;
				}
			}else{ // Last level
				struct[1] += (cnt > 0) ? " => " : "";
				struct[1] += (cnt+1 == gen_data[0].length) ? "<strong>" : "";
				struct[1] += gen_data[0][i][0];
				struct[1] += (cnt+1 == gen_data[0].length) ? "</strong>" : "";
				
				cnt ++;
			}
		}
		
		// let sel_lvl = gen_data[0].length;
								console.log("Result: "+gen_data[2][1][0]);
		let sel_lvl = gen_data[2][1][0]-1;
		sel_lvl = (gen_data[2][0] == 1) ? sel_lvl-2 : sel_lvl-1; // If there's a next level
		$("div#grp-multi-dim div#sel-lvl select").html(struct[0]).find("option:eq("+sel_lvl+")").prop("selected", true);
		$("div#grp-multi-dim div#sel-lvl div#sel-lvl-top span").html(struct[1]);
		
		let sel_lvl_txt = $("div#grp-multi-dim div#sel-lvl select option:eq("+sel_lvl+")").text();
		$("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps div#sel-lvl-grps-cap span").text(sel_lvl_txt);
		
		let valid_lvl = valid_sel_state(gen_data[2][1]);
		let tab_container = $("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps"), sel_tab_index = $("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps section#universal-tabs a.selected").index()+1, sel_tab = tab_container.find("section#universal-data div.universal-data:nth-child("+sel_tab_index+")");
		
		$("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps section#universal-tabs a").click(function(){
			sel_tab_index = $(this).index()+1;
			sel_tab = $(this).closest("div.tab-container").find("section#universal-data div.universal-data:nth-child("+sel_tab_index+")");
			if($(this).index() == 1){
				$(this).closest("div.tab-container").find("section span").text("");
				if(sel_lvl > valid_lvl){
					sel_tab.find("span").text("Please first add a group here. Each Level needs at least 1 group.");
					sel_lvl = valid_lvl;
					
					grps_multi_processor([["", [(valid_lvl+2), gen_data[2][1]]], 0], "grp_lvl_prcssor");
				}
				
				if(sel_tab_index == 2){
					sel_tab.find("div input[type=text]").val("").focus();
					
					sel_tab.find("div input[type=button]").click(function(event){
						// event.preventDefault();
						// event.stopImmediatePropagation();
						
						let grp_name = $(this).closest("div").find("input[type=text]");
						let ok_exp = /^[A-Za-z0-9]*$/;
						if(grp_name.val() != "" && ok_exp.test(grp_name.val())){
							// grps_multi_processor([[grp_name.val(), [(sel_lvl+2), gen_data[2][1]]], 2], "grp_lvl_prcssor");
							grps_multi_processor([[grp_name.val(), [(sel_lvl+2), [""]]], 2], "grp_lvl_prcssor");
							grp_name.val("").focus();
						}
					});
					sel_tab.find("div input[type=text]").keyup(function(event){
						if(event.key == "Enter"){
							let ok_exp = /^[A-Za-z0-9]*$/;
							if($(this).val() != "" && ok_exp.test($(this).val())){
								// grps_multi_processor([[$(this).val(), [(sel_lvl+2), gen_data[2][1]]], 2], "grp_lvl_prcssor");
								grps_multi_processor([[$(this).val(), [(sel_lvl+2), [""]]], 2], "grp_lvl_prcssor");
								$(this).val("").focus();
							}
						}
					});
				}
			}
		});
		
		if(sel_tab_index == 2){
		}
	}
	
	function errorFn(xhr, status, strErr){
		message_div(-1);
		console.log("This error happened: "+strErr);
	}
}

function valid_sel_state(sel_lvl, i=0){
	if(i < sel_lvl.length){
		if(sel_lvl[i] >= 0){
			return valid_sel_state(sel_lvl, i+=1);
		}else{
			return i;
		}
	}else{
		return i;
	}
}

function reset_display(data){
	$("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps section#universal-tabs a").removeClass("selected");
	$("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps section#universal-tabs a:nth-child("+data[0]+")").addClass("selected");
	$("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps section#universal-data div.universal-data").css("display", "none");
	$("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps section#universal-data div.universal-data:nth-child("+data[0]+")").css("display", "block");
}

function call_type(name, data, type=[0, 0]){
	if(type[1] == 5){
		// sel_tab.find("span").text("Please first add a group here. Each Level needs at least 1 group.");
	}
	
	grps_multi_processor([[name, [(data[0]+2), data[1][2][1]]], type[0]], "grp_lvl_prcssor");
}
});
