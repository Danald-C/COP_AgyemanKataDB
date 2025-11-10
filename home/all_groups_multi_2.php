<?php
	
	require_once("_layouts/c_e.php");

	prep_page(1);
	
	/* $dnmc_info_file = array("dynamic_grpn", "info.json");
	$dnmc_info = $misceObjs->openJSON_file_2("", $dnmc_info_file, true);
	$get_all_mems = array();
	for($i=0; $i<count($dnmc_info[0][1]); $i++){
	// print_r($dnmc_info[0][1][$i]);
		$get_all_mems[] = $dnmc_info[0][1][$i][0];
	}
	$new_data = 0;
	$all_mems = $new_member->find_all();
	while($rec = $database->get_selectedResults($all_mems)){
		if($rec['id'] > 1 && !in_array($rec['id'], $get_all_mems)){
			// transfer_history(exit(date, trace(lvl, grp), presence), entry(date, trace(lvl, grp), presence))
			$mem = array($rec['id'], array());
			$dnmc_info[0][1][] = $mem;
			$new_data = 1;
		}
	}
	if($new_data == 1){ // Don't save everytime
		$dnmc_info = $misceObjs->openJSON_file_2($dnmc_info, $dnmc_info_file, false);
	} */
	$dnmc_dt_1_file = array("dynamic_grpn", "data_1.json");
	$dnmc_dt_1 = $misceObjs->openJSON_file_2("", $dnmc_dt_1_file, true);
	$get_all_mems = array();
	$new_data = array();
	for($i=0; $i<count($dnmc_dt_1); $i++){
		$get_all_mems[] = $dnmc_dt_1[$i][0][0];
	}
	$all_mems = $new_member->find_all();
	while($rec = $database->get_selectedResults($all_mems)){
		if($rec['id'] > 1 && !in_array($rec['id'], $get_all_mems)){
			// transfer_history(exit(date, trace(lvl, grp), presence), entry(date, trace(lvl, grp), presence))
			$mem = array(array($rec['id'], $rec['status']), array());
			$dnmc_dt_1[] = $mem;
			$new_data[] = 1;
		}else{
			$new_data[] = 0;
		}
	}
	// print_r($new_data);
	if(in_array(1, $new_data)){ // Don't save everytime
		$dnmc_dt_1 = $misceObjs->openJSON_file_2($dnmc_dt_1, $dnmc_dt_1_file, false);
		
		$dnmc_dt_2_file = array("dynamic_grpn", "data_2.json");
		// $dnmc_dt_2 = $misceObjs->openJSON_file_2("", $dnmc_dt_2_file, true);
		$dnmc_dt_2 = array();
		for($i=0; $i<count($dnmc_dt_1); $i++){
			$mem_rec = $new_member->find_by_id($dnmc_dt_1[$i][0][0], "id");
			$mem_data = fields_and_values($mem_rec);
			for($j=0; $j<count($mem_data[0]); $j++){
				$dnmc_dt_2[$i][$mem_data[0][$j]] = $mem_data[1][$j];
			}
			
			// $dnmc_dt_2[] = $mem_data;
		}
		$dnmc_dt_2 = $misceObjs->openJSON_file_2($dnmc_dt_2, $dnmc_dt_2_file, false);
	}
	
	
	$mem_rec = $new_member->find_by_id($new_session->user_id, "id");
	
	$img_rec = $new_img->find_by_id($new_session->user_id, "member_id");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;


	require_once("_layouts/header.php");

	back_links("index.php", "", "", "");
	
?>
        
