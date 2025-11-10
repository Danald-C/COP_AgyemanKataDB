<?php
	class systemFactory extends parent_dataClass{
		
		public static $table_name = "system";
		//public static $system_table_fields;
		public static $table_fields;
		
		//public $img;
		
		/*function __construct(){
			global $database;
			
			$this::$table_fields = $database->get_tableFields($this::$table_name);
			
			foreach($this::$table_fields as $field){
				//$this->$field = "";
			}
			
			//$this->img = new parent_imgClass();
		}
		
		public $large_image_location;
		public $small_image_location;
		public $file_name_location;
		
		public function images_name($composeSys_name, $find_oldFile){
			global $img_parent;
			
			$img_dirs = $img_parent->request_imgFile_dir();
			
			$original = $img_dirs[0].DS.$img_dirs[1].DS.$this->file_name;
			$cropped_large = $img_dirs[0].DS.$img_dirs[2].DS.$this->large_image_name;
			$cropped_small = $img_dirs[0].DS.$img_dirs[2].DS.$this->small_image_name;
			if($find_oldFile){
				if(file_exists($original)){
					unlink($original);
				}
				if(file_exists($cropped_large)){
					unlink($cropped_large);
				}
				if(file_exists($cropped_small)){
					unlink($cropped_small);
				}
			}
			if($composeSys_name){
				$this->large_image_name = "system_large";
				$this->small_image_name = "system_small";
			}
		}
		
		
		
		
		// Common Database Methods
		public static function find_by_sql($sql=""){
			global $database;
			$result_set = $database->all_Queries($sql);
			$object_array = array();
			while($row = $database->get_selectedResults($result_set)){
				$object_array[] = self::instantiate($row);
			}
			return $object_array;
		}
		
		private static function instantiate($row){
			// Make a new instance of this class
			//$called_class = get_called_class();
			//$object = new $called_class;
			$object = new self;
			
			foreach($row as $table_field=>$value){
				if($object->has_attribute($table_field)){
					$object->$table_field = $value;
				}
			}
			return $object;
		}
		
		protected function attributes(){
			$attributes = array();
			foreach(self::$table_fields as $field){
				if(property_exists($this, $field)){
					$attributes[$field] = $this->$field;
				}
			}
			return $attributes;
		}*/
	}
	//$new_system = new systemFactory();
?>