<?php
	
	require_once("_layouts/c_e.php");

	prep_page(1);
	$objPHPExcel = new PHPExcel();
	$misceObjs->request_dir("membership_data");
	$dir = $misceObjs->get_dir_2.DS;
	
	if(isset($_GET['save-tmp'])){
		$directory = array("v", "engine");
		$factory_file = array($directory, "system.json");
		$factory = $misceObjs->openJSON_file("", $factory_file, true);
		
		$all_columns = range('A', 'Z');
		
		$org_init = strtoupper($factory[2][0]).", ".strtoupper($factory[2][1]);
		$all_rows = array();
		$all_rows[] = array($org_init, "", "", "", "", "", "", "", "");
		$all_rows[] = array("S/N", "Firstname", "Othernames", "Lastname", "Date Of Birth", "Sex", "Residential/Digital Address", "Mobile Number", "Occupation");
		for($i=0; $i<30; $i++){
			$sn = $i+1;
			$all_rows[] = array("{$sn}", "", "", "", "", "", "", "", "");
		}
		
		for($i=0; $i<count($all_rows); $i++){
			$row = $i+1;
			for($j=0; $j<count($all_rows[$i]); $j++){
				$column = $all_columns[$j];
				$cell = $column.$row;
				$value = $all_rows[$i][$j];
			// print_r($value);
			// echo "<br />";
				
				$objPHPExcel->getActiveSheet()->SetCellValue($cell, $value);
				$objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(30);
				
				if($j > 0 && $j < 5 || $j > 5){
					$objPHPExcel->getActiveSheet()->getColumnDimension($column)->setWidth(15);
				}
				
			}
			$row_len = count($all_rows[$i])-1;
			$last_col = $all_columns[$row_len];
			$styleArray = array('borders'=>array('allborders'=>array('style'=>PHPExcel_Style_Border::BORDER_THIN)));
			$objPHPExcel->getActiveSheet()->getStyle('A'.$row.':'.$last_col.$row)->applyFromArray($styleArray);
			$objPHPExcel->getActiveSheet()->getStyle('A'.$row.':'.$last_col.$row)->getAlignment()->setWrapText(true);
		}

		$styleArray['font'] = array('bold'=>true);		
		$row = count($all_rows[0])-1;
		$objPHPExcel->getActiveSheet()->getStyle("A1:".$all_columns[$row]."1")->applyFromArray($styleArray);
		$objPHPExcel->getActiveSheet()->mergeCells("A1:".$all_columns[$row]."1");
		
		// FIT THE PAGES WHEN PRINTING
		$objPHPExcel->getActiveSheet()->getPageSetup()->setFitToWidth(1);
		$objPHPExcel->getActiveSheet()->getPageSetup()->setFitToHeight(0);
			
		$ohjWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		$ohjWriter->save($dir."Membership Form Template.xlsx");
		redirect_to($_SERVER['PHP_SELF']);
	}
	
	if(isset($_GET['load-file'])){
		$file = $_FILES["load-file"];
		$excel_Mimes = array('text/xls', 'text/xlsx', 'application/excel', 'application/vnd.msexcel', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		
		echo "<h1>Okay, we got here..</h1>";
				// print_r($file);
		if(!empty($file['name']) && in_array($file['type'], $excel_Mimes)){
			if(is_uploaded_file($file['tmp_name'])){
				$spreadsheet = @PHPExcel_IOFactory::load("{$file['tmp_name']}");
				$worksheet = $spreadsheet->getActiveSheet();
				print_r($worksheet->toArray());
			}
		}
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
	<div id="load-mems">
		<a href="<?php echo $_SERVER['PHP_SELF']; ?>?save-tmp">Save Template</a>
		<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>?load-file" enctype="multipart/form-data">
			<strong>Load file</strong> <em>must be Excel file</em>
			<input type="file" name="load-file" />Load Now
			<input type="submit" value="Load" />
		</form>
	</div>
</div>
    
<?php require_once("_layouts/footer.php"); ?>