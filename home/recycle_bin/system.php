<?php require_once("../core/all_includes.php"); ?>
<?php require_once("form_functions.php"); ?>

<?php
	if(!$new_session->is_logged_in()){
		$new_session->unset_loggedInUser();
		redirect_to("index.php");
	}
	
	
	$dir = array("v", "engine");
	$factory_sys_file = array($dir, "system.json");
	$factory_sys = $misceObjs->openJSON_file("", $factory_sys_file, true);
	
	$logo_name = $factory_sys[7][1];
	$logo_dir = ROOT_FOLDER.DS.'home'.DS.'_systemImages'.DS.$logo_name;
	if(isset($_REQUEST['set-logo-img'])){
		if(is_file($logo_dir)){
			unlink($logo_dir);
		}
			
		$img_rec = $misceObjs;
		$file = $_FILES["logo-original"];
		$img_parent->receive_file($file);
		$validate_img = $img_parent->validate_image($img_parent->get_extension());
		$progress = true;
		if($validate_img){
			if(move_uploaded_file($file['tmp_name'], $logo_dir)){
				$size = getimagesize($logo_dir);
				$width = $size[0];
				$height = $size[1];
				if($width > 800 || $height > 800 || $width < 100 || $height < 100){
					$img_rec::$errors[] = "Your image's dimensional size must be (100 to 800 x 100 to 800).";
					$progress = false;
				}else{
					$img_rec::$success[] = "Your new Logo was saved.";
					$progress = true;
				}
			}else{
				$img_rec::$errors[] = "Something went wrong.";
				$progress = false;
			}
			if($progress){
				$img_rec::$success[] = "This process was successful.";
			}else{
				if(is_file($logo_dir)){
					unlink($logo_dir);
				}
				$img_rec::$errors[] = "This process failed or did not complete.";
			}
			
			// All success messages.
			foreach($img_rec::$success as $img_succ_mess){
				$misceObjs->combine_messages(successANDfailed_messages($img_succ_mess, ""));
			}
			// All failed messages.
			foreach($img_rec::$errors as $img_err_mess){
				$misceObjs->combine_messages(successANDfailed_messages("", $img_err_mess));
			}
			$new_session->message($misceObjs->combine_all_messages);
		}else{
			foreach($img_rec::$errors as $img_err_mess){
				$misceObjs->combine_messages(successANDfailed_messages("", $img_err_mess));
			}
			$new_session->message($misceObjs->combine_all_messages);
		}
		redirect_to($_SERVER['PHP_SELF']."?sm=true&user");
	}
	
	if(isset($_REQUEST['add-img'])){
		$new_session->access_imgManager();
		$new_session->return_page(array("system.php", ""));
		//redirect_to("add_image.php?obj-call=new_system&fld=id&add-now=yes&on_id=1");
		redirect_to("add_image.php?file-call=system&add-now=yes");
	}
	
	if(isset($_GET['request_disp'])){		
		$new_session->access_displayMemberManager();
		$new_session->return_page(array("system.php", ""));
		redirect_to("display_member.php?on_id=".$_GET['on_id']);
	}else{
		$new_session->unset_returnPage();
	}
	
	
	////////////////////////////////////////////////////
	$factory_sms_file = array($dir, "sms.json");
	$factory_sms = $misceObjs->openJSON_file("", $factory_sms_file, true);
	
	// STEP 1
	$mem_def_sms = "G";
	$tmp_mem_def_sms = "W";
	$att_present_def_sms = "I";
	$att_absent_def_sms = "W";
	$att_bs_def_sms = "Y";
	$birthday_def_sms = "H";
	$deactivated_def_sms = "W";
	if($factory_sys[2][1] != ""){
		$mem_def_sms = "From ".$factory_sys[2][1]."; g";
		$tmp_mem_def_sms = "From ".$factory_sys[2][1]."; w";
		$att_present_def_sms = "From ".$factory_sys[2][1]."; i";
		$att_absent_def_sms = "From ".$factory_sys[2][1]."; w";
		$att_bs_def_sms = "From ".$factory_sys[2][1]."; y";
		$birthday_def_sms = "From ".$factory_sys[2][1]."; h";
		$deactivated_def_sms = "From ".$factory_sys[2][1]."; w";
	}
	$mem_def_sms .= "reetings to you. We hope you're in good health...";
	$tmp_mem_def_sms .= "e were very happy to see you & would love to see you in our next meeting...";
	$att_present_def_sms .= "t was nice seeing you at our last gathering, we'd be happy to see you again...";
	$att_absent_def_sms .= "e missed you at our last gathering, we hope you're in good health & would love to see you next time...";
	$att_bs_def_sms .= "ou have been absent in a number of meetings, we hope you're in good health & would love to see you next time...";
	$birthday_def_sms .= "appy BIRTHDAY to you, may you live to see many more of today. HURRAY! AMEN!...";
	$deactivated_def_sms .= "e haven't seen you in a very very long time, but would love to see you soon...";
	
	
	// STEP 2
	if($factory_sms[0][0]["members"][0][3] == ""){
		$factory_sms[0][0]["members"][0][3] = $mem_def_sms;
	}
	if($factory_sms[0][0]["tmp_members"][0][3] == ""){
		$factory_sms[0][0]["tmp_members"][0][3] = $tmp_mem_def_sms;
	}
	if($factory_sms[0][0]["attendance"][0][3] == ""){
		$factory_sms[0][0]["attendance"][0][3] = $att_present_def_sms;
	}
	if($factory_sms[0][0]["attendance"][1][3] == ""){
		$factory_sms[0][0]["attendance"][1][3] = $att_absent_def_sms;
	}
	if($factory_sms[0][0]["attendance"][2][3] == ""){
		$factory_sms[0][0]["attendance"][2][3] = $att_bs_def_sms;
	}
	if($factory_sms[0][0]["birthdays"][0][3] == ""){
		$factory_sms[0][0]["birthdays"][0][3] = $birthday_def_sms;
	}
	if($factory_sms[0][0]["deactivated"][0][3] == ""){
		$factory_sms[0][0]["deactivated"][0][3] = $deactivated_def_sms;
	}
	$factory_sms = $misceObjs->openJSON_file($factory_sms, $factory_sms_file, false, false);
	
	// STEP 3
	$default_sms_i = $factory_sms[0];
	
	$sms_members = $default_sms_i[0]["members"];
	$sms_tmp_members = $default_sms_i[0]["tmp_members"];
	$sms_attendance = $default_sms_i[0]["attendance"];
	$sms_birthdays = $default_sms_i[0]["birthdays"];
	$sms_deactivated = $default_sms_i[0]["deactivated"];
	/////////////////////////////////////////////////////
	
	
	
	$indexes_1 = json_encode(array(7, 0));
	$indexes_2 = json_encode(array(7, 3));
	$indexes_3 = json_encode(array(2, 2));
	$indexes_4 = json_encode(array(2, 0));
	$indexes_5 = json_encode(array(2, 1));
	
	
	if(isset($_REQUEST['user'])){
		$mem_rec = $new_member->find_by_id($new_session->user_id, "id");
		$img_rec = $new_img->find_by_id($new_session->user_id, "member_id");
	}
	
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	if(file_exists($img_parent->small_image_location)){
		$smallImg_2		= $img_parent->small_image_location;
	}else{
		$largeImg_2		= $img_parent->large_image_location;
	}


	require_once("_layouts/header.php");
	
	back_links("index.php", "", "", "");
