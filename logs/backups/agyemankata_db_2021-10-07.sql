SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Georgina', '', 'Quahsah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'Georgina', '51f98672431b952ab95e6c66ca9e516e3f65683f', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Georgina', '', 'Quahsah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'Georgina', '51f98672431b952ab95e6c66ca9e516e3f65683f', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Georgina', '', 'Quahsah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'Georgina', '51f98672431b952ab95e6c66ca9e516e3f65683f', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Georgina', '', 'Quahsah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'Georgina', '51f98672431b952ab95e6c66ca9e516e3f65683f', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Georgina', '', 'Quahsah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'Georgina', '51f98672431b952ab95e6c66ca9e516e3f65683f', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Georgina', '', 'Quahsah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'Georgina', '51f98672431b952ab95e6c66ca9e516e3f65683f', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Georgina', '', 'Quahsah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'Georgina', '51f98672431b952ab95e6c66ca9e516e3f65683f', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Georgina', '', 'Quahsah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'Georgina', '51f98672431b952ab95e6c66ca9e516e3f65683f', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Georgina', '', 'Quahsah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'Georgina', '51f98672431b952ab95e6c66ca9e516e3f65683f', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Georgina', '', 'Quahsah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'Georgina', '51f98672431b952ab95e6c66ca9e516e3f65683f', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Georgina', '', 'Quahsah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'Georgina', '51f98672431b952ab95e6c66ca9e516e3f65683f', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Marseille', '', 'Lawson', 'M', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'marseille', '0880863af587adadf38815c6a1a295529d7d5c0c', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Marseille', '', 'Lawson', 'M', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'marseille', '0880863af587adadf38815c6a1a295529d7d5c0c', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Marseille', '', 'Lawson', 'M', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'marseille', '0880863af587adadf38815c6a1a295529d7d5c0c', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `group_labels` 
-- 

DROP TABLE IF EXISTS `group_labels`;
CREATE TABLE `group_labels` (
`id` int(11) NOT NULL auto_increment,
`name` varchar(50) NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`num_groups` int(11) NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `group_names` 
-- 

DROP TABLE IF EXISTS `group_names`;
CREATE TABLE `group_names` (
`id` int(11) NOT NULL auto_increment,
`label_id` int(11) NOT NULL,
`name` varchar(150) NOT NULL,
`created_by` int(11) NOT NULL,
`created_on` date NOT NULL,
`status` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `members` 
-- 

DROP TABLE IF EXISTS `members`;
CREATE TABLE `members` (
`id` int(11) NOT NULL auto_increment,
`firstname` text NOT NULL,
`othernames` varchar(150) NOT NULL,
`lastname` text NOT NULL,
`gender` text NOT NULL,
`dob` date NOT NULL,
`dobapt` date NOT NULL,
`baptby` varchar(150) NOT NULL,
`nation` text NOT NULL,
`occupation` varchar(150) NOT NULL,
`residence` varchar(150) NOT NULL,
`house_number` varchar(50) NOT NULL,
`contact_number` int(50) NOT NULL,
`email` varchar(150) NOT NULL,
`groups` tinyint(4) NOT NULL,
`welfare` tinyint(50) NOT NULL,
`father_alive` varchar(150) NOT NULL,
`mother_alive` varchar(150) NOT NULL,
`marital_stat` text NOT NULL,
`have_child` int(5) NOT NULL,
`registered_by` int(11) NOT NULL,
`register_date` date NOT NULL,
`deregister_date` date NOT NULL,
`status` tinyint(4) NOT NULL,
`auto_off` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Marseille', '', 'Lawson', 'M', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 1, '2021-10-07', '0000-00-00', 1, 1);

-- --------------------------------------------------------

-- 
-- Table structure for table `notes` 
-- 

DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`date` date NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (1, 2, 'members', '2021-10-07');

-- --------------------------------------------------------

-- 
-- Table structure for table `profile_images` 
-- 

DROP TABLE IF EXISTS `profile_images`;
CREATE TABLE `profile_images` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(50) NOT NULL,
`file_name` varchar(150) NOT NULL,
`file_size` int(50) NOT NULL,
`file_type` varchar(10) NOT NULL,
`large_image_name` varchar(50) NOT NULL,
`small_image_name` varchar(50) NOT NULL,
`img_available` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '', 0, '', '', '', 0);

-- --------------------------------------------------------

-- 
-- Table structure for table `rank_holders` 
-- 

DROP TABLE IF EXISTS `rank_holders`;
CREATE TABLE `rank_holders` (
`id` int(11) NOT NULL auto_increment,
`rank_id` int(11) NOT NULL,
`member_id` int(11) NOT NULL,
`grp_id` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `ranks` 
-- 

DROP TABLE IF EXISTS `ranks`;
CREATE TABLE `ranks` (
`id` int(11) NOT NULL auto_increment,
`rank` text NOT NULL,
`short` varchar(10) NOT NULL,
`gender` text NOT NULL,
`strict_mode` tinyint(4) NOT NULL,
`prepend` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `register` 
-- 

DROP TABLE IF EXISTS `register`;
CREATE TABLE `register` (
`id` int(11) NOT NULL auto_increment,
`type_id` int(11) NOT NULL,
`type_name` varchar(150) NOT NULL,
`subject` varchar(200) NOT NULL,
`date` date NOT NULL,
`state` tinyint(4) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `relationships` 
-- 

DROP TABLE IF EXISTS `relationships`;
CREATE TABLE `relationships` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(5) NOT NULL,
`family_id` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `users` 
-- 

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11) NOT NULL,
`username` varchar(100) NOT NULL,
`password` varchar(300) NOT NULL,
`su` tinyint(4) NOT NULL,
`admin` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (2, 2, 'marseille', '0880863af587adadf38815c6a1a295529d7d5c0c', 1, 1);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

