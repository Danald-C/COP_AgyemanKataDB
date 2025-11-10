<?php
	
	/*	*** THESE ONLY CONTAINS MANY DIRRERENT KINDS OF OBJECTS ***	*/
	// ***************************************************** //
	class miscellaneousObjs{
		
		public static $errors = array();
		public static $success = array();
		
		public $combine_all_messages = array();
		
		public $base_expDate;
		public $renewed_expDate;
		public $warn_expDate;
		public $end_expDate;
		
		public $valIn_arr;
		
		public $get_dir_1;
		public $get_dir_2;
		
		//public $arr = array();
		
		public $member_id = 0; // This applies to system image
		public $file_name;
		public $large_image_name;
		public $small_image_name;
		public $img_available;
		
		
		
		
		public function images_name($composeSys_name, $remove_oldFile, $file){
			global $img_parent;
			
			$img_dirs = $img_parent->request_imgFile_dir();
			$pics = $file[0];
			
			$filename = $pics[0];
			$original = $img_dirs[0].DS.$img_dirs[1].DS.$file[1][4][$pics[0]];
			$cropped_large = $img_dirs[0].DS.$img_dirs[2].DS.$file[1][4][$pics[3]];
			$cropped_small = $img_dirs[0].DS.$img_dirs[2].DS.$file[1][4][$pics[4]];
			if($remove_oldFile){
				if(file_exists($original)){
					//if(!empty($file[1][4][$pics[0]]))
					unlink($original);
				}
				if(!empty($file[1][4][$pics[3]]) && file_exists($cropped_large)){
					//if(!empty($file[1][4][$pics[0]]))
					unlink($cropped_large);
				}
				if(!empty($file[1][4][$pics[4]]) && file_exists($cropped_small)){
					//if(!empty($file[1][4][$pics[0]]))
					unlink($cropped_small);
				}
			}
			$this->file_name = $file[1][4][$pics[0]];
			$this->img_available = $file[1][4][5];
			if($composeSys_name){
				$this->large_image_name = "system_large";
				$this->small_image_name = "system_small";
			}else{
				$this->large_image_name = $file[1][4][$pics[3]];
				$this->small_image_name = $file[1][4][$pics[4]];
			}
		}
		
		// Contents read from files comes with \n & others, remove all
		public function filterFile_contents($content){
			return trim(preg_replace('/\s\s+/', '', $content));
		}
		
		public function val_exist($val, $arr){
			if(count($arr) >= 1){
				foreach($arr as $k => $v){
					if($v == $val){
						$this->valIn_arr = $k;
						return true;
					}
				}
				return false;
			}else{
				return false;
			}
		}
		
		public function prependVal_toArr($val, $arr){
			$compose = array();
			$compose[] = $val;
			for($i=0; $i<count($arr); $i++){
				$compose[] = $arr[$i];
			}
			
			return $compose;
		}
		
		# $new_arr must be like this: array("name" => "value")
		public function splice_assoc_array_insert($old_arr, $new_arr, $offset){
			return array_slice($old_arr, 0, $offset, true) + $new_arr + array_slice($old_arr, $offset, NULL, true);
		}
		
		# $new_arr must be like this: array("name" => "value")
		public function splice_assoc_array($old_arr, $offset, $length=0, $new_arr, $state=true){
			$keys = array_keys($old_arr);
			$values = array_values($old_arr);
			
			if($state){
				array_splice($keys, $offset, $length, array_keys($new_arr));
				array_splice($values, $offset, $length, array_values($new_arr));
			}else{
				array_splice($keys, $offset, $length);
				array_splice($values, $offset, $length);
			}
			
			return array_combine($keys, $values);
		}
		
		# Return the index of an element that falls in-between an array()
		public function inbetween_index($n, $val, $arr=array()){
			if(!is_array($arr) || count($arr) == 0){
				return 0;
			}else{
				if($arr[$n] > $val){
					return $n;
				}else{
					$n += 1;
					//return $this->inbetween_index($n+=1, $val, $reg_ids);
					return ($n == count($arr)) ? $n : $this->inbetween_index($n, $val, $arr);
				}
			}
		}
		
		#$n: array(count, remove_index, array(count_up_to_number_to_remove, number_to_remove))
		#$arr_in: Incoming Array
		#$arr_out: Resulted Array
		#$mode: true'add element', false'remove element'
		public function spliceVal_inArr($n, $arr_in, $arr_out, $mode=false){
			if($mode){
				
			}else{
				if($n[0] < count($arr_in) && $n[2][1] <= count($arr_in)){
					if($n[0] == $n[1]){
						if($n[2][1] == 0){
							$n[2][1] = 1;
						}
						if($n[2][0] == 0){
							$n[2][0] = 1;
						}
						if($n[2][0]+1 <= $n[2][1]){
							$n[2][0] += 1;
							$n[1] += 1;
						}
					}else{
						$arr_out[$n[0]] = $arr_in[$n[0]];
					}
					$n[0] += 1;
					return $this->spliceVal_inArr($n, $arr_in, $arr_out, $mode);
				}else{
					return $arr_out;
				}
			}
		}
		
		public function save_userHistory($content, $id){
			$dir = array("v", "engine");
			$u_h_dir = array($dir, "user_history.json"); // User History
			
			$content .= $this->dateTo_string(date("Y-m-d"))[1]." at ".date("h:ia");
			$history = $this->openJSON_file("", $u_h_dir, true);
			$new_rec = "_".count($history);
			$$new_rec = array($content, $id);
			array_unshift($history, $$new_rec);
			for($i=0; $i<count($history); $i++){
				$history[$i][2] = $i;
			}
			$history = $this->openJSON_file($history, $u_h_dir, false, false);
			
			return $history;
		}
		
		// This will return only elements found after comparison
		// $merged = array_merge('array 1', 'array 2');
		// compare_contents(array(1'index 1', 0'index 0'), $merged, array()'output', false'matched/unmatched')
		public function compare_contents($n, $merged, $matched_elem, $matched=true){
			if($n[0] < count($merged)){
				if($matched){
					if($merged[$n[1]] == $merged[$n[0]]){
						$matched_elem[] = $merged[$n[0]];
					}
				}else{
					if($merged[$n[1]] != $merged[$n[0]]){
						$matched_elem[] = $merged[$n[0]];
					}
				}
				$n[1] += 1;
				if($n[1] == $n[0]){
					$n[1] = 0;
					$n[0] += 1;
				}
				return $this->compare_contents($n, $merged, $matched_elem);
			}else{
				return $matched_elem;
			}
		}
	
		# Takes array set in horizontal form eg.
		# arr_1(2, 5, 1)
		# arr_2(0, 4, 4)
		# arr_3(3, 1, 5)
		# And returns vertical form eg.
		# arr_1(2, 0, 3)
		# arr_1(5, 4, 1)
		# arr_1(1, 4, 5)
		public function getColumns_fromRows($n, $arr_set, $columns_data){
			for($i=0; $i<count($arr_set); $i++){
				$column_data[] = $arr_set[$i][$n];
			}
			$columns_data[] = $column_data;
			
			$n += 1;
			if($n != count($arr_set[0])){
				return $this->getColumns_fromRows($n, $arr_set, $columns_data);
			}else{
				return $columns_data;
			}
		}
		
		public function compose_id($n, $c_n, $composer){
			$replacement = array("-", "a", "b", "c", "d", "e", "f", "g", "h", "i", "j", "k", "l", "m", "n", "o", "p", "q", "r", "s", "t", "u", "v", "w", "x", "y", "z");
			if($n < count($c_n)){
			//if($n < 5){
				for($i=0; $i<count($replacement); $i++){
					if($c_n[$n] === $replacement[$i]){
						$composer[] = $i;
					}
				}
				return $this->compose_id($n+=1, $c_n, $composer);
			}else{
				return $composer;
			}
		}
		
		public function enc_dec_id($client_data, $controls, $mode=true){
			$return_data;
			if($mode){
				$client_name_encoded = "";
				for($i=0; $i<count($client_data[0]); $i++){
					$client_name_encoded .= $client_data[0][$i];
				}
				$client_name_encoded .= 0;
				$client_name_encoded .= $client_data[1][1];
				$client_name_encoded .= $controls[0];
				$client_name_encoded .= $controls[1];
				$client_name_encoded .= $controls[2];
				$client_name_encoded .= $controls[3];
				$client_name_encoded .= $client_data[1][0];
				$client_name_encoded .= "-";
				$client_name_encoded .= count(str_split($client_data[2][0]));
				$client_name_encoded .= "-";
				$client_name_encoded .= $client_data[2][1];
				
				$return_data = $client_name_encoded;
			}else{
				$client_name_decoded = "";
				for($i=0; $i<count($client_data[0]); $i++){
					$client_name_decoded .= $client_data[0][$i];
				}
				$client_name_decoded .= "-";
				$client_name_decoded .= $client_data[1][1];
				$client_name_decoded .= $controls[0];
				$client_name_decoded .= $controls[1];
				$client_name_decoded .= $controls[2];
				$client_name_decoded .= $controls[3];
				$client_name_decoded .= $client_data[1][0];
				$client_name_encoded .= "-";
				$client_name_encoded .= count(str_split($client_data[2][0]));
				$client_name_decoded .= "-";
				$client_name_decoded .= $client_data[2][1];
				
				$return_data = $client_name_decoded;
			}
			
			return $return_data;
		}
		
		public function compose_name($id, $time, $type){
			$this_name = $id;
			$this_name .= str_replace("-", "", $time);
			$this_name .= $type;
			
			return $this_name;
		}
		
		public function action_state($mode, $type=0){
			$dir = array("v", "engine");
			$sys_file = $this->openLog_file("r", $dir, "action_state.json");
			$sys_file = json_decode($sys_file[0], true);
			$sys_file[$type] = ($mode) ? 1 : 0;
			$sys_file = json_encode($sys_file);
			$this->log_file("w", $sys_file, $dir, "action_state.json");
		}
		
		// Open a JSON file OR Save
		public function openJSON_file($get_content, $arr, $mode, $in_plugins=true){
			if($mode){
				$get_content = $this->openLog_file("r", $arr[0], $arr[1]);
				$file_content = json_decode($get_content[0], true);
			}else{
				//$this->action_state(true, 1);
				
				$file_content = json_encode($get_content);
				//$this->log_file("w", $file_content, $arr[0], $arr[1], $in_plugins);
				/*if(is_array($arr[0])){
					if($this->val_exist("engine", $arr[0])){
						$this->log_file("w", $file_content, $arr[0], "bu_".$arr[1]);
					}
				}*/
				if($this->log_file("w", $file_content, $arr[0], $arr[1])){
					$from = $this->get_dir_1.DS.$arr[1];
					$to = $this->get_dir_2.DS.$arr[1];
					
					//$this->action_state(false, 1);
					
					// Backup for PLUGINS ONLY
					if($in_plugins && $this->dirExists($arr[0])){
						//$this->action_state(true, 2);
						if(copy($from, $to)){
							//$this->action_state(false, 2);
						}
					}
				}
				$file_content = $this->openJSON_file("", $arr, true);
			}
			
			return $file_content;
		}
		// Get OR Save an index of an already opened JSON file
		public function getJSON_assocContent($data_set, $value, $arr, $type=true){
			$this_name = $this->compose_name($arr[0], $arr[1], $arr[2]);
			$year = date("Y", strtotime($arr[1]));
			$month = date("m", strtotime($arr[1]));
			
			$data;
			if($type){
				if($value[0] == 0){
					unset($data_set[0][$this_name]);
					// After all associative elements are removed, an empty
					// array is remained, clear that empty array.
					if(count($data_set[0]) == 0){
						array_splice($data_set, 0, 1);
					}
					$data = $data_set;
				}
				if($value[0] == 1){
					$data_set[0][$this_name] = $value[1];
					$data = $data_set;
				}
				if($value[0] == 2){
					$data = $data_set[0][$this_name];
				}
				
				if($value[0] == 3){
					$data = false;
					if(count($data_set) > 0){
						if(count($data_set[0]) > 0){
							if(array_key_exists($this_name, $data_set[0])){
								$data = true;
							}
						}
					}
				}
				
				if($value[0] == 4){
					if(count($data_set) > 0){
						if(count($data_set[0]) > 0){
							if(array_key_exists($this_name, $data_set[0])){
								$existing_val = $data_set[0][$this_name];
								$data_set = $this->getJSON_assocContent($data_set, array(0, ""), $arr);
								$data_set = $this->getJSON_assocContent($data_set, array(1, $existing_val), $value[1]);
								$data = $data_set;
							}
						}
					}
				}
			}else{
				$data_set[0] = (isset($data_set[0])) ? $data_set[0] : array();
				$assoc_record = $this->assocRec_exists($data_set[0], $arr);
				$data_set[0] = $assoc_record[0];
				
				if($value[0] == 0){
					$array_keys = array_keys($data_set[0][$year][$month]);
					//unset($data_set[0][$year][$month][$this_name]);
					if($this->val_exist($this_name, $array_keys)){
						$data_set[0][$year][$month] = $this->splice_assoc_array($data_set[0][$year][$month], $this->valIn_arr, 1, array(), false);
					}
					// After all associative elements are removed, an empty
					// array is remained, clear that empty array.
					//if(count($data_set) == 0){
						//array_splice($data_set, 0, 1);
					//}
					$data = $data_set;
				}
				if($value[0] == 1){
					/*if(!isset($data_set[0])){
						$data_set[] = array();
					}
					if(!isset($data_set[0][$year])){
						$all_keys = array_keys($data_set[0]);
						$offset = $this->inbetween_index(0, $year, $all_keys);
						$data_set[0] = $this->splice_assoc_array_insert($data_set[0], array($year => array()), $offset);
					}
					if(!isset($data_set[0][$year][$month])){
						$all_keys = array_keys($data_set[0][$year]);
						$offset = $this->inbetween_index(0, $month, $all_keys);
						$data_set[0][$year] = $this->splice_assoc_array_insert($data_set[0][$year], array($month => array()), $offset);
					}*/
					$data_set[0][$year][$month][$this_name] = $value[1];
					$data = $data_set;
				}
				if($value[0] == 2){
					$data = $data_set[0][$year][$month][$this_name];
				}
				
				$level_arr = $data_set[0][$year][$month];
				if($value[0] == 3){
					//$data = false;
					/*if(count($data_set[0]) > 0){
						if(count($data_set[0][$year][$month]) > 0){
							if(array_key_exists($this_name, $level_arr)){
							//if(){
								echo "Rec exists!!..";
								$data = true;
							}
						}
					}*/
					
					$data = $assoc_record[1];
				}
				
				// Renaming. $value[1] = new name
				if($value[0] == 4){
					if(count($data_set) > 0){
						if(count($data_set[0]) > 0){
							if(array_key_exists($this_name, $level_arr)){
								// Hold the existing records content
								$existing_val = $level_arr[$this_name];
								// Remove the existing record
								$data_set = $this->getJSON_assocContent($data_set, array(0, ""), $arr, false);
								// Pass the existing content to the new record
								$data_set = $this->getJSON_assocContent($data_set, array(1, $existing_val), $value[1], false);
								$data = $data_set;
							}
						}
					}
				}
			}
			
			return $data;
		}
		
		public function assocRec_exists($data_set, $arr){
			$this_name = $this->compose_name($arr[0], $arr[1], $arr[2]);
			$year = date("Y", strtotime($arr[1]));
			$month = date("m", strtotime($arr[1]));
			
			$rec_exist = true;
			if(!isset($data_set)){
				$data_set[] = array();
				$rec_exist = false;
			}
			/*if(count($data_set) == 0){
				$data_set = $this->getJSON_assocContent($data_set, array(1, array()), $arr, false);
			}*/
			if(!isset($data_set[$year])){
				$all_keys = array_keys($data_set);
				$offset = $this->inbetween_index(0, $year, $all_keys);
				$data_set = $this->splice_assoc_array_insert($data_set, array($year => array()), $offset);
				$rec_exist = false;
			}
			if(!isset($data_set[$year][$month])){
				$all_keys = array_keys($data_set[$year]);
				$offset = $this->inbetween_index(0, $month, $all_keys);
				$data_set[$year] = $this->splice_assoc_array_insert($data_set[$year], array($month => array()), $offset);
				$rec_exist = false;
			}
			if(!isset($data_set[$year][$month][$this_name])){
				$data_set[$year][$month][$this_name] = array();
				$rec_exist = false;
			}
			return array($data_set, $rec_exist);
		}
		
		/*public function getAllJSON_assocContent($arr_data){
			$all_data = array();
			$years = array_keys($arr_data);
			for($i=0; $i<count($years); $i++){
				$value_set = array();
				$all_months = array_keys($arr_data[$years[$i]]);
				for($j=0; $j<count($all_months); $j++){
					$assoc_names = array_keys($arr_data[$years[$i]][$all_months[$j]]);
					$get_data = array();
					for($k=0; $k<count($assoc_names); $k++){
						$this_data = $arr_data[$years[$i]][$all_months[$j]][$assoc_names[$k]];
						$get_data[] = $this_data;
						//$get_data = array();
						//for($l=0; $l<count($this_data); $l++){
							//$get_data[] = $this_data[$l];
						//}
						//$all_data[] = $get_data;
					}
					$all_data[] = $get_data;
				}
			}
			
			return $all_data;
		}*/
		
		public function file_type($i, $ext, $cust=true){
			$types = array("json", "xml", "inc");
			$type;
			if($cust){
				$type = ".".$ext;
			}else{
				$type = ".".$types[$i];
			}
			return $type;
		}
		
		public function basic_info($index, $arr){ // Found in Plugins folder
			$dir = $this->plugins_path()."basic_info";
			$json_data = $this->openLog_file("r", $dir, "sri.json", false);
			$json_data = json_decode($json_data[0], true);
			
			$json_data[$index][0] = $arr[0];
			$json_data[$index][1] = $arr[1];
			
			$json_data = json_encode($json_data);
			$this->log_file("w", $json_data, $dir, "sri.json", false);
		}
		
		public function filter_type($type_name){
			return ($type_name == "members") ? "The Entire Congregation" : $type_name;
		}
		
		public function group_table_names($id, $name){
			$name = $id."_".strtolower($this->space_to_underscore($name));
			
			// If it's none of the specified charaters, replace with nothing
			$name = preg_replace('/[^A-Za-z0-9_\-]/', '', $name);
			
			$name = $this->justOne_char($name);
			
			return $name;
		}
		
		public function justOne_char($str){
			// If there are more than one hyphens, replace with just one
			$str =  preg_replace('/-+/', '-', $str);
			// If there are more than one underscores, replace with just one
			$str =  preg_replace('/_+/', '_', $str);
			
			return $str;
		}
		
		public function take_off_spaces($str){
			return str_replace(" ", "", $str);
		}
		
		public function space_to_underscore($str){
			return str_replace(" ", "_", $str);
		}
		
		public function get_spInfo($mem){
			$dir = array("v", "engine");
			//$file = $this->openLog_file("r", $dir, "sp.txt", true);
			$factory_file = array($dir, "system.json");
			$factory = $this->openJSON_file("", $factory_file, true);
			
			$this->base_expDate = $this->filterFile_contents($factory[5][0]);
			$this->renewed_expDate = $this->filterFile_contents($factory[5][1]);
			$this->warn_expDate = $this->filterFile_contents($factory[5][2]);
			$this->end_expDate = $this->filterFile_contents($factory[5][3]);
			
			//if(count($file) == 0){
			/*if(count($factory[5]) == 0){
				return true;
			}else{
				if($this->nowDt_InUnixTS(time()) >= $this->nowDt_InUnixTS($this->end_expDate) && $mem != 1){
					return false;
				}else{
					return true;
				}
			}*/
			if(count($factory[5]) > 0){
				if($this->nowDt_InUnixTS(time()) >= $this->nowDt_InUnixTS($this->end_expDate) && $mem != 1){
					return false;
				}else{
					return true;
				}
			}else{
				return false;
			}
		}
		
		// Is the current system time up-to date
		public static function checkSys_date($unix_now, $unix_sys_date){
			$now = date("Y-m-d", $unix_now);
			$sys_date = date("Y-m-d", $unix_sys_date);
			
			if($now < $sys_date){
				return false;
			}else{
				return true;
			}
		}
		
		// Params take Unix-TimeStamp
		//public function date_difference($first){
		public function date_difference($first, $second){
			//$date1 = $this->nowDt_InUnixTS(time());
			//$date2 = strtotime($first);
			$diff = abs(date($first) - date($second));
			
			$years = floor($diff / (365*60*60*24));
			$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
			$days = floor(($diff - $years * 365*60*60*24 - $months * 30*60*60*24) / (60*60*24));
			$hours = floor(($diff - $years * 365*60*60*24 - $months * 30*60*60*24 - $days * 60*60*24) / (60*60));
			$minutes = floor(($diff - $years * 365*60*60*24 - $months * 30*60*60*24 - $days * 60*60*24 - $hours * 60*60) / 60);
			$seconds = floor(($diff - $years * 365*60*60*24 - $months * 30*60*60*24 - $days * 60*60*24 - $hours * 60*60 - $minutes*60));
			
			$date_diff = array($years, $months, $days, $hours, $minutes, $seconds);
			
			return $date_diff;
		}
		
		// Takes actual date eg. 2011-04-22
		public function count_down_in_month($date){
			$dob_str = $this->dateTo_string($date);
			
            $d_m_1 = date("m", strtotime($date));
            $d_m_2 = date("m", time());
            $d_d_1 = date("d", strtotime($date))+1;
            $d_d_2 = date("d", time())+1;
		
			$prev = array();
			//$curr = array();
			$next = array();
			$bd_month = 0;
			$pointer = 0;
			
			$blanc_date = false;
			if(date("Y", strtotime($date)) == "0000" || date("Y", strtotime($date)) < 0){
				$blanc_date = true;
			}
			if(!$blanc_date){
				if($d_m_1 == $d_m_2){
					$bd_month = 1;
					
					$yesterday = $d_d_1+1;
					$tomorrow = $d_d_2+1;
					$d_coming = $d_d_1-$d_d_2;
					$d_passed = $d_d_2-$d_d_1;
					$bd_state = $this->negative_positive($d_coming);
					
					if($bd_state == -1){
						$pointer = 1;
						if($yesterday == $d_d_2){
							$prev[0] = 1; // Just a day before was birthday
							$prev[1] = 0;
						}else{
							$d_passed = $d_passed-1;
							$prev[0] = 0;
							$prev[1] = $d_passed; // Days ago was birthday
						}
					}
					if($bd_state == 0){
						$pointer = 2; // Today is the birthday
					}
					if($bd_state == 1){
						$pointer = 3;
						if($tomorrow == $d_d_1){
							$next[0] = 1; // Just a day to birthday
							$next[1] = 0; // Count-Down is over
						}else{
							$d_coming = $d_coming-1;
							$next[0] = 0;
							$next[1] = $d_coming; // Count-Down to birthday
						}
					}
				}
			}
			
			return array(array($bd_month, $pointer), $prev, 0, $next, $dob_str[1]);
		}
		
		// Check whether a number is Nagative or Positive
		public function negative_positive($number){
			// Every number in the negative is represented by -1
			return ($number > 0) ? 1 : (($number < 0) ? -1 : 0);
		}
		
		public function combine_messages($message){
			if(!empty($message)){
				$this->combine_all_messages[] = $message;
			}
		}
		
		//public function basic_url($dir="", $custom_path=false){
		public function basic_url($dir="", $custom_path=false, $root_f){
			if($custom_path){
				// When a custom URL was specified
				//return "http://".$dir;
				return "http://localhost/".$dir;
			}else{
				if(!empty($dir)){
					// Open a spcific file
					return "http://localhost/".$root_f."/home/".$dir;
				}else{
					// Open the default file index.php
					return "http://localhost/".$root_f."/home/index.php";
				}
			}
		}
		
		public function dateTo_string($date_string){
			$new_yr_1 = date("Y", $this->nowDt_InUnixTS(time()));
			$new_yr_2 = date("Y", strtotime($date_string));
			//$new_yr = date("Y", $this->nowDt_InUnixTS(time()));
			
			$month_1 = date("m", strtotime($date_string));
			$day_1 = date("d", strtotime($date_string));
			
			//$rw_num = "02"*1;
			$rw_num = $day_1*1;
			$day_2 = $rw_num."<sup>th</sup>";
			//echo str_replace('*', '', "01");
			if($rw_num == 1 || $rw_num == 21 || $rw_num == 31){
				$day_2 = $rw_num."<sup>st</sup>";
			}
			if($rw_num == 2 || $rw_num == 22){
				$day_2 = $rw_num."<sup>nd</sup>";
			}
			if($rw_num == 3 || $rw_num == 23){
				$day_2 = $rw_num."<sup>rd</sup>";
			}
			//echo $day_2;
			
			$m_and_d_1 = $new_yr_1."-".$month_1."-".$day_1;
			$m_and_d_2 = $new_yr_2."-".$month_1."-".$day_1;
			$str_d_1 = date("l F d, Y", strtotime($m_and_d_2));
			$str_d_2 = date("l F d, Y", strtotime($m_and_d_1));
			
			$new_str_date_1 = substr($str_d_1, 0, (strlen($str_d_1)-8));
			$new_str_date_1 .= $day_2;
			$new_str_date_1 .= substr($str_d_1, (strlen($str_d_1)-6));
			$new_str_date_2 = substr($str_d_2, 0, (strlen($str_d_2)-8));
			$new_str_date_2 .= $day_2;
			$new_str_date_2 .= substr($str_d_2, (strlen($str_d_2)-6));
			//echo $new_str_date_2;
			
			// l 'day name', F 'month name', d 'date' & Y 'year'
			$this_string = array();
			//$this_string[] = date("l F d, Y", strtotime($date_string));
			$this_string[] = $new_str_date_1;
			$this_string[] = $new_str_date_2;
			return $this_string;
		}
		
		public function ageFrom_dob($dob){
			// 31556926 is the number of seconds in a year
			$age = floor(($this->nowDt_InUnixTS(time())-strtotime($dob)) / 31556926);
			return $age;
		}
		
		public function nowDt_InUnixTS($date){
			return date($date);
		}
		
		// When PHP Time does not correspond with System time
		// This will get adjusted time
		public function nowDt_InUnixTS_2($date){
			$directory = array("v", "engine");
			$adj_t = $this->openLog_file("r", $directory, "accu_t.txt");
			$adj_t_op = $this->openLog_file("r", $directory, "accu_t_op.txt");
				
			list($hr, $min, $s) = explode(':', date('h:i:s', $date));
			list($yr, $mnth, $d) = explode('-', date('Y-m-d', $date));
			
			$dt_arr = array($hr, $min, $s, $mnth, $d, $yr);
			for($i=0; $i<count($adj_t); $i++){
				$dt_arr[$i] = $this->sum_values($dt_arr[$i], $adj_t[$i], $adj_t_op[$i]);
			}
			$today = mktime($dt_arr[0], $dt_arr[1], $dt_arr[2], $dt_arr[3], $dt_arr[4], $dt_arr[5]);
			
			/*list($y, $m, $d) = explode('-', date('Y-m-d', $date));
			$today = mktime(0, 0, 0, $m, $d, $y);
			//return date($date);
			//return date($today);*/
			//list($yr, $mnth, $d) = explode('-', date('Y-m-d', $date));
			//list($hr, $min, $s) = explode(':', date('h:i:s', $date));
			//$today = mktime($hr+4, $min+20, $s, $mnth, $d-1, $yr);
			
			return date($today);
		}
		
		// Add/Minus days of date
		public function date_add_minus_days($num, $operand){
			$a_day = ceil(60*60*24) * $num;
			$yr_date = date("Y");
			$mnth_date = date("m");
			$day_date = date("d");
			
			$check_state = $this->sum_values($day_date, $num, $operand);
			$state = "";
			//if($day_date+$num <= date("t")){
			if($check_state > date("t")){
				$mnth_date = date("m")+1;
				if($mnth_date < 10){
					$mnth_date = "0".$mnth_date;
				}else{
					if($mnth_date == "13"){
						$mnth_date = "01";
						$yr_date = $yr_date + 1;
					}
				}
				$next_mnth = $yr_date."-".$mnth_date."-".date("d");
				
				$day_date = $day_date + $num;
				//$day_date = $day_date - 31;
				$day_date = $day_date - date("t", strtotime($next_mnth));
				if($day_date < 10){
					$day_date = "0".$day_date;
				}
			$state = "Next";
			//}elseif($day_date-$num >= 1){
			}elseif($check_state < 1){
				$mnth_date = date("m")-1;
				if($mnth_date >= 1 && $mnth_date < 10){
					$mnth_date = "0".$mnth_date;
				}else{
					if($mnth_date == "0"){
					echo "Here";
						$mnth_date = "12";
						$yr_date = $yr_date - 1;
					}
				}
				$prev_mnth = $yr_date."-".$mnth_date."-".date("d");
				
				$day_date = abs($day_date - $num); // Return a possitive num
				//$day_date = 31 - $day_date;
				$day_date = date("t", strtotime($prev_mnth)) - $day_date;
				if($day_date < 10){
					$day_date = "0".$day_date;
				}
			$state = "Previous";
			//$new_date = $yr_date."-".$mnth_date."-".$day_date;
			//echo $new_date;
			}else{
				$new_date = $this->sum_values($this->nowDt_InUnixTS(time()), $a_day, $operand);
				$new_date = date("Y-m-d", $new_date);
			$state = "current";
			}
			echo $state;
			/*$day_true = ($day_date+$num <= date("t") && $day_date-$num >= 1) ? true : false;
			if($day_true){
				$new_date = $this->sum_values($this->nowDt_InUnixTS(time()), $a_day, $operand);
				$new_date = date("Y-m-d", $new_date);
			}else{
				//if($day_date > $num){
				if($operand == "+"){
					$mnth_date = date("m")+1;
					if($mnth_date < 10){
						$mnth_date = "0".$mnth_date;
					}else{
						if($mnth_date == "13"){
							$mnth_date = "01";
							$yr_date = $yr_date + 1;
						}
					}
					$next_mnth = $yr_date."-".$mnth_date."-".date("d");
					
					$day_date = $day_date + $num;
					//$day_date = $day_date - 31;
					$day_date = $day_date - date("t", strtotime($next_mnth));
					if($day_date < 10){
						$day_date = "0".$day_date;
					}
				}
				
				//if($num > $day_date){
				if($operand == "-"){
					$mnth_date = date("m")-1;
					if($mnth_date >= 1 && $mnth_date < 10){
						$mnth_date = "0".$mnth_date;
					}else{
						if($mnth_date == "0"){
						echo "Here";
							$mnth_date = "12";
							$yr_date = $yr_date - 1;
						}
					}
					$prev_mnth = $yr_date."-".$mnth_date."-".date("d");
					
					$day_date = abs($day_date - $num); // Return a possitive num
					//$day_date = 31 - $day_date;
					$day_date = date("t", strtotime($prev_mnth)) - $day_date;
					if($day_date < 10){
						$day_date = "0".$day_date;
					}
				$new_date = $yr_date."-".$mnth_date."-".$day_date;
				echo $new_date;
				}
				
				$new_date = $yr_date."-".$mnth_date."-".$day_date;
				$new_date = date("Y-m-d", strtotime($new_date));
			}*/
			
			
			return $new_date;
		}
		
		public function sum_values($val_1, $val_2, $operator){
			// If none of the operands were found, replace with +
			$operator = preg_replace('/[^\+\-\*\/]/', '+', $operator);
			
			$res;
			if($operator == "+"){
				$res = $val_1 + $val_2;
			}
			if($operator == "-"){
				$res = $val_1 - $val_2;
			}
			if($operator == "*"){
				$res = $val_1 * $val_2;
			}
			if($operator == "/"){
				$res = $val_1 / $val_2;
			}
			return $res;
		}
		
		
		/* public function gen_srcAttr($dir_num=0, $src="", $traverse=""){ */
		public function gen_srcAttr($dir_num=0, $src=""){
			/*$this_val;
			for($i=0; $i<=$dir_num; $i++){
				if($i == 0){
					// $sub = "";
					$this_val = $src;
				}else{
					$sub = "..".DS;
					$this_val = $sub.$src;
				}
			}
			return $this_val;*/
			$this_val = "";
			if($dir_num == 0){
				$this_val = $src;
			}else{
				for($i=0; $i<$dir_num; $i++){
					$this_val .= "..".DS;
				}
				$this_val .= $src;
			}
			return $this_val;
		}
		
		//public function log_file($mode, $content, $directory, $file_name, $plugins=false, $dir_type=true){
		public function log_file($mode, $content, $directory, $file_name, $dir_type=true){
			//$logfile = $this->get_dir($directory).DS.$file_name;
			if($dir_type){
				$logfile = $this->get_dir($directory);
				$logfile .= DS.$file_name;
				//$save_plugin = $this->get_dir_2.DS.$file_name;
			}else{
				$logfile = $directory.DS.$file_name;
			}
			
			$success;
			if($handle = fopen($logfile, $mode)){ // Mode of action
				$each_line = "";
				if(is_array($content)){
					foreach($content as $key => $cont){
						$each_line .= $cont."\n";
					}
				}else{
					$each_line .= $content."\n";
				}
				
				$success = (fwrite($handle, $each_line)) ? true : false;
				/*if($plugins && $dir_type){
					$save_plugin = fopen($save_plugin, $mode);
					fwrite($save_plugin, $each_line);
					fclose($save_plugin);
				}*/
				fclose($handle);
				if($this->fileExists($file_name, $directory, $dir_type)){
					// 7 'user can r, w & x'
					// 5 'group can r & x'
					// 5 'other can r & x'
					chmod($logfile, 0755);
				}
			}else{
				$success = false;
			}
			return $success;
		}
		public function openLog_file($mode, $directory, $filename, $dir_type=true){
			// $dir_type, if true means an array of dir path, false already composed dir
			
			//$logfile = $this->get_dir($directory).DS.$filename;
			$logfile = ($dir_type) ? $this->get_dir($directory) : $directory;
			$logfile .= DS.$filename;
			
			if(file_exists($logfile) && is_readable($logfile) && $handle = fopen($logfile, $mode)){ // read
				// While we're not equal to the end of the file
				$content = array();
				while(!feof($handle)){
					// Get every information line by line
					$entry = fgets($handle);
					
					// Is there a new line empty with nothing?
					// Then clear it
					if(trim($entry) != ""){
						//$content[] = $entry;
						$content[] = $this->filterFile_contents($entry);
					}
				}
				fclose($handle);
			}else{
				$content[] = "Cannot read from or find {$logfile}.";
			}
			return $content;
		}
		public function rawLog_file($mode, $content, $directory, $file_name){
			
			$logfile = $this->get_dir($directory).DS.$file_name;
			
			//$new = file_exists($logfile) ? false : true;
			
			$success;
			if($handle = fopen($logfile, $mode)){ // Mode of action
				$each_line = $content;
				$success = (fwrite($handle, $each_line)) ? true : false;
				fclose($handle);
				//if($new){
				if($this->fileExists($file_name, $directory)){
					// 7 'user can r, w & x'
					// 5 'group can r & x'
					// 5 'other can r & x'
					chmod($logfile, 0755);
				}
			}else{
				$success = false;
			}
			return $success;
			//return $outcome;
		}
		public function raw_textLog($mode, $directory, $filename){
			
			$logfile = $this->get_dir($directory).DS.$filename;
			
			if(file_exists($logfile) && is_readable($logfile) && $handle = fopen($logfile, $mode)){ // read
				// While we're not equal to the end of the file
				$count=0;
				//$content = array();
				$content = "";
				while(!feof($handle)){
					$count++;
					// Get every information line by line
					$entry = fgets($handle);
					
					$content .= $entry;
				}
				fclose($handle);
			}else{
				//$content[] = "Cannot read from or find {$logfile}.";
				$content .= "Cannot read from or find {$logfile}.";
			}
			return $content;
		}
		
		//public function open_dir($dir, $def_dir=false, $add_files=false){
		public function open_dir($dir, $def_dir=false, $add_files=false, $in_ex=true){
			$array = array();
			
			//$this_dir = ($def_dir) ? $this->get_dir($dir) : $this->root_path();
			$this_dir = ($def_dir) ? ($in_ex) ? $this->get_dir_1 : $this->get_dir_2 : $this->root_path();
			if(!$add_files){
				// Returns Folder Directories
				if($dir_handle = opendir($this_dir)){
					while($filename = readdir($dir_handle)){
						//echo "filename: {$filename}<br />";
						if(strlen($filename) > 0){
							if(stripos($filename, '.') == 0){
								$array[] = $filename;
							}
						}
					}
					closedir($dir_handle);
				}
			}else{
				// Return All Files In A Directory
				//$dir_array = scandir($this->get_dir($directory));
				$dir_array = scandir($this_dir);
				foreach($dir_array as $file){
					if(strlen($file) > 0){
						// Find a .'dot' in each $file
						// when found show it.
						if(stripos($file, '.') > 0){
							//echo "filename: {$file}<br />";
							//$array[] = $directory.DS.$file;
							$array[] = $file;
						}
					}
				}
			}
			return $array;
		}
		
		public function composePath_dirContents($mode, $dir){
			$array = array();
			
			$this->request_dir($dir);
			$array[0] = $this->get_dir_1;
			$dir_array = scandir($this->get_dir_1);
			if($mode == 0){
				$array[0] = $this->get_dir_2;
				$dir_array = scandir($this->get_dir_2);
			}
				
			foreach($dir_array as $file){
				if(strlen($file) > 0){
					// Find a .'dot' in each found name
					// when found show it.
					if(stripos($file, '.') > 0){
						$dot_pos = stripos($file, '.');
						$ext = substr($file, $dot_pos, strlen($file)-1);
						if($ext == ".json"){
							$array[1][] = $file;
							$array[2][] = $this->get_dir_2.DS.$file;
						}
					}
				}
			}
			
			return $array;
		}
		
		public function rename_file($old_name, $new_name, $directory){
			$old_file = $this->get_dir($directory).DS.$old_name;
			$new_file = $this->get_dir($directory).DS.$new_name;
			
			$pluginfile_old = $this->get_dir_2.DS.$old_name;
			$pluginfile_new = $this->get_dir_2.DS.$new_name;
			
			$file_1 = file_exists($old_file) ? true : false;	
			if($file_1){
				rename($old_file, $new_file);
			}
			$file_2 = file_exists($pluginfile_old) ? true : false;	
			if($file_2){
				rename($pluginfile_old, $pluginfile_new);
			}
		}
		
		//public function remove_file($file_name, $directory){
		public function remove_file($file_name, $directory, $dir_type=true){
			//$logfile = $this->get_dir($directory).DS.$file_name;
			//$pluginfile = $this->get_dir_2.DS.$file_name;
			if($dir_type){
				$logfile = $this->get_dir($directory);
			}else{
				$logfile = $directory;
			}
			$logfile .= DS.$file_name;
			
			$file = file_exists($logfile) ? true : false;	
			//$plugin = file_exists($pluginfile) ? true : false;	
			if($file){
				unlink($logfile);
				//return true;
			}
			/*if($plugin){
				unlink($pluginfile);
			}*/
		}
		
		public function fileExists($file_name, $directory, $dir_type=true){
			//$logfile = $this->get_dir($directory).DS.$file_name;
			$logfile = ($dir_type) ? $this->get_dir($directory) : $directory;
			$logfile .= DS.$file_name;
			
			return file_exists($logfile) ? true : false;
		}
		
		public function dirExists($directory, $dir_type=true){
			//$logfile = $this->get_dir($directory).DS.$file_name;
			$logfile = ($dir_type) ? $this->get_dir($directory) : $directory;
			
			return is_dir($logfile) ? true : false;
		}
		
		public function request_dir($directory){
			$this->get_dir($directory);
		}
		
		private function get_dir($directory){
			$dir_1 = $this->root_path().$this->get_subDirs($directory);
			$dir_2 = $this->plugins_path().$this->get_subDirs($directory);
			$this->get_dir_1 = $dir_1;
			$this->get_dir_2 = $dir_2;
			return $dir_1;
		}
		
		public function root_path(){
			return ROOT_FOLDER.DS.'logs'.DS;
		}
		
		public function plugins_path(){
			return PLUGINS_FOLDER.DS;
		}
		
		//private function get_subDirs($directory){
		public function get_subDirs($directory){
			// $directory can be an array from parent to grand-children
			// beginning from children folders inside logs folder
			
			$get_folders = "";
			if(is_array($directory)){
				$folder_num = count($directory);
				for($i=0; $i<$folder_num; $i++){
					if($i != $folder_num-1){
						$get_folders .= $directory[$i].DS;
					}else{
						$get_folders .= $directory[$i];
					}
				}
			}else{
				$get_folders = $directory;
			}
			return $get_folders;
		}
	}
	// $pageTitle	= new miscellaneousObjs();
	$misceObjs	= new miscellaneousObjs();
	//$url		= $misceObjs->basic_url();
	// ***************************************************** //
?>