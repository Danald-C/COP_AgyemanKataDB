// JavaScript Document


$(document).ready(function(){
	// let gen_data = [[], [], [[[0, 0], [0, 0]], [[0, 0], [0, 0]]], [[], []], []], sel_state = [gen_data[2][0], gen_data[2][1], []], mem_data = [[[], []], [], [[], [0, []], [[0, 0], []]]], view_tab_sel_data = [[], []], trans_tab_sel_data = [[], [0, []], [[0, 0], []]], caution = [];
	let gen_data = [[], [], [[[0, 0], [0, 0]], [[0, 0], [0, 0]]], [[], []], []], sel_state = [gen_data[2][0], gen_data[2][1], []], mem_data = [[], []], view_tab_sel_data = [[], [], []], trans_tab_sel_data = [[], [0, []], [[0, 0], []]], caution = [];
	
	var reset_data = [1];
	reset_display(reset_data);
	
	
	let tab_container = $("div#dnmc-grpn div#sel-lvl div#sel-lvl-grps"), sel_tab_index = tab_container.find("section#universal-tabs a.selected").index()+1, sel_tab = tab_container.find("section#universal-data div.universal-data:nth-child("+sel_tab_index+")");
	
	dnmc_req_mem_data();
	dnmc_grpn_processor([["", gen_data], 0], "dnmc_grpn_prcssor");
	
	$("div#dnmc-grpn div#new-lvl input[type=text]").keyup(function(event){
		if(event.key == "Enter"){
			let ok_exp = /^[A-Za-z0-9 +]*$/;
			if($(this).val() != "" && ok_exp.test($(this).val())){
				dnmc_grpn_processor([[$(this).val(), gen_data], 1], "dnmc_grpn_prcssor");
				
				$(this).val("").focus();
			}
		}
	});
	$("div#dnmc-grpn div#new-lvl input[type=button]").click(function(){
		let ok_exp = /^[A-Za-z0-9 +]*$/;
		let lvl = $(this).closest("div#new-lvl").find("input[type=text]");
		if(lvl.val() != "" && ok_exp.test(lvl.val())){
			//var this_arr = treat_empty_arrs(window.entry_mode_data, true);
			dnmc_grpn_processor([[lvl.val(), gen_data], 1], "dnmc_grpn_prcssor");
			
			lvl.val("").focus();
		}
	});
	$("div#dnmc-grpn div#sel-lvl div#sel-lvl-top select").change(function(event){
		var reset_data = [1];
		if(sel_tab_index < 3){
			reset_display(reset_data);
		}
		let load = 0;
	
	// Headquarters, Worldwide
	// Haatso, Achimota, Nsawam, Suhum
	// Kwabenya, Atomic-Hillsm, Dobro
		
		// gen_data[2][0][0][0] = Number($(this).val());
		gen_data[2][0][0] = [Number($(this).val()), 0];
		sel_state[0] = gen_data[2][0];
		if(sel_tab_index == 1){
			load = 1;
		}
		if(sel_tab_index == 2){
			sel_tab.find("div input[type=text]").focus();
			load = 1;
		}
		if(sel_tab_index == 3){
			load = 1;
		}
		if(sel_tab_index == 4){
			load = 1;
		}
		
		if(load == 1){
			dnmc_grpn_processor([["", gen_data], 0], "dnmc_grpn_prcssor");
		}
	});
			
	$("div#dnmc-grpn div#sel-lvl div#sel-lvl-grps section#universal-tabs a").click(function(event){
		sel_tab_index = $(this).index()+1;
		sel_tab = $(this).closest("div.tab-container").find("section#universal-data div.universal-data:nth-child("+sel_tab_index+")");
		sel_tab.find("div input[type=text]").val("").focus();
		
		if(sel_tab_index == 1){
			show_grps();
		}
		
		if(sel_tab_index == 2){
			sel_tab.find("span.caution").text("");
			
			if(sel_state[0][0][0] > sel_state[0][1][0]){ // Curr level is higher than valid level
				sel_tab.find("span").text("Please first add a group here. Each Level needs at least 1 group.");
				
				sel_state[0][0][0] = sel_state[0][1][0];
				dnmc_grpn_processor([["", gen_data], 0], "dnmc_grpn_prcssor");
			}else{
				add_grp();
			}
		}
		
		if(sel_tab_index == 3){
			show_grps(2);
		}
		
		if(sel_tab_index == 4){
			gen_data[2][0][0][0] = 0;
			gen_data[2][0][0][1] = 0;
			// Always come back last active state
			if(trans_tab_sel_data[2][1].length > 0 && trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][1].length > 0){
				let from_lvl = trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][0][0];
				let to_lvl = trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][1][trans_tab_sel_data[2][0][1]][0][0];
				
				// gen_data[2][0][0][0] = (to_lvl > from_lvl) ? to_lvl : from_lvl;
				if(to_lvl[0] > from_lvl[0]){
					gen_data[2][0][0] = to_lvl;
				}else{
					gen_data[2][0][0] = from_lvl;
				}
				sel_state[0] = gen_data[2][0];
			// console.log(mem_data[2][2][1][mem_data[2][2][0][0]][1][mem_data[2][2][0][1]][0][0][0]);
			}
			// show_grps(3);
			dnmc_grpn_processor([["", gen_data], 0], "dnmc_grpn_prcssor");
		}
	});
	
	function dnmc_grpn_processor(action, mode){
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
			gen_data[2][0][0][0] = Number(gen_data[2][0][0][0]);
			gen_data[2][0][0][1] = Number(gen_data[2][0][0][1]);
			sel_state[0] = gen_data[2][0];
			// console.log(gen_data[3]);
			
			load_display();
			
			if(sel_tab_index == 1){
				show_grps();
			}
			if(sel_tab_index == 2){ // For only when we drop back to valid level
				add_grp();
			}
			if(sel_tab_index == 3){
				show_grps(2);
			}
			if(sel_tab_index == 4){
				show_grps(3);
			}
		}
		
		function errorFn(xhr, status, strErr){
			message_div(-1);
			console.log("This error happened: "+strErr);
		}
	}

	
	
	
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	function reset_display(data){
		$("div#dnmc-grpn div#sel-lvl div#sel-lvl-grps section#universal-tabs a").removeClass("selected");
		$("div#dnmc-grpn div#sel-lvl div#sel-lvl-grps section#universal-tabs a:nth-child("+data[0]+")").addClass("selected");
		$("div#dnmc-grpn div#sel-lvl div#sel-lvl-grps section#universal-data div.universal-data").css("display", "none");
		$("div#dnmc-grpn div#sel-lvl div#sel-lvl-grps section#universal-data div.universal-data:nth-child("+data[0]+")").css("display", "block");
	}

	function load_display(){
		let struct = ["", ""], cnt = 0;
		for(let i=0; i<gen_data[0].length; i++){
			struct[0] += "<option value="+i+">"+gen_data[0][i][0]+"</option>";
			
			if(sel_state[0][1][1] == 1){ // More levels ahead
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
		
		gen_data[2][0][0][0] = (gen_data[2][0][1][1] == 1) ? gen_data[2][0][0][0]-2 : gen_data[2][0][0][0]-1; // If there's a next level
		sel_state[0] = gen_data[2][0];
		$("div#dnmc-grpn div#sel-lvl div#sel-lvl-top select").html(struct[0]).find("option:eq("+sel_state[0][0][0]+")").prop("selected", true);
		$("div#dnmc-grpn div#sel-lvl div#sel-lvl-top span").html(struct[1]);
		
		// let sel_lvl_txt = $("div#dnmc-grpn div#sel-lvl select option:eq("+sel_lvl+")").text();
		let sel_lvl_txt = $("div#dnmc-grpn div#sel-lvl select option:eq("+sel_state[0][0][0]+")").text();
		$("div#dnmc-grpn div#sel-lvl div#sel-lvl-grps div#sel-lvl-grps-cap span").text(sel_lvl_txt);
	}

	function add_grp(){
		sel_tab.find("div input[type=button]").click(function(){
			let grp_name = $(this).closest("div").find("input[type=text]");
			let ok_exp = /^[A-Za-z0-9 +]*$/;
			if(grp_name.val() != "" && ok_exp.test(grp_name.val())){
					// console.log(gen_data[2][0]);
					// console.log(gen_data[2][1][1]);
				dnmc_grpn_processor([[grp_name.val(), gen_data], 2], "dnmc_grpn_prcssor");
				grp_name.val("").focus();
			}
		});
		sel_tab.find("div input[type=text]").keyup(function(event){
			if(event.key == "Enter"){
				let ok_exp = /^[A-Za-z0-9 +]*$/;
				if($(this).val() != "" && ok_exp.test($(this).val())){
					dnmc_grpn_processor([[$(this).val(), gen_data], 2], "dnmc_grpn_prcssor");
					$(this).val("").focus();
				}
			}
		});
		show_grps(1);
		show_grps(2);
	}
	
	function show_grps(type=0){
		let curr_lvl_grps = gen_data[1][sel_state[0][0][0]], struct = "";
		// curr_lvl_grps.reverse();
		
		if(type == 0 && sel_tab.attr("id") == "view-lvl-grps"){
			for(let i=0; i<curr_lvl_grps.length; i++){
				struct += "<li class='lvl-grps'>";
					struct += "<a id='"+curr_lvl_grps[i][1][1][1]+"' href='#' class='";
					struct += (i == sel_state[0][0][1]) ? "selected" : "";
					struct += "'>"+curr_lvl_grps[i][1][0][0]+"</a>";
				struct += "</li>";
			}
			struct += "<br style='clear: both' />";
			sel_tab.find("ul#lvl-grps").html(struct);
			
			let sel_grp = sel_tab.find("ul#lvl-grps li.lvl-grps a.selected").attr("id");
			let disp_rooms = function(sel_grp, curr_tab, type=0){
				let sel_mems = [], disp_type = 0, struct = "", output = "";
				if(type == 1){
					/* for(let i=0; i<sel_grp[0][2][0].length; i++){
						for(let j=0; j<mem_data[1].length; j++){
							if(sel_grp[0][2][0][i] == mem_data[1][j][0]){
								sel_mems[sel_mems.length] = mem_data[1][j];
							}
						}
					} */
			// console.log(type);
					sel_mems = dnmc_get_mem_data(sel_grp[0][2][0], 1);
					sel_tab.find("div#waiting-room h3 span, div#waiting-room a#approve span").text(sel_grp[1][0][0]);
					output = sel_tab.find("div#waiting-room ul#wrap-list");
					disp_type = 1; // As link '0' or checkbox '1'
				}else if(type == 2){ // Invitation In
					sel_tab.find("div#invitation-room h3 span").text(sel_grp[1][0][0]);
					output = sel_tab.find("div#invitation-room div#invi-in ul#wrap-list");
					disp_type = 0; // As link '0' or checkbox '1'
				}else if(type == 3){ // Invitation Out
					// sel_tab.find("div#invitation-room h3 span").text(sel_grp[1][0][0]);
					output = sel_tab.find("div#invitation-room div#invi-out ul#wrap-list");
					disp_type = 0; // As link '0' or checkbox '1'
				}else if(type == 4){ // Superiors
					/* for(let i=0; i<sel_grp[0][1].length; i++){
						for(let j=0; j<mem_data[1].length; j++){
							if(sel_grp[0][1][i] == mem_data[1][j][0]){
								sel_mems[sel_mems.length] = mem_data[1][j];
							}
						}
					} */
					sel_mems = dnmc_get_mem_data(sel_grp[0][1], 1);
					sel_tab.find("div#superiors-room h3 span").text(sel_grp[1][0][0]);
					output = sel_tab.find("div#superiors-room ul#wrap-list");
					disp_type = 0; // As link '0' or checkbox '1'
				}else{
					/* for(let i=0; i<sel_grp[0][0].length; i++){
						for(let j=0; j<mem_data[1].length; j++){
							if(sel_grp[0][0][i] == mem_data[1][j][0]){
								sel_mems[sel_mems.length] = mem_data[1][j];
							}
						}
					} */
					sel_mems = dnmc_get_mem_data(sel_grp[0][0], 1);
					sel_tab.find("div#group-room h3 span").text(sel_grp[1][0][0]);
					output = sel_tab.find("div#group-room ul#wrap-list");
					disp_type = 0; // As link '0' or checkbox '1'
				}
				
				dnmc_disp_mem_data(sel_mems, [output, curr_tab], [disp_type, []]);
			}
			disp_rooms(curr_lvl_grps[sel_grp], type); // Group Members
			disp_rooms(curr_lvl_grps[sel_grp], type, 1); // Waiting Room
			disp_rooms(curr_lvl_grps[sel_grp], type, 2); // Invitations In
			disp_rooms(curr_lvl_grps[sel_grp], type, 3); // Invitations Out
			disp_rooms(curr_lvl_grps[sel_grp], type, 4); // Superiors
			
			if(curr_lvl_grps.length > 0){
				dnmc_disp_mem_data(gen_data[3][0], [sel_tab.find("div#main-room ul#wrap-list"), type], [1, []]);
				// dnmc_grpn_get_downloadedMems_data(gen_data[3][0], [sel_tab.find("div#main-room ul#wrap-list"), type], [1, []]);
				// sel_tab.find("div#main-room ul#wrap-list").html(ref_mems_struct);
			}else{
				sel_tab.find("div#main-room ul#wrap-list").empty();
			}
			
			view_tab_sel_data[2] = []; // Reset selected
			sel_tab.find("div#main-room ul#wrap-list li label input").prop("checked", "");
			gen_data[2][0][0][1] = Number(sel_tab.find("ul li a.selected").attr("id"));
			sel_tab.find("ul li a").click(function(){
				sel_tab.find("ul li a").removeClass("selected");
				$(this).addClass("selected");
				view_tab_sel_data[2] = []; // Reset selected
				sel_tab.find("div#main-room ul#wrap-list li label input").prop("checked", "");
				
				gen_data[2][0][0][1] = Number($(this).attr("id"));
				sel_state[0] = gen_data[2][0];
				disp_rooms(curr_lvl_grps[sel_state[0][0][1]], type); // Group Members
				disp_rooms(curr_lvl_grps[sel_state[0][0][1]], type, 1); // Waiting Room
				disp_rooms(curr_lvl_grps[sel_state[0][0][1]], type, 2); // Invitations
				disp_rooms(curr_lvl_grps[sel_state[0][0][1]], type, 3); // Invitations
				disp_rooms(curr_lvl_grps[sel_state[0][0][1]], type, 4); // Superiors
				// console.log(curr_lvl_grps[sel_state[0][0][1]]);
				
				return false;
			});
		}
			
		if(type == 1 && sel_tab.attr("id") == "add-lvl-grps"){
			struct += "<div>";
			struct += "<span>Description</span><span><strong>Members:</strong> Persons belonging in the group; <strong>Parents:</strong> Groups that the Group is under; <strong>Children:</strong> Groups under the Group;<span>";
			struct += "</div>";
			struct += "<ul>";
			for(let i=0; i<curr_lvl_grps.length; i++){
				struct += "<li>";
					struct += "<div>";
						struct += "<span>"+(i+1)+"</span>";
					struct += "</div>";
					struct += "<div>";
						struct += "<div><strong>"+curr_lvl_grps[i][1][0][0]+"</strong></div>";
						struct += "<div>Members: "+curr_lvl_grps[i][0][0].length+"</div>";
						struct += "<div>Parents: "+curr_lvl_grps[i][1][1][0].length+"</div>";
						
						let children = 0, nxt_lvl = (sel_state[0][0][0]+1 < gen_data[1].length) ? gen_data[1][sel_state[0][0][0]+1] : [];
						for(let j=0; j<nxt_lvl.length; j++){
							if(val_exist(curr_lvl_grps[i][1][1][1], nxt_lvl[j][1][1][0])){
								children += 1;
							}
						}
						struct += "<div>Children: "+children+"</div>";
					struct += "</div>";
				struct += "</li>";
			}
			struct += "</ul>";
			sel_tab.find("div#old-grps").html(struct);
		}
		if(type == 2 && sel_tab.attr("id") == "map-lvl-grps"){
			sel_tab.find("div#map-grps ul").css("display", "none").find("li.map-sect").empty();
			
			let map = -1, map_contents = ["<ul>", "<ul>"];
			struct = "<ul>";
			for(let i=0; i<curr_lvl_grps.length; i++){
				struct += "<li class='lvl-grps'>";
					struct += "<a id='"+i+"' href='#'>"+curr_lvl_grps[i][1][0][0]+"</a>";
				struct += "</li>";
			}
			struct += "<br style='clear: both' />";
			struct += "</ul>";
			sel_tab.find("div#old-grps").html(struct);
			
			if(sel_state[0][0][0]-1 < 0){
				map_contents[0] += "<li>";
					map_contents[0] += "<div>";
						map_contents[0] += "Previous Level";
					map_contents[0] += "</div>";
					map_contents[0] += "<strong>No previous level available.</strong>";
				map_contents[0] += "</li>";
			}else{
				curr_lvl_grps = gen_data[1][sel_state[0][0][0]-1];
				map_contents[0] += "<li>";
					map_contents[0] += gen_data[0][sel_state[0][0][0]-1][0];
				map_contents[0] += "</li>";
				map_contents[0] += "<li class='prev'>";
				for(let i=0; i<curr_lvl_grps.length; i++){
					map_contents[0] += "<a id='"+i+"' href='#'>"+curr_lvl_grps[i][1][0][0]+"</a>";
				}
				map_contents[0] += "</li>";
			}
			map_contents[0] += "<br style='clear: both' />";
			map_contents[0] += "</ul>";
			
			if(sel_state[0][0][0]+1 >= gen_data[1].length){
				map_contents[1] += "<li>";
					map_contents[1] += "<div>";
						map_contents[1] += "Next Level";
					map_contents[1] += "</div>";
					map_contents[1] += "<strong>No next level available.</strong>";
				map_contents[1] += "<li>";
			}else{
				curr_lvl_grps = gen_data[1][sel_state[0][0][0]+1];
				map_contents[1] += "<li>";
					map_contents[1] += gen_data[0][sel_state[0][0][0]+1][0];
				map_contents[1] += "</li>";
				map_contents[1] += "<li class='nxt'>";
				for(let i=0; i<curr_lvl_grps.length; i++){
					map_contents[1] += "<a id='"+i+"' href='#'>"+curr_lvl_grps[i][1][0][0]+"</a>";
				}
				map_contents[1] += "</li>";
			}
			map_contents[1] += "<br style='clear: both' />";
			map_contents[1] += "</ul>";
			
			sel_tab.find("div#old-grps ul li a").click(function(){
				if(!$(this).is(".selected")){
					sel_tab.find("div#old-grps ul li a").removeClass("selected");
					$(this).addClass("selected");
					map = $(this).attr("id");
				}else{
					$(this).removeClass("selected");
					map = -1;
				}
				
				let map_container = $(this).closest("div#map-lvl-grps").find("div#map-grps ul");
				if(map > -1){
					map_container.css("display", "block");
					map_container.find("li.map-sect").empty();
					map_container.find("li#prev-lvl").html(map_contents[0]);
					map_container.find("li#prev-lvl a").each(function(){
						if(val_exist(gen_data[1][sel_state[0][0][0]-1][$(this).attr("id")][1][1][1], gen_data[1][sel_state[0][0][0]][map][1][1][0])){
							if(!$(this).is(".selected")){
								$(this).addClass("selected");
							}
						}
					});
					
					map_container.find("li#curr-lvl span").text(gen_data[0][sel_state[0][0][0]][0]);
					map_container.find("li#curr-lvl div").text($(this).text());
					
					map_container.find("li#nxt-lvl").html(map_contents[1]);
					map_container.find("li#nxt-lvl a").each(function(){
						if(val_exist(gen_data[1][sel_state[0][0][0]][map][1][1][1], gen_data[1][sel_state[0][0][0]+1][$(this).attr("id")][1][1][0])){
							if(!$(this).is(".selected")){
								$(this).addClass("selected");
							}
						}
						
					});
					
					// $(this).closest("div#map-lvl-grps").find("div#map-grps ul").css("display", "block");
				}else{
					map_container.css("display", "none");
					map_container.find("li.map-sect").empty();
					// $(this).closest("div#map-lvl-grps").find("div#map-grps ul").css("display", "none");
				}
				
				sel_tab.find("div#map-grps ul li.map-sect a").click(function(){
					event.preventDefault();
					event.stopImmediatePropagation();
					// let curr_grp = gen_data[1][gen_data[2][0][0]], grp_index = $(this).attr("id");
					let curr_grp = gen_data[1][sel_state[0][0][0]];
					gen_data[2][0][0][1] = Number($(this).attr("id"));
					sel_state[0] = gen_data[2][0];
					
					if(!$(this).is(".selected")){
						$(this).addClass("selected");
					}else{
						$(this).removeClass("selected");
					}
					
					let mapping_action = function(lvl_i, grp_i, type=1){
						let curr_i;
						let curr_lvl_id;
						if(type == 1){
							curr_i = lvl_i-1;
							
							curr_lvl_id = gen_data[1][curr_i][grp_i][1][1][1];
							let already_exists = val_exist_2(curr_lvl_id, gen_data[1][lvl_i][map][1][1][0]);
							// If already exist, simply remove
							if(already_exists[0] == 1){
								gen_data[1][lvl_i][map][1][1][0].splice(already_exists[1], 1);
							
							// Otherwise, simply add
							}else{
								gen_data[1][lvl_i][map][1][1][0][gen_data[1][lvl_i][map][1][1][0].length] = curr_lvl_id;
							}
						}else{
							curr_i = lvl_i+1;
							
							curr_lvl_id = gen_data[1][lvl_i][map][1][1][1];
							let already_exists = val_exist_2(curr_lvl_id, gen_data[1][curr_i][grp_i][1][1][0]);
							// If already exist, simply remove
							if(already_exists[0] == 1){
								gen_data[1][curr_i][grp_i][1][1][0].splice(already_exists[1], 1);
							
							// Otherwise, simply add
							}else{
								gen_data[1][curr_i][grp_i][1][1][0][gen_data[1][curr_i][grp_i][1][1][0].length] = curr_lvl_id;
							}
						}
					}
					
					let map_type = 1;
					if($(this).closest("li").attr("class") == "nxt"){
						map_type = 2;
					}
					// mapping_action(gen_data[2][0][0], grp_index, map_type);
					mapping_action(sel_state[0][0][0], sel_state[0][0][1], map_type);
					
					return false;
				});
				
				sel_tab.find("div#map-grps ul li#curr-lvl a").click(function(event){
					event.preventDefault();
					event.stopImmediatePropagation();
					dnmc_grpn_processor([["", gen_data], 3], "dnmc_grpn_prcssor");
					
					return false;
				});
				
				return false;
			});
		}
		
		if(type == 3 && sel_tab.attr("id") == "transfer-lvl-grps"){
			let disp_lvls = function(){
				
			/* let sel_valid_grp = function(n=[0, 0]){
				if(n[0] < gen_data[1][sel_state[0][0][0]].length){
				// for(let i=0; i<gen_data[1][sel_state[0][0][0]+1].length; i++){
					if(val_exist(gen_data[1][sel_state[0][0][0]][n[0]][1][1][1], gen_data[1][sel_state[0][0][0]+1][n[1]][1][1][0])){
						// gen_data[2][0][0][0] = n[0];
						gen_data[2][0][0][1] = n[0];
						sel_state[0] = gen_data[2][0];
				console.log(n);
						// return true;
					}else{
						if(n[1]+1 < gen_data[1][sel_state[0][0][0]+1].length){
							n[1] += 1;
						}else{
							n[1] = 0;
							n[0] += 1;
						}
						return sel_valid_grp(n);
					}
				// }
				}
			}
			sel_valid_grp();
				console.log(gen_data[1]); */
				
				let curr_sel_grp = gen_data[1][sel_state[0][0][0]][sel_state[0][0][1]];
				// sel_state[2][sel_state[0][0][0]] = (sel_state[0][0][0] >= sel_state[2].length) ? 0 : sel_state[0][0][1]; // Trail or walk through clicked group on each level
				sel_state[2][sel_state[0][0][0]] = sel_state[0][0][1]; // Trail or walk through clicked group on each level
				
				struct = "";
				if(sel_state[0][0][0]-1 < 0){
					// No parent
				}else{
					struct += "<li id='' class='caption'>";
					struct += "Top level ("+gen_data[0][sel_state[0][0][0]-1][0]+"): related groups to "+gen_data[0][sel_state[0][0][0]][0]+" => <strong>"+gen_data[1][sel_state[0][0][0]][sel_state[2][sel_state[0][0][0]]][1][0][0]+"</strong>";
					struct += "</li>";
					struct += "<li id='"+(sel_state[0][0][0]-1)+"' class='lvl-grps'>";
					for(let i=0; i<gen_data[1][sel_state[0][0][0]-1].length; i++){
						if(val_exist(gen_data[1][sel_state[0][0][0]-1][i][1][1][1], curr_sel_grp[1][1][0])){
							struct += "<a class='";
							// struct += (i == sel_state[2][sel_state[0][0][0]-1]) ? "selected" : "";
							struct += "' id='"+gen_data[1][sel_state[0][0][0]-1][i][1][1][1]+"' href='#'>"+gen_data[1][sel_state[0][0][0]-1][i][1][0][0]+"</a>";
						}
					}
					struct += "</li>";
					struct += "<br style='clear: both' />";
				}
				sel_tab.find("div#one div#lvl-grps ul#lvl-grps-prev").html(struct);
				
				struct = "";
				struct += "<li id='' class='caption'>";
				struct += "Current level <strong>("+gen_data[0][sel_state[0][0][0]][0]+")</strong>: Sibling groups & <strong>"+gen_data[1][sel_state[0][0][0]][sel_state[2][sel_state[0][0][0]]][1][0][0]+"</strong>";
				struct += "</li>";
				struct += "<li id='"+sel_state[0][0][0]+"' class='lvl-grps'>";
				let prev_sel_grp = (sel_state[2][sel_state[0][0][0]-1] < 0) ? 0 : sel_state[2][sel_state[0][0][0]-1];
				for(let i=0; i<gen_data[1][sel_state[0][0][0]].length; i++){
					if(sel_state[0][0][0] == 0 || (sel_state[0][0][0]-1 >= 0 && val_exist(gen_data[1][sel_state[0][0][0]-1][prev_sel_grp][1][1][1], gen_data[1][sel_state[0][0][0]][i][1][1][0]))){
						struct += "<a class='";
						struct += (i == sel_state[0][0][1]) ? "selected" : "";
						struct += "' id='"+gen_data[1][sel_state[0][0][0]][i][1][1][1]+"' href='#'>"+gen_data[1][sel_state[0][0][0]][i][1][0][0]+"</a>";
					}
				}
				struct += "</li>";
				struct += "<br style='clear: both' />";
				sel_tab.find("div#one div#lvl-grps ul#lvl-grps-curr").html(struct);
					
				struct = "";
				if(sel_state[0][0][0]+1 >= gen_data[1].length){
					// No children
				}else{
					struct += "<li id='' class='caption'>";
					struct += "Sub level ("+gen_data[0][sel_state[0][0][0]+1][0]+"): related groups to "+gen_data[0][sel_state[0][0][0]][0]+" => <strong>"+gen_data[1][sel_state[0][0][0]][sel_state[2][sel_state[0][0][0]]][1][0][0]+"</strong>";
					struct += "</li>";
					struct += "<li id='"+(sel_state[0][0][0]+1)+"' class='lvl-grps'>";
					for(let i=0; i<gen_data[1][sel_state[0][0][0]+1].length; i++){
						if(val_exist(curr_sel_grp[1][1][1], gen_data[1][sel_state[0][0][0]+1][i][1][1][0])){
							struct += "<a class='";
							// struct += (i == sel_state[0][0][1]) ? "selected" : "";
							struct += "' id='"+gen_data[1][sel_state[0][0][0]+1][i][1][1][1]+"' href='#'>"+gen_data[1][sel_state[0][0][0]+1][i][1][0][0]+"</a>";
						}
					}
					struct += "</li>";
					struct += "<br style='clear: both' />";
				}
				sel_tab.find("div#one div#lvl-grps ul#lvl-grps-next").html(struct);
				sel_tab.find("div#one, div#two div#prep-trans, div#three").css("display", "none");
				sel_tab.find("div#three div div.side-desc, div#three div ul#wrap-list").empty();
				
				
				/* let curr_lvl_len = 0;
				sel_tab.find("div#one div#lvl-grps ul#lvl-grps-curr li.lvl-grps a").each(function(){
					curr_lvl_len += 1;
				});
				gen_data[2][0][0][1] = 0;
				if(curr_lvl_len > 0){
					let sel_grp = sel_tab.find("div#one div#lvl-grps ul#lvl-grps-curr li a.selected");
					// gen_data[2][0][0][1] = Number(sel_grp.attr("id"));
				}
				sel_state[0] = gen_data[2][0]; */
			// console.log(sel_state[0][0]);
			// console.log(curr_lvl_grps);
				
				let trans_type = sel_tab.find("div#one select").val(), sel_type = sel_tab.find("div#three"), curr_sel_lvl = [sel_state[0][0][0], sel_state[0][0][1]];
				if(curr_lvl_grps.length > 0){
					prep_sides(trans_type, sel_state[0][0][1], curr_sel_lvl, sel_type, type);
				}
				
				
			
				sel_tab.find("div#one h3").click(function(event){
					event.preventDefault();
					event.stopImmediatePropagation();
					
					if(!$(this).is(".open")){
						$(this).addClass("open").find("span").text("Collapse");
						$(this).closest("div#one").find("div#lvl-grps").stop().slideDown();
					}else{
						$(this).removeClass("open").find("span").text("Expand");
						$(this).closest("div#one").find("div#lvl-grps").stop().slideUp();
					}
				});

				sel_tab.find("div#one div#lvl-grps ul li a").click(function(){
					sel_tab.find("div#one div#lvl-grps ul#lvl-grps-curr li a").removeClass("selected");
					// $(this).addClass("selected");
					
					let lvl = Number($(this).closest("li").attr("id")), same_lvl = 0, sel_lvl = 0;
					if(sel_state[0][0][0] == lvl){ // On same level
						sel_lvl = 1; // Curr
						same_lvl = 1;
					}else{
						sel_lvl = 2; // Prev
						if(lvl > sel_state[0][0][0]){
							sel_lvl = 0; // We went to next, next becomes current & current becomes previous
						}
					}
					// sel_state[2][sel_lvl] = sel_state[0][0][1]; // Get curr grp
					gen_data[2][0][0][0] = lvl;
					gen_data[2][0][0][1] = Number($(this).attr("id"));
					sel_state[0] = gen_data[2][0];
					
					if(same_lvl == 1){
						disp_lvls();
					}else{
						dnmc_grpn_processor([["", gen_data], 0], "dnmc_grpn_prcssor");
					}
					
					return false;
				});
				
				sel_tab.find("div#one select").change(function(){
					let sel_grp = $(this).closest("div#one").find("ul#lvl-grps-curr li.lvl-grps a.selected");
					gen_data[2][0][0][1] = Number(sel_grp.attr("id"));
					sel_state[0] = gen_data[2][0];
					
					let trans_type = $(this).val(), sel_type = $(this).closest("div#transfer-lvl-grps").find("div#three"), curr_sel_lvl = [sel_state[0][0][0], sel_state[0][0][1]];
					prep_sides(trans_type, sel_state[0][0][1], curr_sel_lvl, sel_type, type);
				});
			}
			disp_lvls();
		}
	}
	
	function dnmc_req_mem_data(){
		/* var path="../logs/dynamic_grpn/data_2.json";
		$.getJSON(path, function(data){
		}); */
		
		var path="../core/ajax/async_request_5.php";
		$.get(path, {action: [""], mode: "dnmc_mem_data"}, function(data){
			mem_data[0] = data.result;
			for(let i=0; i<mem_data[0].length; i++){
				mem_data[1][mem_data[1].length] = [mem_data[0][i].id, i];
			}
		}, "json");
	}
	
	function dnmc_disp_mem_data(sel_mems, options_1, options_2=[0, []]){
		// "3","7","16","17","9","8"
		let use_data = dnmc_get_mem_data(sel_mems), structure = "";
		
		for(let i=0; i<use_data.length; i++){
			let val = use_data[i][0];
			var id = val.id;
			var age = val.age;
			var birthday = val.birthday;
			var yr = val.year;
			var YJ = val.yJoined;
			var title = val.title;
			var gender = val.gender;
			var img = val.img;
			
			var ul_list = "";
			ul_list += "<li id='"+(i+1)+"' class='one mem_row'>";
				ul_list += "<aside class='one'>";
					ul_list += "<div class='one profile att_mem_img' style='background-image: url("+img+");'>";
						if(options_2[0] == 1){
							ul_list += "<label class='checkboxLarge'>";
								// ul_list += "<input type='checkbox' value='"+id+"'";
								ul_list += "<input type='checkbox' id='"+id+"' value='"+use_data[i][1]+"'";
								// Check whether id coming has already been selected into array
								// Retain those selected already
								for(var j=0; j<options_2[1].length; j++){
									// if(id == options_2[1][j]){
									if(use_data[i][1] == options_2[1][j]){
										ul_list += " checked";
									}
								}
								ul_list += " />";
								ul_list += val.name_2;
								ul_list += "<span class='pos_norm'></span>";
								ul_list += count_down_in_month_guide(birthday);
							ul_list += "</label>";
						}else{
							ul_list += "<a class='play-loader-shorter taken' href='all_attendance_2.php?request_disp&on_id="+id+"'>";
								ul_list += val.name_2;
								ul_list += count_down_in_month_guide(birthday);
							ul_list += "</a>";
						}
					ul_list += "</div>";
					ul_list += "<div class='two att_mem_info'></div>";
				ul_list += "</aside>";
				ul_list += "<aside class='two'></aside>";
			ul_list += "<br style='clear: both;' />";
			ul_list += "</li>";
			
			structure += ul_list;
		}
		structure += "<br style='clear: both;' />";
		options_1[0].html(structure);
			
		if(options_1[1] == 0){
			sel_tab.find("div#waiting-room ul#wrap-list li input").change(function(event){
				event.preventDefault();
				event.stopImmediatePropagation();
				
				if($(this).prop("checked")){
					view_tab_sel_data[0][view_tab_sel_data[0].length] = $(this).attr("id");
				}else{
					for(let i=0; i<view_tab_sel_data[0].length; i++){
						if(view_tab_sel_data[0][i] == $(this).attr("id")){
							view_tab_sel_data[0].splice(i, 1);
						}
					}
				}
				
				sel_tab.find("div#waiting-room a").css("display", "none");
					// console.log(view_tab_sel_data[0]);
				if(view_tab_sel_data[0].length > 0){
					sel_tab.find("div#waiting-room a").css("display", "inline-block");
				}
			});
			
			sel_tab.find("div#waiting-room a#approve").click(function(event){
				event.preventDefault();
				event.stopImmediatePropagation();
				
				gen_data[3][1] = [view_tab_sel_data[0], 0];
				dnmc_grpn_processor([["", gen_data], 5], "dnmc_grpn_prcssor");
				
				return false;
			});
			
			sel_tab.find("div#main-room ul#wrap-list li label input").change(function(event){
				event.preventDefault();
				event.stopImmediatePropagation();
				
				if($(this).prop("checked")){
					// mem_data[1][mem_data[1].length] = $(this).val();
					view_tab_sel_data[2][view_tab_sel_data[2].length] = [$(this).attr("id"), $(this).val()];
				}else{
					for(let i=0; i<view_tab_sel_data[2].length; i++){
						if(view_tab_sel_data[2][i][1] == $(this).val()){
							view_tab_sel_data[2].splice(i, 1);
						}
					}
				}
				
				sel_tab.find("div#main-room div a").css("display", "none");
				if(view_tab_sel_data[2].length > 0){
					sel_tab.find("div#main-room div a").css("display", "inline-block");
				}
			});
			
			sel_tab.find("div#main-room div a").click(function(event){
				event.preventDefault();
				event.stopImmediatePropagation();
				
				let trans_data = [], sel_from = trans_data.length;
				trans_data[sel_from] = [[], []];
				let sel_to = trans_data[sel_from][1].length;
				trans_data[sel_from][1][sel_to] = [sel_state[0][0], []];
				for(let i=0; i<view_tab_sel_data[2].length; i++){
					trans_data[sel_from][1][sel_to][1][trans_data[sel_from][1][sel_to][1].length] = [view_tab_sel_data[2][i], [0]];
				}
				
				// gen_data[3][1] = mem_data[1];
				gen_data[3][1] = trans_data;
				gen_data[2][0][0] = [];
				// console.log(view_tab_sel_data[2]);
				
				view_tab_sel_data[2] = []; // Reset selected
				sel_tab.find("div#main-room div a").css("display", "none");
				sel_tab.find("div#main-room ul#wrap-list li label input").prop("checked", "");
				
				/* let sel_grp = gen_data[1][gen_data[2][0][0]][gen_data[2][0][1]];
				for(let i=0; i<gen_data[3][1].length; i++){
					gen_data[1][gen_data[2][0][0]][gen_data[2][0][1]][0][0][sel_grp[0][0].length] = gen_data[3][1][i];
				} */
				
				dnmc_grpn_processor([["", gen_data], 4], "dnmc_grpn_prcssor");
				
				return false;
			});
		}
		
		if(options_1[1] == 3){
				console.log(trans_tab_sel_data[2]);
				console.log(gen_data);
			let this_state = [trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][0][0], trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][0][0]];
			if(trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][1].length > 0){
				this_state[1] = trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][1][trans_tab_sel_data[2][0][1]][0][0];
			}
			let side_desc = [["From: <strong>"+gen_data[0][this_state[0][0]][0]+" => "+gen_data[1][this_state[0][0]][this_state[0][1]][1][0][0]+"</strong>"], ["To: <strong>"+gen_data[0][this_state[1][0]][0]+" => "+gen_data[1][this_state[1][0]][this_state[1][1]][1][0][0]+"</strong>"]], desc_elem = [sel_tab.find("div#three div#grp-from div.side-desc"), sel_tab.find("div#three div#grp-to div.side-desc")];
			desc_elem[0].html(side_desc[0]);
			desc_elem[1].html(side_desc[1]);
			
			let filter_progress = function(){
				let progress = [[], []];
				for(let i=0; i<trans_tab_sel_data[2][1].length; i++){
					let len = progress[0].length;
					
					progress[0][len] = [i, []];
					for(let j=0; j<trans_tab_sel_data[2][1][i][1].length; j++){
						if(trans_tab_sel_data[2][1][i][1][j][1].length > 0){ // Members exist each member is [k]. [k][0] = id, [k][1] = [transfer type]
							progress[0][len][1][progress[0][len][1].length] = j;
						}
					}
				}
				for(let i=0; i<progress[0].length; i++){
					if(progress[0][i][1].length > 0){
						progress[1][progress[1].length] = progress[0][i];
					}
				}
				
				return progress[1];
			}
			
			let trans_progress = function(){
				let active_prog = filter_progress(), struct = "";
				
				// for(let i=0; i<progress[1].length; i++){
				for(let i=0; i<active_prog.length; i++){
					// let from = mem_data[2][2][1][active_prog[i][0]], from_lvl = from[0][0], from_lvl_name = gen_data[0][from_lvl[0]][0], from_lvl_grp = gen_data[1][from_lvl[0]][from_lvl[1]][1][0][0], from_cap = "<span id='"+(i+1)+"' class='"+(j+1)+"' class='"+(from[0][1] == 1 ? "open" : "")+"'>From: <strong>"+from_lvl_name+" => "+from_lvl_grp+"</strong></span>";
					let from = trans_tab_sel_data[2][1][active_prog[i][0]], from_lvl = from[0][0], from_lvl_name = gen_data[0][from_lvl[0]][0], from_lvl_grp = gen_data[1][from_lvl[0]][from_lvl[1]][1][0][0], from_cap = "<span id='"+(i+1)+"' class='"+(from[0][1] == 1 ? "open" : "")+"'>From: <strong>"+from_lvl_name+" => "+from_lvl_grp+"</strong></span>";
					
					struct += "<div class='each-trans'>";
						// struct += "<div id='"+progress[1][i][0]+"' class='from-cap lvl'>"+from+"<a class='clear-trans' href='#'>X</a></div>";
						struct += "<div id='"+active_prog[i][0]+"' class='from-cap lvl'>"+from_cap+"<a class='clear-trans' href='#'>X</a></div>";
						struct += "<ul id='"+(i+1)+"' class='from-body'>";
						// for(let j=0; j<progress[1][i][1].length; j++){
						for(let j=0; j<active_prog[i][1].length; j++){
							// let to_lvl = mem_data[2][2][1][progress[1][i][0]][1][progress[1][i][1][j]];
							let to_lvl = from[1][active_prog[i][1][j]], to_lvl_name = gen_data[0][to_lvl[0][0][0]][0], to_lvl_grp = gen_data[1][to_lvl[0][0][0]][to_lvl[0][0][1]][1][0][0], to_cap = "<span id='"+(j+1)+"' class='"+(to_lvl[0][1] == 1 ? "open" : "")+"'>To: <strong>"+to_lvl_name+" => "+to_lvl_grp+"</strong></span>";
							
							struct += "<li class='to-wrapper'>"
								// struct += "<div id='"+progress[1][i][1][j]+"' class='to-cap lvl'>"+to+"<a class='clear-trans' href='#'>X</a></div>";
								struct += "<div id='"+active_prog[i][1][j]+"' class='to-cap lvl'>"+to_cap+"<a class='clear-trans' href='#'>X</a></div>";
								struct += "<ul id='"+(j+1)+"' class='wrap-list'>";
								for(let k=0; k<to_lvl[1].length; k++){
									let this_mem_data = dnmc_get_mem_data([to_lvl[1][k][0]])[0];
									struct += "<li id='"+this_mem_data.id+"' class='one mem_row'>";
										struct += "<aside class='one'>";
											struct += "<div class='one profile mem_img' style='background-image: url("+this_mem_data.img+");'>";
												struct += "<a class='play-loader-shorter taken' href='all_attendance_2.php?request_disp&on_id="+this_mem_data.id+"'>";
													struct += this_mem_data.name_2;
													struct += count_down_in_month_guide(this_mem_data.birthday);
												struct += "</a>";
											struct += "</div>";
											struct += "<div class='two mem_info'>";
												struct += "<div class='mem-opts'>";
													struct += "<span class='opts'>"+to_lvl[1][k][1][0]+"</span>";
												struct += "</div>";
												struct += "<a href='#' class='clear-mem'>X</a>";
											struct += "</div>";
										struct += "</aside>";
										struct += "<aside class='two'></aside>";
									struct += "</li>";
								}
								struct += "<br style='clear: both;' />";
								struct += "</ul>";
							struct += "</li>";
						}
						struct += "</ul>";
					struct += "</div>";
				}
				sel_tab.find("div#two div#disp-info div#trans-progress").html(struct);
				
				sel_tab.find("div#two div#disp-info div#trans-progress, div#two div#disp-info a#save-trans").css("display", "none");
				// if(progress[1].length > 0){
				if(active_prog.length > 0){
					sel_tab.find("div#two div#disp-info div#trans-progress, div#two div#disp-info a#save-trans").css("display", "block");
				}
				
				sel_tab.find("div#two div#disp-info div#trans-progress div.each-trans div.from-cap span, div#two div#disp-info div#trans-progress div.each-trans ul.from-body li div.to-cap span").click(function(event){
					event.preventDefault();
					event.stopImmediatePropagation();
					
					let par = $(this).closest("div.lvl"), clicked_to = $(this).attr("id");
					if(par.hasClass("from-cap")){
						let from = par.attr("id");
						/* if(mem_data[2][2][1][from][0][1] == 1){
							$(this).removeClass("open");
							mem_data[2][2][1][from][0][1] = 0;
							// $(this).closest("div.each-trans").find("ul.from-body:nth-child("+$(this).attr("id")+")").stop().slideUp();
							$(this).closest("div.each-trans").find("ul.from-body").each(function(){
								if($(this).attr("id") == clicked_to){
									$(this).stop().slideUp();
								}
							});
						}else{
							$(this).addClass("open");
							mem_data[2][2][1][from][0][1] = 1;
							// $(this).closest("div.each-trans").find("ul.from-body:nth-child("+$(this).attr("id")+")").stop().slideDown();
							$(this).closest("div.each-trans").find("ul.from-body").each(function(){
								if($(this).attr("id") == clicked_to){
									$(this).stop().slideDown();
								}
							});
						} */
						
						if(trans_tab_sel_data[2][1][from][0][1] == 1){
							$(this).removeClass("open");
							trans_tab_sel_data[2][1][from][0][1] = 0;
							$(this).closest("div.each-trans").find("ul.from-body").stop().slideUp();
						}else{
							$(this).addClass("open");
							trans_tab_sel_data[2][1][from][1][to][0][1] = 1;
							$(this).closest("div.each-trans").find("ul.from-body").stop().slideDown();
						}
					}
					
					if(par.hasClass("to-cap")){
						let from = $(this).closest("div.each-trans").find("div.from-cap").attr("id"), to = par.attr("id");
						/* if(mem_data[2][2][1][from][1][to][0][1] == 1){
							$(this).removeClass("open");
							// $(this).closest("ul.from-body").find("li ul.wrap-list:nth-of-type("+$(this).attr("id")+")").stop().slideUp();
							$(this).closest("ul.from-body").find("li ul.wrap-list").each(function(){
								if($(this).attr("id") == clicked_to){
									mem_data[2][2][1][from][1][to][0][1] = 0;
									$(this).stop().slideUp();
								}
							});
						}else{
							$(this).addClass("open");
							mem_data[2][2][1][from][1][to][0][1] = 1;
							// $(this).closest("ul.from-body").find("li ul.wrap-list:nth-of-type("+$(this).attr("id")+")").stop().slideDown();
							$(this).closest("ul.from-body").find("li ul.wrap-list").each(function(){
								// console.log(clicked_to+", "+$(this).attr("id"));
								if($(this).attr("id") == clicked_to){
									$(this).stop().slideDown();
								}
							});
						} */
						
						// $(this).closest("li.to-wrapper").find("ul.wrap-list").each(function(){
						// });
						if(trans_tab_sel_data[2][1][from][1][to][0][1] == 1){
							$(this).removeClass("open");
							trans_tab_sel_data[2][1][from][1][to][0][1] = 0;
							$(this).closest("li.to-wrapper").find("ul.wrap-list").stop().slideUp();
						}else{
							$(this).addClass("open");
							trans_tab_sel_data[2][1][from][1][to][0][1] = 1;
							$(this).closest("li.to-wrapper").find("ul.wrap-list").stop().slideDown();
						}
					}
				});
				
				sel_tab.find("div#two div#disp-info div#trans-progress div.each-trans a.clear-trans").click(function(){
					let par = $(this).closest("div.lvl");
					trans_tab_sel_data[2][0][0] = Number(trans_tab_sel_data[2][0][0]);
					trans_tab_sel_data[2][0][1] = Number(trans_tab_sel_data[2][0][1]);
					if(par.hasClass("from-cap")){
						let from = par.attr("id");
						trans_tab_sel_data[2][1].splice(from, 1);
						if(trans_tab_sel_data[2][0][0] >= from && trans_tab_sel_data[2][0][0]-1 >= 0){ // Shift down because it is now 1 less
							trans_tab_sel_data[2][0][0] -= 1;
							trans_tab_sel_data[2][0][1] = 0;
						}
					}
					if(par.hasClass("to-cap")){
						let from = $(this).closest("div.each-trans").find("div.from-cap").attr("id"), to = par.attr("id");
						trans_tab_sel_data[2][1][from][1].splice(to, 1);
						if(trans_tab_sel_data[2][0][1] >= to && trans_tab_sel_data[2][0][1]-1 >= 0){ // Shift down because it is now 1 less
							trans_tab_sel_data[2][0][1] -= 1;
						}
					}
					
					sel_tab.find("div#one div#trans-type select option:eq(0)").prop("selected", true);
					let trans_type = sel_tab.find("div#one select").val(), sel_type = sel_tab.find("div#three"), curr_sel_lvl = [sel_state[0][0][0], sel_state[0][0][1]];
					trans_progress();
					prep_sides(trans_type, sel_state[0][0][1], curr_sel_lvl, sel_type, options_1[1]);
					
					return false;
				});
				
				sel_tab.find("div#two div#disp-info div#trans-progress div.each-trans ul.from-body li ul.wrap-list li.mem_row aside.one div.two a.clear-mem").click(function(){
					let from_wrapper = $(this).closest("div.each-trans"), to_wrapper = $(this).closest("li.to-wrapper");
					// let from = par.find("div.from-cap").attr("id"), to = par.find('ul.from-body li div.to-cap').attr("id"), mem_id = Number($(this).closest("li.mem_row").attr("id"))-1;
					let from = from_wrapper.find("div.from-cap").attr("id"), to = to_wrapper.find('div.to-cap').attr("id"), mem_id = Number($(this).closest("li.mem_row").attr("id"));
					for(let i=0; i<trans_tab_sel_data[2][1][from][1][to][1].length; i++){
						if(trans_tab_sel_data[2][1][from][1][to][1][i][0] == mem_id){
							trans_tab_sel_data[2][1][from][1][to][1].splice(i, 1);
						}
					}
					// mem_data[2][2][1][from][1][to][1].splice(mem_id, 1);
					
					let trans_type = sel_tab.find("div#one select").val(), sel_type = sel_tab.find("div#three"), curr_sel_lvl = [sel_state[0][0][0], sel_state[0][0][1]];
					trans_progress();
					prep_sides(trans_type, sel_state[0][0][1], curr_sel_lvl, sel_type, options_1[1]);
					
					return false;
				});
				
				sel_tab.find("div#two div#disp-info a#save-trans").click(function(event){
					event.preventDefault();
					event.stopImmediatePropagation();
					
					let active_prog = filter_progress(), active_data = [];
					// console.log(active_prog);
					for(let i=0; i<active_prog.length; i++){
						let from = trans_tab_sel_data[2][1][active_prog[i][0]];
						active_data[i] = [from[0][0], []];
						for(let j=0; j<active_prog[i][1].length; j++){
							active_data[i][1][j] = [from[1][active_prog[i][1][j]][0][0], []];
							for(let k=0; k<from[1][active_prog[i][1][j]][1].length; k++){
								active_data[i][1][j][1][active_data[i][1][j][1].length] = from[1][active_prog[i][1][j]][1][k];
							}
						}
					}
					// console.log(active_data);
					gen_data[4] = active_data;
					gen_data[2][0][0] = [0, 0];
					// mem_data[2][2][1] = [];
					mem_data = [[], [], [[], [0, []], [[0, 0], []]]];
					trans_progress();
					sel_tab.find("div#one div#trans-type select option:eq(0)").prop("selected", true);
					dnmc_grpn_processor([["", gen_data], 4], "dnmc_grpn_prcssor");
				});
			}
			// trans_progress();
			
			let inspect_mems = function(data){
				let structure = "";
				$.each(dnmc_get_mem_data(data[1]), function(key, val){
					structure += "<li id='"+(key+1)+"' class='one mem_row'>";
						structure += "<aside class='one'>";
							structure += "<div class='one profile mem_img' style='background-image: url("+val.img+");'>";
								structure += "<a class='play-loader-shorter taken' href='all_attendance_2.php?request_disp&on_id="+val.id+"'>";
									structure += val.name_2;
									structure += count_down_in_month_guide(val.birthday);
								structure += "</a>";
							structure += "</div>";
							structure += "<div class='two mem_info'></div>";
						structure += "</aside>";
						structure += "<aside class='two'></aside>";
					structure += "</li>";
				});
				structure += "<br style='clear: both;' />";
				let prefix = (data[1].length > 1) ? "These members" : "This member";
				sel_tab.find("div#two div#prep-trans div#trans-type-opt span").text(prefix+" should be found");
				sel_tab.find("div#two div#prep-trans ul#wrap-list").html(structure);
				
				// if(sel_side_data.length > 0){
				if(data[1].length > 0){
					sel_tab.find("div#two div#prep-trans").css("display", "block");
					
					let sel_opt = sel_tab.find("div#two div#prep-trans div#trans-type input[type=radio]:checked");
					sel_tab.find("div#two div#prep-trans div#trans-type-opt strong").text(sel_opt.closest("label").find("span").text());
				}else{
					sel_tab.find("div#two div#prep-trans").css("display", "none");
				}
			}
			inspect_mems(trans_tab_sel_data[1]);
			
			sel_tab.find("div#three div#grp-from ul li input").change(function(event){
				event.preventDefault();
				event.stopImmediatePropagation();
				
				let from = trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]], to = [];
				if(from[1].length > 0){
					to = from[1][trans_tab_sel_data[2][0][1]];
				}
				if($(this).prop("checked")){
					if(from[1].length == 0 || arr_equal(from[0][0], to[0][0])){ // If no transfer made at all & From cannot be same as To
						sel_tab.find("div#three div#grp-from ul li input").prop("checked", "");
					}else{
						// trans_tab_sel_data[1][1][trans_tab_sel_data[1][1].length] = $(this).val();
						trans_tab_sel_data[1][1][trans_tab_sel_data[1][1].length] = $(this).attr("id");
					}
				}else{
					if(trans_tab_sel_data[1][0] == 1){ // We're taking options before commit
						for(let i=0; i<trans_tab_sel_data[1][1].length; i++){
							// if(trans_tab_sel_data[1][1][i] == $(this).val()){
							if(trans_tab_sel_data[1][1][i] == $(this).attr("id")){
								trans_tab_sel_data[1][1].splice(i, 1);
							}
						}
					}else{ // We've transferred
						for(let i=0; i<from[1][trans_tab_sel_data[2][0][1]][1].length; i++){
							// if(from[1][mem_data[2][1][0][1]][1][i] == $(this).val()){
							if(from[1][trans_tab_sel_data[2][0][1]][1][i][0] == $(this).attr("id")){
								trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][1][trans_tab_sel_data[2][0][1]][1].splice(i, 1);
							}
						}
						
						let trans_type = sel_tab.find("div#one select").val(), sel_type = sel_tab.find("div#three"), curr_sel_lvl = [sel_state[0][0][0], sel_state[0][0][1]];
						prep_sides(trans_type, sel_state[0][0][1], curr_sel_lvl, sel_type, options_1[1]);
					}
				}
				
				if(trans_tab_sel_data[1][1].length > 0){
					if(trans_tab_sel_data[1][0] == 0){
						trans_tab_sel_data[1][0] = 1; // We should come here just once.
					}
				}else{
					trans_tab_sel_data[1][0] = 0;
				}
				
				inspect_mems(trans_tab_sel_data[1]);
			});
			
			sel_tab.find("div#two div#prep-trans div#trans-type input[type=radio]").change(function(){
				sel_tab.find("div#two div#prep-trans div#trans-type-opt strong").text($(this).closest("label").find("span").text());
			});
			
			sel_tab.find("div#two div#prep-trans a#commit").click(function(event){
				event.preventDefault();
				event.stopImmediatePropagation();
				
				let actions = [sel_tab.find("div#two div#prep-trans div#trans-type input[type=radio]:checked").val()], from = trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]], to = from[1][trans_tab_sel_data[2][0][1]];
				for(let i=0; i<trans_tab_sel_data[1][1].length; i++){
					trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][1][trans_tab_sel_data[2][0][1]][1][from[1][trans_tab_sel_data[2][0][1]][1].length] = [trans_tab_sel_data[1][1][i], actions];
				}
				sel_tab.find("div#two div#prep-trans").css("display", "none");
				
				trans_tab_sel_data[1][0] = 0;
				trans_tab_sel_data[1][1] = [];
				let trans_type = sel_tab.find("div#one select").val(), sel_type = sel_tab.find("div#three"), curr_sel_lvl = [sel_state[0][0][0], sel_state[0][0][1]];
				trans_progress();
				prep_sides(trans_type, sel_state[0][0][1], curr_sel_lvl, sel_type, options_1[1]);
				
				return false;
			});
		}
	}

	function dnmc_grpn_get_downloadedMems_data(sel_mems, options_1, options_2=[0, []]){
		var path="../logs/mems_list/0_members.json";
		$.getJSON(path, function(data){
			//message_div(1);
			mem_data[0] = data;
			
			let structure = "";
			$.each(dnmc_get_mem_data(sel_mems), function(key, val){
				var id = val.id;
				var age = val.age;
				var birthday = val.birthday;
				var yr = val.year;
				var YJ = val.yJoined;
				var title = val.title;
				var gender = val.gender;
				var img = val.img;
				
				var ul_list = "";
				
				ul_list += "<li id='"+(key+1)+"' class='one mem_row'>";
					ul_list += "<aside class='one'>";
						ul_list += "<div class='one profile att_mem_img' style='background-image: url("+img+");'>";
							if(options_2[0] == 1){
								ul_list += "<label class='checkboxLarge'>";
									ul_list += "<input type='checkbox' value='"+id+"'";
									// Check whether id coming has already been selected into array
									// Retain those selected already
									for(var i=0; i<options_2[1].length; i++){
										if(val.id == options_2[1][i]){
											ul_list += " checked";
										}
									}
									ul_list += " />";
									ul_list += val.name_2;
									ul_list += "<span class='pos_norm'></span>";
									ul_list += count_down_in_month_guide(birthday);
								ul_list += "</label>";
							}else{
								ul_list += "<a class='play-loader-shorter taken' href='all_attendance_2.php?request_disp&on_id="+id+"'>";
									ul_list += val.name_2;
									ul_list += count_down_in_month_guide(birthday);
								ul_list += "</a>";
							}
						ul_list += "</div>";
						ul_list += "<div class='two att_mem_info'></div>";
					ul_list += "</aside>";
					ul_list += "<aside class='two'></aside>";
				ul_list += "<br style='clear: both;' />";
				ul_list += "</li>";
				
				structure += ul_list;
			});
			structure += "<br style='clear: both;' />";
			options_1[0].html(structure);
				
			if(options_1[1] == 0){
				sel_tab.find("div#main-room ul#wrap-list li label input").change(function(){
					if($(this).prop("checked")){
						mem_data[1][mem_data[1].length] = $(this).val();
					}else{
						for(let i=0; i<mem_data[1].length; i++){
							if(mem_data[1][i] == $(this).val()){
								mem_data[1].splice(i, 1);
							}
						}
					}
					
					sel_tab.find("div#main-room div a").css("display", "none");
					if(mem_data[1].length > 0){
						sel_tab.find("div#main-room div a").css("display", "inline-block");
					}
				});
				
				sel_tab.find("div#main-room div a").click(function(){
					gen_data[3][1] = mem_data[1];
					gen_data[2][1][0][0] = gen_data[2][0][0][0];
					gen_data[2][1][0][1] = gen_data[2][0][0][1];
					gen_data[2][0][0] = [];
					
					mem_data[1] = []; // Reset selected
					sel_tab.find("div#main-room ul#wrap-list li label input").prop("checked", "");
					
					/* let sel_grp = gen_data[1][gen_data[2][0][0]][gen_data[2][0][1]];
					for(let i=0; i<gen_data[3][1].length; i++){
						gen_data[1][gen_data[2][0][0]][gen_data[2][0][1]][0][0][sel_grp[0][0].length] = gen_data[3][1][i];
					} */
					
					dnmc_grpn_processor([["", gen_data], 4], "dnmc_grpn_prcssor");
					
					return false;
				});
			}
			
			if(options_1[1] == 3){
				let sel_side = sel_tab.find("div#one select").val();
				// let this_state = [mem_data[2][2][1][mem_data[2][2][0][0]][0], mem_data[2][2][1][mem_data[2][2][0][0]][0]];
				let this_state = [trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][0][0], trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][0][0]];
				if(trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][1].length > 0){
					// this_state[1] = mem_data[2][2][1][mem_data[2][2][0][0]][1][mem_data[2][2][0][1]][0];
					this_state[1] = trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][1][trans_tab_sel_data[2][0][1]][0][0];
				}
				let side_desc = [["From: <strong>"+gen_data[0][this_state[0][0]][0]+" => "+gen_data[1][this_state[0][0]][this_state[0][1]][1][0][0]+"</strong>"], ["To: <strong>"+gen_data[0][this_state[1][0]][0]+" => "+gen_data[1][this_state[1][0]][this_state[1][1]][1][0][0]+"</strong>"]], desc_elem = [sel_tab.find("div#three div#grp-from div.side-desc"), sel_tab.find("div#three div#grp-to div.side-desc")];
				desc_elem[0].html(side_desc[0]);
				desc_elem[1].html(side_desc[1]);
				
				let filter_progress = function(){
					let progress = [[], []];
					for(let i=0; i<trans_tab_sel_data[2][1].length; i++){
						let len = progress[0].length;
						
						progress[0][len] = [i, []];
						for(let j=0; j<trans_tab_sel_data[2][1][i][1].length; j++){
							if(trans_tab_sel_data[2][1][i][1][j][1].length > 0){ // Members exist each member is [k]. [k][0] = id, [k][1] = [transfer type]
								progress[0][len][1][progress[0][len][1].length] = j;
							}
						}
					}
					for(let i=0; i<progress[0].length; i++){
						if(progress[0][i][1].length > 0){
							progress[1][progress[1].length] = progress[0][i];
						}
					}
					
					return progress[1];
				}
				
				let trans_progress = function(){
					// let struct = "", progress = [[], []];
					let struct = "";
					/* for(let i=0; i<mem_data[2][2][1].length; i++){
						let len = progress[0].length;
						
						progress[0][len] = [i, []];
						for(let j=0; j<mem_data[2][2][1][i][1].length; j++){
							if(mem_data[2][2][1][i][1][j][1].length > 0){ // Members exist each member is [k]. [k][0] = id, [k][1] = [transfer type]
								progress[0][len][1][progress[0][len][1].length] = j;
							}
						}
					}
					for(let i=0; i<progress[0].length; i++){
						if(progress[0][i][1].length > 0){
							progress[1][progress[1].length] = progress[0][i];
						}
					} */
					let active_prog = filter_progress();
					
					// for(let i=0; i<progress[1].length; i++){
					for(let i=0; i<active_prog.length; i++){
						// let from = mem_data[2][2][1][active_prog[i][0]], from_lvl = from[0][0], from_lvl_name = gen_data[0][from_lvl[0]][0], from_lvl_grp = gen_data[1][from_lvl[0]][from_lvl[1]][1][0][0], from_cap = "<span id='"+(i+1)+"' class='"+(j+1)+"' class='"+(from[0][1] == 1 ? "open" : "")+"'>From: <strong>"+from_lvl_name+" => "+from_lvl_grp+"</strong></span>";
						let from = trans_tab_sel_data[2][1][active_prog[i][0]], from_lvl = from[0][0], from_lvl_name = gen_data[0][from_lvl[0]][0], from_lvl_grp = gen_data[1][from_lvl[0]][from_lvl[1]][1][0][0], from_cap = "<span id='"+(i+1)+"' class='"+(from[0][1] == 1 ? "open" : "")+"'>From: <strong>"+from_lvl_name+" => "+from_lvl_grp+"</strong></span>";
						
						struct += "<div class='each-trans'>";
							// struct += "<div id='"+progress[1][i][0]+"' class='from-cap lvl'>"+from+"<a class='clear-trans' href='#'>X</a></div>";
							struct += "<div id='"+active_prog[i][0]+"' class='from-cap lvl'>"+from_cap+"<a class='clear-trans' href='#'>X</a></div>";
							struct += "<ul id='"+(i+1)+"' class='from-body'>";
							// for(let j=0; j<progress[1][i][1].length; j++){
							for(let j=0; j<active_prog[i][1].length; j++){
								// let to_lvl = mem_data[2][2][1][progress[1][i][0]][1][progress[1][i][1][j]];
								let to_lvl = from[1][active_prog[i][1][j]], to_lvl_name = gen_data[0][to_lvl[0][0][0]][0], to_lvl_grp = gen_data[1][to_lvl[0][0][0]][to_lvl[0][0][1]][1][0][0], to_cap = "<span id='"+(j+1)+"' class='"+(to_lvl[0][1] == 1 ? "open" : "")+"'>To: <strong>"+to_lvl_name+" => "+to_lvl_grp+"</strong></span>";
								
								struct += "<li class='to-wrapper'>"
									// struct += "<div id='"+progress[1][i][1][j]+"' class='to-cap lvl'>"+to+"<a class='clear-trans' href='#'>X</a></div>";
									struct += "<div id='"+active_prog[i][1][j]+"' class='to-cap lvl'>"+to_cap+"<a class='clear-trans' href='#'>X</a></div>";
									struct += "<ul id='"+(j+1)+"' class='wrap-list'>";
									for(let k=0; k<to_lvl[1].length; k++){
										let this_mem_data = dnmc_get_mem_data([to_lvl[1][k][0]])[0];
										struct += "<li id='"+this_mem_data.id+"' class='one mem_row'>";
											struct += "<aside class='one'>";
												struct += "<div class='one profile mem_img' style='background-image: url("+this_mem_data.img+");'>";
													struct += "<a class='play-loader-shorter taken' href='all_attendance_2.php?request_disp&on_id="+this_mem_data.id+"'>";
														struct += this_mem_data.name_2;
														struct += count_down_in_month_guide(this_mem_data.birthday);
													struct += "</a>";
												struct += "</div>";
												struct += "<div class='two mem_info'>";
													struct += "<div class='mem-opts'>";
														struct += "<span class='opts'>"+to_lvl[1][k][1][0]+"</span>";
													struct += "</div>";
													struct += "<a href='#' class='clear-mem'>X</a>";
												struct += "</div>";
											struct += "</aside>";
											struct += "<aside class='two'></aside>";
										struct += "</li>";
									}
									struct += "<br style='clear: both;' />";
									struct += "</ul>";
								struct += "</li>";
							}
							struct += "</ul>";
						struct += "</div>";
					}
					sel_tab.find("div#two div#disp-info div#trans-progress").html(struct);
					
					sel_tab.find("div#two div#disp-info div#trans-progress, div#two div#disp-info a#save-trans").css("display", "none");
					// if(progress[1].length > 0){
					if(active_prog.length > 0){
						sel_tab.find("div#two div#disp-info div#trans-progress, div#two div#disp-info a#save-trans").css("display", "block");
					}
					
					sel_tab.find("div#two div#disp-info div#trans-progress div.each-trans div.from-cap span, div#two div#disp-info div#trans-progress div.each-trans ul.from-body li div.to-cap span").click(function(event){
						event.preventDefault();
						event.stopImmediatePropagation();
						
						let par = $(this).closest("div.lvl"), clicked_to = $(this).attr("id");
						if(par.hasClass("from-cap")){
							let from = par.attr("id");
							/* if(mem_data[2][2][1][from][0][1] == 1){
								$(this).removeClass("open");
								mem_data[2][2][1][from][0][1] = 0;
								// $(this).closest("div.each-trans").find("ul.from-body:nth-child("+$(this).attr("id")+")").stop().slideUp();
								$(this).closest("div.each-trans").find("ul.from-body").each(function(){
									if($(this).attr("id") == clicked_to){
										$(this).stop().slideUp();
									}
								});
							}else{
								$(this).addClass("open");
								mem_data[2][2][1][from][0][1] = 1;
								// $(this).closest("div.each-trans").find("ul.from-body:nth-child("+$(this).attr("id")+")").stop().slideDown();
								$(this).closest("div.each-trans").find("ul.from-body").each(function(){
									if($(this).attr("id") == clicked_to){
										$(this).stop().slideDown();
									}
								});
							} */
							
							if(trans_tab_sel_data[2][1][from][0][1] == 1){
								$(this).removeClass("open");
								trans_tab_sel_data[2][1][from][0][1] = 0;
								$(this).closest("div.each-trans").find("ul.from-body").stop().slideUp();
							}else{
								$(this).addClass("open");
								trans_tab_sel_data[2][1][from][1][to][0][1] = 1;
								$(this).closest("div.each-trans").find("ul.from-body").stop().slideDown();
							}
						}
						
						if(par.hasClass("to-cap")){
							let from = $(this).closest("div.each-trans").find("div.from-cap").attr("id"), to = par.attr("id");
							/* if(mem_data[2][2][1][from][1][to][0][1] == 1){
								$(this).removeClass("open");
								// $(this).closest("ul.from-body").find("li ul.wrap-list:nth-of-type("+$(this).attr("id")+")").stop().slideUp();
								$(this).closest("ul.from-body").find("li ul.wrap-list").each(function(){
									if($(this).attr("id") == clicked_to){
										mem_data[2][2][1][from][1][to][0][1] = 0;
										$(this).stop().slideUp();
									}
								});
							}else{
								$(this).addClass("open");
								mem_data[2][2][1][from][1][to][0][1] = 1;
								// $(this).closest("ul.from-body").find("li ul.wrap-list:nth-of-type("+$(this).attr("id")+")").stop().slideDown();
								$(this).closest("ul.from-body").find("li ul.wrap-list").each(function(){
									// console.log(clicked_to+", "+$(this).attr("id"));
									if($(this).attr("id") == clicked_to){
										$(this).stop().slideDown();
									}
								});
							} */
							
							// $(this).closest("li.to-wrapper").find("ul.wrap-list").each(function(){
							// });
							if(trans_tab_sel_data[2][1][from][1][to][0][1] == 1){
								$(this).removeClass("open");
								trans_tab_sel_data[2][1][from][1][to][0][1] = 0;
								$(this).closest("li.to-wrapper").find("ul.wrap-list").stop().slideUp();
							}else{
								$(this).addClass("open");
								trans_tab_sel_data[2][1][from][1][to][0][1] = 1;
								$(this).closest("li.to-wrapper").find("ul.wrap-list").stop().slideDown();
							}
						}
					});
					
					sel_tab.find("div#two div#disp-info div#trans-progress div.each-trans a.clear-trans").click(function(){
						let par = $(this).closest("div.lvl");
						trans_tab_sel_data[2][0][0] = Number(trans_tab_sel_data[2][0][0]);
						trans_tab_sel_data[2][0][1] = Number(trans_tab_sel_data[2][0][1]);
						if(par.hasClass("from-cap")){
							let from = par.attr("id");
							trans_tab_sel_data[2][1].splice(from, 1);
							if(trans_tab_sel_data[2][0][0] >= from && trans_tab_sel_data[2][0][0]-1 >= 0){ // Shift down because it is now 1 less
								trans_tab_sel_data[2][0][0] -= 1;
								trans_tab_sel_data[2][0][1] = 0;
							}
						}
						if(par.hasClass("to-cap")){
							let from = $(this).closest("div.each-trans").find("div.from-cap").attr("id"), to = par.attr("id");
							trans_tab_sel_data[2][1][from][1].splice(to, 1);
							if(trans_tab_sel_data[2][0][1] >= to && trans_tab_sel_data[2][0][1]-1 >= 0){ // Shift down because it is now 1 less
								trans_tab_sel_data[2][0][1] -= 1;
							}
						}
						
						sel_tab.find("div#one div#trans-type select option:eq(0)").prop("selected", true);
						let trans_type = sel_tab.find("div#one select").val(), sel_type = sel_tab.find("div#three"), curr_sel_lvl = [sel_state[0][0][0], sel_state[0][0][1]];
						trans_progress();
						prep_sides(trans_type, sel_state[0][0][1], curr_sel_lvl, sel_type, options_1[1]);
						
						return false;
					});
					
					sel_tab.find("div#two div#disp-info div#trans-progress div.each-trans ul.from-body li ul.wrap-list li.mem_row aside.one div.two a.clear-mem").click(function(){
						let from_wrapper = $(this).closest("div.each-trans"), to_wrapper = $(this).closest("li.to-wrapper");
						// let from = par.find("div.from-cap").attr("id"), to = par.find('ul.from-body li div.to-cap').attr("id"), mem_id = Number($(this).closest("li.mem_row").attr("id"))-1;
						let from = from_wrapper.find("div.from-cap").attr("id"), to = to_wrapper.find('div.to-cap').attr("id"), mem_id = Number($(this).closest("li.mem_row").attr("id"));
						for(let i=0; i<trans_tab_sel_data[2][1][from][1][to][1].length; i++){
							if(trans_tab_sel_data[2][1][from][1][to][1][i][0] == mem_id){
								trans_tab_sel_data[2][1][from][1][to][1].splice(i, 1);
							}
						}
						// mem_data[2][2][1][from][1][to][1].splice(mem_id, 1);
						
						let trans_type = sel_tab.find("div#one select").val(), sel_type = sel_tab.find("div#three"), curr_sel_lvl = [sel_state[0][0][0], sel_state[0][0][1]];
						trans_progress();
						prep_sides(trans_type, sel_state[0][0][1], curr_sel_lvl, sel_type, options_1[1]);
						
						return false;
					});
					
					sel_tab.find("div#two div#disp-info a#save-trans").click(function(event){
						event.preventDefault();
						event.stopImmediatePropagation();
						
						let active_prog = filter_progress(), active_data = [];
						// console.log(active_prog);
						for(let i=0; i<active_prog.length; i++){
							let from = trans_tab_sel_data[2][1][active_prog[i][0]];
							active_data[i] = [from[0][0], []];
							for(let j=0; j<active_prog[i][1].length; j++){
								active_data[i][1][j] = [from[1][active_prog[i][1][j]][0][0], []];
								for(let k=0; k<from[1][active_prog[i][1][j]][1].length; k++){
									active_data[i][1][j][1][active_data[i][1][j][1].length] = from[1][active_prog[i][1][j]][1][k];
								}
							}
						}
						// console.log(active_data);
						gen_data[4] = active_data;
						gen_data[2][0][0] = [0, 0];
						// mem_data[2][2][1] = [];
						mem_data = [[], [], [[], [0, []], [[0, 0], []]]];
						trans_progress();
						sel_tab.find("div#one div#trans-type select option:eq(0)").prop("selected", true);
						dnmc_grpn_processor([["", gen_data], 4], "dnmc_grpn_prcssor");
					});
				}
				// trans_progress();
				
				let inspect_mems = function(data){
					let structure = "";
					$.each(dnmc_get_mem_data(data[1]), function(key, val){
						structure += "<li id='"+(key+1)+"' class='one mem_row'>";
							structure += "<aside class='one'>";
								structure += "<div class='one profile mem_img' style='background-image: url("+val.img+");'>";
									structure += "<a class='play-loader-shorter taken' href='all_attendance_2.php?request_disp&on_id="+val.id+"'>";
										structure += val.name_2;
										structure += count_down_in_month_guide(val.birthday);
									structure += "</a>";
								structure += "</div>";
								structure += "<div class='two mem_info'></div>";
							structure += "</aside>";
							structure += "<aside class='two'></aside>";
						structure += "</li>";
					});
					structure += "<br style='clear: both;' />";
					let prefix = (data[1].length > 1) ? "These members" : "This member";
					sel_tab.find("div#two div#prep-trans div#trans-type-opt span").text(prefix+" should be found");
					sel_tab.find("div#two div#prep-trans ul#wrap-list").html(structure);
					
					// if(sel_side_data.length > 0){
					if(data[1].length > 0){
						sel_tab.find("div#two div#prep-trans").css("display", "block");
						
						let sel_opt = sel_tab.find("div#two div#prep-trans div#trans-type input[type=radio]:checked");
						sel_tab.find("div#two div#prep-trans div#trans-type-opt strong").text(sel_opt.closest("label").find("span").text());
					}else{
						sel_tab.find("div#two div#prep-trans").css("display", "none");
					}
				}
				inspect_mems(trans_tab_sel_data[1]);
				
				sel_tab.find("div#three div#grp-from ul li input").change(function(event){
					event.preventDefault();
					event.stopImmediatePropagation();
					
					let from = trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]], to = [];
					if(from[1].length > 0){
						to = from[1][trans_tab_sel_data[2][0][1]];
					}
					if($(this).prop("checked")){
						if(from[1].length == 0 || arr_equal(from[0][0], to[0][0])){ // If no transfer made at all & From cannot be same as To
							sel_tab.find("div#three div#grp-from ul li input").prop("checked", "");
						}else{
							trans_tab_sel_data[1][1][trans_tab_sel_data[1][1].length] = $(this).val();
						}
					}else{
						if(trans_tab_sel_data[1][0] == 1){ // We're taking options before send
							for(let i=0; i<trans_tab_sel_data[1][1].length; i++){
								if(trans_tab_sel_data[1][1][i] == $(this).val()){
									trans_tab_sel_data[1][1].splice(i, 1);
								}
							}
						}else{ // We've transferred
							for(let i=0; i<from[1][trans_tab_sel_data[2][0][1]][1].length; i++){
								// if(from[1][mem_data[2][1][0][1]][1][i] == $(this).val()){
								if(from[1][trans_tab_sel_data[2][0][1]][1][i][0] == $(this).val()){
									trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][1][trans_tab_sel_data[2][0][1]][1].splice(i, 1);
								}
							}
							
							/* let sel_side_data = mem_data[2][2][1][mem_data[2][2][0][0]][1][mem_data[2][2][0][1]][1], get_mems = [];
							for(let i=0; i<sel_side_data.length; i++){
								get_mems[get_mems.length] = sel_side_data[i][0]; // [1] is actions to take on the member
							}
							dnmc_grpn_get_downloadedMems_data(get_mems, [sel_tab.find("div#three div#grp-to ul#wrap-list"), options_1[1]]); */
							let trans_type = sel_tab.find("div#one select").val(), sel_type = sel_tab.find("div#three"), curr_sel_lvl = [sel_state[0][0][0], sel_state[0][0][1]];
							prep_sides(trans_type, sel_state[0][0][1], curr_sel_lvl, sel_type, options_1[1]);
						}
					}
					
					if(trans_tab_sel_data[1][1].length > 0){
						if(trans_tab_sel_data[1][0] == 0){
							trans_tab_sel_data[1][0] = 1; // We should come here just once.
						}
					}else{
						trans_tab_sel_data[1][0] = 0;
					}
					
					inspect_mems(trans_tab_sel_data[1]);
				});
				
				sel_tab.find("div#two div#prep-trans div#trans-type input[type=radio]").change(function(){
					sel_tab.find("div#two div#prep-trans div#trans-type-opt strong").text($(this).closest("label").find("span").text());
				});
				
				sel_tab.find("div#two div#prep-trans a#commit").click(function(event){
					event.preventDefault();
					event.stopImmediatePropagation();
					
					let actions = [sel_tab.find("div#two div#prep-trans div#trans-type input[type=radio]:checked").val()], from = trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]], to = from[1][trans_tab_sel_data[2][0][1]];
					for(let i=0; i<trans_tab_sel_data[1][1].length; i++){
						trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][1][trans_tab_sel_data[2][0][1]][1][from[1][trans_tab_sel_data[2][0][1]][1].length] = [trans_tab_sel_data[1][1][i], actions];
					}
					sel_tab.find("div#two div#prep-trans").css("display", "none");
					
					trans_tab_sel_data[1][0] = 0;
					trans_tab_sel_data[1][1] = [];
					/* let sel_side_data = mem_data[2][2][1][mem_data[2][2][0][0]][1][mem_data[2][2][0][1]][1], get_mems = [];
					for(let i=0; i<sel_side_data.length; i++){
						get_mems[get_mems.length] = sel_side_data[i][0]; // [1] is actions to take on the member
					}
					dnmc_grpn_get_downloadedMems_data(get_mems, [sel_tab.find("div#three div#grp-to ul#wrap-list"), options_1[1]]); */
					let trans_type = sel_tab.find("div#one select").val(), sel_type = sel_tab.find("div#three"), curr_sel_lvl = [sel_state[0][0][0], sel_state[0][0][1]];
					trans_progress();
					prep_sides(trans_type, sel_state[0][0][1], curr_sel_lvl, sel_type, options_1[1]);
					
					return false;
				});
			}
		});
	}
	
	function dnmc_get_mem_data(data, type=0){
		var this_data = [];
		/* for(var i=0; i<data.length; i++){
			for(var j=0; j<mem_data[0][0].length; j++){
				if(data[i] == mem_data[0][0][j].id){
					this_data[i] = mem_data[0][0][j];
				}
			}
		} */
		
		if(type == 1){ // Get index
			for(let i=0; i<data.length; i++){
				for(let j=0; j<mem_data[1].length; j++){
					if(data[i] == mem_data[1][j][0]){
						this_data[this_data.length] = mem_data[1][j];
					}
				}
			}
		}else{ // Get data
			for(var i=0; i<data.length; i++){
				// this_data[i] = mem_data[0][0][data[i]];
				if(mem_data[0][data[i][1]].id == data[i][0]){
					this_data[i] = [mem_data[0][data[i][1]], data[i][1]];
				}else{
					caution[caution.length] = "Some members data was not available..";
				}
			}
		}
		return this_data;
	}
	
	function arr_equal(arr_1, arr_2, n=0){
		if(arr_1.length != arr_2.length)
			return false;
		
		if(n < arr_1.length){
			if(arr_1[n] != arr_2[n]){
				return false;
			}else{
				return arr_equal(arr_1, arr_2, n+=1);
			}
		}else{
			return true;
		}
	}
			
	function prep_sides(trans_type, sel_grp, curr_sel_lvl, sel_type, type){
		if(trans_type == 1 && trans_tab_sel_data[2][1].length > 0 || trans_type == 0){
			let sel_path=[[0, 0], [0, 0]];
			sel_tab.find("div#one, div#three").css("display", "block");
			sel_tab.find("div#three div#grp-from div.side-desc, div#three div#grp-from ul#wrap-list, div#three div#grp-to div.side-desc, div#three div#grp-to ul#wrap-list").empty();
			
			if(trans_type == 0){ // From
				// mem_data[2][0] = grp_mems;
				trans_tab_sel_data[0] = gen_data[1][sel_state[0][0][0]][sel_grp]; // Here for the From
				// sel_type_data = mem_data[2][0][0][0];
				for(let i=0; i<trans_tab_sel_data[2][1].length; i++){
					// if(arr_equal(curr_sel_lvl, mem_data[2][2][1][i][0])){
					if(arr_equal(curr_sel_lvl, trans_tab_sel_data[2][1][i][0][0])){
						sel_path[0][0] = 1;
						sel_path[0][1] = i;
					}
				}
				if(sel_path[0][0] == 0){ // Isn't taken already
					sel_path[0][1] = trans_tab_sel_data[2][1].length;
					// trans_tab_sel_data[2][1][sel_path[0][1]] = [[curr_sel_lvl, 1], []];
					trans_tab_sel_data[2][1][sel_path[0][1]] = [[curr_sel_lvl, [gen_data[0][curr_sel_lvl[0]], gen_data[1][curr_sel_lvl[0]][curr_sel_lvl[1]]], 1], []];
				}
				trans_tab_sel_data[2][0][0] = sel_path[0][1]; // Selected From
			}else{ // To
				sel_path[0][1] = trans_tab_sel_data[2][0][0];
				let sel_to = trans_tab_sel_data[2][1][sel_path[0][1]][1];
				for(let i=0; i<sel_to.length; i++){
					// if(arr_equal(curr_sel_lvl, sel_to[i][0])){
					if(arr_equal(curr_sel_lvl, sel_to[i][0][0])){
						sel_path[1][0] = 1;
						sel_path[1][1] = i;
					}
				}
				if(sel_path[1][0] == 0){ // Isn't taken already
					sel_path[1][1] = sel_to.length;
					// trans_tab_sel_data[2][1][sel_path[0][1]][1][sel_path[1][1]] = [[curr_sel_lvl, 1], []];
					trans_tab_sel_data[2][1][sel_path[0][1]][1][sel_path[1][1]] = [[curr_sel_lvl, [gen_data[0][curr_sel_lvl[0]], gen_data[1][curr_sel_lvl[0]][curr_sel_lvl[1]]], 1], []];
				}
				trans_tab_sel_data[2][0][1] = sel_path[1][1]; // Selected To
			}
			
			// sel_tab.find("div#three div#grp-to ul#wrap-list").empty();
			let sel_side_data = trans_tab_sel_data[2][1][trans_tab_sel_data[2][0][0]][1], to_mems_data = [], get_mems = [[], [[], []]];
			// Display into To
			if(sel_side_data.length > 0 && sel_side_data[trans_tab_sel_data[2][0][1]][1].length){
				to_mems_data = sel_side_data[trans_tab_sel_data[2][0][1]][1];
				for(let i=0; i<to_mems_data.length; i++){
					get_mems[0][get_mems[0].length] = to_mems_data[i][0]; // [1] is actions to take on the member
				}
				// dnmc_grpn_get_downloadedMems_data(get_mems[0], [sel_type.find("div#grp-to ul#wrap-list"), type]);
				dnmc_disp_mem_data(get_mems[0], [sel_type.find("div#grp-to ul#wrap-list"), type]);
			}
			for(let i=0; i<trans_tab_sel_data[2][1][sel_path[0][1]][1].length; i++){
				// if(!arr_equal(curr_sel_lvl, mem_data[2][2][1][sel_path[0][1]][1][i][0])){ // To data cannot be on the same as selected level
				if(!arr_equal(curr_sel_lvl, trans_tab_sel_data[2][1][sel_path[0][1]][1][i][0][0])){ // To data cannot be on the same as selected level
					for(let j=0; j<trans_tab_sel_data[2][1][sel_path[0][1]][1][i][1].length; j++){
						if(trans_tab_sel_data[2][1][sel_path[0][1]][1][i][1][j][1][0] > 0){ // If transfer type not 0 'where member can be present everywhere'
							get_mems[1][0][get_mems[1][0].length] = trans_tab_sel_data[2][1][sel_path[0][1]][1][i][1][j][0];
							// get_mems[1][0][get_mems[1][0].length] = mem_data[2][2][1][sel_path[0][1]][1][i][1][j][0][0][0];
						}
					}
				}
			}
			for(let i=0; i<trans_tab_sel_data[0][0][0].length; i++){
				if(!val_exist(trans_tab_sel_data[0][0][0][i], get_mems[1][0])){ // Net-out already taken members
					get_mems[1][1][get_mems[1][1].length] = trans_tab_sel_data[0][0][0][i];
				}
			}
			// console.log("Look at this..."+trans_type);
			if(get_mems[1][1].length > 0){
				// Display into From
				let stage_data = (trans_tab_sel_data[1][0] == 1) ? trans_tab_sel_data[1][1] : get_mems[0];
				get_mems[1][1] = dnmc_get_mem_data(get_mems[1][1], 1);
				stage_data = dnmc_get_mem_data(stage_data, 1);
				// dnmc_grpn_get_downloadedMems_data(get_mems[1][1], [sel_type.find("div#grp-from ul#wrap-list"), type], [1, stage_data]);
				dnmc_disp_mem_data(get_mems[1][1], [sel_type.find("div#grp-from ul#wrap-list"), type], [1, stage_data]);
			}
		}
	}
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	
});