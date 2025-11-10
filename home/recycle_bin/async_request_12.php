<?php
	require_once("../all_includes.php");
	require_once("mixed_obj_funcs.php");
?>
<?php
	//	***	THIS PAGE IS CONNECTED TO main.js	***	//
	
	//$caption = @$_REQUEST['caption'];
	//$cap_allowed = @$_REQUEST['cap_allowed'];
	//$print_content = @$_REQUEST['content'];
	
	//$mode = @$_REQUEST['mode'];
	//$content = @$_REQUEST['content'];
	$mode = "save_prog_set";
	//$content = array(array(2, 3, 7, 8, 9, 10, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25), 1, "The Entire Church");
	$content = array(1);
	
	
	/*$all_ids = array();
	$all_rec = $new_member->find_all();
	while($rec = $database->get_selectedResults($all_rec)){
		$all_ids[] = $rec['id'];
	}
	$mode = "list_mems";
	$content = array($all_ids, "Attendance Register On Thursday April 22, 2021 For [ The Entire Church ]: PRESENTEES", "The Entire Church");*/
	
	
	$misceObjs->request_dir("membership_data");
	$dir = $misceObjs->get_dir_2.DS;
	
	if(!is_dir($dir)){
		mkdir($dir, 0744, false);
	}
	
	//if(isset($print_content)){
	if(isset($mode)){
		//$print_content = array();
		//$print_content[] = $print_content;
		
		if($mode == "mem_page"){
			$print_caption = array();
			//$print_caption[] = $cap_allowed;
			//$print_caption[] = ($cap_allowed == "true") ? $caption : "";
			$print_caption[] = $content[2];
			$print_caption[] = ($content[2] == "true") ? $content[1] : "";
			
			$written;
			//if($misceObjs->log_file("w", $content[3], "print", "print_content.txt", false)){
			if($misceObjs->log_file("w", $content[3], "print", "print_content.txt")){
				//$misceObjs->log_file("w", $print_caption, "print", "other.txt", false);
				$misceObjs->log_file("w", $print_caption, "print", "other.txt");
				$written = "File successfully written...";
			}else{
				$written = "Writing file could not complete...";
			}
			
			$json = json_encode(array("data"=>$written));
			echo $json;
		}
		if($mode == "mem_data"){
			save_mem_data($content);
		}
		if($mode == "list_mems"){
			save_all_mems($content);
		}
		if($mode == "all_mem_data"){
			save_all_mem_data($content);
		}
		if($mode == "all_mem_tmp_data"){
			save_all_tmp_mems($content);
		}
		if($mode == "save_prog_set"){
			//save_prog_set($content);
			save_prog_set($content);
		}
	}
	
	function save_mem_data($id){
		global $database;
		global $new_member;
		global $new_img;
		global $img_parent;
		global $new_group_labels;
		global $new_group_names;
		global $new_rank;
		global $new_rank_hldr;
		global $misceObjs;
		
		global $dir;
		
		$objPHPExcel = new PHPExcel();
		
		$alphabet = range('A', 'Z');
		$all_columns = array();
		for($i=0; $i<count($alphabet); $i++){
			$all_columns[] = range('A', 'Z');
		}
		
       	//$system = $new_system->find_by_id(1, "id");
		$directory = array("v", "engine");
		$factory_file = array($directory, "system.json");
		$factory = $misceObjs->openJSON_file("", $factory_file, true);
		
		$mem_rec = $new_member->find_by_id($id, "id");
		$img_rec = $new_img->find_by_id($mem_rec->id, "member_id");
		$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
		$smallImg_2		= $img_parent->small_image_location;
		
		$fullname = $mem_rec->firstname." ";
		$fullname .= ($mem_rec->othernames == "") ? "" : $mem_rec->othernames." ";
		$fullname .= $mem_rec->lastname;
		
		$dob = new DateTime(date('Y-m-d H:i:s', strtotime($mem_rec->dob)));
		$now = $misceObjs->nowDt_InUnixTS(time());
		$age_diff = $misceObjs->date_difference($now, $dob->getTimestamp());
		$dob_str = $misceObjs->dateTo_string($mem_rec->dob);
		$dob = ($mem_rec->dob != "0000-00-00") ? $dob_str[0].". ({$age_diff[0]} years old.)" : "";
		
		$baptism = ($mem_rec->dobapt != "0000-00-00") ? "On: ".$dobapt_str[0] : "";
		$baptism .= (!empty($mem_rec->baptby)) ? " ".$mem_rec->baptby : "";
		$occup = (!empty($mem_rec->occupation)) ? $mem_rec->occupation : "";
		
		$residence = "";
		if(!empty($mem_rec->residence)){
			$residence = "Lives in: ".$mem_rec->residence.".";
		}
		if(!empty($mem_rec->house_number)){
			$residence .= " House no.: ".$mem_rec->house_number;
		}
		
		$contact = "";
		if($mem_rec->contact_number != 0){
			$contact .= "Number: ";
			$contact .= "0".$mem_rec->contact_number.".";
		}
		if(!empty($mem_rec->email)){
			$contact .= " ";
			$contact .= "Email: ";
			$contact .= $mem_rec->email;
		}
		
		$position = "";
		if($mem_rec->groups == 1){
			$all_labels = $new_group_labels->find_all();
			while($rec_1 = $database->get_objectResults($all_labels)){
				if($rec_1->status == 1){
					$compose_pos = "[ ";
					$compose_pos .= truncate_name($rec_1->name);
					$compose_pos .= " => ";
					$get_pos = array();
					
					$grp_name = $new_group_names->findMultiple_by_id($rec_1->id, "label_id");
					while($rec_2 = $database->get_objectResults($grp_name)){
						$grp_table = $misceObjs->group_table_names($rec_2->id, $rec_2->name);
						$sql = " select * from ".$grp_table." where member_id=".$mem_rec->id." ";
						$query = $database->all_Queries($sql);
						$ret_num = $database->get_numOFrows($query);
						if($ret_num > 0){
							$compose_pos .= truncate_name($rec_2->name);
							$compose_pos .= ", ";
							$get_pos[] = 1;
						}else{
							$get_pos[] = 0;
						}
						/*while($record = $database->get_associativeResults($query)){
							if(is_numeric($record['member_id'])){
								$rank_dep = ranks_and_deps($rec_2->id, false);
								$position .= $rank_dep.", ";
							}
						}*/
					}
					$compose_pos .= " ], ";
					
					if($misceObjs->val_exist(1, $get_pos)){
						$position .= $compose_pos;
					}
				}
			}
		}
		
		$welfare = ($mem_rec->welfare == 1) ? "Yes, Part of Welfare" : "";
		
		$parents_details = "";
		if(!empty($mem_rec->father_alive)){
			$parents_details .= "Father's Name: ";
			$parents_details .= $mem_rec->father_alive;
		}
		if(!empty($mem_rec->mother_alive)){
			$parents_details .= " Mother's Name: ";
			$parents_details .= $mem_rec->mother_alive;
		}
		
		$suffix_1 = ($mem_rec->have_child == 1) ? "" : "ren";
		$marital_stat = "{$mem_rec->marital_stat} ";
		$marital_stat .= ($mem_rec->have_child > 0) ? "with: ".$mem_rec->have_child." child{$suffix_1}" : "";
		
		$ranks = "";
		$all_ranks = $new_rank_hldr->findMultiple_by_id($mem_rec->id, "member_id");
		$ret_num = $database->get_numOFrows($all_ranks);
		if($ret_num >= 1){
			while($rec = $database->get_associativeResults($all_ranks)){
				$rank = $new_rank->find_by_id($rec['rank_id'], "id");
				$rank_dep = ranks_and_deps($rec['grp_id'], true);
				$ranks .= $rank->rank." ".$rank_dep.",                          ";
				
			}
		}
		
		$date_reg = date("l F d, Y", strtotime($mem_rec->register_date));
		
		
		$org_init = strtoupper($factory[2][0]).", ".strtoupper($factory[2][1]);
		$a_cont = array($org_init, "MEMBERSHIP INFORMATION", "", "Membership ID:", "Name:", "Date Of Birth:", "Baptism Details:", "Nationality:", "Occupation:", "Residence Details:", "Contact Details:", "Groups Affiliated:", "Welfare Status:", "Parents Details:", "Marital Status:", "Positions:", "Date Registered:");
		
		$b_cont = array("", "", "", $mem_rec->id, $fullname, $dob, $baptism, $mem_rec->nation, $occup, $residence, $contact, $position, $welfare, $parents_details, $marital_stat, $ranks, $date_reg);
		
		$all_rows = array($a_cont, $b_cont);
		for($i=0; $i<count($all_rows); $i++){
			for($j=0; $j<count($all_rows[$i]); $j++){
				$column = $all_columns[$j][$i];
				$row = $j+1;
				$cell = $column.$row;
				$value = $all_rows[$i][$j];
				$objPHPExcel->getActiveSheet()->SetCellValue($cell, $value);
				$objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(25);
				
				if($row == 3){
					$objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(120);
				}
				if($column == "B" && $row == 4){
					$objPHPExcel->getActiveSheet()->setCellValueExplicit($cell, $value, PHPExcel_Cell_DataType::TYPE_STRING);
				}
				$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
				
				//echo $row." ";
				//print_r($all_rows[$i][$j]);
				//echo "<br />";
			}
			//echo "<br />";
			//echo "<br /><br />";
		}
		
		$styleArray = array('borders'=>array('allborders'=>array('style'=>PHPExcel_Style_Border::BORDER_THIN)));
		$objPHPExcel->getActiveSheet()->getStyle('A1:B17')->applyFromArray($styleArray);
		$styleArray['font'] = array('bold'=>true);
		$objPHPExcel->getActiveSheet()->getStyle('A1:B2')->applyFromArray($styleArray);
		
		$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
		$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(60);
		$objPHPExcel->getActiveSheet()->mergeCells('A1:B1');
		$objPHPExcel->getActiveSheet()->mergeCells('A2:B2');
		$objPHPExcel->getActiveSheet()->mergeCells('A3:B3');
		$objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle('A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		
		if($img_rec->img_available == 1){
			$gdImage = imagecreatefromjpeg("../../home/".$smallImg_2);
			
			$objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
			$objDrawing->setImageResource($gdImage);
			$objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
			$objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
			$objDrawing->setHeight(150);
			$objDrawing->setCoordinates('A3');
			$objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
		}else{
			$objPHPExcel->getActiveSheet()->SetCellValue('A3', "No Image.");
		}
		
		$ohjWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		//$ohjWriter->save(str_replace('.php', '.xlsx', __FILE__));
		$ohjWriter->save($dir."{$mem_rec->id}_member_profile.xlsx");
			
		//$json = json_encode(array("data"=>$content));
		//echo $json;
	}
	
	function save_all_mems($contents){
		global $misceObjs;
		
		global $dir;
		global $combine_data;
		
		if(count($contents[0]) > 0){
			$mem_state = ($contents[1] == 0) ? "offed_mems" : "0_members";
			for($j=0; $j<count($contents[0]); $j++){
				$assoc_elem = array("id"=>$contents[0][$j]);
				//getMember_list_data(0, "0_members", $assoc_elem);
				getMember_list_data(0, $mem_state, $assoc_elem);
			}
			
			$objPHPExcel = new PHPExcel();
			
			$all_columns = range('A', 'Z');
			
			$directory = array("v", "engine");
			$factory_file = array($directory, "system.json");
			$factory = $misceObjs->openJSON_file("", $factory_file, true);
			
			$org_init = strtoupper($factory[2][0]).", ".strtoupper($factory[2][1]);
			$heading = array();
			$heading[] = array($org_init, "", "", "", "", "", "", "", "", "", "", "");
			for($i=2; $i<count($contents); $i++){;
				$heading[] = array($contents[$i], "", "", "", "", "", "", "", "", "", "", "");
			}
			$caption = array("S/N", "ID", "Name", "Date Of Birth", "Sex", "Residential/Digital Address", "Mobile Number", "Marital Status", "No. Of Children", "Occupation", "Tick", "ID");
			
			//$assoc_names = array("address", "age", "contnum", "date", "dobnum", "dobstring", "fn", "gender", "id", "img", "ln", "maritalstat", "month", "name_1", "name_2", "numchildren", "occupation", "on", "yEnded", "yJoined", "year");
			$assoc_names = array("num", "id_1", "fullname", "dobnum", "gender", "address", "contnum", "maritalstat", "numchildren", "occupation", "tick", "id_2");
			$all_rows = array();
			for($i=0; $i<count($combine_data[0]); $i++){
				$value_set = array();
				foreach($combine_data[0][$i] as $key => $value){
					if($misceObjs->val_exist($key, $assoc_names)){
						$this_key = $assoc_names[$misceObjs->valIn_arr];
						if($this_key == "gender"){
							$value = ($value == "Male") ? "M" : "F";
						}
						if($this_key == "dobstring"){
							$value = $value[0];
						}
						$value_set[$this_key] = $value;
					}else{
						$value = $combine_data[0][$i]["fn"]." ";
						$value .= $combine_data[0][$i]["on"];
						$value .= " ".$combine_data[0][$i]["ln"];
						$value_set["fullname"] = $value;
						
						$value = $combine_data[0][$i]["id"];
						$value_set["id_1"] = $value;
						
						$value = $combine_data[0][$i]["address"];
						$value .= " ".$combine_data[0][$i]["hse_num"]; 
						$value_set["address"] = $value;
						
						$value = "[             ]";
						$value_set["tick"] = $value;
						
						$value = $combine_data[0][$i]["id"];
						$value_set["id_2"] = $value;
						
						$value = $i+1;
						// All ints must be converted to strings
						$value_set["num"] = "{$value}";
						
						// To add more just compose & assign eg.
						# $value = $contents[$i]["some_val"];
						# $value_set["this_assoc"] = $value;
					}
				}
				$all_rows[] = $value_set;
			}
			
			function rearrange_assocArr($n, $arr_1, $arr_2, $composer){
				if($n < count($arr_1)){
					$composer[] = $arr_2[$arr_1[$n]];
					return rearrange_assocArr($n+=1, $arr_1, $arr_2, $composer);
				}else{
					return $composer;
				}
			}
			$hold_rows = $all_rows;
			$all_rows = array();
			for($i=0; $i<count($heading); $i++){
				$all_rows[] = $heading[$i];
			}
			$all_rows[] = $caption;
			for($i=0; $i<count($hold_rows); $i++){
				$all_rows[] = rearrange_assocArr(0, $assoc_names, $hold_rows[$i], array());
			}
			
			for($i=0; $i<count($all_rows); $i++){
				$row = $i+1;
				//echo $row.": ";
				for($j=0; $j<count($all_rows[$i]); $j++){
					$column = $all_columns[$j];
					$cell = $column.$row;
					$value = $all_rows[$i][$j];
					//echo $cell.": ".$value.", ";
					//echo $value.", ";
					
					$objPHPExcel->getActiveSheet()->SetCellValue($cell, $value);
					$objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(30);
					$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(10);
					
					$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
					$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					
					if($j == 2){
						$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(30);
						$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
					}
					if($j == 3 || $j == 5 || $j == 6 || $j == 9){
						$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(20);
					}
					if($j == 5 || $j == 9){
						$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setWrapText(true);
					}
		
					
					$objPHPExcel->getActiveSheet()->setCellValueExplicit($cell, $value, PHPExcel_Cell_DataType::TYPE_STRING); 
				}
				//echo "<br />";
			}
			
			$total_num = count($contents[0]);
			$last_row = count($all_rows)+1;
			$objPHPExcel->getActiveSheet()->SetCellValue("A".$last_row, "TOTAL:");
			$objPHPExcel->getActiveSheet()->SetCellValue($all_columns[$j-1].$last_row, "{$total_num}");
			$objPHPExcel->getActiveSheet()->getRowDimension($last_row)->setRowHeight(30);
			$objPHPExcel->getActiveSheet()->mergeCells("A".$last_row.":".$all_columns[$j-2].$last_row);
			
			$objPHPExcel->getActiveSheet()->getStyle("A".$last_row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$objPHPExcel->getActiveSheet()->getStyle("A".$last_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
			
			$objPHPExcel->getActiveSheet()->getStyle($all_columns[$j-1].$last_row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$objPHPExcel->getActiveSheet()->getStyle($all_columns[$j-1].$last_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
			
			$styleArray = array('borders'=>array('allborders'=>array('style'=>PHPExcel_Style_Border::BORDER_THIN)));
			$objPHPExcel->getActiveSheet()->getStyle('A1:'.$all_columns[$j-1].$last_row)->applyFromArray($styleArray);
			
			$styleArray['font'] = array('bold'=>true);
			for($i=0; $i<count($heading); $i++){
				//$objPHPExcel->getActiveSheet()->getStyle('A1:'.$all_columns[$j-1].$i)->applyFromArray($styleArray);
				$cell_1 = 'A'.($i+1);
				$cell_2 = $all_columns[$j-1].($i+1);
				$objPHPExcel->getActiveSheet()->mergeCells($cell_1.':'.$cell_2);
				$objPHPExcel->getActiveSheet()->getStyle($cell_1.':'.$cell_1)->applyFromArray($styleArray);
			}
			$objPHPExcel->getActiveSheet()->getStyle('C'.(count($heading)+1).':'.$all_columns[$j-1].(count($heading)+1))->getAlignment()->setWrapText(true);
			
			$ohjWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
			
			$filename = ($contents[1] == 0) ? "Inactive Members" : "Active Members";
			$filename .= " ".date("Y-m-d");
			//$ohjWriter->save(str_replace('.php', '.xlsx', __FILE__));
			$ohjWriter->save($dir.$filename.".xlsx");
		
			//$json = json_encode(array("data"=>$all_columns));
			//echo $json;
		}
	}
	
	function save_all_mem_data($ids){
		foreach($ids as $id){
			save_mem_data($id);
		}
	}
	
	function save_all_tmp_mems($contents){
		global $misceObjs;
		global $dir;
		
		$tmp_mems_file = array("attendance", "tmp_members.json");
		$tmp_mems = $misceObjs->openJSON_file("", $tmp_mems_file, true);
		
		$objPHPExcel = new PHPExcel();
		
		$all_columns = range('A', 'Z');
	
		$directory = array("v", "engine");
		$factory_file = array($directory, "system.json");
		$factory = $misceObjs->openJSON_file("", $factory_file, true);
		
		$org_init = strtoupper($factory[2][0]).", ".strtoupper($factory[2][1]);
		$heading = array();
		$heading[] = array($org_init, "", "", "", "", "");
		for($i=0; $i<count($contents); $i++){;
			$heading[] = array($contents[$i], "", "", "", "", "");
		}
		$caption = array("S/N", "Name", "Sex", "Mobile Number", "Showed Up On", "Tick");
		
		$all_rows = array();
		//$tmp_mems_data = $misceObjs->getAllJSON_assocContent($tmp_mems[0]);
		//$all_data = array();
		$tmp_mems_data = array();
		$years = array_keys($tmp_mems[0]);
		for($i=0; $i<count($years); $i++){
			$value_set = array();
			$all_months = array_keys($tmp_mems[0][$years[$i]]);
			for($j=0; $j<count($all_months); $j++){
				$assoc_names = array_keys($tmp_mems[0][$years[$i]][$all_months[$j]]);
				$get_data = array();
				for($k=0; $k<count($assoc_names); $k++){
					$this_data = $tmp_mems[0][$years[$i]][$all_months[$j]][$assoc_names[$k]];
					$get_data[] = $this_data;
				}
				$tmp_mems_data[] = $get_data;
			}
		}
		
		$sn = 0;
		for($i=0; $i<count($tmp_mems_data); $i++){
			for($j=0; $j<count($tmp_mems_data[$i]); $j++){
				$value_set_1 = array();
				for($k=0; $k<count($tmp_mems_data[$i][$j]); $k++){
					$value_set_2 = array();
					$each_data = $tmp_mems_data[$i][$j][$k];
					//print_r($each_data[0][0]);
					//echo "<br />";
					
					$sn += 1;
					$value = "{$sn}";
					$value_set_2[] = $value;
					
					$value = $each_data[0][0];
					$value .= ($each_data[0][1] != "") ? " ".$each_data[0][1] : "";
					$value .= " ".$each_data[0][2];
					$value_set_2[] = $value;
					
					$value = $each_data[1][0];
					$value_set_2[] = $value;
					
					$value = "0".$each_data[1][1];
					$value_set_2[] = $value;
					
					$value = $each_data[1][3][0];
					$value_set_2[] = $value;
					
					$value = "[             ]";
					$value_set_2[] = $value;
					
					$value_set_1[] = $value_set_2;
				}
				//print_r($value_set_1);
				//echo "<br />";
				$all_rows[] = $value_set_1;
			}
		}
		
		$hold_rows = $all_rows;
		$all_rows = array();
		for($i=0; $i<count($heading); $i++){
			$all_rows[] = $heading[$i];
		}
		$all_rows[] = $caption;
		
		for($i=0; $i<count($hold_rows); $i++){
			for($j=0; $j<count($hold_rows[$i]); $j++){
				//print_r($hold_rows[$i][$j]);
				//echo "<br />";
				$all_rows[] = $hold_rows[$i][$j];
			}
		}
		//print_r($all_rows);
		
		for($i=0; $i<count($all_rows); $i++){
			$row = $i+1;
			for($j=0; $j<count($all_rows[$i]); $j++){
				$column = $all_columns[$j];
				$cell = $column.$row;
				$value = $all_rows[$i][$j];
				//echo $value.", ";
				
				$objPHPExcel->getActiveSheet()->SetCellValue($cell, $value);
				$objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(30);
				$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(10);
				
				
				$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
				$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
				
				if($j == 1){ // When it's the name, align left
					$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(30);
					$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				}
				
				if($j == 3 || $j == 4){
					$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(20);
				}
					
				$objPHPExcel->getActiveSheet()->setCellValueExplicit($cell, $value, PHPExcel_Cell_DataType::TYPE_STRING);
			}
			//echo "<br />";
		}
			
		// LAST ROW WHICH IS TOTAL
		$last_row = count($all_rows)+1;
		$objPHPExcel->getActiveSheet()->SetCellValue("A".$last_row, "TOTAL:");
		$objPHPExcel->getActiveSheet()->SetCellValue($all_columns[$j-1].$last_row, "{$sn}");
		$objPHPExcel->getActiveSheet()->getRowDimension($last_row)->setRowHeight(30);
		$objPHPExcel->getActiveSheet()->mergeCells("A".$last_row.":".$all_columns[$j-2].$last_row);
		// Centering the last row
		// Cell A.last-row
		$objPHPExcel->getActiveSheet()->getStyle("A".$last_row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle("A".$last_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		// Cell B.last-row
		$objPHPExcel->getActiveSheet()->getStyle($all_columns[$j-1].$last_row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle($all_columns[$j-1].$last_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		
		// Bolden First Row Borders
		$styleArray = array('borders'=>array('allborders'=>array('style'=>PHPExcel_Style_Border::BORDER_THIN)));
		$objPHPExcel->getActiveSheet()->getStyle('A1:'.$all_columns[$j-1].$last_row)->applyFromArray($styleArray);
		
		// Bolden All Headings Font
		$styleArray['font'] = array('bold'=>true);
		for($i=0; $i<count($heading); $i++){
			$cell_1 = 'A'.($i+1);
			$cell_2 = $all_columns[$j-1].($i+1);
			$objPHPExcel->getActiveSheet()->mergeCells($cell_1.':'.$cell_2);
			$objPHPExcel->getActiveSheet()->getStyle($cell_1.':'.$cell_1)->applyFromArray($styleArray);
		}
		
		$objPHPExcel->getActiveSheet()->getStyle('B3:'.$all_columns[$j-1].'3')->getAlignment()->setWrapText(true);
		
		$ohjWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		//$ohjWriter->save(str_replace('.php', '.xlsx', __FILE__));
		$ohjWriter->save($dir."Temporary Members Data.xlsx");
	}
	
	function save_prog_set($content){
		for($i=0; $i<count($content); $i++){
			save_all_progs($content[$i]);
		}
	}
	
	function save_all_progs($action){
		global $misceObjs;
		global $dir;
		
			//$indexes = $action;
			// Program Set: $factory_prog[0][$indexes[0]]
			// Index 0: $factory_prog[0][$indexes[0]][0]
			// Overall Theme: $factory_prog[0][$indexes[0]][2]
			// Day: $factory_prog[0][$indexes[0]][0][$indexes[1]]
			// Day Data: $factory_prog[0][$indexes[0]][0][$indexes[1]][0]
			// Day Theme: $factory_prog[0][$indexes[0]][0][$indexes[1]][1]
			// Sel Prog: $factory_prog[0][$indexes[0]][0][$indexes[1]][0][$indexes[2]]
			// Sel Prog Data: $factory_prog[0][$indexes[0]][0][$indexes[1]][0][$indexes[2]][0]
			// Sel Prog Name: $factory_prog[0][$indexes[0]][0][$indexes[1]][0][$indexes[2]][1]
			// Sel Activity Row: $factory_prog[0][$indexes[0]][0][$indexes[1]][0][$indexes[2]][0][0]
			// Sel Data Row: $factory_prog[0][$indexes[0]][0][$indexes[1]][0][$indexes[2]][0][1]
		
		$objPHPExcel = new PHPExcel();
		
		$all_columns = range('A', 'Z');
		
		$factory_prog_file = array("attendance", "programs.json");
		$factory_prog = $misceObjs->openJSON_file("", $factory_prog_file, true);
		$all_progs = $factory_prog[0];
		
		$directory = array("v", "engine");
		$factory_sys_file = array($directory, "system.json");
		$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
		
		$heading = array();
		$org_init = strtoupper($factory_sys[2][0]).", ".strtoupper($factory_sys[2][1]);
		
		$index_0 = $all_progs[$action][0];
		//print_r($index_0);
		$col_len = 0;
		$all_rows = array();
		for($i=0; $i<count($index_0); $i++){ // Index 0 is parent array to all the days
			$day_data = $index_0[$i][0];
			$day_theme = $index_0[$i][1];
			$day_date = $index_0[$i][2][0];
			$day_num = $index_0[$i][2][1];
			$all_rows[] = array("Day ".$day_num."; Theme: ".$day_theme."; ".$day_date[0], 0);
			$each_prog = array();
			if(count($day_data) > 0){
				for($j=0; $j<count($day_data); $j++){
					$activities = $day_data[$j][0][0];
					$mem_data = $day_data[$j][0][1];
					if(count($activities) > $col_len){
						$col_len = count($activities);
					}
					$compose_data = array();
					for($k=0; $k<count($activities); $k++){
						$this_data = "";
						if(count($mem_data[$k]) > 0){
							for($l=0; $l<count($mem_data[$k]); $l++){
								$this_data .= "Name: ".$mem_data[$k][$l][1];
								$this_data .= " Contact: ".$mem_data[$k][$l][2]." ";
							}
						}else{
							$this_data .= "";
						}
						$compose_data[] = $this_data;
					}
					$prog_name = $day_data[$j][1];
					$each_prog[] = array($prog_name, 0);
					$each_prog[] = array($activities, 2);
					$each_prog[] = array($compose_data, 2);
				}
			}else{
				$each_prog[] = array("", 1);
			}
			$all_rows[] = array($each_prog, 2);
		//echo "<br />";
		//echo "<br />";
		}
		
		$compose_heading_1 = array();
		$compose_heading_2 = array();
		$compose_heading_3 = array();
		
		$compose_heading_1[0] = $org_init;
		$from_to = "From: ".$all_progs[$action][1][0][0]." To: ".$all_progs[$action][1][1][0];
		if($all_progs[$action][1][2] == 1){
			$from_to = "On: ".$all_progs[$action][1][0][0];
		}
		$compose_heading_2[0] = $all_progs[$action][2];
		$compose_heading_3[0] = $from_to;
		
		for($i=1; $i<$col_len; $i++){
			$compose_heading_1[$i] = "";
			$compose_heading_2[$i] = "";
			$compose_heading_3[$i] = "";
		}
		$heading[] = $compose_heading_1;
		$heading[] = $compose_heading_2;
		$heading[] = $compose_heading_3;
		//print_r($all_rows);
		//echo "<br />";
		//echo "<br />";
		
		$hold_rows = $all_rows;
		for($i=0; $i<count($all_rows); $i++){
			if($all_rows[$i][1] == 0){
				$compose_heading_4 = array();
				$compose_heading_4[0] = $all_rows[$i][0];
				for($j=1; $j<$col_len; $j++){
					$compose_heading_4[$j] = "";
				}
				$all_rows[$i][0] = $compose_heading_4;
			}else{
				for($j=0; $j<count($all_rows[$i][0]); $j++){
					if($all_rows[$i][0][$j][1] == 0){
						$compose_heading_5 = array();
						$compose_heading_5[0] = $all_rows[$i][0][$j][0];
						for($k=1; $k<$col_len; $k++){
							$compose_heading_5[$k] = "";
						}
						$all_rows[$i][0][$j][0] = $compose_heading_5;
					}else{
						if($all_rows[$i][0][$j][1] == 1){
							$compose_heading_6 = array();
							for($k=0; $k<$col_len; $k++){
								$compose_heading_6[$k] = "";
							}
							$all_rows[$i][0][$j][0] = $compose_heading_6;
						}else{
							if($col_len > count($all_rows[$i][0][$j][0])){
								$curr_len = count($all_rows[$i][0][$j][0]);
								for($k=$curr_len; $k<$col_len; $k++){
									$all_rows[$i][0][$j][0][$k] = "";
								}
						//print_r($all_rows[$i][0][$j][0]);
						//echo "<br />";
						//echo "<br />";
							}
						}
					}
				}
			}
		}
		//print_r($all_rows);
		//echo "<br />";
		//echo "<br />";
		
		$hold_rows = $all_rows;
		$all_rows = array();
		$rowspan = array();
		for($i=0; $i<count($hold_rows); $i++){
			if($hold_rows[$i][1] == 0){
				// 1: Identify in-between colspan
				$all_rows[] = array($hold_rows[$i][0], 1);
			}else{
				for($j=0; $j<count($hold_rows[$i][0]); $j++){
					if($hold_rows[$i][0][$j][1] == 0){
						// 1: Identify in-between colspan
						$all_rows[] = array($hold_rows[$i][0][$j][0], 1);
					}else{
						if($hold_rows[$i][0][$j][1] == 1){
							$all_rows[] = array($hold_rows[$i][0][$j][0], 0);
						}else{
							//print_r($hold_rows[$i][0][$j][0]);
							$all_rows[] = array($hold_rows[$i][0][$j][0], 0);
						}
					}
				}
			}
		}
		
		//$merged = array_merge($hold_rowspan, $rowspan);
		//$filter_rowspan = $misceObjs->compare_contents(array(1, 0), $merged, array());
		
		
		$hold_rows = $all_rows;
		$all_rows = array();
		for($i=0; $i<count($heading); $i++){
			$all_rows[] = $heading[$i];
		}
		for($i=0; $i<count($hold_rows); $i++){
			$all_rows[] = $hold_rows[$i];
		}
		$hold_rows = array();
		
		$filter_rowspan = array();
		$filter_data_row = array();
		$find_data = 0;
		for($i=count($heading); $i<count($all_rows); $i++){
			if(count($all_rows[$i]) > 1){
				if($all_rows[$i][1] == 1){
					// Get identified colspan indexes
					$filter_rowspan[] = $i+1;
				}
				if($all_rows[$i][1] == 0){
							if($find_data == 1){
								$filter_data_row[] = $i+1;
								$find_data = 0;
							}else{
								$find_data ++;
							}
							//echo $find_data;
							//echo "<br />";
				}
				$all_rows[$i] = $all_rows[$i][0];
			}
		}
		for($i=0; $i<count($all_rows); $i++){
			$row = $i+1;
			for($j=0; $j<count($all_rows[$i]); $j++){
				$column = $all_columns[$j];
				$cell = $column.$row;
				$value = $all_rows[$i][$j];
				//print_r($value);
				//echo $value;
				//echo "<br />";
				
				$objPHPExcel->getActiveSheet()->SetCellValue($cell, $value);
				$objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(30);
				$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(30);
				
				
				$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
				$objPHPExcel->getActiveSheet()->getStyle($cell)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		
				if($row >= count($heading)){
					if($col_len >= 1){
						$objPHPExcel->getActiveSheet()->getStyle('A'.$row.':'.$all_columns[$col_len-1].$row)->getAlignment()->setWrapText(true);
					}
				}
					
				$objPHPExcel->getActiveSheet()->setCellValueExplicit($cell, $value, PHPExcel_Cell_DataType::TYPE_STRING);
			}
		}
		$last_row = count($all_rows)+1;
		
		// Bolden First Row Borders
		$styleArray = array('borders'=>array('allborders'=>array('style'=>PHPExcel_Style_Border::BORDER_THIN)));
		if($col_len >= 1){
			$objPHPExcel->getActiveSheet()->getStyle('A1:'.$all_columns[$col_len-1].$last_row)->applyFromArray($styleArray);
		}
		
		if($col_len >= 1){
			// Bolden All Headings Font
			// Colspan Heading
			$styleArray['font'] = array('bold'=>true);
			for($i=0; $i<count($heading); $i++){
				$cell_1 = 'A'.($i+1);
				$cell_2 = $all_columns[$col_len-1].($i+1);
				$objPHPExcel->getActiveSheet()->mergeCells($cell_1.':'.$cell_2);
				$objPHPExcel->getActiveSheet()->getStyle($cell_1.':'.$cell_1)->applyFromArray($styleArray);
			}
			// Bolden All Headings Font
			// Colspan Inbetween indexes
			for($i=0; $i<count($filter_rowspan); $i++){
				$num = $filter_rowspan[$i];
				$cell_1 = 'A'.$num;
				$cell_2 = $all_columns[$col_len-1].$num;
				$objPHPExcel->getActiveSheet()->mergeCells($cell_1.':'.$cell_2);
				$objPHPExcel->getActiveSheet()->getStyle($cell_1.':'.$cell_1)->applyFromArray($styleArray);
			}
		}
		
		$ohjWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		//$ohjWriter->save($dir."Programs Set {$action} ".date("Y-m-d").".xlsx");
		
		//$json = json_encode(array("data"=>$indexes));
		//echo $json;
	}
?>