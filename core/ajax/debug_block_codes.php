<?php
	require_once("../all_includes.php");
	require_once("mixed_obj_funcs.php");
	
	
	
	$action = "set_or_restore";
	//$mode = @$_REQUEST['mode'];
	debug($action);
	
	
	
	function debug($action){
		global $database;
		global $new_user;
		global $new_register;
		global $new_member;
		global $new_group_names;
		global $new_note;
		global $misceObjs;

		/*$page = $new_register->find_by_id(242, "id");
				
		$grp = member_groupInfo($page->type_id);
		$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
		$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
		$get_root = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr)[0][0];
		
		$file_id = $page->id.$page->type_id;
		$keeping_file = array("attendance", "keeping.json");
		$keeping = $misceObjs->openJSON_file("", $keeping_file, true);
		$keeping_arr = array($file_id, $page->date, $grp_name);

		$t_vals = array($page->state, $page->id, 0);
		$arr = array($t_vals, $congreg_arr);
		
		if($action == "add"){
			activity_tracker($arr, array(0, false));
		}
		if($action == "remove"){
			activity_tracker($arr, array(1, false));
		}
		if($action == "step_back"){
			activity_tracker($arr, array(0, false));
			activity_tracker($arr, array(2, false));
		}
		if($action == "set_or_restore"){
			for($i=0; $i<count($get_root); $i++){
				$t_vals = array($page->state, $page->id, $get_root[$i]);
				$arr = array($t_vals, $congreg_arr);
				if($page->state == 1){
					activity_tracker($arr, array(3, true));
				}else{
					// The member is no more backsliding, clear previous miss
					activity_tracker($arr, array(3, false));
				}
			}
		}*/
		
		
		
		
		
		
		/* $arr_data = array(array(array(array(array("Welfare Fund", "Friday March 3rd, 2023"), array(1, 1, 1)), array(array("Tithe", "Friday March 3rd, 2023"), array(1, 1, 2)), array(array("Local Fund", "Friday March 3rd, 2023"), array(1, 1, 3))), array(3, array(1, 2, 3)), array(array())), array(array()), array(array(1, array(array(array(array("2023-03-25", 1)), 1)))));
		//print_r($arr_data);
		$i_tree = $misceObjs->iterate_array($arr_data);
		$new_data = $misceObjs->changeVals_inTree($arr_data, $i_tree, 1);
		//print_r($new_data);
		for($i=0; $i<count($i_tree); $i++){
		echo "<br />";
		echo "<br />";
		} */
		
		
		
		
		//find_backsliding();
		
		
		//auto_turnOff();
		//auto_turnOff(1273, 0, 2, 0);
		//all_fs_backup(1);
		
		
		//$model_arr = array(array(8, 8, 1, array(3, 1, 7, array(2, 5, 1, 4, 1), 4, 5), 64), array(6, 8, 1, array(3, 1, 7, array(2, 5, 0, 4, 1), 4, 5), 64), array(6, 8, 1, array(3, 1, 7, array(2, 5, 0, 4, 1), 4, 5), 64), array(8, 8, 1, array(3, 1, 7, array(2, 5, 1, 4, 1), 4, 5), 64));
		//print_r($factory_sms[1]);
		//echo "<br /><br />";
		//$model_arr = clear_array_index(0, array(6), 0, $model_arr);
		//print_r($model_arr);

		
		$dir = array("v", "engine");
		$factory_sms_file = array($dir, "sms.json");
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		for($i=0; $i<count($factory_sms[1]); $i++){
			if($factory_sms[1][$i][0] == "birthdays"){
				for($j=0; $j<count($factory_sms[1][$i][2]); $j++){
					if($factory_sms[1][$i][2][$j] != 15){
						print_r($factory_sms[1][$i]);
						echo "<br />";
					}
				}
			}
		}
		
		
		
		//remove_by_memberID_1(array(2), 0);
		
		
		$all_tables = group_tables();
		$mem_info = $new_member->default_info();
		$all_tables[0][] = $mem_info->id;
		$grp_name = $misceObjs->group_table_names($mem_info->id, $mem_info->name);
		$all_tables[1][] = $grp_name;
		$all_tables[2][] = array($mem_info->created_by, $mem_info->created_on, 1); // 1 is status
		$columns_data = $misceObjs->getColumns_fromRows(0, $all_tables, array());
		
		//$all_data = get_allFiles_for_allGroups();
		
		# Get Register data from old to current system
		/*for($i=0; $i<count($columns_data); $i++){
			$grp_id = $columns_data[$i][0];
			$dc = $columns_data[$i][2][1];
			$grp_name = $columns_data[$i][1];
			echo $i.": ".$grp_id;
			echo ", ".$dc;
			echo ", ".$grp_name."<br />";
			
			$arr = array($grp_id, $dc, $grp_name);
			$trackingFile_names = $misceObjs->getTracking_regNames($arr);
			for($i=0; $i<5; $i++){
				$misceObjs->log_file("w", array(), $dir[2], $trackingFile_names[$i], true);
			}
			
			$get_root = $misceObjs->openLog_file("r", $dir[2], $trackingFile_names[0]);
			$get_state = $misceObjs->openLog_file("r", $dir[2], $trackingFile_names[1]);
			if($grp_id == 0){
				$grp_name = $mem_info->name;
			}
			$sql = "select * from ".$grp_name;
			$query = $database->all_Queries($sql);
			$ret_num = $database->get_numOFrows($query);
			if($ret_num > 0){
				//$get_root = array();
				//$get_state = array();
				while($rec = $database->get_associativeResults($query)){
					$this_id;
					$status;
					if($grp_id == 0){
						$this_id = $rec["id"];
						$status = $rec["status"];
					}else{
						$this_id = $rec["member_id"];
						$this_mem = $new_member->find_by_id($rec["member_id"], "id");
						$status = $this_mem->status;
					//echo $rec["member_id"]."<br />";
					}
					if($this_id > 1){
						$get_root[] = $this_id;
						$get_state[] = ($status == 1) ? 1 : 0;
					}
				}
				//print_r($get_state);
				//echo ", ".$grp_name;
				//echo "<br /><br />";
			}
			$misceObjs->log_file("w", $get_root, $dir[2], $trackingFile_names[0], true);
			$misceObjs->log_file("w", $get_state, $dir[2], $trackingFile_names[1], true);
			
			$t_names = array($trackingFile_names[3], $trackingFile_names[4]);
			$rt_and_others = array($trackingFile_names[0], $trackingFile_names[1], $trackingFile_names[2]);
			$get_all = $new_register->findMultiple_by_id($grp_id, "type_id");
			$ret_num = $database->get_numOFrows($get_all);
			if($ret_num > 0){
				while($rec = $database->get_associativeResults($get_all)){
					
					$file_id = $rec["id"].$rec["type_id"];
					$thisName = $misceObjs->keeping_filename($file_id, $rec["date"], $rec["type_name"], true);
					$thisTrack = $misceObjs->keeping_filename($file_id, $rec["date"], $rec["type_name"], false);
			
					// First, save contents of old filename.ext to new filename.ext
					$oldName = $misceObjs->compose_name($file_id, $rec["date"], $rec["type_id"]);
					if($misceObjs->fileExists($oldName, $dir[0])){
						$oldFile = $misceObjs->openLog_file("r", $dir[0], $oldName);
						if($oldName != $thisName){
							$misceObjs->log_file("w", $oldFile, $dir[0], $thisName, true);
						}
					}
					
					
					$t_vals = array($rec["state"], $rec["id"]);
					$arr = array($t_vals, $t_names, $dir, $rt_and_others);
					activity_tracker($arr, 0);
					
					if($misceObjs->fileExists($thisName, $dir[0])){
						$get_att_old = $misceObjs->openLog_file("r", $dir[0], $thisName);
						
						$root_ids = array();
						for($k=0; $k<count($get_root); $k++){
							$root_ids[] = 0;
						}
						$misceObjs->log_file("w", $root_ids, $dir[3], $thisName, true);
						$misceObjs->log_file("w", $root_ids, $dir[3], $thisTrack, true);
						
						$id_set = $misceObjs->openLog_file("r", $dir[3], $thisName);
						for($k=0; $k<count($get_att_old); $k++){
							if($misceObjs->val_exist($get_att_old[$k], $get_root)){
								$id_set[$misceObjs->valIn_arr] = 1;
							}
						}
						$misceObjs->log_file("w", $id_set, $dir[3], $thisName, true);
					}
				}
			}
			
			//echo "<br />";
		}*/
		
		/*$group_ids = array();
		$file_groups = array();
		// Save Congregation Content by Associative name
		for($i=0; $i<count($columns_data); $i++){
			$grp_id = $columns_data[$i][0];
			$dc = $columns_data[$i][2][1];
			$grp_name = $columns_data[$i][1];
			$group_ids[] = $grp_id;
			
			$this_name = $misceObjs->compose_name($grp_id, $dc, $grp_name);
			$arr = array($grp_id, $dc, $grp_name);
			$this_filename = $misceObjs->getTracking_regNames($arr, true);
			
			//if(!$misceObjs->fileExists("congregation.json", "attendance")){
				for($j=0; $j<5; $j++){
					$get_content = $misceObjs->openLog_file("r", $dir[0], $this_filename[0]);
					$file_groups[$this_name][] = $get_content;
					$get_content = $misceObjs->openLog_file("r", $dir[0], $this_filename[1]);
					$file_groups[$this_name][] = $get_content;
					$get_content = $misceObjs->openLog_file("r", $dir[0], $this_filename[3]);
					$file_groups[$this_name][] = $get_content;
					$get_content = $misceObjs->openLog_file("r", $dir[0], $this_filename[4]);
					$file_groups[$this_name][] = $get_content;
					$get_content = $misceObjs->openLog_file("r", $dir[0], $this_filename[2]);
					$file_groups[$this_name][] = $get_content;
				}
			//}
		}
		$add_body = (count($file_groups) > 0) ? true : false;
		$arr = array("attendance", "congregation.json");
		//$keeping = $misceObjs->getJSON_assocContent($keeping, array(1, $thisKeeping), $keeping_arr);
		if($add_body){
			$congregation = $misceObjs->openJSON_file(array($file_groups), $arr, false);
		}else{
			$congregation = $misceObjs->openJSON_file($file_groups, $arr, false);
		}
		//print_r($congregation);
		//echo "<br /><br />";
		
		// Get Congregation Content by Associative name
		for($i=0; $i<count($group_ids); $i++){
			$grp = member_groupInfo($group_ids[$i]);
			
			$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
			$arr = array($grp->id, $grp->created_on, $grp_name);
			
			print_r($misceObjs->getJSON_assocContent($congregation, array(2, ""), $arr));
			//echo "<br /><br />";
		}
		//$congregation = $misceObjs->openJSON_file($congregation, $arr, false);
				
		$reg_ids = array();
		$add_body = false;
		// Save Keeping Content by Associative name
		//if(!$misceObjs->fileExists("keeping.json", "attendance")){
			$file_keepings = array();
			for($i=0; $i<count($group_ids); $i++){
				$get_all = $new_register->findMultiple_by_id($group_ids[$i], "type_id");
				$ret_num = $database->get_numOFrows($get_all);
				if($ret_num > 0){
					$add_body = true;
					while($rec = $database->get_associativeResults($get_all)){
						$reg_ids[] = $rec["id"];
						
						$file_id = $rec["id"].$rec["type_id"];
						$this_name = $misceObjs->compose_name($file_id, $rec["date"], $rec["type_name"]);
						$thisName = $misceObjs->keeping_filename($this_name, true);
						$thisTrack = $misceObjs->keeping_filename($this_name, false);
						$get_att_old = $misceObjs->openLog_file("r", $dir[1], $thisName);
						$get_tra_old = $misceObjs->openLog_file("r", $dir[1], $thisTrack);
						$file_keepings[$this_name] = array($get_att_old, $get_tra_old);
					}
				}
			}
			$arr = array("attendance", "keeping.json");
			if($add_body){
				$keeping = $misceObjs->openJSON_file(array($file_keepings), $arr, false);
			}else{
				$keeping = $misceObjs->openJSON_file($file_keepings, $arr, false);
			}
			
			// Get Keeping Content by Associative name
			for($i=0; $i<count($reg_ids); $i++){
				$page = $new_register->find_by_id($reg_ids[$i], "id");
				$file_id = $page->id.$page->type_id;
				$arr = array($file_id, $page->date, $page->type_name);
				
				print_r($misceObjs->getJSON_assocContent($keeping, array(2, ""), $arr));
			}
		//}*/
		
		
		/*$congreg_file = array("attendance", "congregation.json");
		$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
		for($i=0; $i<count($columns_data); $i++){
			$grp_id = $columns_data[$i][0];
			$dc = $columns_data[$i][2][1];
			$grp_name = $columns_data[$i][1];
			$group_ids[] = $grp_id;
			
			//$congreg_arr = $misceObjs->compose_name($grp_id, $dc, $grp_name);
			$congreg_arr = array($grp_id, $dc, $grp_name);
			if($misceObjs->getJSON_assocContent($congregation, array(3, ""), $congreg_arr)){
				$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr);
				for($j=0; $j<count($thisCongreg[0]); $j++){
					$thisCongreg[4][] = array(0, "", 0);
				}
				$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $thisCongreg), $congreg_arr);
			}
		}
		$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);*/
		
		
		
		//deactuvate_by_memberID_2(array(2), 0);
		
		//remove_by_memberID_2(array(50, 49), 1);
		
		
		// RENAMING OLD ATTENDANCE FILES TO NEW
		/* $grp_name = $misceObjs->group_table_names(0, "members");
		$arr = array(0, "1988-11-14", $grp_name);
		$trackingFile_names = $misceObjs->getTracking_regNames($arr);
		$get_root = $misceObjs->openLog_file("r", $dir[0], $trackingFile_names[0]);
		for($i=0; $i<count($get_root); $i++){
			echo $get_root[$i];
			echo ($i == count($get_root)-1) ? "" : ", ";
		} */
		/* $old_date = "0000-00-00";
		$get_all = $new_group_names->find_all();
		while($rec = $database->get_selectedResults($get_all)){
			$grp_name_new = $misceObjs->group_table_names($rec['id'], $rec['name']);
			$arr_new = array($rec['id'], $rec['created_on'], $grp_name_new);
			$trackingFile_names_new = $misceObjs->getTracking_regNames($arr_new);
			
			$grp_name_old = $misceObjs->group_table_names($rec['id'], $rec['name']);
			$arr_old = array($rec['id'], $old_date, $grp_name_old);
			$trackingFile_names_old = $misceObjs->getTracking_regNames($arr_old);
			
			$get_root = $misceObjs->openLog_file("r", $dir[0], $trackingFile_names_old[0]);
			$get_state = $misceObjs->openLog_file("r", $dir[0], $trackingFile_names_old[1]);
			print_r($trackingFile_names_new);
			echo "<br />";
			if($misceObjs->fileExists($trackingFile_names_old[0], $dir[0])){
				$misceObjs->rename_file($trackingFile_names_old[0], $trackingFile_names_new[0], $dir[0]);
			}
			if($misceObjs->fileExists($trackingFile_names_old[1], $dir[0])){
				$misceObjs->rename_file($trackingFile_names_old[1], $trackingFile_names_new[1], $dir[0]);
			}
			if($misceObjs->fileExists($trackingFile_names_old[2], $dir[0])){
				$misceObjs->rename_file($trackingFile_names_old[2], $trackingFile_names_new[2], $dir[0]);
			}
			if($misceObjs->fileExists($trackingFile_names_old[3], $dir[0])){
				$misceObjs->rename_file($trackingFile_names_old[3], $trackingFile_names_new[3], $dir[0]);
			}
			if($misceObjs->fileExists($trackingFile_names_old[4], $dir[0])){
				$misceObjs->rename_file($trackingFile_names_old[4], $trackingFile_names_new[4], $dir[0]);
			}
		} */
		
		
		$directory = array("v", "engine");
		$factory_sys_file = array($directory, "system.json");
		
		// FIX 1
		/*$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		$new_factory = $factory_sys;
		//print_r($new_factory);
		//echo "<br /><br />";
		//print_r($factory_sys);
		$new_factory[5] = $factory_sys[7];
		$new_factory[6] = $factory_sys[5];
		$new_factory[7] = $factory_sys[6];
		//echo "<br /><br />";
		//print_r($new_factory);
		//$factory_sys = $misceObjs->openJSON_file($new_factory, $factory_sys_file, false, false);
		
		// FIX 2
		//$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		//print_r($factory_sys);
		//echo count($factory_sys);
		//echo "<br /><br />";
		//$new_factory = array($factory_sys[0], array($factory_sys[1], $factory_sys[2], date("Y-m-d h:ia")), array($factory_sys[3], $factory_sys[4], $factory_sys[5]), array($factory_sys[6], $factory_sys[7]), array($factory_sys[8], $factory_sys[9], $factory_sys[10], $factory_sys[11], $factory_sys[12], $factory_sys[13]), $factory_sys[14], $factory_sys[15], $factory_sys[16]);
		//print_r($new_factory);
		//echo count($new_factory);
		//$factory_sys = $misceObjs->openJSON_file($new_factory, $factory_sys_file, false, false);
		
		// FIX 3
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		$factory_sys[7][0] = 2;
		$factory_sys[7][3] = 1;
		//$factory_sys = $misceObjs->openJSON_file($factory_sys, $factory_sys_file, false, false);
		
		// FIX 4
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		$factory_sys[] = array(array(array(), array()), array(array(), array()), array(array(), array()));
		//$factory_sys = $misceObjs->openJSON_file($factory_sys, $factory_sys_file, false, false);*/
		
		
		
		// FIX 1
		/*$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		for($i=0; $i<count($factory_sys[8][2][0]); $i++){
			//print_r($factory_sys[8][2][0][$i]);
			//echo "<br />";
			$factory_sys[8][2][1][] = "";
		}*/
		//$factory_sys = $misceObjs->openJSON_file($factory_sys, $factory_sys_file, false, false);
		
		// FIX 2
		/*$path_2 = $misceObjs->get_subDirs(array("home", "devs_page"));
		$path_2 = ROOT_FOLDER.DS.$path_2;
		if(!$misceObjs->dirExists($path_2, false)){
			mkdir($path_2.DS."upload", 0744, true);
		}*/
		
		// FIX 3
		/*$factory_sys_info_file = array($directory, "sys_info.json");
		$factory_sys_info = $misceObjs->openJSON_file("", $factory_sys_info_file, true);
		$due_date = ceil(60*60*24) * 7;
		$now = new DateTime("now");
		$new_date = $now->getTimestamp()+$due_date;
		$new_date =  date("Y-m-d", $new_date);
		//echo $now->format('Y-m-d');
		//echo $new_date;
		$factory_sys_info[0][0] = 1;
		$factory_sys_info[0][1] = $new_date;*/
		//$factory_sys_info = $misceObjs->openJSON_file($factory_sys_info, $factory_sys_info_file, false, false);
		//print_r($factory_sys_info);
		
		// FIX 4
		/*$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		$factory_sms_file = array($dir, "sms.json");
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		$users = $new_user->find_all();
		while($rec = $database->get_selectedResults($users)){
			$mem_rec = $new_member->find_by_id($rec['member_id'], "id");
			//echo $mem_rec->firstname;
			//echo "<br />";
			$name = $mem_rec->firstname;
			$name .= ($mem_rec->othernames != "") ? " ".$mem_rec->othernames : "";
			$name .= " ".$mem_rec->lastname;
			
			$message = "Dear ".$name.", from ";
			$message .= ($factory_sys[2][1] != "") ? $factory_sys[2][1]."'s " : "";
			$message .= $factory_sys[1][0]." software.";
			$message .= " Update was successful.";
			$message .= " You can now send sms, go to appearance page for sms settings.";
			$message .= " Thank you for your patience.";
			$message .= " You are us, we are you!";
			$factory_sms[1][] = array(array("user", $factory_sys[1][0]." User"), $message, array($mem_rec->id), "", 1, 0, 1);
		}*/
		//$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
		
		
		
		// FIX 1
		$all_groups = $new_group_names->find_all();
		while($rec = $database->get_selectedResults($all_groups)){
			//echo $rec['name'];
			$grp = member_groupInfo($rec['id']);
			$congreg_file = array("attendance", "congregation.json");
			$congregation = $misceObjs->openJSON_file("", $congreg_file, true);
			$grp_name = $misceObjs->group_table_names($grp->id, $grp->name);
			$congreg_arr = array($grp->id, $grp->created_on, $grp_name);
			$thisCongreg = $misceObjs->getJSON_assocContent($congregation, array(2, ""), $congreg_arr);
			if(count($thisCongreg) > 2){
				$new_thisCongreg = array();
				if(count($thisCongreg[0]) > 0){
					$new_thisCongreg[0] = $thisCongreg[0];
				}else{
					$new_thisCongreg[0] = array(array(), array(), array());
				}
				if(count($thisCongreg[1]) > 0){
					$new_thisCongreg[1][] = $thisCongreg[1]["1"];
					$new_thisCongreg[1][] = $thisCongreg[1]["0"];
				}else{
					$new_thisCongreg[1] = array(array(), array());
				}
				$congregation = $misceObjs->getJSON_assocContent($congregation, array(1, $new_thisCongreg), $congreg_arr, true);
				$congregation = $misceObjs->openJSON_file($congregation, $congreg_file, false);
			}
		}
		
		// FIX 2
		//$misceObjs->remove_file("action_state.json", $dir);
		
		// FIX 3
		$factory_sms_file = array($directory, "sms.json");
		$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
		$keys = array_keys($factory_sms[0][0]);
		foreach($keys as $key => $value){
			for($i=0; $i<count($factory_sms[0][0][$value]); $i++){
				$factory_sms[0][0][$value][$i][1] = 7;
			}
		}
		$sent_sms = array();
		for($i=0; $i<count($factory_sms[1]); $i++){
			if($factory_sms[1][$i][6] == 0){
				$sent_sms[] = $factory_sms[1][$i];
			}
		}
		$factory_sms[] = $sent_sms;
		//$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
		
		// FIX 4
		$factory_sys_file = array($directory, "system.json");
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		//print_r($factory_sys[5]);
		$factory_sys[5][] = "30.00";
		//$factory_sms = $misceObjs->openJSON_file($factory_sys, $factory_sys_file, false, false);
		
		
		// FIX 5
		$plug_dirs = array("attendance", "notes");
		for($i=0; $i<count($plug_dirs); $i++){
			$misceObjs->request_dir($plug_dirs[$i]);
			$dir_array = scandir($misceObjs->get_dir_2);
			foreach($dir_array as $file){
				if(strlen($file) > 0){
					// Find a .'dot' in each found name
					// when found show it.
					if(stripos($file, '.') > 0){
						$dot_pos = stripos($file, '.');
						$ext = substr($file, $dot_pos, strlen($file)-1);
						if($ext == ".json"){
							$filenames = array("notes.json", "congregation.json", "keeping.json", "keeping_tmp_data.json", "programs.json", "tmp_members.json");
							$file_arr = $misceObjs->val_exist_2(0, $file, $filenames);
							if($file_arr[0] == 0){
								//$misceObjs->remove_file($file, $misceObjs->get_dir_2, false);
							}
						}
					}
				}
			}
		}
		
		
		
		// VERSION 4
		// FIX 1
		$this_path = get_root_path();
		$dirPlugins = substr($this_path[0], 0, 2);
		//$dirPlugins = substr(ROOT_PATH, 0, 2);
		//rename($dirPlugins.DS."PLUGINS", $dirPlugins.DS.'PLUGINS_'.strtoupper($this_path[1]));
		
		// FIX 2
		$factory_prog_file = array("attendance", "programs.json");
		$factory_prog = $misceObjs->openJSON_file("", $factory_prog_file, true);
		//print_r($factory_prog);
		for($i=0; $i<count($factory_prog); $i++){
			$factory_prog[$i][3][] = 0;
		}
		//$factory_prog = $misceObjs->openJSON_file($factory_prog, $factory_prog_file, false);
		
		// FIX 3
		$attendance_dir = scandir(ROOT_PATH.DS."logs".DS."attendance");
		//$attendance_dir = scandir(ROOT_FOLDER.DS."logs".DS."attendance");
		for($i=0; $i<count($attendance_dir); $i++){
			if($attendance_dir[$i] == "." || $attendance_dir[$i] == "..")
				continue;
			
			$this_dir = ROOT_PATH.DS."logs".DS."attendance";
			if(strpos($attendance_dir[$i], '.') == 0 && is_dir($this_dir.DS.$attendance_dir[$i])){
				//$misceObjs->rem_copy_dir(2, array($this_dir.DS.$attendance_dir[$i], ""));
				//rmdir($this_dir.DS.$attendance_dir[$i]);
				//print_r($attendance_dir[$i]);
				//echo "<br />";
			}
		}
		
		// FIX 4
		$factory_sys_info_file = array($directory, "sys_info.json");
		$factory_sys_info = $misceObjs->openJSON_file("", $factory_sys_info_file, true);
		$factory_sys_info[1] = array(0, "");
		$factory_sys_info[2] = array(0, "");
		//print_r($factory_sys_info[1]);
		//$factory_sys_info = $misceObjs->openJSON_file($factory_sys_info, $factory_sys_info_file, false);
		
		// FIX 5
		$factory_sys_file = array($directory, "system.json");
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		$index_0 = $factory_sys[5][5];
		$factory_sys[5][5] = array($index_0, "", "", "");
		//print_r($factory_sys[5][5]);
		//$factory_sys = $misceObjs->openJSON_file($factory_sys, $factory_sys_file, false);
		
		
		
		// VERSION 5 (Don't forget to change update id in mixed_obj_funcs.php, set_up())
		// FIX 1
		$factory_sys_info_file = array($directory, "sys_info.json");
		$factory_sys_info = $misceObjs->openJSON_file("", $factory_sys_info_file, true);
		if(count($factory_sys_info) < 2){
			$factory_sys_info[1] = array(0, "");
			$factory_sys_info[2] = array(0, "");
			//print_r($factory_sys_info[1]);
			//$factory_sys_info = $misceObjs->openJSON_file($factory_sys_info, $factory_sys_info_file, false);
		}
		
		// FIX 2
		$factory_sys_file = array($directory, "system.json");
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		if(!is_array($factory_sys[5][5])){
			//$index_0 = $factory_sys[5][5];
			//$factory_sys[5][5] = array($index_0, "", "", "", "");
			$factory_sys[5][5] = installation_s_default()[5];
			//$factory_sys = $misceObjs->openJSON_file($factory_sys, $factory_sys_file, false);
		}
		
		// FIX 3
		if(count($factory_sys[1]) < 4){
			//print_r(count($factory_sys[1]));
			$factory_sys[1][3] = 1;
			//$factory_sys = $misceObjs->openJSON_file($factory_sys, $factory_sys_file, false);
		}
	}
?>