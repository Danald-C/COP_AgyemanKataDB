<?php
	//require_once("ajax/mixed_obj_funcs.php");
	
	class parent_dataClass{
		
		// This retrieves the new id every time there's an insert		
		public static $new_id;		
		public static $mysql_call = false;
		
		private static $file;
		
		//
		protected $temp_path;
		protected $upload_directory = "_profileImages";
		protected $original = "original";
		protected $cropped = "cropped";
		
		//public $maxFile_size = "3"; // Maximum file size in MB
		public $large_imageWidth = "400"; // Max width allowed for the large image
		
		public $small_imageWidth = "150";
		public $small_imageHeight = "150";
		
		// Selection Max-Size
		public $selection_size = "350";
		
		public static $errors = array();
		public static $success = array();
		
		protected static $image_mime_types = array('image/pjpeg'=>"jpg", 'image/jpeg'=>"jpg", 'image/jpg'=>"jpg", 'image/png'=>"png", 'image/x-png'=>"png", 'image/gif'=>"gif");
		
		protected static $upload_errors = array(
UPLOAD_ERR_OK			=>	"image successfully uploaded.", 
UPLOAD_ERR_INI_SIZE		=>	"Your file is larger than the maximum size.",
UPLOAD_ERR_FORM_SIZE	=>	"The size of your file is not allowed.", 
UPLOAD_ERR_PARTIAL		=>	"could not save your company picture.<br />Please try again or <a href=\"contact.php\">report</a> this.", 
UPLOAD_ERR_NO_FILE		=>	"No file was specified or the file location was not available.", 
UPLOAD_ERR_NO_TMP_DIR	=>	"Temporary directory cannot be found.", 
UPLOAD_ERR_CANT_WRITE	=>	"Could not save your new picture. Possibly due to permissions on it.<br />Please try again or <a href=\"contact.php\">report</a> this.", 
UPLOAD_ERR_EXTENSION	=>	"You selected an invalid image file. A valid image file is required."
);
		
		public function temp_path($temp_path){
			$this->temp_path = $temp_path;
		}
		
		public static function receive_file($file){
			self::$file = $file;
		}
		
		public function get_file(){
			return self::$file;
		}
		
		protected function rootImg_path(){
			return ROOT_FOLDER.DS.'home'.DS.$this->upload_directory;
		}
		
		public static function validate_image($extension){
			$valid;
			//foreach (self::$image_mime_types as $mime_type => $ext) {
			foreach (self::$image_mime_types as $mime_type => $ext) {
				if(self::$file['type'] == $mime_type && $extension == $ext){
					$valid = true;
					break;
				}else{
					$valid = false;
				}
			}
			if($valid){
				self::$success[] = "Your selected image is valid.";
			}else{
				self::$errors[] = "Sorry, files with ".self::specify_rqrdImg()." extensions are accepted for upload.";
				self::$errors[] = self::$upload_errors[UPLOAD_ERR_EXTENSION];
			}
			return $valid;
		}
		
		public static function specify_rqrdImg(){
			$image_ext = array_unique(self::$image_mime_types);
			$req_ext = "";
			foreach ($image_ext as $mime_type => $ext) {
				$req_ext.= strtoupper($ext)." ";
			}
			return $req_ext;
		}
		
		public static function get_extension(){
			$full_name = basename(self::$file['name']);
			$get_ext = strrpos($full_name, '.') + 1; // What come after .
			$get_ext = substr($full_name, $get_ext); // Find & return that small part
			$extension = strtolower($get_ext);
			return $extension;
		}
		
		public function attach_file(){
			//$file = $this->file;
			$file = self::$file;
			//print_r($file);
			if(!$file || empty($file) || !is_array($file)){
				$this->errors[] = $this->upload_errors[UPLOAD_ERR_NO_FILE];
				return false;
			}elseif($file['error'] != 0){
				$this->errors[] = $this->upload_errors[$file['error']];
				return false;
			}else{
				//echo "We're here";
				foreach($this->fileArr_properties() as $field => $name){
					if($name === "tmp_name"){
						// This one's passing through a method
						$this->$field($file[$name]);
					}
					// these ones are passed to attributes.
					if($name === "name"){
						$this->$field = basename($file[$name]);
					}
					$this->$field = $file[$name];
				}
			}
			return true;
		}
		
		/*  &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&  */
		// BEGINBEGINBEGINBEGINBEGINBEGINBEGINBEGINBEGINBEGINBEGIN
		public function fileArr_properties(){
			$fieldANDvalues_1 = array("temp_path"=>"tmp_name", "file_name"=>"name", "file_type"=>"type", "file_size"=>"size");
			return $fieldANDvalues_1;
		}
		
		public function images_location($largeImg_loc="", $smallImg_loc=""){
			$this->large_image_location = "";
			$this->small_image_location = "";
			if(strlen($largeImg_loc) > 0 && strlen($smallImg_loc) > 0){
				$this->large_image_location = $largeImg_loc;
				$this->small_image_location = $smallImg_loc;
			}else{
				$this->large_image_location = $this->upload_directory.DS.$this->cropped.DS.$this->large_image_name;
				$this->small_image_location = $this->upload_directory.DS.$this->cropped.DS.$this->small_image_name;
			}
		}
		
		// Get the large image
		public function styleBG_imgPath(){
			// For img src
			//$this->file_name_location = $this->upload_directory.DS.$this->original.DS.$this->file_name;
			
			// For CSS url()
			$this->file_name_location = $this->upload_directory."/".$this->original."/".$this->file_name;
			$this->large_image_location = $this->upload_directory."/".$this->cropped."/".$this->large_image_name;
			$this->small_image_location = $this->upload_directory."/".$this->cropped."/".$this->small_image_name;
		}
		
		public function add_image($field){
			$this->attach_file();
			$target_path_1 = $this->rootImg_path().DS.$this->original.DS.$this->file_name;
			$target_path_2 = $this->rootImg_path().DS.$this->cropped.DS.$this->file_name;
			
			// WORK TO IMPLEMENT THIS BACK-UP INTO PLUGINS FOLDER
			/*$backup_1 = PLUGINS_FOLDER.DS.'home'.DS.$this->upload_directory.DS.$this->original.DS.$this->file_name;
			$backup_2 = ROOT_FOLDER.DS.'home'.DS.$this->upload_directory.DS.$this->cropped.DS.$this->file_name;*/
			
			if(empty($this->file_name) || empty($this->temp_path)){
				$this->errors[] = $this->upload_errors[UPLOAD_ERR_NO_FILE];
				return false;
			}
			if(move_uploaded_file($this->temp_path, $target_path_1)){
				$this->correctImgOrientation($target_path_1);
				copy($target_path_1, $target_path_2);
				$this->img_available = 1;
				$this->update($field);
				if($this::$mysql_call){
					$this::$success[] = $this::$upload_errors[UPLOAD_ERR_OK];
					unset($this->temp_path);
				}
				$this::$success[] = "Saving image has completed successfully.";
				return true;
			}else{
				$this::$errors[] = $this->upload_errors[UPLOAD_ERR_CANT_WRITE];
				return false;
			}
		}
		
		// Check & restore the orientation.
		protected function correctImgOrientation($filename){
			if(function_exists('exif_read_data')){
				$exif = exif_read_data($filename);
				if($exif && isset($exif['Orientation'])){
					$orientation = $exif['Orientation'];
					if($orientation != 1){
						$img = imagecreatefromjpeg($filename);
						$degrees = 0;
						switch($orientation){
							case 3:
								$degrees = 180;
								break;
							case 6:
								$degrees = 270;
								break;
							case 8:
								$degrees = 90;
								break;
						}
						if($degrees){
							$img = imagerotate($img, $degrees, 0);
						}
						imagejpeg($img, $filename, 95);
					}
				}
			}
		}
		
		public function init_cropping($field){
			// $this::$new_id
			$mime_type["name"] = $this->file_name;
			// This receives only arrays.
			$this->receive_file($mime_type);
			$this_ext = $this->get_extension();
			
			//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
			// The name
			$this->large_image_name = $this->large_image_name.".".$this_ext;
			$this->small_image_name = $this->small_image_name.".".$this_ext;
			
			$this->update($field);
			
			
			// The directory
			$origImg_loc = $this->upload_directory.DS.$this->cropped.DS.$this->file_name;
			$largeImg_loc = $this->upload_directory.DS.$this->cropped.DS.$this->large_image_name;
			$smallImg_loc = $this->upload_directory.DS.$this->cropped.DS.$this->small_image_name;
			//	&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&
			
			if(file_exists($origImg_loc)){
				rename($origImg_loc, $largeImg_loc);
			}
			$this->images_location($largeImg_loc, $smallImg_loc);
		}
		
		public function crop_largeImg(){
			$this->resizeLarge_image($this->large_image_location, $this->getWidth(), $this->getHeight(), $this->scaleLarge_img());
			//return $cropping;
		}
		
		public function crop_smallImg($selectionWidth_val, $selectionHeight_val, $selectionX1_val, $selectionY1_val){
			$this->resizeSmall_image($this->small_image_location, $this->large_image_location, $selectionWidth_val, $selectionHeight_val, $selectionX1_val, $selectionY1_val, $this->scaleSmall_img($selectionWidth_val));
			//echo $cropping;
		}
		
		public function getWidth(){
			$size = getimagesize($this->large_image_location);
			$width = $size[0];
			return $width;
		}
		
		public function getHeight(){
			$size = getimagesize($this->large_image_location);
			$height = $size[1];
			return $height;
		}
		
		public function scaleLarge_img(){
			// Divide to get the small size.
			$scale;
			if($this->getWidth() > $this->large_imageWidth){
				$scale = $this->large_imageWidth / $this->getWidth();
			}else{
				$scale = 1;
			}
			//return $this->large_imageWidth / $this->getWidth();
			return $scale;
		}
		
		public function scaleSmall_img($selectionWidth_val){
			return $this->small_imageWidth / $selectionWidth_val;
		}
		
		public function resizeLarge_image($image, $width, $height, $scale){
			
			// Get the different parts of the image
			list($imagewidth, $imageheight, $imageType) = getimagesize($image);
			
			$imageType = image_type_to_mime_type($imageType);
			$newImageWidth = ceil($width * $scale);
			$newImageHeight = ceil($height * $scale);
			// Prepare the NEW image with specified size
			$newImage = imagecreatetruecolor($newImageWidth, $newImageHeight);
			//echo $imagewidth;
			//echo $imageheight;
			//echo $newImageWidth;
			//echo $newImage;
			
			// Create the NEW image from the original format/extension
			switch($imageType) {
				case "image/gif":
					$source=imagecreatefromgif($image); 
					break;
				case "image/pjpeg":
				case "image/jpeg":
				case "image/jpg":
					$source=imagecreatefromjpeg($image); 
					break;
				case "image/png":
				case "image/x-png":
					$source=imagecreatefrompng($image); 
					break;
			}
			//echo $source;
			
			
			// (newSize, newImage, X1, Y1, X2, Y2, newWidth, newHeight, originalWidth, originalHeight)
			imagecopyresampled($newImage, $source, 0, 0, 0, 0, $newImageWidth, $newImageHeight, $width, $height);
			
			switch($imageType) {
				case "image/gif":
					imagegif($newImage, $image); 
					break;
				case "image/pjpeg":
				case "image/jpeg":
				case "image/jpg":
					imagejpeg($newImage, $image, 90); 
					break;
				case "image/png":
				case "image/x-png":
					imagepng($newImage, $image);  
					break;
			}
			
			chmod($image, 0777);
			return $image;
		}
		
		public function resizeSmall_image($small_image_name, $image, $width, $height, $start_width, $start_height, $scale){
			
			// Get the different parts of the image
			list($imagewidth, $imageheight, $imageType) = getimagesize($image);
			$imageType = image_type_to_mime_type($imageType);
			$newImageWidth = ceil($width * $scale);
			$newImageHeight = ceil($height * $scale);
			$newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
			//echo $imagewidth;
			//echo $imageheight;
			//echo $newImageWidth;
			//echo $newImage;
					
			switch($imageType) {
				case "image/gif":
					$source=imagecreatefromgif($image); 
					break;
				case "image/pjpeg":
				case "image/jpeg":
				case "image/jpg":
					$source=imagecreatefromjpeg($image); 
					break;
				case "image/png":
				case "image/x-png":
					$source=imagecreatefrompng($image); 
					break;
			}
			//echo $source;
			
			imagecopyresampled($newImage,$source,0,0,$start_width,$start_height,$newImageWidth,$newImageHeight,$width,$height);
			
			switch($imageType) {
				case "image/gif":
					imagegif($newImage,$small_image_name); 
					break;
				case "image/pjpeg":
				case "image/jpeg":
				case "image/jpg":
					imagejpeg($newImage,$small_image_name,90); 
					break;
				case "image/png":
				case "image/x-png":
					imagepng($newImage,$small_image_name);  
					break;
			}
			chmod($small_image_name, 0777);
			return $small_image_name;
			//return $small_image_name;
		}
		
		public function remove_image($fieldname){
			$original = $this->rootImg_path().DS.$this->original.DS.$this->file_name;
			$cropped_large = $this->rootImg_path().DS.$this->cropped.DS.$this->large_image_name;
			$cropped_small = $this->rootImg_path().DS.$this->cropped.DS.$this->small_image_name;
			
			$img_1 = false;
			$img_2 = false;
			$img_3 = false;
			if(file_exists($original)){
				$img_1 = true;
			}
			if(file_exists($cropped_large)){
				$img_2 = true;
			}
			if(file_exists($cropped_small)){
				$img_3 = true;
			}
			($img_1) ? unlink($original) : false;
			($img_2) ? unlink($cropped_large) : false;
			($img_3) ? unlink($cropped_small) : false;
			
			// $this mode because, an object has been called already where
			// $this depends on.
			$this->img_available = 0;
			$this->update($fieldname, false);
		}
		// ENDENDENDENDENDENDENDENDENDENDENDENDENDENDENDENDENDENDEND
		/*  &&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&&  */
		
		
		
		
		public static function find_all(){
			global $database;
			
			$sql = " select * from ".static::$table_name;
			$list_returned = $database->all_Queries($sql);
			
			return $list_returned;
		}
		
		public static function find_by_id($this_id=0, $field_name=""){
			global $database;
			
			$result_array = static::find_by_sql("select * from ".static::$table_name." where {$field_name}=".$database->escape_value($this_id)." limit 1");
			// array_shift() grab the first element
			return !empty($result_array) ? array_shift($result_array) : false;
		}
		
		public static function findMultiple_by_id($this_id, $field_name){
			global $database;
			
			$sql = "select * from ".static::$table_name." where {$field_name}=".$database->escape_value($this_id);
			$list_returned = $database->all_Queries($sql);
			
			return $list_returned;
		}
		
		
		protected function has_attribute($table_field){			
			$object_vars = $this->attributes();
			return array_key_exists($table_field, $object_vars);
		}
		
		protected function sanitized_attributes(){
			global $database;
			$clean_attributes = array();
			foreach($this->attributes() as $key => $value){
				$clean_attributes[$key] = $database->escape_value($value);
			}
			return $clean_attributes;
		}
		
		
		public function create($download_data=true){
			global $database;
			$attributes = $this->sanitized_attributes();
			
			$sql = "INSERT INTO ".static::$table_name." (";
			$sql .= join(", ", array_keys($attributes));
			$sql .= ") VALUES ('";
			$sql .= join("', '", array_values($attributes));
			$sql .= "')";
			
			if($database->all_Queries($sql)){
				static::$new_id = $database->get_lastID();
			
				// Get affected rows state before saveMember_list_data
				// else queries within might intercept.
				self::$mysql_call = ($database->confirm_affectedRow()) ? true : false;
				
				if($download_data){
					saveMember_list_data(false); // Remove all member data
					saveMember_list_data(true); // Download all member data
				}
				return true;
			}else{
				return false;
			}
		}
		
		public function update($db_field="id", $download_data=true){
			global $database;
			
			$attributes = $this->sanitized_attributes();
			$table_fields_pairs = array();
			foreach($attributes as $key => $value){
				$table_fields_pairs["{$key}='{$value}'"] = "{$key}='{$value}'";
			}
			
			$sql = "UPDATE ".static::$table_name." SET ";
			$sql .= join(", ", array_keys($table_fields_pairs));
			//$sql .= " WHERE {$db_field}=".$database->escape_value($this_id);
			$sql .= " WHERE {$db_field}=".$this->id;
			$database->all_Queries($sql);
			
			// Get affected rows state before saveMember_list_data
			// else queries within might intercept.
			self::$mysql_call = ($database->confirm_affectedRow()) ? true : false;
			
			if($download_data){
				saveMember_list_data(false); // Remove all member data
				saveMember_list_data(true); // Download all member data
			}
			
		}
		
		public function update_multiple($table="", $change_field="", $new_value="", $where_this_field="", $this_id, $download_data=true){
			global $database;
			
			$sql = "UPDATE ".$table." SET ";
			$sql .= "{$change_field}={$new_value} ";
			$sql .= "WHERE {$where_this_field}={$this_id}";
			$database->all_Queries($sql);
			
			// Get affected rows state before saveMember_list_data
			// else queries within might intercept.
			self::$mysql_call = ($database->confirm_affectedRow()) ? true : false;
			
			if($download_data){
				saveMember_list_data(false); // Remove all member data
				saveMember_list_data(true); // Download all member data
			}
		}
		
		public function delete($this_id=0, $db_field="id", $multiple=false, $download_data=true){
			global $database;
			
			$sql = "DELETE";
			$sql .= " FROM ".static::$table_name;
			$sql .= " WHERE {$db_field}=".$database->escape_value($this_id);
			if(!$multiple){
				$sql .= " LIMIT 1";
			}
			
			$database->all_Queries($sql);
			
			// Get affected rows state before saveMember_list_data
			// else queries within might intercept.
			self::$mysql_call = ($database->confirm_affectedRow()) ? true : false;
			
			if($download_data){
				saveMember_list_data(false); // Remove all member data
				saveMember_list_data(true); // Download all member data
			}
		}
	}
?>