?>
        
<div id="all-content">
	<a href="<?php echo $_SERVER['PHP_SELF']; ?>?add-img" class="dotted-link">Set System Image</a>
    <?php
        if(isset($_REQUEST['user'])){
    ?>
    		<div id="system-logo" style="width: 760px; font-size: 1.2em; margin: 20px auto; padding: 20px; border: 1px solid #444;">
            	<p>System Logo</p>
            	<section>
                    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>?set-logo-img&user" enctype="multipart/form-data" style="float: left; width: 300px; line-height: 40px; margin-right: 15px; border: 1px solid #ccc;">
                        <input type="file" name="logo-original" />
                        <input type="submit" class="nextBtn" value="Save Logo" />
                    </form>
					<div id="show-logo" style="float: left; width: 100px; height: 100px; margin-right: 15px; border: 1px solid #ccc;">
                    <?php //if($factory[7][3] == 1){ ?>
                    	<span>
						<img src="<?php echo $logo_dir; ?>" width="100px" height="100px" />
                        </span>
                    <?php //} ?>
					</div>
                    <div style="float: left; width: 150px; margin-right: 15px; border: 1px solid #ccc;">
                        <ul>
                            <li style="margin-bottom: 10px;">
                                <label class="checkboxLarge">
                                    <input type="checkbox" id="<?php print_r($indexes_1); ?>" alt="logo-type" <?php echo ($factory_sys[7][0] == 2) ? "checked" : ""; ?> />
                                    <span class="pos_norm"></span>
                                </label>
                                <span>Default</span>
                            </li>
                            <li>
                                <label class="checkboxLarge">
                                    <input type="checkbox" id="<?php print_r($indexes_2); ?>" alt="visible" <?php echo ($factory_sys[7][3] == 1) ? "checked" : ""; ?> />
                                    <span class="pos_norm"></span>
                                </label>
                                <span>Visible</span>
                            </li>
                        </ul>
                    </div>
            	</section>
                <br style="clear: both;" />
            </div>
    		<div style="width: 760px; font-size: 1.2em; margin: 20px auto; padding: 20px;">
                
                <!--PROCESSED BY JAVASCRIPT IN main.js-->
                <ul id="sys-text">
                    <li>
                        <textarea id="<?php print_r($indexes_3); ?>" class="sys-text" style="font-size: 1.2em; width: 500px;" placeholder="<?php echo ($factory_sys[2][2] != "") ? $factory_sys[2][2] : "Type your bottom bar text here..." ?>" alt="bottom-b-text"></textarea><a href="">Reset</a>
                    </li>
                    <li>
                        <input type="text" id="<?php print_r($indexes_4); ?>" class="sys-text" placeholder="<?php echo ($factory_sys[2][0] != "") ? $factory_sys[2][0] : "Your Organization's Name" ?>" alt="org-name" style="width: 500px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;" /><a href="">Reset</a>
                    </li>
                    <li>
                        <input type="text" id="<?php print_r($indexes_5); ?>" class="sys-text" placeholder="<?php echo ($factory_sys[2][1] != "") ? $factory_sys[2][1] : "Your Division's Name" ?>" alt="div-name" style="width: 500px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;" /><a href="">Reset</a>
                    </li>
                </ul>
            </div>
			
            <section id="birthdays" style="margin: 20px auto; padding: 20px; border: 1px solid #444;">
            	<h3></h3>
                <div id="birthdays" class="sms-default" style="margin-bottom: 20px; padding: 5px; border: 1px solid #ccc;">
                    <strong>Default Birthday SMS</strong>
                    <div>
                        <div class="sms-controls">
                            <ul>
                                <li style="float: left;">Auto</li>
                                <li style="float: left;">&nbsp;&nbsp;&nbsp;&nbsp;Days Interval</li>
                                <li title="Personalize..">&nbsp;&nbsp;&nbsp;&nbsp;Pers</li>
                            </ul>
                            <ul style="height: 50px;">
                                <li style="float: left;">
                                    <label class="checkboxLarge">
                                        <input type="checkbox" <?php echo ($sms_birthdays[0][0] == 1) ? "checked" : ""; ?> />
                                        <span class="pos_norm"></span>
                                    </label>
                                </li>
                                <li style="float: left; width: 150px;">&nbsp;&nbsp;&nbsp;&nbsp;
                                    <input type="number" style="display: <?php echo ($sms_birthdays[0][0] == 1) ? "inline-block" : "none"; ?>; width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;" value="<?php echo $sms_birthdays[0][1]; ?>" title="Days interval.." min="1" />
                                </li>
                                <li title="Personalize..">
                                    <label class="checkboxLarge" style="display: <?php echo ($sms_birthdays[0][0] == 1) ? "inline-block" : "none"; ?>">
                                        <input type="checkbox" <?php echo ($sms_birthdays[0][2] == 1) ? "checked" : ""; ?> />
                                        <span class="pos_norm"></span>
                                    </label>
                                </li>
                            </ul>
                        </div>
                        <textarea id="0" reset="<?php echo $birthday_def_sms; ?>" style="font-size: 1.2em; width: 500px;"><?php // The id of the textarea must correspond with this $sms_birthdays[THIS][3]
                            //if($sms_birthdays[0][2] == ""){
                                //echo $birthday_def_sms;
                            //}else{
                                echo $sms_birthdays[0][3];
                            //}?></textarea>
                    </div>
                    <a href="#">Reset</a>
                </div>
	            <div id="birthday"></div>
            </section>
            
            <section style="margin: 20px auto; padding: 20px; border: 1px solid #444;">
                <h4>MEMBERS MANAGER</h4>
                <!--<ul id="members" class="sms-default">
                	<li>-->
                    <div id="members" class="sms-default" style="padding: 5px; border: 1px solid #ccc;">
                        <strong>Default SMS</strong>
                        <div>
                            <div class="sms-controls">
                                <ul>
                                    <li style="float: left;">Auto</li>
                                    <li style="float: left;">&nbsp;&nbsp;&nbsp;&nbsp;Days Interval</li>
                                    <li>&nbsp;&nbsp;&nbsp;&nbsp;Pers</li>
                                </ul>
                                <ul style="height: 50px;">
                                    <li style="float: left;">
                                        <label class="checkboxLarge">
                                            <input type="checkbox" <?php echo ($sms_members[0][0] == 1) ? "checked" : ""; ?> />
                                            <span class="pos_norm"></span>
                                        </label>
                                    </li>
                                    <li style="float: left; width: 150px;">&nbsp;&nbsp;&nbsp;&nbsp;
                                        <input type="number" style="display: <?php echo ($sms_members[0][0] == 1) ? "inline-block" : "none"; ?>; width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;" value="<?php echo $sms_members[0][1]; ?>" title="Days interval.." min="1" />
                                    </li>
                                    <li title="Personalize..">
                                        <label class="checkboxLarge" style="display: <?php echo ($sms_members[0][0] == 1) ? "inline-block" : "none"; ?>">
                                            <input type="checkbox" <?php echo ($sms_members[0][2] == 1) ? "checked" : ""; ?> />
                                            <span class="pos_norm"></span>
                                        </label>
                                    </li>
                                </ul>
                            </div>
                            <textarea id="0" reset="<?php echo $mem_def_sms; ?>" style="font-size: 1.2em; width: 500px;"><?php // The id of the textarea must correspond with this $sms_members[THIS][3]
                                    //if($sms_members[0][2] == ""){
                                        //echo $mem_def_sms;
                                    //}else{
                                        echo $sms_members[0][3];
                                    //}?></textarea>
                        </div>
                        <a href="#">Reset</a>
                    </div>
                    <!--</li>
                </ul>-->
            </section>
            <section style="margin: 20px auto; padding: 20px; border: 1px solid #444;">
                <h4>TEMPORARY MEMBERS</h4>
                <div id="tmp-members" class="sms-default" style="padding: 5px; border: 1px solid #ccc;">
                    <strong>Default SMS</strong>
                    <div>
                        <div class="sms-controls">
                            <ul>
                                <li style="float: left;">Auto</li>
                                <li style="float: left;">&nbsp;&nbsp;&nbsp;&nbsp;Days Interval</li>
                                <li>&nbsp;&nbsp;&nbsp;&nbsp;Pers</li>
                            </ul>
                            <ul style="height: 50px;">
                                <li style="float: left;">
                                    <label class="checkboxLarge">
                                        <input type="checkbox" <?php echo ($sms_tmp_members[0][0] == 1) ? "checked" : ""; ?> />
                                        <span class="pos_norm"></span>
                                    </label>
                                </li>
                                <li style="float: left; width: 150px;">&nbsp;&nbsp;&nbsp;&nbsp;
                                    <input type="number" style="display: <?php echo ($sms_tmp_members[0][0] == 1) ? "inline-block" : "none"; ?>; width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;" value="<?php echo $sms_tmp_members[0][1]; ?>" title="Days interval.." min="1" />
                                </li>
                                <li title="Personalize..">
                                    <label class="checkboxLarge" style="display: <?php echo ($sms_tmp_members[0][0] == 1) ? "inline-block" : "none"; ?>">
                                        <input type="checkbox" <?php echo ($sms_tmp_members[0][2] == 1) ? "checked" : ""; ?> />
                                        <span class="pos_norm"></span>
                                    </label>
                                </li>
                            </ul>
                        </div>
                        <textarea id="0" reset="<?php echo $tmp_mem_def_sms; ?>" style="font-size: 1.2em; width: 500px;"><?php // The id of the textarea must correspond with this $sms_tmp_members[THIS][3]
                                //if($sms_tmp_members[0][2] == ""){
                                    //echo $tmp_mem_def_sms;
                                //}else{
                                    echo $sms_tmp_members[0][3];
                                //}?></textarea>
                    </div>
                    <a href="#">Reset</a>
                </div>
            </section>
            <section style="margin: 20px auto; padding: 20px; border: 1px solid #444;">
                <h4>DEACTIVATED MEMBERS</h4>
                <!--<ul id="members" class="sms-default">
                	<li>-->
                    <div id="deactivated" class="sms-default" style="padding: 5px; border: 1px solid #ccc;">
                        <strong>Default SMS</strong>
                        <div>
                            <div class="sms-controls">
                                <ul>
                                    <li style="float: left;">Auto</li>
                                    <li style="float: left;">&nbsp;&nbsp;&nbsp;&nbsp;Days Interval</li>
                                    <li>&nbsp;&nbsp;&nbsp;&nbsp;Pers</li>
                                </ul>
                                <ul style="height: 50px;">
                                    <li style="float: left;">
                                        <label class="checkboxLarge">
                                            <input type="checkbox" <?php echo ($sms_deactivated[0][0] == 1) ? "checked" : ""; ?> />
                                            <span class="pos_norm"></span>
                                        </label>
                                    </li>
                                    <li style="float: left; width: 150px;">&nbsp;&nbsp;&nbsp;&nbsp;
                                        <input type="number" style="display: <?php echo ($sms_deactivated[0][0] == 1) ? "inline-block" : "none"; ?>; width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;" value="<?php echo $sms_deactivated[0][1]; ?>" title="Days interval.." min="1" />
                                    </li>
                                    <li title="Personalize..">
                                        <label class="checkboxLarge" style="display: <?php echo ($sms_deactivated[0][0] == 1) ? "inline-block" : "none"; ?>">
                                            <input type="checkbox" <?php echo ($sms_deactivated[0][2] == 1) ? "checked" : ""; ?> />
                                            <span class="pos_norm"></span>
                                        </label>
                                    </li>
                                </ul>
                            </div>
                            <textarea id="0" reset="<?php echo $deactivated_def_sms; ?>" style="font-size: 1.2em; width: 500px;"><?php // The id of the textarea must correspond with this $sms_members[THIS][3]
                                    //if($sms_deactivated[0][2] == ""){
                                        //echo $deactivated_def_sms;
                                    //}else{
                                        echo $sms_deactivated[0][3];
                                    //}?></textarea>
                        </div>
                        <a href="#">Reset</a>
                    </div>
                    <!--</li>
                </ul>-->
            </section>
			
            <section style="margin: 20px auto; padding: 20px; border: 1px solid #444;">
            	<h4>ATTENDANCE REGISTER</h4>
	            <div id="abs-track-num" style="margin-bottom: 10px;">
					<?php
						$factory_trck_file = array($dir, "tracking.json");
						$factory_trck = $misceObjs->openJSON_file("", $factory_trck_file, true);
                    ?>
                	When a member miss meeting <input type="number" id="2" style="width: 80px;" class="txt-fieldsShort" value=<?php echo $factory_trck[2]; ?> min="1" /> times consecutively, let me know..<br />
                	Automatically Turn-Off a member who have missed meeting for <input type="number" id="3" style="width: 80px;" class="txt-fieldsShort" value=<?php echo $factory_trck[3]; ?> min="1" /> month/s..
                </div>
                <div id="attendance" class="sms-default" style="float: left; margin-right: 10px; padding: 5px; border: 1px solid #ccc;">
                    <strong>Default Presentees SMS</strong>
                    <div>
                        <div class="sms-controls">
                            <ul>
                                <li style="float: left;">Auto</li>
                                <li style="float: left;">&nbsp;&nbsp;&nbsp;&nbsp;Days Interval</li>
                                <li>&nbsp;&nbsp;&nbsp;&nbsp;Pers</li>
                            </ul>
                            <ul style="height: 50px;">
                                <li style="float: left;">
                                    <label class="checkboxLarge">
                                        <input type="checkbox" <?php echo ($sms_attendance[0][0] == 1) ? "checked" : ""; ?> />
                                        <span class="pos_norm"></span>
                                    </label>
                                </li>
                                <li style="float: left; width: 150px;">&nbsp;&nbsp;&nbsp;&nbsp;
                                    <input type="number" style="display: <?php echo ($sms_attendance[0][0] == 1) ? "inline-block" : "none"; ?>; width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;" value="<?php echo $sms_attendance[0][1]; ?>" title="Days interval.." min="1" />
                                </li>
                                <li title="Personalize..">
                                    <label class="checkboxLarge" style="display: <?php echo ($sms_attendance[0][0] == 1) ? "inline-block" : "none"; ?>">
                                        <input type="checkbox" <?php echo ($sms_attendance[0][2] == 1) ? "checked" : ""; ?> />
                                        <span class="pos_norm"></span>
                                    </label>
                                </li>
                            </ul>
                        </div>
                        <textarea id="0" reset="<?php echo $att_present_def_sms; ?>" style="font-size: 1.2em; width: 200px;"><?php // The id of the textarea must correspond with this $sms_attendance[THIS][3]
                            //if($sms_attendance[0][2] == ""){
                                //echo $att_present_def_sms;
                            //}else{
                                echo $sms_attendance[0][3];
                            //}?></textarea>
                    </div>
                    <a href="#">Reset</a>
                </div>
                <div id="attendance" class="sms-default" style="float: left; margin-right: 10px; padding: 5px; border: 1px solid #ccc;">
                    <strong>Default Absentees SMS</strong>
                    <div>
                        <div class="sms-controls">
                            <ul>
                                <li style="float: left;">Auto</li>
                                <li style="float: left;">&nbsp;&nbsp;&nbsp;&nbsp;Days Interval</li>
                                <li>&nbsp;&nbsp;&nbsp;&nbsp;Pers</li>
                            </ul>
                            <ul style="height: 50px;">
                                <li style="float: left;">
                                    <label class="checkboxLarge">
                                        <input type="checkbox" <?php echo ($sms_attendance[1][0] == 1) ? "checked" : ""; ?> />
                                        <span class="pos_norm"></span>
                                    </label>
                                </li>
                                <li style="float: left; width: 150px;">&nbsp;&nbsp;&nbsp;&nbsp;
                                    <input type="number" style="display: <?php echo ($sms_attendance[1][0] == 1) ? "inline-block" : "none"; ?>; width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;" value="<?php echo $sms_attendance[1][1]; ?>" title="Days interval.." min="1" />
                                </li>
                                <li title="Personalize..">
                                    <label class="checkboxLarge" style="display: <?php echo ($sms_attendance[1][0] == 1) ? "inline-block" : "none"; ?>">
                                        <input type="checkbox" <?php echo ($sms_attendance[1][2] == 1) ? "checked" : ""; ?> />
                                        <span class="pos_norm"></span>
                                    </label>
                                </li>
                            </ul>
                        </div>
                        <textarea id="1" reset="<?php echo $att_absent_def_sms; ?>" style="font-size: 1.2em; width: 200px;"><?php // The id of the textarea must correspond with this $sms_attendance[THIS][2]
                            //if($sms_attendance[1][2] == ""){
                                //echo $att_absent_def_sms;
                            //}else{
                                echo $sms_attendance[1][3];
                            //}?></textarea>
                    </div>
                    <a href="#">Reset</a>
                </div>
                <div id="attendance" class="sms-default" style="float: left; padding: 5px; border: 1px solid #ccc;">
                    <strong>Default Backsliders SMS</strong>
                    <div>
                        <div class="sms-controls">
                            <ul>
                                <li style="float: left;">Auto</li>
                                <li style="float: left;">&nbsp;&nbsp;&nbsp;&nbsp;Days Interval</li>
                                <li>&nbsp;&nbsp;&nbsp;&nbsp;Pers</li>
                            </ul>
                            <ul style="height: 50px;">
                                <li style="float: left;">
                                    <label class="checkboxLarge">
                                        <input type="checkbox" <?php echo ($sms_attendance[2][0] == 1) ? "checked" : ""; ?> />
                                        <span class="pos_norm"></span>
                                    </label>
                                </li>
                                <li style="float: left; width: 150px;">&nbsp;&nbsp;&nbsp;&nbsp;
                                    <input type="number" style="display: <?php echo ($sms_attendance[2][0] == 1) ? "inline-block" : "none"; ?>; width: 80px; padding: 10px; font-size: 17px; border: 1px solid #aaaaaa;" value="<?php echo $sms_attendance[2][1]; ?>" title="Days interval.." min="1" />
                                </li>
                                <li title="Personalize..">
                                    <label class="checkboxLarge" style="display: <?php echo ($sms_attendance[2][0] == 1) ? "inline-block" : "none"; ?>">
                                        <input type="checkbox" <?php echo ($sms_attendance[2][2] == 1) ? "checked" : ""; ?> />
                                        <span class="pos_norm"></span>
                                    </label>
                                </li>
                            </ul>
                        </div>
                        <textarea id="2" reset="<?php echo $att_bs_def_sms; ?>" style="font-size: 1.2em; width: 200px;"><?php // The id of the textarea must correspond with this $sms_attendance[THIS][2]
                            //if($sms_attendance[2][2] == ""){
                                //echo $att_bs_def_sms;
                            //}else{
                                echo $sms_attendance[2][3];
                            //}?></textarea>
                    </div>
                    <a href="#">Reset</a>
                </div>
                <br style="clear: both;" />
            </section>
			
            <section style="margin: 20px auto; padding: 20px; border: 1px solid #444;">
            	<h4>SYSTEM INFORMATION</h4>
                <!--Client & Software Info handled by javascript-->
                <div id="system-info"></div>
                <p>Current State of your subscription.</p>
                <!--Subscription Percentage Level-->
                <ul style="margin: 0; border: 1px solid blue;">
                	<?php
                    	for($i=1; $i<11; $i++){
							echo "<li style='float: left; width: 10%; background-color: #ddd; text-align: right;'>".(10*$i)."%</li>";
						}
					?>
                    <br style="clear: both;" />
                </ul>
                <!--Subscription Progress handled by javascript-->
                <ul style="margin: 0; border: 1px solid blue;">
                	<li style="float: left; width: 80%; background-color: #ddd;">
                    	<div id="curr-subsc-progress-1" style="width: 0%; height: 30px; background-color: #4CAF50;"></div>
					</li>
                    <li style="float: left; width: 20%; background-color: #ddd;">
                    	<div id="curr-subsc-progress-2" style="width: 0%; height: 30px; background-color: #FF0000;"></div>
                    </li>
                    <br style="clear: both;" />
                </ul>
            </section>
			
            <section style="margin: 20px auto; padding: 20px; border: 1px solid #444;" id="admin-polls">
            	<h4>ADMIN PRIVILEGES</h4>
                <p>Users with Super-User Privileges can vote to elect a new Admin.</p>
                <p>There must be 3 or more Super-Users available. More than 50% votes will unlock/release the access to Switch to a new Admin. This switch can only be done by a Super-User from the <strong>Home > Users Manager</strong> page.</p>
                <p>Polls will automatically end/close a month after it started. However, to manually end/close it, just untick the <strong>Request Change Of Admin</strong> below.</p>
            	<?php
					//$directory = array("v", "engine");
					$factory_pv_file = array($dir, "pv.json");
					$factory_pv = $misceObjs->openJSON_file("", $factory_pv_file, true);
					if($misceObjs->val_exist($new_session->user_id, $factory_pv["votes"])){
						$already_voted = 1;
					}else{
						$already_voted = 0;
					}
                ?>
				<?php if($new_session->su == 1 && $new_session->admin == 0){ ?>
                <ul>
                    <li>
                        <label class="checkboxLarge" style="display: none;">
                            <input type="checkbox" id="change-admin" <?php echo ($factory_pv["state"] == 1) ? "checked" : ""; ?> />&nbsp;&nbsp;Request Change Of Admin
                            <span class="pos_norm"></span>
                        </label>
                    </li>
                    <li>
                        <label class="checkboxLarge" style="display: none;">
                            <input type="checkbox" id="vote-admin" value="<?php echo $new_session->user_id; ?>" <?php echo ($already_voted == 1) ? "checked" : ""; ?> />&nbsp;&nbsp;I, <?php echo $mem_rec->full_name_1(); ?> Vote to request for a new admin
                            <span class="pos_norm"></span>
                        </label>
                    </li>
                </ul>
				<?php } ?>
            </section>
	<?php
		}
    ?>
    
    <p>
    	Developer Info: Email: kwadjodanq@gmail.com &nbsp;&nbsp;&nbsp; Contact/WhatsApp: +233 558 24 4996
    </p>
