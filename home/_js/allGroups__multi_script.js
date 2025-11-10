// JavaScript Document


$(document).ready(function(){
	let gen_data = [[], [], [0, [0, []]]], sel_lvl = 0, valid_lvl = 0;
	// gen_data[2][0] = 1;
	
	
	let tab_container = $("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps"), sel_tab_index = $("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps section#universal-tabs a.selected").index()+1, sel_tab = tab_container.find("section#universal-data div.universal-data:nth-child("+sel_tab_index+")");
	
	// gen_data = treat_empty_arrs(gen_data, true);
	grps_multi_processor([["", gen_data[2]], 0], "grp_lvl_prcssor");
	
	var reset_data = [1];
	reset_display(reset_data);
	
	$("div#grp-multi-dim div#new-lvl input[type=text]").change(function(key){
		let ok_exp = /^[A-Za-z0-9]*$/;
		if($(this).val() != "" && ok_exp.test($(this).val())){
			grps_multi_processor([[$(this).val(), [0, [0, []]]], 1], "grp_lvl_prcssor");
			
			$(this).val("").focus();
		}
	});
	$("div#grp-multi-dim div#new-lvl input[type=button]").click(function(){
		let ok_exp = /^[A-Za-z0-9]*$/;
		let lvl = $(this).closest("div#new-lvl").find("input[type=text]");
		if(lvl.val() != "" && ok_exp.test(lvl.val())){
			//var this_arr = treat_empty_arrs(window.entry_mode_data, true);
			grps_multi_processor([[lvl.val(), [0, [0, []]]], 1], "grp_lvl_prcssor");
			
			lvl.val("").focus();
		}
	});
	$("div#grp-multi-dim div#sel-lvl select").change(function(event){
		event.preventDefault();
		event.stopImmediatePropagation();
		
		var reset_data = [1];
		reset_display(reset_data);
	
	// Headquarters, Worldwide
	// Haatso, Achimota, Nsawam, Suhum
	// Kwabenya, Atomic-Hillsm, Dobro
		
		// gen_data[2][0] = Number($(this).val())+1;
		gen_data[2][0] = Number($(this).val());
		if(sel_tab_index == 2){
			// valid_lvl = valid_sel_state(gen_data[2][1][1]);
			/* if(gen_data[2][0] > valid_lvl){
				sel_tab.find("span").text("Please first add a group here. Each Level needs at least 1 group.");
				gen_data[2][0] = valid_lvl;
			} */
			sel_tab.find("div input[type=text]").focus();
		}
		// grps_multi_processor([["", [(gen_data[2][0]+1), [0, []]]], 0], "grp_lvl_prcssor");
		grps_multi_processor([["", [gen_data[2][0], [0, [0, []]]]], 0], "grp_lvl_prcssor");
	});
			
	$("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps section#universal-tabs a").click(function(event){
		sel_tab_index = $(this).index()+1;
		sel_tab = $(this).closest("div.tab-container").find("section#universal-data div.universal-data:nth-child("+sel_tab_index+")");
		sel_tab.find("div input[type=text]").val("").focus();
		
		valid_lvl = valid_sel_state(gen_data[2][1][1]);
		if(sel_tab_index == 2){
			$(this).closest("div.tab-container").find("section span").text("");
			
			// Clear current index to make room for new collection
			if(gen_data[2][1][1].length > gen_data[2][0]){
				let new_lvl_id = [], i;
				for(i=0; i<gen_data[2][0]; i++){
					new_lvl_id[new_lvl_id.length] = gen_data[2][1][1][i];
				}
				gen_data[2][1][1] = new_lvl_id;
			}
			
			// if(sel_lvl > valid_lvl){
			if(gen_data[2][0] > valid_lvl){
				// sel_lvl = valid_lvl-1;
				event.preventDefault();
				event.stopImmediatePropagation();
				sel_tab.find("span").text("Please first add a group here. Each Level needs at least 1 group.");
				
				// gen_data[2][0] = valid_lvl+2;
				gen_data[2][0] = valid_lvl;
				grps_multi_processor([["", [gen_data[2][0], gen_data[2][1]]], 0], "grp_lvl_prcssor");
			}else{
			/* console.log("----------------------");
			console.log(gen_data[2]);
			console.log("----------------------"); */
				add_grp();
			}
		}
	});
	
	function grps_multi_processor(action, mode){
		action = treat_empty_arrs(action, true);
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
			// console.log(gen_data[2]);
			// sel_lvl = gen_data[2][0]-1;
			// gen_data[2][0] -= 2;
			load_display();
			
			if(sel_tab_index == 2){ // For when we drop back to valid level
				add_grp();
			}
		}
		
		function errorFn(xhr, status, strErr){
			message_div(-1);
			console.log("This error happened: "+strErr);
		}
	}

	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	function valid_sel_state(sel_lvl, i=0){
		if(i < sel_lvl.length){
			return valid_sel_state(sel_lvl, i+=1);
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

	function load_display(){
		let struct = ["", ""], cnt = 0;
		for(let i=0; i<gen_data[0].length; i++){
			struct[0] += "<option value="+i+">"+gen_data[0][i][0]+"</option>";
			// struct[0] += "<option value="+(i+1)+">"+gen_data[0][i][0]+"</option>";
			
			if(gen_data[2][1][0] == 1){ // More levels ahead
				if(i < gen_data[0].length-1){
					struct[1] += (cnt > 0) ? " => " : "";
					struct[1] += (cnt == gen_data[0].length-2) ? "<strong>" : "";
					struct[1] += gen_data[0][i][0];
					struct[1] += (cnt == gen_data[0].length-2) ? "</strong>" : "";
					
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
		
		// sel_lvl = (gen_data[2][1][0] == 1) ? sel_lvl-1 : gen_data[2][0]-2; // If there's a next level
		gen_data[2][0] = (gen_data[2][1][0] == 1) ? gen_data[2][0]-2 : gen_data[2][0]-1; // If there's a next level
		// $("div#grp-multi-dim div#sel-lvl select").html(struct[0]).find("option:eq("+sel_lvl+")").prop("selected", true);
		$("div#grp-multi-dim div#sel-lvl select").html(struct[0]).find("option:eq("+gen_data[2][0]+")").prop("selected", true);
		$("div#grp-multi-dim div#sel-lvl div#sel-lvl-top span").html(struct[1]);
		
		// let sel_lvl_txt = $("div#grp-multi-dim div#sel-lvl select option:eq("+sel_lvl+")").text();
		let sel_lvl_txt = $("div#grp-multi-dim div#sel-lvl select option:eq("+gen_data[2][0]+")").text();
		$("div#grp-multi-dim div#sel-lvl div#sel-lvl-grps div#sel-lvl-grps-cap span").text(sel_lvl_txt);
	}

	function add_grp(){
		sel_tab.find("div input[type=button]").click(function(){
			let grp_name = $(this).closest("div").find("input[type=text]");
			let ok_exp = /^[A-Za-z0-9 +]*$/;
			if(grp_name.val() != "" && ok_exp.test(grp_name.val())){
				// gen_data = treat_empty_arrs(gen_data, true);
					// console.log(gen_data[2][0]);
					// console.log(gen_data[2][1][1]);
				grps_multi_processor([[grp_name.val(), gen_data[2]], 2], "grp_lvl_prcssor");
				grp_name.val("").focus();
			}
		});
		sel_tab.find("div input[type=text]").keyup(function(event){
			if(event.key == "Enter"){
					// console.log("In 2 - 2..");
				let ok_exp = /^[A-Za-z0-9 +]*$/;
				if($(this).val() != "" && ok_exp.test($(this).val())){
					// gen_data = treat_empty_arrs(gen_data, true);
					grps_multi_processor([[$(this).val(), gen_data[2]], 2], "grp_lvl_prcssor");
					$(this).val("").focus();
				}
			}
		});
	}
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	
});
