<?php
	
	require_once("_layouts/c_e.php");

	prep_page(1);
	
	
	$mem_rec = $new_member->find_by_id($new_session->user_id, "id");
	
	$img_rec = $new_img->find_by_id($new_session->user_id, "member_id");
	$img_parent->images_location($img_rec->file_name, $img_rec->large_image_name, $img_rec->small_image_name);
	$smallImg_2		= $img_parent->small_image_location;
	$largeImg_2		= $img_parent->large_image_location;


	require_once("_layouts/header.php");

	back_links("index.php", "", "", "");
	
?>
        
<div id="all-content">
	<div id="grp-multi-dim">
		<div id="new-lvl">
			<input type="text" placeholder="Add New Level" />
			<input type="button" value="Add" />
		</div>
		<div id="sel-lvl">
			<div id="sel-lvl-top">
				<select></select>
				Level: <span></span>
			</div>
			<div id="sel-lvl-grps" class="tab-container">
				<div id="sel-lvl-grps-cap">
					<strong>GROUPS</strong> in <span>this</span> Level
				</div>
				<section id="universal-tabs">
					<a href="#">View</a>
					<a href="#">Add</a>
				</section>
				<section id="universal-data">
					<div id="view-lvl-grps" class="universal-data">Look here..</div>
					<div id="add-lvl-grps" class="universal-data">
						<span></span>
						<div id="new-grp">
							<input type="text" placeholder="Add New Group" />
							<input type="button" value="Add" />
						</div>
					</div>
				</section>
			</div>
		</div>
	</div>
</div>
    
<?php require_once("_layouts/footer.php"); ?>