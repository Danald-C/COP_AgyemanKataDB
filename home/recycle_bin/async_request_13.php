<?php require_once("../all_includes.php"); ?>
<?php
	//	***	THIS PAGE IS CONNECTED TO main.js	***	//
	
	$mode = @$_REQUEST['mode'];
	$action = @$_REQUEST['action'];
	//$action = array(1, 0, 1);
	//$mode = "sys_info";
	
	
	$misceObjs->get_spInfo($new_session->user_id);
	$sp = array();
	
	if(isset($mode)){
		if($mode == "default"){
			sp_info();
			$return_mode = "default";
		}
		if($mode == "sp_info"){
			sp_info();
			$return_mode = "sp_info";
		}
		if($mode == "sys_info"){
			system_info($action);
			$return_mode = "sys_info";
		}
	}
	
	function sp_info(){
		global $misceObjs;
		global $sp;
		
		$dir = array("v", "engine");
		$factory_file = array($dir, "system.json");
		$factory = $misceObjs->openJSON_file("", $factory_file, true);
		
		$base_str = $misceObjs->dateTo_string(date("Y-m-d h:i:s", $misceObjs->base_expDate));
		$end_str = $misceObjs->dateTo_string(date("Y-m-d h:i:s", $misceObjs->end_expDate));
		
		$base = new DateTime(date('Y-m-d H:i:s', $misceObjs->base_expDate));
		$now = new DateTime("now");
		$prompt = new DateTime(date('Y-m-d H:i:s', $misceObjs->warn_expDate));
		$end = new DateTime(date('Y-m-d H:i:s', $misceObjs->end_expDate));
		
		$period = $base->diff($now);
		$first_used_days = $period->format('%R%a days');
		$first_used_days = intval($first_used_days);
		
		$period = $base->diff($prompt);
		$all_days = $period->format('%R%a days');
		$all_days = intval($all_days)-1; // Minus because the day has not ended yet
		
		$period = $prompt->diff($now);
		$last_used_days = $period->format('%R%a days');
		$last_used_days = intval($last_used_days);
		
		$period = $prompt->diff($end);
		//$period = $end->diff($prompt);
		$last_days = $period->format('%R%a days');
		$last_days = intval($last_days)-1; // Minus because the day has not ended yet
		
		// Stringify the dates
		$re_comp_8 = $factory[8];
		for($i=0; $i<count($factory[8]); $i++){
			for($j=0; $j<count($factory[8][$i][0]); $j++){
				$this_t = $misceObjs->dateTo_string($factory[8][$i][0][$j])[1];
				$re_comp_8[$i][0][$j] = $this_t;
			}
		}
		$reg_date = $misceObjs->dateTo_string($factory[1][2])[0];
		//$caution = "<strong>Caution!!</strong> This Software is FREE, do not pay any amount to purchase except installation & Technical Support fees & subscription renewal fees. Call 0558244996, email kwadjodanq@gmail.com for info. Thank You!";
		$caution = general_display_info(1, 0, array());
		$arr_1 = array($factory[1][0], $factory[1][1], $reg_date, $factory[2][0], $factory[2][1], $re_comp_8, $caution);
		//$sobscr_info_1 = "Your subscription covers the period between ".$base_str[0]." to ".$end_str[0];
		$sobscr_info_1 = general_display_info(1, 1, array($base_str[0], $end_str[0]));
		//$sobscr_info_2 = "Monthly Subscription Fee:<br /><strong>Gh&#162;<span>".$factory[5][5]."</span></strong>";
		$sobscr_info_2 = general_display_info(1, 2, array($factory[5][5]));
		//$arr_2 = array($base_str, $end_str);
		$arr_2 = array($sobscr_info_1, $sobscr_info_2, $base_str, $end_str);
		$arr_3 = array($first_used_days, $all_days, $last_used_days, $last_days);
		
		$arr_4 = $misceObjs->date_difference($end->getTimestamp(), $now->getTimestamp());
		$sp = array($arr_1, $arr_2, $arr_3, $arr_4);
		//print_r($factory);
	}
	
	function system_info($controls){
		global $misceObjs;
		global $sp;
		
		$dir = array("v", "engine");
		$factory_sys_info_file = array($dir, "sys_info.json");
		$factory_sys_info = $misceObjs->openJSON_file("", $factory_sys_info_file, true);
		
		$factory_sys_file = array($dir, "system.json");
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		
		$save = false;
		if($controls[0] == 1){
			$factory_sys_info[$controls[1]][0] = $controls[2];
			$save = true;
			//$sp = array($controls, 0, "", false);
		}
		
		$active = true;
		if($controls[0] == 0){
			$now = date("Y-m-d");
			if($now > $factory_sys_info[$controls[1]][1]){
				$active = false;
				$factory_sys_info[$controls[1]][0] = 0;
				$save = true;
			}
		}
		
		if($save){
			$factory_sys_info = $misceObjs->openJSON_file($factory_sys_info, $factory_sys_info_file, false, false);
		}
		
		$state = $factory_sys_info[$controls[1]][0];
		if($controls[0] == 0){
			$inscription = general_display_info(1, 3, array());
			//$sp = array($controls[1], $state, $inscription, $active);
			$sp = array($controls, $state, $inscription, $active);
		}
		
		if($controls[0] == 2){
			$sp = array($controls, $state, array(), false);
		}
		//print_r($sp);
		
		// Type 1 is for detecting pending SMS, Email, WhatsApp etc.
		/*if($controls[0] == 3){
			$factory_sms_file = array($dir, "sms.json");
			$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
			
			$factory_sys_info[1][0] == 0;
			if(count($factory_sms) >= 1){
				$factory_sys_info[1][0] == 1;
			}
			$factory_sys_info = $misceObjs->openJSON_file($factory_sys_info, $factory_sys_info_file, false);
		}*/
		
		//$sp = $detector;
		//$sp = "Look over here..";
	}
	
	$json = json_encode(array("sp"=>$sp, "return_mode"=>$return_mode));
	echo $json;
?>