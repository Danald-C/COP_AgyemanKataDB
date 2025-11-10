<?php require_once("../core/all_includes.php"); ?>
<?php require_once("../core/ajax/mixed_obj_funcs.php"); ?>
<?php require_once("form_functions.php"); ?>

<?php
	if(!$new_session->is_logged_in()){
		$new_session->unset_loggedInUser();
		redirect_to("user.php");
	}
	
	$factory_prog_file = array("attendance", "programs.json");
	$factory_prog = $misceObjs->openJSON_file("", $factory_prog_file, true);
	//$all_progs = $factory_prog[0];
	$all_progs = $factory_prog;
	
	
	$mem_rec = $new_member->find_by_id($new_session->user_id, "id");
	
	$img_rec = $new_img->find_by_id($new_session->user_id, "member_id");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;


	require_once("_layouts/header.php");
	
	$dest_page = "index.php";
	$page_req = "";
	$finish = "";
	if(isset($_GET['define-prog'])){
		$dest_page = $_SERVER['PHP_SELF'];
		$finish = "index.php";
	}
	if(isset($_GET['prog'])){
		$dest_page = $_SERVER['PHP_SELF'];
		$page_req = "define-prog=".$_GET['prog-set'];
		$finish = "index.php";
	}
	back_links($dest_page, $page_req, $finish, "");
