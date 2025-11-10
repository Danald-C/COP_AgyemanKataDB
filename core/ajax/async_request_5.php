<?php
	require_once("../all_includes.php");
	require_once("mixed_obj_funcs.php");
?>
<?php
	$action = $_REQUEST['action'];
	$mode = $_REQUEST['mode'];
	
	//$action = array(0, array("David", "Sarfroh", "Danquah", 68684635, "fgsrhjygw", 1));
	//$action = array(array(24), 22, 0);
	//$action = array("13","15","16","17","24","31","33","35","39","40","41","45","46","47","59","60","61","62","63","65","66","69","72","74","77","80","82","87","93","94","95","96","100","102","107","108","116","118","123","124","126","129","130","131","137","144","145","148","152","153","160","164","171","173","174","175","177","178","184","185","188","190","191","194","195","198","211","222","224","227","239","251","254","263");
	
	// $action = array(array("",array("0",array("1",array("")))),"0");
	// $action = array(array("Headquarters",array("0",array("1",array("")))),"2");
	// $action = array(array("Haatso",array("1",array("1",array("0")))),"2");
	// $action = array(array("Ayebi",array("3",array("0",array("0","0")))),"2");
	
	// $action = array(array("",array("2",array("0","1"))),"0");
	// $action = array(array("National",array("0","0")),"1");
	// $action = array(array("Worldwide",array("0",array("0","1"))),"2");
	
	// $action = array(array("",array(array(""),array(""),array(array(array("0","0"),array("0","0")),array(array("0","0"),array("0","0"))),array(array(""),array("")),array(""))),"0");
	// $action = array(array("",array(array(array("National","2023-08-20","1"),array("Area","2023-08-20","2"),array("District","2023-08-20","3")),array(array(array(array(""),array("Worldwide",array(array(""),"1"))),array(array(""),array("Headquarters",array(array(""),"0")))),array(array(array(""),array("Haatso",array(array("0"),"0")))),array(array(array(""),array("Kwabenya",array(array("0"),"0"))))),array("1",array("3","1")))),"3");
	// $action = array(array("",array(array(array("National","2023-08-20","1"),array("Area","2023-08-20","2")),array(array(array(array(array(""),array(""),array(array(""),array(""))),array(array("Worldwide","2023-08-23"),array(array(""),"1",array("")))),array(array(array(""),array(""),array(array(""),array(""))),array(array("Headquarters","2023-08-23"),array(array(""),"0",array(""))))),array(array(array(array(""),array(""),array(array(""),array(""))),array(array("Haatso","2023-08-23"),array(array("0"),"0",array("")))),array(array(array(""),array(""),array(array(""),array(""))),array(array("Nsawam","2023-08-23"),array(array("0"),"1",array("")))))),array(array(array(""),array("2","1")),array(array("0","1"),array("0","0"))),array(array("2","3","7","8","9","10","15","16","17","18","19","20","21","22","23","24","25","26","27","28","29"),array("3","7","16","17","8","9")))),"4");
	// $action = [["",[[["National","2023-08-20","1"],["Area","2023-08-20","2"],["District","2023-08-20","3"]],[[[[[""],[""],[[""],[""]]],[["Headquarters","2023-08-23"],[[""],"0",[""]]]],[[[""],[""],[[""],[""]]],[["Worldwide","2023-08-23"],[[""],"1",[""]]]]],[[[[""],[""],[[""],[""]]],[["Haatso","2023-08-23"],[["0"],"0",[""]]]],[[[""],[""],[[""],[""]]],[["Nsawam","2023-08-23"],[["0","1"],"1",[""]]]]],[[[[""],[""],[[""],[""]]],[["Kwabenya","2023-08-23"],[["0"],"0",[""]]]],[[["7","17","21","23"],[""],[["3","16","9","8"],[""]]],[["Dobro","2023-08-23"],[["1"],"1",[""]]]],[[[""],[""],[[""],[""]]],[["Atomic Hills","2023-08-23"],[[""],"2",[""]]]]]],[[["0","0"],["3","1"]],[["0","0"],["0","0"]]],[[["2","0"],["10","5"],["15","6"],["18","9"],["19","10"],["20","11"],["22","13"],["24","15"],["25","16"],["26","17"],["27","18"],["28","19"],["29","20"]],[[["2","1"],[[["1","1"],[[["23","14"],["2"]]]],[["0","0"],[[["17","8"],["1"]],[["7","2"],["1"]]]]]]]]]],"4"];
	// $action = [["",[[["National","2023-08-20","1"],["Area","2023-08-20","2"]],[[[[[""],[""],[["7","3"],[""]]],[["Headquarters","2023-08-23"],[[""],"0",[""]]]],[[[""],[""],[[""],[""]]],[["Worldwide","2023-08-23"],[[""],"1",[""]]]]],[[[[""],[""],[[""],[""]]],[["Haatso","2023-08-23"],[["0"],"0",[""]]]],[[[""],[""],[["23"],[""]]],[["Nsawam","2023-08-23"],[["0","1"],"1",[""]]]]]],[[["0","0"],["2","1"]],[["0","0"],["0","0"]]],[[["2","0"],["9","4"],["10","5"],["15","6"],["16","7"],["17","8"],["22","13"],["24","15"],["25","16"],["26","17"],["27","18"],["28","19"],["29","20"]],[["1"],"0"]]]],"5"];
	// $action = array();
	// $mode = "dnmc_grpn_prcssor";
	
	/* $action = '';
	$action = str_replace("[", "array(", $action);
	$action = str_replace("]", ")", $action);
	echo $action; */
	
	$mems;
	
	if(isset($mode)){
		if($mode == "turn_off"){
			deactivate($action); // A set of IDs
			$return_mode = "";
		}
		if($mode == "turn_on"){
			activate($action); // A set of IDs
			$return_mode = "";
		}
		if($mode == "remove"){
			remove($action); // A set of IDs
			$return_mode = "";
		}
		if($mode == "mem_grp_status"){
			add_to_group($action);
			$return_mode = "";
		}
		if($mode == "update_mem"){
			update_mem_rec($action);
			$return_mode = "";
		}
		if($mode == "tmp_mems"){
			tmp_members($action);
			$return_mode = "tmp_mems";
		}
		if($mode == "grp_lvl_prcssor"){
			group_level_processor($action);
			$return_mode = "grp_lvl_prcssor";
		}
		if($mode == "dnmc_grpn_prcssor"){
			dynamic_grpn($action);
			$return_mode = "dnmc_grpn_prcssor";
		}
		if($mode == "dnmc_mem_data"){
			get_mem_data();
			$return_mode = "dnmc_mem_data";
		}
	}
	
	function deactivate($ids){
		global $new_member;
		global $new_session;
		global $misceObjs;
		global $mems;
		
		$thisMem = $new_member->find_by_id($new_session->user_id, "id");
		
		deactuvate_by_memberID_2($ids, 0); // Take care of the files
		
		$num = count($ids);
		foreach($ids as $id){
			$mem_rec = $new_member->find_by_id($id, "id");			
			
			$mem_rec->status = 0;
			$mem_rec->deregister_date = strftime("%Y-%m-%d", $misceObjs->nowDt_InUnixTS(time()));
			
			$mem_rec->update("id", false);
			if($mem_rec::$mysql_call){
				$result = true;
			}else{
				$result = false;
			}
		}
		
		saveMember_list_data(false); // Download all member data
		saveMember_list_data(true); // Download all member data
		offedMember_list_data(false);
		offedMember_list_data(true);
		
		$suffix = ($num == 1) ? "1 account" : $num." accounts";
		
		if($result){
			$mess = successANDfailed_messages("Your request was successfull.", "");
			
			// ***	KEEPING LOG	***	//
			$logM = "deactivated {$suffix}";
			$content = $thisMem->full_name_1()." {$logM} on ";
			$history = $misceObjs->save_userHistory($content, $thisMem->id);
		}else{
			$mess = successANDfailed_messages("", "Your request has failed.");
		}
			
		$new_session->message($mess);
		$mems = $result;
	}
	
	function activate($ids){
		global $new_session;
		global $new_member;
		global $misceObjs;
		global $mems;
		
		deactuvate_by_memberID_2($ids, 1); // Take care of the files
		
		$num = count($ids);
		$progress = array();
		foreach($ids as $id){
			$change = $new_member->find_by_id($id, "id");
			$change->registered_by = $new_session->user_id;
			$change->register_date = strftime("%Y-%m-%d", $misceObjs->nowDt_InUnixTS(time()));
			$change->status = 1;
			$change->update("id", false);
			
			if($change::$mysql_call){
				$progress[] = 1;
			}else{
				$progress[] = 0;
			}
		}
		
		saveMember_list_data(false); // Download all member data
		saveMember_list_data(true); // Download all member data
		offedMember_list_data(false);
		offedMember_list_data(true);
		
		$suffix = ($num == 1) ? "1 account" : $num." accounts";
		if(!$misceObjs->val_exist(0, $progress)){
			$misceObjs->combine_messages(successANDfailed_messages($suffix." ".($num == 1 ? "has" : "have")." now been activated.", ""));
			$misceObjs->combine_messages(successANDfailed_messages("You can visit the members page to make necessary changes to members account.", ""));
			$mess = $misceObjs->combine_all_messages;
		}else{
			$mess = successANDfailed_messages("", "This process was not successful. Something must have gone wrong!");
		}
		$new_session->message($mess);
		
		// ***	KEEPING LOG	***	//
		$thisMem = $new_member->find_by_id($new_session->user_id, "id");
		$content = $thisMem->full_name_1()." activated ".$suffix." on ";
		$history = $misceObjs->save_userHistory($content, $thisMem->id);
		$mems = true;
	}
	
	function remove($ids){
		global $database;
		global $img_parent;
		global $new_member;
		global $new_img;
		global $new_rank_hldr;
		global $new_relationship;
		global $new_session;
		global $misceObjs;
		global $mems;
		
		remove_by_memberID_2($ids, 0); // Take care of the files
		
		$thisMem = $new_member->find_by_id($new_session->user_id, "id");
		$success = array();
		
		$num = count($ids);
		foreach($ids as $id){
			//echo $id;
			$img_rec = $new_img->find_by_id($id, "member_id");
			
			$group_tables = group_tables();
			$results = remove_by_memberID($group_tables[1], $id, array());
			if($misceObjs->val_exist(1, $results)){
				$success[] = 1;
			}
			if($misceObjs->val_exist(0, $results)){
				$success[] = 0;
			}
			
			$new_rank_hldr->delete($id, "member_id", true, false);
			
			$table_array = array("profile_images", "users");
			$img_parent->remove_image("member_id", $img_rec, true);
			//if($storeImg_obj::$mysql_call){
				$results = remove_by_memberID($table_array, $id, array());
				if($misceObjs->val_exist(1, $results)){
					$success[] = 1;
				}
				if($misceObjs->val_exist(0, $results)){
					$success[] = 0;
				}
			//}
			
			$rel = $new_relationship->checkRelation_onBothFields($id);
			if(count($rel[1]) >= 1){
				foreach($rel[1] as $table_id){
					$new_relationship->delete($table_id, "id", false, false);
				}
				if($new_relationship::$mysql_call){
					$success[] = 1;
				}else{
					$success[] = 0;
				}
			}
			
			user_backup($id, "", "", "remove");
		
			// Clear corresponding notes
			removeFileName_byID_1(1, $id);
			
			$new_img->delete($id, "member_id", false, false);
			$new_member->delete($id, "id", false, false);
			if($new_member::$mysql_call){
				$success[] = 1;
			}else{
				$success[] = 0;
			}
		}
		
		saveMember_list_data(false); // Download all member data
		saveMember_list_data(true); // Download all member data
		
		offedMember_list_data(false);
		offedMember_list_data(true);
		
		$suffix = ($num == 1) ? "1 account" : $num." accounts";
		$quant = ($num == 1) ? "was" : "were";
				
		$comp = ($misceObjs->val_exist(1, $success)) ? true : false;
		$incomp = ($misceObjs->val_exist(0, $success)) ? true : false;
		
		if($comp && $incomp){
			$misceObjs->combine_messages(successANDfailed_messages("", "A particular action did not complete."));
			$misceObjs->combine_messages(successANDfailed_messages("{$suffix} {$quant} successfully removed and cannot be traced.", ""));
			$result = true;
		}
		if($incomp && !$comp){
			$misceObjs->combine_messages(successANDfailed_messages("", "Removing {$suffix} went wrong. This process was not successful."));
			$result = true;
		}
		if(!$incomp && $comp){
			$misceObjs->combine_messages(successANDfailed_messages("{$suffix} {$quant} successfully removed and cannot be traced.", ""));
			$result = false;
		}
		
		if($result){
			// ***	KEEPING LOG	***	//
			$logM = "removed {$suffix}";
			$content = $thisMem->full_name_1().$logM." on ";
			$history = $misceObjs->save_userHistory($content, $thisMem->id);
		}
			
		$new_session->message($misceObjs->combine_all_messages);
		$mems = $result;
	}
	
	function add_to_group($action){
		global $database;
		global $new_member;
		global $new_group_labels;
		global $new_group_names;
		global $misceObjs;
		global $mems;
		
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		
		$grp = member_groupInfo($action[1]);
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		$congreg_arr_1 = array($grp->id, $grp->created_on, $grp_name);
		$thisCongreg_1 = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr_1);
		
		$this_label = $new_group_labels->find_by_id($grp->label_id, "id");
		$grp_children = children_tables($grp->label_id);
		
		if($action[2] == 0){
			$filtered_ids = array();
			for($i=0; $i<count($action[0]); $i++){
				if(!$misceObjs->val_exist($action[0][$i], $thisCongreg_1[0][0])){
					$filtered_ids[] = $action[0][$i];
				}else{
					$top_index = $misceObjs->valIn_arr;
					// Already exists
					if($thisCongreg_1[0][1][$top_index] == 0){
						if($this_label->strict_mode == 1){
							remove_by_memberID($grp_children[1], $action[0][$i], array());
							
							foreach($grp_children[0] as $grp_id){
								$child_grp = member_groupInfo($grp_id);
								$child_grp_name = $misceObjs->group_table_names($child_grp->id, $child_grp->name);
								
								$congreg_arr_2 = array($child_grp->id, $child_grp->created_on, $child_grp_name);
								$thisCongreg_2 = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr_2);
								if($misceObjs->val_exist($action[0][$i], $thisCongreg_2[0][0])){
									$sub_index = $misceObjs->valIn_arr;
									$thisCongreg_2[0][1][$sub_index] = 0;
									$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg_2), $congreg_arr_2);
									$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
								}
							}
						}
						
						$thisCongreg_1[0][1][$top_index] = 1;
						
						$sql = " insert into ".$grp_name." (id, member_id)";
						$sql .= " values('', '".$action[0][$i]."') ";
						$database->all_Queries($sql);
						
						$mem_rec = $new_member->find_by_id($action[0][$i], "id");
						$mem_rec->groups = 1;
						$mem_rec->update("id", false);
					}
					
					$sql = " select * from ".$grp_name;
					$query = $database->all_Queries($sql);
					$existing_rec = array();
					while($rec = $database->get_selectedResults($query)){
						if($rec['member_id'] == $action[0][$i]){
							$existing_rec[] = $rec['member_id'];
						}
					}
					
					$sql = " insert into ".$grp_name." (id, member_id)";
					$sql .= " values('', '".$action[0][$i]."') ";
					if(count($existing_rec) == 0){
						$database->all_Queries($sql);
					}
					
					$mem_rec = $new_member->find_by_id($action[0][$i], "id");
					$mem_rec->groups = 1;
					$mem_rec->update("id", false);
				}
			}
			// Does not exist, add new
			for($i=0; $i<count($filtered_ids); $i++){
				if($this_label->strict_mode == 1){
					remove_by_memberID($grp_children[1], $action[0][$i], array());
					
					foreach($grp_children[0] as $grp_id){
						$child_grp = member_groupInfo($grp_id);
						$child_grp_name = $misceObjs->group_table_names($child_grp->id, $child_grp->name);
						
						$congreg_arr_2 = array($child_grp->id, $child_grp->created_on, $child_grp_name);
						$thisCongreg_2 = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr_2);
						if($misceObjs->val_exist($filtered_ids[$i], $thisCongreg_2[0][0])){
							$sub_index = $misceObjs->valIn_arr;
							$thisCongreg_2[0][1][$sub_index] = 0;
							$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg_2), $congreg_arr_2);
							$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
						}
					}
				}
				
				$thisCongreg_1[0][0][] = $filtered_ids[$i];
				$thisCongreg_1[0][1][] = 1;
				$thisCongreg_1[0][2][] = array(array(1, date("Y-m-d"), 0));
				
				$sql = " insert into ".$grp_name." (id, member_id)";
				$sql .= " values('', '".$filtered_ids[$i]."') ";
				$database->all_Queries($sql);
						
				$mem_rec = $new_member->find_by_id($filtered_ids[$i], "id");
				$mem_rec->groups = 1;
				$mem_rec->update("id", false);
			}
			$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg_1), $congreg_arr_1);
			$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
			//print_r($filtered_ids);
			
			// New members that do not reflect in old att. reg., fix.
			remove_by_memberID_2($filtered_ids, 1);
		}
		if($action[2] == 1){
			$mem_grp_status = array();
			for($i=0; $i<count($action[0]); $i++){
				$mem_id = $action[0][$i];
				if($misceObjs->val_exist($mem_id, $thisCongreg_1[0][0])){
					$thisCongreg_1[0][1][$misceObjs->valIn_arr] = 0;
					
					$sql = " delete from ".$grp_name;
					$sql .= " where member_id=".$action[0][$i]." limit 1 ";
					$database->all_Queries($sql);
					
					$all_grps = group_tables();
					for($j=0; $j<count($all_grps[1]); $j++){
						$this_grp_name = $all_grps[1][$j];
						
						$sql = " select * from ".$this_grp_name;
						$sql .= " where member_id=".$mem_id." ";
						$query = $database->all_Queries($sql);
						
						$num = $database->get_numOFrows($query);
						if($num > 0){
							$mem_grp_status[] = 1;
						}else{
							$mem_grp_status[] = 0;
						}
					}
					// Before turning member's group status off, first make sure they
					// don't exist in any group.
					if(!$misceObjs->val_exist(1, $mem_grp_status)){
						$mem_rec = $new_member->find_by_id($mem_id, "id");
						$mem_rec->groups = 0;
						$mem_rec->update("id", false);
					}
				}
			}
			$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg_1), $congreg_arr_1);
			$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
		}
		
		saveMember_list_data(false); // Download all member data
		saveMember_list_data(true); // Download all member data
		offedMember_list_data(false);
		offedMember_list_data(true);
		
		//print_r($thisCongreg[0]);
		//print_r($filtered_ids);
		//$mems = array($get_root, $id_set);
	}
	
	function update_mem_rec($action){
		global $new_member;
		global $mems;
		
		$mem_rec = $new_member->find_by_id($action[0], "id");
		for($i=0; $i<count($action[1]); $i++){
			if($action[1][$i][0] == "contact_number"){
				$action[1][$i][1] = str_replace(" ", "", $action[1][$i][1]);
				$mem_rec->{$action[1][$i][0]} = preg_replace('/-+/', '', $action[1][$i][1]);
			}else{
				$mem_rec->{$action[1][$i][0]} = $action[1][$i][1];
			}
		}
		$mem_rec->update("id", false);
		
		//$mems = $action[1];
	}
	
	function tmp_members($data){
		global $database;
		global $new_session;
		global $misceObjs;
		global $mems;
		
		$tmp_mems_file = array("attendance", "tmp_members.json");
		$tmp_mems = $misceObjs->openJSON_file("", $tmp_mems_file, true);
		
		if($data[0] == 1){
			$date = date("Y-m-d");
			//$date = "2020-05-07";
			$date_str = $misceObjs->dateTo_string($date)[0];
			$tmp_mems_arr = array(0, $date, "0_members");
			if(!$misceObjs->getJSON_assocContent($tmp_mems, array(3, ""), $tmp_mems_arr, false)){
				$tmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(1, array()), $tmp_mems_arr, false);
			}
			
			$thisTmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(2, ""), $tmp_mems_arr, false);
			//$arr = array(array($data[1][0], $data[1][1], $data[1][2]), array($data[1][3], $data[1][4], $data[1][5], array($date, $date_str)), $data[1][6][0], count($thisTmp_mems)+1);
			$arr = array(array($data[1][0], $data[1][1], $data[1][2]), array($data[1][3], $data[1][4], $data[1][5], array($date, $date_str)), $data[1][6][0], 0);
			//$thisTmp_mems[] = $arr;
			array_unshift($thisTmp_mems, $arr);
			for($i=0; $i<count($thisTmp_mems); $i++){
				$thisTmp_mems[$i][3] = $i+1;
			}
			$tmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(1, $thisTmp_mems), $tmp_mems_arr, false);
			$tmp_mems = $misceObjs->openJSON_file($tmp_mems, $tmp_mems_file, false);
		}
		if($data[0] == 2){
			$date = $data[1][6][2];
			$tmp_mems_arr = array(0, $date, "0_members");
			if($misceObjs->getJSON_assocContent($tmp_mems, array(3, ""), $tmp_mems_arr, false)){
				$thisTmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(2, ""), $tmp_mems_arr, false);
				
				for($i=0; $i<count($thisTmp_mems); $i++){
					if($thisTmp_mems[$i][3] == $data[1][6][1]){
						$thisTmp_mems[$i][0][0] = $data[1][0];
						$thisTmp_mems[$i][0][1] = $data[1][1];
						$thisTmp_mems[$i][0][2] = $data[1][2];
						$thisTmp_mems[$i][1][0] = $data[1][3];
						$thisTmp_mems[$i][1][1] = $data[1][4];
						$thisTmp_mems[$i][1][2] = $data[1][5];
						break;
					}
				}
				$tmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(1, $thisTmp_mems), $tmp_mems_arr, false);
				$tmp_mems = $misceObjs->openJSON_file($tmp_mems, $tmp_mems_file, false);
			}
		}
		
		if($data[0] == 3){
			for($i=0; $i<count($data[1]); $i++){
				$date = $data[1][$i][0];
				$tmp_mems_arr = array(0, $date, "0_members");
				
				if($misceObjs->getJSON_assocContent($tmp_mems, array(3, ""), $tmp_mems_arr, false)){
					$thisTmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(2, ""), $tmp_mems_arr, false);
					
					for($j=0; $j<count($thisTmp_mems); $j++){
						if($thisTmp_mems[$j][3] == $data[1][$i][1]){
							array_splice($thisTmp_mems, $j, 1);
						}
					}
					
				}
				$tmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(1, $thisTmp_mems), $tmp_mems_arr, false);
			}
			$tmp_mems = $misceObjs->openJSON_file($tmp_mems, $tmp_mems_file, false);
			
			for($i=0; $i<count($data[1]); $i++){
				$date = $data[1][$i][0];
				$tmp_mems_arr = array(0, $date, "0_members");
				
				if($misceObjs->getJSON_assocContent($tmp_mems, array(3, ""), $tmp_mems_arr, false)){
					$thisTmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(2, ""), $tmp_mems_arr, false);
					
					if(count($thisTmp_mems) > 0){
						for($j=0; $j<count($thisTmp_mems); $j++){
							$thisTmp_mems[$j][3] = $j+1;
						}
					}
				}
				$tmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(1, $thisTmp_mems), $tmp_mems_arr, false);
			}
			$tmp_mems = $misceObjs->openJSON_file($tmp_mems, $tmp_mems_file, false);
		}
		
		if($data[0] == 4){
			$date = $data[1][0];
			$tmp_mems_arr = array(0, $date, "0_members");
			
			if($misceObjs->getJSON_assocContent($tmp_mems, array(3, ""), $tmp_mems_arr, false)){
				$thisTmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(2, ""), $tmp_mems_arr, false);
				
				for($j=0; $j<count($thisTmp_mems); $j++){
					if($thisTmp_mems[$j][3] == $data[1][1]){
						$reg_date = strftime("%Y-%m-%d", strtotime($thisTmp_mems[$j][1][3][0]));
						$mem_rec = array(array("firstname"=>$thisTmp_mems[$j][0][0], "othernames"=>$thisTmp_mems[$j][0][1], "lastname"=>$thisTmp_mems[$j][0][2], "gender"=>$thisTmp_mems[$j][1][0], "contact_number"=>$thisTmp_mems[$j][1][1], "register_date"=>$reg_date, "registered_by"=>$thisTmp_mems[$j][2]), array($thisTmp_mems[$j][1][2]));
						mem_data_processor_json($mem_rec);
						tmp_members(array(3, array(array($date, $data[1][1]))));
						
						$tmp_mems = $misceObjs->openJSON_file("", $tmp_mems_file, true);
					}
				}
				$new_session->unset_All_data();
			}
		}
		
		$ret_data = array(array(), array());
		if($data[0] == 5){
			$date = $data[1][0];
			$tmp_mems_arr = array(0, $date, "0_members");
			$ret_data[0] = array(0, $data[1][0], $data[1][1]);
			
			if($misceObjs->getJSON_assocContent($tmp_mems, array(3, ""), $tmp_mems_arr, false)){
				$thisTmp_mems = $misceObjs->getJSON_assocContent($tmp_mems, array(2, ""), $tmp_mems_arr, false);
				
				// Find out if this tmp member is not already an active member
				for($j=0; $j<count($thisTmp_mems); $j++){
					if($thisTmp_mems[$j][3] == $data[1][1]){
						//$ret_data = $thisTmp_mems[$j][0];
						$sql = " select * from members where lastname='{$thisTmp_mems[$j][0][2]}' ";
						$query = $database->all_Queries($sql);
						while($rec = $database->get_selectedResults($query)){
							$ret_data[1][] = array($rec["firstname"], $rec["othernames"], $rec["lastname"]);
						}
					}
				}
			}
			if(count($ret_data[1]) > 0){
				$ret_data[0][0] = 1;
			}
		}
		
		
		$years = array_keys($tmp_mems[0]);
		$months = array();
		$contents = array();
		//$contents = $misceObjs->getAllJSON_assocContent($tmp_mems[0]);
		for($i=0; $i<count($years); $i++){
			//$months[] = array_keys($tmp_mems[0][$i]);
			$all_months = array_keys($tmp_mems[0][$years[$i]]);
			$get_month = array();
			$get_content = array();
			//echo $years[$i].":";
			//echo "<br />";
			for($j=0; $j<count($all_months); $j++){
				$get_content[] = array_values($tmp_mems[0][$years[$i]][$all_months[$j]]);
				$this_date = "1990-".$all_months[$j]."-01";
				$this_month = date("F", strtotime($this_date));
				//echo $this_month.", ";
				$get_month[] = $this_month;
			}
			//echo "<br />";
			$months[] = $get_month;
			$contents[] = $get_content;
		}
		//print_r($contents);
		//$mems = array($years, $months, $contents);
		$mems = array($years, $months, $contents, $ret_data);
		//$mems = $data;
	}
	
	
	
	
	
	
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	LINEAR GROUPING	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	function group_level_processor($action){
		global $misceObjs;
		
		global $mems;
		
		$misceObjs->openJSON_file($action, array("attendance", "save_fin_data.json"), false);
		$lvl_info_file = array("lvl_data", "info.json");
		$lvl_info = $misceObjs->openJSON_file_2("", $lvl_info_file, true);
		
		$index_tree_set = $misceObjs->iterate_array($action[0]);
		$new_data = $misceObjs->changeVals_inTree($action[0], $index_tree_set, 0);
		
		//$localtime = localtime();
		//$localtime_assoc = localtime(time(), true);
		$lvl_info[0][0] += 1;
		$sel_state = $new_data[1];
		
		if($action[1] == 1){ // Create a Level
			$lvl_name = $new_data[0];
			$date = date("Y-m-d");
			$lvl_info[] = array($lvl_name, $date, $lvl_info[0][0]);
			
			// Create corresponding file
			$filename = $misceObjs->compose_name($lvl_info[0][0], $date, "");
			$lvl_top_data_file = array("lvl_data", $filename.".json");
			$lvl_top_data = $misceObjs->openJSON_file_2(array(), $lvl_top_data_file, false);
			
			// Add corresponding data
			$lvl_info = $misceObjs->openJSON_file_2($lvl_info, $lvl_info_file, false);
		}
		
		if($action[1] == 2){ // Add to a Level
			$new_lvl_info = array();
			for($i=1; $i<count($lvl_info); $i++){
				$new_lvl_info[] = $lvl_info[$i];
			}
			
			$this_lvl = $new_lvl_info[$sel_state[0]];
			$lvl_id = $this_lvl[2];
			$lvl_date = $this_lvl[1];
			
			// Get corresponding file
			$filename = $misceObjs->compose_name($lvl_id, $lvl_date, "");
			$lvl_sub_data_file = array("lvl_data", $filename.".json");
			$lvl_sub_data = $misceObjs->openJSON_file_2("", $lvl_sub_data_file, true);
			
			// print_r($sel_state[1][1]);
			$grp_data = array(array(), array($new_data[0], $sel_state[1][1]));
			$grp_data[1][1][$sel_state[0]] = count($lvl_sub_data);
			$lvl_sub_data[] = $grp_data;
			$lvl_sub_data = $misceObjs->openJSON_file_2($lvl_sub_data, $lvl_sub_data_file, false);
		}
		
		//if($action[1] == 3){ // Retrieve a Level
			$sel_state[0] += 2;
			$sel_state[1][0] = 1; // Next level available
			
			$new_lvl_info = array();
			for($i=1; $i<count($lvl_info); $i++){
				$new_lvl_info[] = $lvl_info[$i];
			}
			if($sel_state[0] > count($new_lvl_info)){
				$sel_state[0] = count($new_lvl_info);
				$sel_state[1][0] = 0; // No more next level
			}
			
			$all_lvl_data = array(array(), array(), $sel_state);
			for($i=0; $i<$sel_state[0]; $i++){ // Iterate levels
				$filename = $misceObjs->compose_name($new_lvl_info[$i][2], $new_lvl_info[$i][1], "");
				$lvl_sub_data_file = array("lvl_data", $filename.".json");
				$lvl_sub_data = $misceObjs->openJSON_file_2("", $lvl_sub_data_file, true);

				$all_lvl_data[0][] = $new_lvl_info[$i];
				$all_lvl_data[1][] = $lvl_sub_data;
				
				if($i >= count($all_lvl_data[2][1][1]) && count($lvl_sub_data) > 0){
					$all_lvl_data[2][1][1][] = 0;
				}
				/* print_r($i);
				echo " => ";
				print_r(count($all_lvl_data[2][1][1]));
				echo " => ";
				print_r(count($lvl_sub_data));
				echo "<br />";
				print_r($all_lvl_data[2]);
				echo "<br />";
				echo "<br />"; */
			}
			// print_r($all_lvl_data[2]);
		//}
		
		$mems = $all_lvl_data;
	}
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	INTER-CONN GROUPING	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	function dynamic_grpn($action){
		global $misceObjs;
		
		global $mems;
		
		// $misceObjs->openJSON_file($action, array("attendance", "save_fin_data.json"), false);
		$dnmc_info_file = array("dynamic_grpn", "info.json");
		$dnmc_info = $misceObjs->openJSON_file_2("", $dnmc_info_file, true);
		$new_lvl_info = array();
		for($i=1; $i<count($dnmc_info); $i++){
			$new_lvl_info[] = $dnmc_info[$i];
		}
		// print_r($mem_data);
		
		$dnmc_dt_1_file = array("dynamic_grpn", "data_1.json");
		$dnmc_dt_1 = $misceObjs->openJSON_file_2("", $dnmc_dt_1_file, true);
		
		$index_tree_set = $misceObjs->iterate_array($action[0]);
		$new_data = $misceObjs->changeVals_inTree($action[0], $index_tree_set, 0);
		
		$dnmc_info[0][0] += 1;
		$sel_state = $new_data[1][2];
		
		if($action[1] == 1){ // Create a Level
			$dnmc_name = $new_data[0];
			$date = date("Y-m-d");
			$dnmc_info[] = array($dnmc_name, $date, $dnmc_info[0][0]);
			
			// Create corresponding file
			$dnmc_info_sub = get_lvl_path($dnmc_info[0][0], $date, "");
			$dnmc_sub = $misceObjs->openJSON_file_2(array(), $dnmc_info_sub, false);
			
			// Add corresponding data
			$dnmc_info = $misceObjs->openJSON_file_2($dnmc_info, $dnmc_info_file, false);
		}
		
		if($action[1] == 2){ // Add group to a Level
			$this_lvl = $new_lvl_info[$sel_state[0][0][0]];
			$lvl_id = $this_lvl[2];
			$lvl_date = $this_lvl[1];
			
			// Get corresponding file
			$lvl_sub_data_file = get_lvl_path($lvl_id, $lvl_date, "");
			$lvl_sub_data = $misceObjs->openJSON_file_2("", $lvl_sub_data_file, true);
			
			// data(memInfo(mems(), superiors(), otherRooms(waiting(), invites())), array(array(grpName, datecrtd), array(parents(), grpid, history())));
			$grp_data = array(array(array(), array(), array(array(), array())), array(array($new_data[0], date("Y-m-d")), array(array(), count($lvl_sub_data), array())));
			$lvl_sub_data[] = $grp_data;
			$lvl_sub_data = $misceObjs->openJSON_file_2($lvl_sub_data, $lvl_sub_data_file, false);
		}
		
		if($action[1] == 3){ // Map groups
			for($i=1; $i<count($dnmc_info); $i++){
				$this_lvl = $dnmc_info[$i];
				$lvl_id = $this_lvl[2];
				$lvl_date = $this_lvl[1];
				
				// Save only at the current & next levels
				if($lvl_id == $sel_state[0][0][0]+1 || $lvl_id == $sel_state[0][0][0]+2){ // Levels begin from 1
					$lvl_sub_data_file = get_lvl_path($lvl_id, $lvl_date, "");
					$lvl_sub_data = $misceObjs->openJSON_file_2($new_data[1][1][$lvl_id-1], $lvl_sub_data_file, false);
				}
			}
		}
		
		if($action[1] == 4){ // Assign members a group (New or Transfer)
			// Depends on Transfer type: 0/1 'soft/hard'
			// 0: in their New Group, all other groups & this group.
			// 1: in their New Group, all other groups but no more in this group.
			// 2: in their New Group, this group but no other group.
			// 3: only in their New Group & nowhere else.
			$presence = 0;
							/* print_r($dnmc_dt_1);
							echo "<br />";
							echo "<br />"; */
			for($i=0; $i<count($new_data[1][3][1]); $i++){
				$from = $new_data[1][3][1][$i];
				$from_lvl = $from[0]; // From selected state/level (lvl & grp). An empty From is members first assignment to a group from general membership
				$from_data = $from[1];
				
				$comp_from = array(date("Y-m-d"), $from_lvl, $presence);
				for($j=0; $j<count($from_data); $j++){
					$to = $from_data[$j];
					$to_lvl = $to[0]; // To selected state/level (lvl & grp)
					$to_data = $to[1];
					
					$to_this_lvl = $new_lvl_info[$to_lvl[0]];
					$to_lvl_id = $to_this_lvl[2];
					$to_lvl_date = $to_this_lvl[1];
					
					// Get corresponding file
					$to_lvl_sub_data_file = get_lvl_path($to_lvl_id, $to_lvl_date, "");
					$to_lvl_sub_data = $misceObjs->openJSON_file_2("", $to_lvl_sub_data_file, true);
					$collect_ids = array();
					for($k=0; $k<count($to_data); $k++){
						$inc_mem = $to_data[$k][0]; // Incoming member [0]: id, [1]: index
						$base_mem = $dnmc_dt_1[$inc_mem[1]]; // Base member [0]: [id, active_state], [1]: [transfer_history]
						$ops = $to_data[$k][1]; // Options [0]: transfer type
						
						
						if($inc_mem[0] == $base_mem[0][0]){ // Incoming id is same as base id
							/* echo "<br />";
							print_r($inc_mem);
							echo "<br />";
							print_r($base_mem[0]); */
							$collect_ids[] = $inc_mem[0];
							
							# Use exceptions here..
							if($ops[0] == 0){ // in their New Group, all other groups & this group.
								$comp_from[2] = 1;
							}
							if($ops[0] == 1){ // in their New Group, all other groups but no more in this group.
								$from_this_lvl = $new_lvl_info[$from_lvl[0]];
								$from_lvl_id = $from_this_lvl[2];
								$from_lvl_date = $from_this_lvl[1];
								
								// Get corresponding file
								$from_lvl_sub_data_file = get_lvl_path($from_lvl_id, $from_lvl_date, "");
								$from_lvl_sub_data = $misceObjs->openJSON_file_2("", $from_lvl_sub_data_file, true);
								
								$mem_presence = $misceObjs->val_exist_2(0, $inc_mem[0], $from_lvl_sub_data[$from_lvl[1]][0][0]); // Group Room
								if($mem_presence[0] == 1){
									array_splice($from_lvl_sub_data[$from_lvl[1]][0][0], $mem_presence[1], 1);
								}
								$mem_presence = $misceObjs->val_exist_2(0, $inc_mem[0], $from_lvl_sub_data[$from_lvl[1]][0][1]); // Group Superiors
								if($mem_presence[0] == 1){
									array_splice($from_lvl_sub_data[$from_lvl[1]][0][1], $mem_presence[1], 1);
								}
							// echo "<br />";
							// print_r($from_lvl_sub_data[$from_lvl[1]][0]);
								
								$from_lvl_sub_data = $misceObjs->openJSON_file_2($from_lvl_sub_data, $from_lvl_sub_data_file, false);
							}
							if($ops[0] == 2){ // in their New Group, this group but no other group.
								for($l=0; $l<count($new_lvl_info); $l++){ // Iterate levels
									$other_this_lvl = $new_lvl_info[$l];
									$other_lvl_id = $other_this_lvl[2];
									$other_lvl_date = $other_this_lvl[1];
									
									// Get corresponding file
									$other_lvl_sub_data_file = get_lvl_path($other_lvl_id, $other_lvl_date, "");
									$other_lvl_sub_data = $misceObjs->openJSON_file_2("", $other_lvl_sub_data_file, true);
									
									for($m=0; $m<count($other_lvl_sub_data); $m++){ // Iterate groups
										if(!arr_equal($from_lvl, array($l, $m)) && !arr_equal($to_lvl, array($l, $m))){
											$mem_presence = $misceObjs->val_exist_2(0, $inc_mem[0], $other_lvl_sub_data[$m][0][0]); // Group Room
											if($mem_presence[0] == 1){
												array_splice($other_lvl_sub_data[$m][0][0], $mem_presence[1], 1);
											}
											$mem_presence = $misceObjs->val_exist_2(0, $inc_mem[0], $other_lvl_sub_data[$m][0][1]); // Group Superiors
											if($mem_presence[0] == 1){
												array_splice($other_lvl_sub_data[$m][0][1], $mem_presence[1], 1);
											}
										}
									}
							// echo "<br />";
							// print_r($other_lvl_sub_data);
									
									$other_lvl_sub_data = $misceObjs->openJSON_file_2($other_lvl_sub_data, $other_lvl_sub_data_file, false);
								}
								
								for($l=0; $l<count($base_mem[1]); $l++){ // Mem history
									$each_hist = $base_mem[1][$l];
									
									$other = [];
									$other[] = (!arr_equal($each_hist[0][1], $from_lvl) || !arr_equal($each_hist[1][1], $from_lvl)) ? 1 : 0;
									$other[] = (!arr_equal($each_hist[0][1], $to_lvl) || !arr_equal($each_hist[1][1], $to_lvl)) ? 1 : 0;
									if(!in_array(0, $other)){ // Member presence was found in other groups
										$dnmc_dt_1[$inc_mem[1]][1][$l][0][2] = 0; // From
										$dnmc_dt_1[$inc_mem[1]][1][$l][1][2] = 0; // To
									}
								}
								$comp_from[2] = 1;
							}
							if($ops[0] == 3){ // only in their New Group & nowhere else.
								for($l=0; $l<count($new_lvl_info); $l++){ // Iterate levels
									$other_this_lvl = $new_lvl_info[$l];
									$other_lvl_id = $other_this_lvl[2];
									$other_lvl_date = $other_this_lvl[1];
									
									// Get corresponding file
									$other_lvl_sub_data_file = get_lvl_path($other_lvl_id, $other_lvl_date, "");
									$other_lvl_sub_data = $misceObjs->openJSON_file_2("", $other_lvl_sub_data_file, true);
									
									for($m=0; $m<count($other_lvl_sub_data); $m++){ // Iterate groups
										if(!arr_equal($to_lvl, array($l, $m))){
											$mem_presence = $misceObjs->val_exist_2(0, $inc_mem[0], $other_lvl_sub_data[$m][0][0]); // Group Room
											if($mem_presence[0] == 1){
												array_splice($other_lvl_sub_data[$m][0][0], $mem_presence[1], 1);
											}
											$mem_presence = $misceObjs->val_exist_2(0, $inc_mem[0], $other_lvl_sub_data[$m][0][1]); // Group Superiors
											if($mem_presence[0] == 1){
												array_splice($other_lvl_sub_data[$m][0][1], $mem_presence[1], 1);
											}
										}
									}
									
									$other_lvl_sub_data = $misceObjs->openJSON_file_2($other_lvl_sub_data, $other_lvl_sub_data_file, false);
								}
								
								for($l=0; $l<count($base_mem[1]); $l++){ // Mem history
									$each_hist = $base_mem[1][$l];
									
									$other = (!arr_equal($each_hist[0][1], $to_lvl) || !arr_equal($each_hist[1][1], $to_lvl)) ? 1 : 0;
									if($other == 1){ // Member presence was found in other groups
										$dnmc_dt_1[$inc_mem[1]][1][$l][0][2] = 0; // From
										$dnmc_dt_1[$inc_mem[1]][1][$l][1][2] = 0; // To
									}
								}
							}
							
							// Keep a Move history on each member.
							// Presence in To is 2 for waiting. Turns 1 when received.
							$dnmc_dt_1[$inc_mem[1]][1][] = array($comp_from, array("", $to_lvl, 2));
						}
						// echo "<br />";
					}
					// Put them at Waiting
					for($k=0; $k<count($collect_ids); $k++){
						$to_lvl_sub_data[$to_lvl[1]][0][2][0][] = $collect_ids[$k];
					}
					// print_r($to_lvl_sub_data[$to_lvl[1]][0][2][0]);
					$to_lvl_sub_data = $misceObjs->openJSON_file_2($to_lvl_sub_data, $to_lvl_sub_data_file, false);
					// echo "<br />";
				}
				// echo "<br />";
			}
			$dnmc_dt_1 = $misceObjs->openJSON_file_2($dnmc_dt_1, $dnmc_dt_1_file, false);
			
			$sel_state[0][0] = array(0, 0); // Reset selected level for default load below
		}
		
		if($action[1] == 5){
			$grp_action = $new_data[1][3][1];
			if($grp_action[1] == 0){ // Waiting
				$this_lvl = $new_lvl_info[$sel_state[0][0][0]];
				$lvl_id = $this_lvl[2];
				$lvl_date = $this_lvl[1];
				
				$lvl_sub_data_file = get_lvl_path($lvl_id, $lvl_date, "");
				$lvl_sub_data = $misceObjs->openJSON_file_2("", $lvl_sub_data_file, true);
				
				// APPLY EXCEPTIONS HERE
				$get_corr_ids = array();
							// print_r($grp_action[0]);
				for($i=0; $i<count($grp_action[0]); $i++){
					$base_mem = $dnmc_dt_1[$grp_action[0][$i]]; // Base member [0]: [id, active_state], [1]: [transfer_history]
					$get_corr_ids[] = $base_mem;
							/* print_r($base_mem);
							echo "<br />";
							echo "<br />"; */
				}
				
				$new_waiting_room = array();
				// Net-out those granted access from those that weren't
				for($i=0; $i<count($lvl_sub_data[$sel_state[0][0][1]][0][2][0]); $i++){
					$taken = 0;
					for($j=0; $j<count($get_corr_ids); $j++){
						if($lvl_sub_data[$sel_state[0][0][1]][0][2][0][$i] == $get_corr_ids[$j][0][0]){ // Mem id equals mem id
							$lvl_sub_data[$sel_state[0][0][1]][0][0][] = $get_corr_ids[$j][0][0]; // Push to group main-room
							
							for($k=0; $k<count($dnmc_dt_1[$grp_action[0][$j]][1]); $k++){ // Mem history
								$each_hist = $dnmc_dt_1[$grp_action[0][$j]][1][$k];
								if(arr_equal($each_hist[1][1], $sel_state[0][0]) && $each_hist[1][2] == 2){ // This group's history on member
									$dnmc_dt_1[$grp_action[0][$j]][1][$k][1][0] = date("Y-m-d");
									$dnmc_dt_1[$grp_action[0][$j]][1][$k][1][2] = 1;
								}
							}
							
							$taken = 1;
						}
					}
					
					if($taken == 0){ // Not yet
						$new_waiting_room[] = $lvl_sub_data[$sel_state[0][0][1]][0][2][0][$i];
					}
				}
				/* for($i=0; $i<count($dnmc_dt_1); $i++){
							print_r($dnmc_dt_1[$i][1]);
							echo "<br />";
							echo "<br />";
							} */
				$dnmc_dt_1 = $misceObjs->openJSON_file_2($dnmc_dt_1, $dnmc_dt_1_file, false);
				
				$lvl_sub_data[$sel_state[0][0][1]][0][2][0] = $new_waiting_room;
				$lvl_sub_data = $misceObjs->openJSON_file_2($lvl_sub_data, $lvl_sub_data_file, false);
			}
			// $sel_state[0][0] = array(0, 0); // Reset selected level for default load below
		}
		// Nkabom_Ye
		
		
		
		
		$sel_state[0][0][0] += 2;
		$sel_state[0][1][1] = 1; // Next level available
		
		if($sel_state[0][0][0] > count($new_lvl_info)){
			$sel_state[0][0][0] = count($new_lvl_info);
			$sel_state[0][1][1] = 0; // No more next level
		}
		
		// Members without a group
		$unassigned_mem = array();
		for($i=0; $i<count($dnmc_dt_1); $i++){
			$active = array();
			for($j=0; $j<count($dnmc_dt_1[$i][1]); $j++){ // Member's presence in the group (each transfer history)
				$tran_history = $dnmc_dt_1[$i][1];
				$active[] = $tran_history[$j][0][2]; // From group
				$active[] = $tran_history[$j][1][2]; // To group
			}
			if(!in_array(1, $active) && !in_array(2, $active)){
				$unassigned_mem[] = array($dnmc_dt_1[$i][0][0], $i); // Id & Index
			}
		}
		// print_r($unassigned_mem);
		
		$all_lvl_data = array(array(), array(), $sel_state, array($unassigned_mem, array()));
		for($i=0; $i<$sel_state[0][0][0]; $i++){ // Iterate levels
			$dnmc_info_sub = get_lvl_path($new_lvl_info[$i][2], $new_lvl_info[$i][1], "");
			$dnmc_sub = $misceObjs->openJSON_file_2("", $dnmc_info_sub, true);

			$all_lvl_data[0][] = $new_lvl_info[$i];
			$all_lvl_data[1][] = $dnmc_sub;
			
			if(count($dnmc_sub) > 0){
				$all_lvl_data[2][0][1][0] = $i+1; // Valid level to add a group
			}
		}
			// print_r($all_lvl_data);
		
		$mems = $all_lvl_data;
	}
	function get_lvl_path($id, $date, $name){
		global $misceObjs;
		
		$filename = $misceObjs->compose_name($id, $date, $name);
		$dnmc_info_sub = array("dynamic_grpn", $filename.".json");
		
		return $dnmc_info_sub;
	}
	function get_mem_data(){
		global $misceObjs;
		global $mems;
		
		$dnmc_dt_2_file = array("dynamic_grpn", "data_2.json");
		$dnmc_dt_2 = $misceObjs->openJSON_file_2("", $dnmc_dt_2_file, true);
		
		// print_r($dnmc_dt_2[0]);
		$mems = $dnmc_dt_2;
	}
	function arr_equal($arr_1, $arr_2, $n=0){
		if(count($arr_1) != count($arr_2))
			return false;
		
		if($n < count($arr_1)){
			if($arr_1[$n] != $arr_2[$n]){
				return false;
			}else{
				return arr_equal($arr_1, $arr_2, $n+=1);
			}
		}else{
			return true;
		}
	}
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&	//
	
	$json = json_encode(array("result"=>$mems, "return_mode"=>$return_mode));
	echo $json;
?>