</div>
    
    
        
<?php require_once("_layouts/footer.php"); ?>	


<script>
	//product_info();
	system_texts("", "", 0, 0);
	validity("sp_info");
	get_birthdays();
	
	$("input[type=submit], a").on("click", function(){
		$("#loader").css("display", "block");
	});
	
	
	// Auto-SMS when checked
	$("div.sms-controls li:nth-child(1) input").change(function(){
		//var interval_box = $(this).closest("div.sms-controls").find("li:nth-child(2)");
		var interval_box = $(this).closest("div.sms-controls").find("ul:nth-child(2)");
		
		if($(this).prop("checked")){
			//interval_box.css("display", "inline-block");
			interval_box.find("li:nth-child(2) input").css("display", "inline-block");
			interval_box.find("li:nth-child(3) label").css("display", "inline-block");
			var schedule_state = 1;
		}else{
			//interval_box.css("display", "none");
			interval_box.find("li:nth-child(2) input").css("display", "none");
			interval_box.find("li:nth-child(3) label").css("display", "none");
			var schedule_state = 0;
		}
		
		//var sms_parent_box = $(this).closest("ul.sms-default");
		var sms_parent_box = $(this).closest("div.sms-default");
		
		var page = sms_parent_box.attr("id");
		var curr_message_index = sms_parent_box.find("textarea").attr("id");
		//var interval_input = interval_box.find("input").val();
		var interval_input = interval_box.find("li:nth-child(2) input").val();
		var personalized = interval_box.find("li:nth-child(3) label input");
		var personalized = (personalized.prop("checked")) ? 1 : 0;
		var sms_message = sms_parent_box.find("textarea").val();
		
		// page: associative name
		// curr_message_index: index for current message
		//var arr = [page, curr_message_index, [schedule_state, interval_input, sms_message]];
		var arr = [page, curr_message_index, [schedule_state, interval_input, personalized, sms_message]];
		sms_manager(arr, "pages");
		//console.log(sms_message+"I'm added");
		
		message_div(false);
	});
	
	// SMS Message-Box when blurred
	$("div.sms-default textarea").blur(function(){
		//var sms_parent_box = $(this).closest("ul.sms-default");
		var sms_parent_box = $(this).closest("div.sms-default");
		//var schedule = sms_parent_box.find("div.sms-controls li:nth-child(1) input").prop("checked");
		var schedule = sms_parent_box.find("div.sms-controls ul:nth-child(2) li:nth-child(1) input").prop("checked");
		var personalize = sms_parent_box.find("div.sms-controls ul:nth-child(2) li:nth-child(3) label input").prop("checked");
		var interval_box = sms_parent_box.find("div.sms-controls").find(" ul:nth-child(2) li:nth-child(2)");
		var interval_input = interval_box.find("input").val();
		var page = sms_parent_box.attr("id");
		
		var schedule_state = (schedule) ? 1 : 0;
		var personalize = (personalize) ? 1 : 0;
		
		// page: associative name
		// curr_message_index: index for current message
		var arr = [page, $(this).attr("id"), [schedule_state, interval_input, personalize, $(this).val()]];
		sms_manager(arr, "pages");
		//sms_manager([$(this).attr("id"), page, $(this).val()], "pages");
		
		message_div(false);
	});
	
	// Interval Box when changed
	//$("div.sms-controls li:nth-child(2) input").change(function(){
	$("div.sms-controls ul:nth-child(2) li:nth-child(2) input").change(function(){
		var sms_parent_box = $(this).closest("div.sms-default");
		var schedule = sms_parent_box.find("div.sms-controls ul:nth-child(2)  li:nth-child(1) input").prop("checked");
		var personalize = sms_parent_box.find("div.sms-controls ul:nth-child(2)  li:nth-child(3) label input").prop("checked");
		//var interval_box = sms_parent_box.find("div.sms-controls").find("li:nth-child(2)");
		var interval_box = sms_parent_box.find("div.sms-controls").find("ul:nth-child(2) li:nth-child(2)");
		var interval_input = interval_box.find("input").val();
		var sms_message = sms_parent_box.find("textarea").val();
		var page = sms_parent_box.attr("id");
		var curr_message_index = sms_parent_box.find("textarea").attr("id");
		var schedule_state = (schedule) ? 1 : 0;
		var personalize = (personalize) ? 1 : 0;
		
		// curr_message_index: index for current message
		var arr = [page, curr_message_index, [schedule_state, interval_input, personalize, sms_message]];
		sms_manager(arr, "pages");
		
		message_div(false);
	});
	
	$("div.sms-default a").click(function(){
		var txtarea = $(this).closest("div.sms-default").find("textarea");
		var orig_tedt = txtarea.attr("reset");
		$(this).closest("div.sms-default").find("textarea").val(orig_tedt);
		
		var sms_parent_box = $(this).closest("div.sms-default");
		//var schedule = sms_parent_box.find("div.sms-controls li:nth-child(1) input").prop("checked");
		var schedule = sms_parent_box.find("div.sms-controls li:nth-child(1) input").prop("checked");
		var personalize = sms_parent_box.find("div.sms-controls ul:nth-child(2) li:nth-child(3) label input").prop("checked");
		var interval_box = sms_parent_box.find("div.sms-controls").find("li:nth-child(2)");
		var interval_input = interval_box.find("input").val();
		var page = sms_parent_box.attr("id");
		var schedule_state = (schedule) ? 1 : 0;
		var personalize = (personalize) ? 1 : 0;
		var arr = [page, txtarea.attr("id"), [schedule_state, interval_input, personalize, txtarea.val()]];
		sms_manager(arr, "pages");
		message_div(false);
		//console.log("You gotta be alright..!");
		return false;
	});
	
	$("div#system-logo label.checkboxLarge input").change(function(){
		var value;
		if($(this).attr("alt") == "logo-type"){
			value = 1;
			if($(this).prop("checked")){
				value = 2;
			}
		}
		if($(this).attr("alt") == "visible"){
			value = 0;
			if($(this).prop("checked")){
				value = 1;
			}
		}
		//console.log(value);
		system_texts($(this).attr("id"), value, 0, 1);
	});
	
	$("ul .sys-text").blur(function(){
		if($(this).val() != ""){
			system_texts($(this).attr("id"), $(this).val(), 0, 1);
		}
		message_div(false);
	});
	$("ul#sys-text a").click(function(){
		var field_content = $(this).closest("li").find(".sys-text");
		system_texts(field_content.attr("id"), "", 0, 1);
		if(field_content.attr("alt") == "bottom-b-text"){
			field_content.attr("placeholder", "Type your bottom bar text here...");
			field_content.val("");
		}
		if(field_content.attr("alt") == "org-name"){
			field_content.attr("placeholder", "Your Organization's Name");
			field_content.val("");
		}
		if(field_content.attr("alt") == "div-name"){
			field_content.attr("placeholder", "Your Division's Name");
			field_content.val("");
		}
		//console.log($(this).prev().attr("name"));
		
		message_div(false);
		return false;
	});
	
	
	$("div#abs-track-num input").blur(function(){
		if($(this).val() != ""){
			system_texts($(this).attr("id"), $(this).val(), 1, 1);
		}
		message_div(false);
	}).change(function(){
		if($(this).val() != ""){
			system_texts($(this).attr("id"), $(this).val(), 1, 1);
		}
		message_div(false);
	});
	
	$("input#change-admin").change(function(){
		message_div(false);
		
		pv([1, ""], "change_admin");
	});
	
	$("input#vote-admin").change(function(){
		message_div(false);
		
		pv([2, $(this).val()], "change_admin");
	});
	
	
	
	
	function get_birthdays(){
		var path = "../logs/mems_list/0_members.json";
		$.getJSON(path, function(data, status){
			//console.log(data);
			message_div(duration=false);
			
			var dates = [];
			var structure = "";
			structure += "<ul id=\"wrap-list\" style='width: auto;'>";
			$.each(data, function(key, val){
				var id = val.id;
				var age = val.age;
				var month = val.month;
				var date = val.date;
				var dobstring = val.dobstring[1];
				var yr = val.year;
				var YJ = val.yJoined;
				var title = val.title;
				var gender = val.gender;
				var img = val.img;
					
				dates[key] = [month, date, dobstring, age];
				var ul_list = "";
				ul_list += "<li style='float: left; background-color: #fbd3d3; color: #dd0000; width: 350px; background-image: url("+img+"); margin: 0 25px 15px 0; border: 2px solid #dd0000;'><div style='float: left;'>";
				ul_list += "<a class='play-loader-shorter' href='system.php?request_disp&on_id="+id+"'>";
					ul_list += val.name_2;
					ul_list += "&nbsp;&nbsp;&nbsp;&nbsp;";
				ul_list += "</a>";
				ul_list += "</div><span style='display: inline-block; width: 150px; margin: 30px 0 0 10px;'></span>";
				ul_list += "<br style=\"clear: both;\" /></li>";
				
				structure += ul_list;
			});
			structure += "<br style=\"clear: both;\" />";
			structure += "</ul>";
			$('div#birthday').html(structure);
			//$('div#birthday li:nth-child(2n)').css( {marginRight: 0} );
			$("div#birthday li:nth-child(4n+2)").css("margin-right", 0);
			
			var now = new Date();
			var months_str = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
			$('#birthday li').css("display", "none");
			var incoming_mnths = [];
			
			$.each(dates, function(i, val){
				//console.log(val);
				
				var n = i+1;
				var dob_date = val[1]+" "+val[0]+" "+now.getFullYear()+" 00:00";
				if(val[0] == months_str[now.getMonth()]){
					incoming_mnths[i] = months_str[now.getMonth()];
					$('#birthday li:nth-child('+n+')').css("display", "inline-block");
					$('#birthday li:nth-child('+n+') span').birthdays({ incoming_date: val, this_date: dob_date }, function(){
						$('#birthday li:nth-child('+n+')').css( {backgroundColor: "#d3fbd7", color: "#00990f", border: "2px solid #00990f"} );
					});
				}
			});
			if(incoming_mnths.length == 0){
				$("section#birthdays h3").text("No Birthdays For Month Of "+months_str[now.getMonth()]+"...");
			}else{
				for(var i=0; i<incoming_mnths.length; i++){
					if(incoming_mnths[i] == months_str[now.getMonth()]){
						$("section#birthdays h3").text("Upcoming Birthdays For Month Of "+months_str[now.getMonth()]+"...");
					}
				}
			}
			//console.log(dates);
		});
	}
	(function($){
		$.fn.birthdays = function(date_param, callback_2){
			var settings = { 'this_date': null };
	
			if(date_param){
				$.extend(settings, date_param);
			}
			//console.log(date_param.incoming_date);
			var this_sel = $(this);
			function count_exec(){
				eventDate = Date.parse(settings['this_date']) / 1000;
				currentDate = Math.floor($.now() / 1000);
				
				// Call back function
				if(eventDate <= currentDate){
					callback_2.call(this);
					//clearInterval(interval_1);
				}
				
				seconds = eventDate - currentDate;
				
				days	= Math.floor(seconds / (60*60*24));
				seconds	-= days * 60 * 60 * 24;
				hours	= Math.floor(seconds / (60*60));
				seconds	-= hours * 60 * 60;
				minutes	= Math.floor(seconds / 60);
				seconds	-= minutes * 60;
				
				//days	= (String(days).length !== 2) ? '0' + days : days;
				//hours	= (String(hours).length !== 2) ? '0' + hours : hours;
				//mins	= (String(minutes).length !== 2) ? '0' + minutes : minutes;
				//secs	= (String(seconds).length !== 2) ? '0' + seconds : seconds;
				
				var suffix_1 = (days > 1) ? "s" : "";
				var past_days = days * -1;
				var suffix_2;
				if(past_days-1 == 1){
					suffix_2 = "a day";
				}else{
					suffix_2 = (past_days-1)+" days";
				}
				
				var each_date = date_param.incoming_date[0]+" "+date_param.incoming_date[1];
				if(days == "0"){
					this_sel.closest("li").css( {backgroundColor: "#ffffb3", color: "#808000", border: "2px solid #808000"} );
					this_sel.text("Tomorrow "+date_param.incoming_date[2]+" is your birthday..!!");
				}else{
					this_sel.closest("li").css( {backgroundColor: "#ffe0b3", color: "#995c00", border: "2px solid #995c00"} );
					this_sel.text(days+" day"+suffix_1+" remaining.. On "+date_param.incoming_date[2]);
				}
				if(days == -1){
					//clearInterval(interval_1);
					this_sel.closest("li").css( {backgroundColor: "#d3fbd7", color: "#00990f", border: "2px solid #00990f"} );
					this_sel.html('Hurray!!! Today '+date_param.incoming_date[2]+' is your birthday... Congratulations!! <em>You\'re '+date_param.incoming_date[3]+' years old.</em>');
				}
				if(days == -2){
					this_sel.closest("li").css( {backgroundColor: "#ffffb3", color: "#808000", border: "2px solid #808000"} );
					this_sel.text("Yesterday "+date_param.incoming_date[2]+" was your birthday..");
				}
				if(days < -2){
					this_sel.closest("li").css( {backgroundColor: "#fbd3d3", color: "#dd0000", border: "2px solid #dd0000"} );
					this_sel.text("Your birthday was "+suffix_2+" ago.. On "+date_param.incoming_date[2]);
				}
			}
			count_exec();
			interval_1 = setInterval(count_exec, 1000);
		}
	})(jQuery);
</script>