?>
	<div id="all-content">
		<article id="programs">
            <p id="prog-caution"></p>
        	<?php
				if(isset($_GET['prog'])){
					list_and_search(false, false);
				}
				
				
				if(isset($_GET['define-prog'])){
					$index = $_GET['define-prog'];
			?>
				<ul id="prev-next-link" style="position: fixed; top: 400px; right: 0;">
                    <li style='height: 45px;'>
                    <?php if($index >= 1){ ?>
                    <a class="play-loader-infinite petty-links" href="<?php echo $_SERVER['PHP_SELF']."?define-prog=".($index-1); ?>"> &laquo; Prev Page</a>
                    <?php } ?>
                    </li><li style='height: 45px;'>
                    <?php if($index < count($all_progs)-1){ ?>
                    <a class="play-loader-infinite petty-links" href="<?php echo $_SERVER['PHP_SELF']."?define-prog=".($index+1); ?>"> &raquo; Next Page</a>
                    <?php } ?>
                    </li>
                </ul>
			<?php
					$corres_sms_data = $all_progs[$index][3][0];
					/*for($i=0; $i<count($factory_prog[1]); $i++){
						if($factory_prog[1][$i][1] == $index){
							$corres_sms_data = $factory_prog[1][$i][0];
						}
					}*/
					//print_r($corres_sms_data[0][1][1]);
					//echo "See it here..".$_GET['define-prog'];
					//print_r($all_progs[$index]);
					echo "<div class='all-prog-desc'><span>Overall Theme:</span>";
						//echo "<div id='day-theme'>";
						echo "<span class='theme-name' style='font-size: 1.2em;'> ";
						echo $all_progs[$index][2];
						echo "</span>";
						echo "<span class='theme-change'>";
						echo "<input type=text value='{$all_progs[$index][2]}' placeholder='New Overall Theme Here..' />";
						echo "</span>";
						//echo "</div>";
					echo "</div>";
					echo "<div class='all-prog-desc'>";
						echo "<ul><li style='float: left; margin-right: 50px;'>";
						$from = $all_progs[$index][1][0][0];
						$to = $all_progs[$index][1][1][0];
						$days = $all_progs[$index][1][2];
						if($days == 1){
							echo "<strong>On:</strong> ".$from;
						}else{
							echo "<strong>From:</strong> ".$from." <br /><strong>To:</strong> ".$to;
							echo "<br />".$days." days event.";
						}
						echo "</li>";
						echo "<li style='float: left;'>";
							//echo "<div class='sms-controls'>";
							echo "Check/Uncheck Auto to turn on/off automatic SMS..";
							echo "<ul>";
								echo "<li style='float: left;'>Auto</li>";
								echo "<li style='float: left;'>&nbsp;&nbsp;Days Interval</li>";
								echo "<li title='Personalize the SMS..'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pers</li>";
							echo "</ul>";
							echo "<ul style='height: 50px;'>";
								echo "<li style='float: left;'>";
									echo "<label class='checkboxLarge'>";
									echo "<input type='checkbox' ";
									echo  ($corres_sms_data[0] == 1) ? "checked" : "";
									echo " />";
									echo "<span class='pos_norm'></span>";
									echo "</label>";
								echo "</li>";
								echo "<li style='float: left; width: 150px;'>&nbsp;&nbsp;&nbsp;&nbsp;";
									echo "<input type='number' style='display: ";
									echo ($corres_sms_data[0] == 1) ? "inline-block" : "none";
									echo "; width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;' value='{$corres_sms_data[1]}' title='Days interval..' min='3' />";
								echo "</li>";
								echo "<li title='Personalize the SMS..'>";
									echo "<label class='checkboxLarge' style='display: ";
									echo ($corres_sms_data[0] == 1) ? "inline-block" : "none";
									echo ";'>";
										echo "<input type='checkbox' ";
										echo  ($corres_sms_data[2] == 1) ? "checked" : "";
										echo " />";
										echo "<span class='pos_norm'></span>";
									echo "</label>";
								echo "</li>";
							echo "</ul>";
							//echo "</div>";
						echo "</li>";
						echo "<br style='clear: both;' />";
						echo "</ul>";
					echo "</div>";
					
					$now = $misceObjs->nowDt_InUnixTS(time());
					$now_state = 0;
					$start_time = strtotime($all_progs[$index][1][0][1]);
					$end_time = strtotime($all_progs[$index][1][1][1]);
					$up_one = ceil(60*60*24) * 1;
					if(date("Y-m-d", $now+$up_one) < date("Y-m-d", $start_time)){
						$now_state = 2;
					}
					if(date("Y-m-d", $now+$up_one) == date("Y-m-d", $start_time)){
						$now_state = 1;
					}
					if(date("Y-m-d", $now-$up_one) == date("Y-m-d", $end_time)){
						$now_state = 1;
					}
					if(date("Y-m-d", $now-$up_one) > date("Y-m-d", $end_time)){
						$now_state = 3;
					}
					
					$color = "";
					if($now_state == 2){
						//$color = "ffe0b3";
						$color = "rgba(255, 224, 179, 0.3)";
					}
					// It's Today / In Programs Days
					if($now_state == 0){
						//$color = "d3fbd7";
						$color = "rgba(211, 251, 215, 0.3)";
					}
					// Tommorow or Yesterday
					if($now_state == 1){
						//$color = "ffffb3";
						$color = "rgba(255, 255, 179, 0.3)";
					}
					// It Ended Long Ago
					if($now_state == 3){
						//$color = "fbd3d3";
						$color = "rgba(251, 211, 211, 0.3)";
					}
			?>
                    <div id="prog-set" pind=<?php echo $index; ?> style="border: 1px solid <?php echo "{$color}"; ?>;">
                    	<!--Days Tabs Container-->
                        <div id="universal-tabs" style="background-color: <?php echo "{$color}"; ?>;">
	                    	<!--Days Tabs-->
                            <!--The ith Tab selected is the same ith Data selected below-->
                            <?php
								for($i=0; $i<count($all_progs[$index][0]); $i++){
									$day = $i+1;
                                    echo "<a id={$i} href='#'>Day {$day}</a>";
                                }
                            ?>
                        </div>
                        <!--Days Data Container-->
                        <ul id="universal-data">
                            <?php
								$all_days = $all_progs[$index][0];
								$to_date = strtotime($all_progs[$index][1][1][1]);
								$ended = (date("Y-m-d") > date("Y-m-d", $to_date)) ? true : false;
								for($i=0; $i<count($all_days); $i++){
									$each_day = $all_days[$i];
								
									$today_date = strtotime($each_day[2][0][1]);
									$today_date = date("Y-m-d", $today_date);
									$day_ended = (date("Y-m-d") >= $today_date) ? true : false;
								//print_r($all_days[$i]);
							?>
			                        <!--Days Data-->
                                    <li class="universal-data">
                                    	<div id="day-theme">
                            				<span class="theme-name">
							<?php
											echo "<p>";
											if($each_day[1] != ""){
												echo "Daily Theme: <strong>{$each_day[1]}</strong>";
											}else{
												echo "<em>No Theme for this Day</em>";
											}
											echo "</p>";
							?>
                                            </span>
                                            <span class="theme-change">
                                                <input type="text" value="<?php echo $each_day[1]; ?>" placeholder="New Daily Theme Here.." />
                                                <input type="button" class="nextBtn play-loader-shorter" value="Apply" />
                                            </span>
                                            <a href="#">Change Theme</a>
                            			</div>
                                        <div>Day's Date: <?php echo $each_day[2][0][0]; ?></div>
                                        <div class="prog-sections">
                                            <label>
                                                <input type="radio" name="<?php echo "prog-state-{$i}"; ?>" value=1 checked <?php echo ($ended || $day_ended) ? "disabled" : ""; ?> /> Existing
                                            </label>
                                            <label>
                                                <input type="radio" name="<?php echo "prog-state-{$i}"; ?>" value=2 <?php echo ($ended || $day_ended) ? "disabled" : ""; ?> /> Add New +
                                            </label> Programs / Order Of Events
                                        </div>
                                        <div id="prog-sections-old" class="prog-sections">
							<?php
										if(count($each_day[0]) > 0){
											for($j=0; $j<count($each_day[0]); $j++){
												$each_prog = $each_day[0][$j][0];
												
												$row_caption = $each_prog[0];
												$row_data = $each_prog[1];
												$row_gen_data = $each_prog[2];
												
												echo "<section>";
												echo "<br />Program No.: ".($j+1);
												echo " ".$each_day[0][$j][1];
												echo " <a id='{$j}' class='rem-prog' href='#'>Remove Program</a>";
												echo "<ul style='overflow: auto; border: 1px solid #ccc;'>";
												echo "<li class='change-activity' style='float: left; padding: 10px; border: 1px solid #eee;'>";
												if(!$ended && !$day_ended){
													echo "<a id='{$j}' href='#'>Change</a>";
												}
												echo "</li>";
												echo "<li style='float: left; border: 1px solid #eee;'>";
												for($k=0; $k<count($row_caption); $k++){
													echo "<div style='float: left; height: 50px; overflow: auto; font-weight: bold; width: 195px; padding: 10px; border: 1px solid #eee;'>";
													echo $k+1;
													echo ". ";
													echo strtoupper($row_caption[$k]);
													echo "</div>";
													//echo ", ";
												}
												echo "</li>";
												echo "<br style='clear: both;' />";
												echo "</ul>";
												echo "<ul style='overflow: auto; border: 1px solid #eee;'>";
												echo "<li style='float: left; padding: 10px; border: 1px solid #eee;'>";
												if(!$ended && !$day_ended){
													echo "<a href='";
													echo $_SERVER['PHP_SELF']."?prog-action=data&prog-set=".$index."&day={$i}&prog={$j}";
													echo "'>Change</a>";
												}
												echo "</li>";
												echo "<li style='float: left; width: 651px; border: 1px solid #eee;'>";
												$data_exist = array();
												for($k=0; $k<count($row_data); $k++){
													echo "<div style='float: left; height: 200px; overflow: auto; width: 195px; padding: 10px; border: 1px solid #eee;'>";
													echo $k+1;
													echo ". ";
													if(count($row_data[$k]) > 0){
														$data_exist[] = 1;
														for($l=0; $l<count($row_data[$k]); $l++){
															$name = $row_data[$k][$l][1];
															$cont = $row_data[$k][$l][2];
															echo "<span>";
															echo "Name: ";
															echo $name.", ";
															echo "Contact: ";
															echo $cont."</span>";
														}
													}else{
														$data_exist[] = 0;
														echo "Cell is empty..";
													}
													echo "</div>";
													//echo ", ";
												}
												echo "</li>";
												echo "<br style='clear: both;' />";
												echo "</ul>";
												echo "<ul style='overflow: auto; border: 1px solid #eee;'>";
												echo "<li style='float: left; padding: 10px; border: 1px solid #eee;'>";
												if(!$ended && !$day_ended){
													echo "<a id='{$j}' href='";
													if($misceObjs->val_exist(1, $data_exist)){
														echo $_SERVER['PHP_SELF']."?prog-action=sms&prog-set=".$index."&day={$i}&prog={$j}";
													}else{
														echo "#";
													}
													echo "'>Change</a>";
												}
												echo "</li>";
												echo "<li style='float: left; border: 1px solid #eee;'>";
												for($k=0; $k<count($row_gen_data[0]); $k++){
													echo "<div style='float: left; height: 200px; overflow: auto; width: 195px; padding: 10px; border: 1px solid #eee;'>";
													echo $k+1;
													echo ". ";
													if(count($row_gen_data[0][$k]) > 0){
														for($l=0; $l<count($row_gen_data[0][$k]); $l++){
															$sms_text = $row_gen_data[0][$k][$l][1];
															echo "<a href='#'>";
															echo $sms_text;
															echo "</a>";
														}
													}else{
														echo "SMS Text is empty..";
													}
													echo "</div>";
												}
												echo "</li>";
												echo "<br style='clear: both;' />";
												echo "</ul>";
												echo "</section>";
											}
										}else{
											echo "<em>No Program for this day..</em>";
										}
							?>
                                        </div>
                                        <div id="prog-sections-new" class="prog-sections">
                                        	<div id="prog-comp-work">
                                                <input type="text" placeholder="Name This Program. Example: Morning Session.." />
                                                <input type="text" class="req" placeholder="Add an Activity. Example: Opening Remarks.." />
                                                <input type="button" class="nextBtn play-loader-shorter" value="Add Activity" />
                                            </div>
                                            <div id="prog-comp-show">
                                            </div>
                                        </div>
                                    </li>
							<?php
                                }
                            ?>
                        </ul>
                    </div>
			<?php
				//}elseif(isset($_GET['prog'])){
				}elseif(isset($_GET['prog-action'])){
					if($_GET['prog-action'] == "data"){
						$prog_set = $_GET['prog-set'];
						$day = $_GET['day'];
						$index = $_GET['prog'];
			?>
                        <ul id="this-prog" pset=<?php echo $prog_set; ?> day=<?php echo $day; ?> ind=<?php echo $index; ?>>
                            <li id="prog-info"><!--Program Info Display--></li>
                            <li id="cell-info"><!--Cell Info Display--></li>
                            <li id="add-mem-data"><!--Add Member Data Box Display--></li>
                            <li id="mem-list"><!--Member List Display--></li>
                        </ul>
            <?php
					}
					if($_GET['prog-action'] == "sms"){
						echo "<h3>SMS Options ready to go...</h3>";
					}
				}else{
            ?>
        	<div id="first-screen-new">
            	<h3>Start a new Program</h3>
                <p>How long?</p>
                <input type="text" id="prog-subj" placeholder="General Subject/Theme here.." style="width: 90%;" />
                <label>From: <input type="date" id="from" class="req" /></label>
                <label>To: <input type="date" id="to" class="req" /></label>
				<input type="button" class="nextBtn play-loader-shorter" value="Start Now" />
            </div>
        	<div id="first-screen-old">
            	<!--<h3>Existing Program</h3>-->
            </div>
            <?php
				}
			?>
        </article>
    </div>
	<?php require_once("_layouts/footer.php"); ?>