<div id="all-content">
	<div id="dnmc-grpn">
		<div id="new-lvl">
			<input type="text" placeholder="Add New Level" />
			<input type="button" value="Add" />
		</div>
		<div id="sel-lvl">
			<div id="sel-lvl-top" class="select-2-container">
				<select></select>
				Level: <span></span>
			</div>
			<div id="sel-lvl-grps" class="tab-container">
				<div id="sel-lvl-grps-cap">
					<strong>GROUPS</strong> in <span></span> Level
				</div>
				<section id="universal-tabs">
					<a href="#">View</a>
					<a href="#">Add</a>
					<a href="#">Map</a>
					<a href="#">Transfer</a>
				</section>
				<section id="universal-data">
					<div id="view-lvl-grps" class="universal-data">
						<ul id="lvl-grps"></ul>
						<div id="waiting-room" class="home">
							<h3><span>GroupName</span> Waiting Room <em>(Members waiting to join this group.)</em></h3>
							<ul id="wrap-list"></ul>
							<a id="approve" href="#">Receive Into <span></span> &nbsp; <em>(Approve Entry)</em></a>
							<a id="abort" href="#">Reject <em>(Disapprove Entry)</em></a>
						</div>
						<div id="invitation-room" class="home">
							<h3><span>GroupName</span> Invitations <!-- Either Temporary or Permanent --></h3>
							<div id="invi-in">
								<span>In</span>
								<ul id="wrap-list"></ul>
								<a id="approve" href="#">Approve Request</a>
							</div>
							<div id="invi-out">
								<span>Out</span>
								<ul id="wrap-list"></ul>
								<a id="abort" href="#">Cancel Request</a>
							</div>
						</div>
						<div id="superiors-room" class="home">
							<h3><span>GroupName</span> Superiors</h3>
							<ul id="wrap-list"></ul>
						</div>
						<div id="group-room" class="home">
							<h3><span>GroupName</span> Members</h3>
							<ul id="wrap-list"></ul>
						</div>
						<div id="main-room" class="home">
							<h3>Main/General Room <em>Members do not belong in any group yet.</em></h3>
							<div>
								<a href="#">Send to Group</a>
							</div>
							<ul id="wrap-list"></ul>
						</div>
					</div>
					<div id="add-lvl-grps" class="universal-data">
						<span class="caution"></span>
						<div id="new-grp">
							<input type="text" placeholder="Add New Group" />
							<input type="button" value="Add" />
						</div>
						<div id="old-grps"></div>
					</div>
					<div id="map-lvl-grps" class="universal-data">
						<div id="old-grps"></div>
						<div id="map-grps">
							<ul>
								<li id="prev-lvl" class="map-lvl map-sect"></li>
								<li id="curr-lvl" class="map-lvl">
									<span></span>
									<div></div>
									<a href="#">Save</a>
								</li>
								<li id="nxt-lvl" class="map-lvl map-sect"></li>
								<br style="clear: both;" />
							</ul>
						</div>
					</div>
					<div id="transfer-lvl-grps" class="universal-data">
						<div id="one" class="sects">
							<h3 class="open"><span>Collapse</span> Navigation</h3>
							<div id="lvl-grps">
								<ul id="lvl-grps-prev" class="lvl-grps"></ul>
								<ul id="lvl-grps-curr" class="lvl-grps"></ul>
								<ul id="lvl-grps-next" class="lvl-grps"></ul>
							</div>
							<div id="trans-type" class="select-2-container">
								<select>
									<option value=0>From</option>
									<option value=1>To</option>
								</select>
							</div>
						</div>
						<div id="two" class="sects">
							<div id="disp-info">
								<div id="trans-progress"></div>
								<a href="#" id="save-trans">Save Transfer</a>
							</div>
							<div id="prep-trans">
								<ul id="wrap-list"></ul>
								<div id="trans-type-opt"><span>This member should be found</span> <strong></strong></div>
								<div id="trans-type">
									<label class="radioLarge-2">
										<input type="radio" class="ordinary" name="trans-type" value=0 checked /> <span>in their New Group, all other groups & this group.</span>
									</label>
									<label class="radioLarge-2">
										<input type="radio" class="ordinary" name="trans-type" value=1 /> <span>in their New Group, all other groups but no more in this group.</span>
									</label>
									<label class="radioLarge-2">
										<input type="radio" class="ordinary" name="trans-type" value=2 /> <span>in their New Group, this group but no other group.</span>
									</label>
									<label class="radioLarge-2">
										<input type="radio" class="ordinary" name="trans-type" value=3 /> <span>only in their New Group & nowhere else.</span>
									</label>
								</div>
								<a href="#" id="commit">Commit</a>
							</div>
						</div>
						<div id="three" class="sects">
							<div id="grp-from" class="type">
								<div class="side-desc"></div>
								<ul id="wrap-list"></ul>
							</div>
							<div id="grp-to" class="type">
								<div class="side-desc"></div>
								<ul id="wrap-list"></ul>
							</div>
						</div>
					</div>
				</section>
			</div>
		</div>
	</div>
</div>
    
<?php require_once("_layouts/footer.php"); ?>