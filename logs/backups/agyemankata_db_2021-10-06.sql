SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `11_monica_geller` 
-- 

DROP TABLE IF EXISTS `11_monica_geller`;
CREATE TABLE `11_monica_geller` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14;

-- --------------------------------------------------------

-- 
-- Dumping data for table `11_monica_geller` 
-- 

INSERT INTO `11_monica_geller` (`id`, `member_id`) VALUES (13, 3);

-- --------------------------------------------------------

-- 
-- Table structure for table `12_ross_geller` 
-- 

DROP TABLE IF EXISTS `12_ross_geller`;
CREATE TABLE `12_ross_geller` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `13_rachael_greene` 
-- 

DROP TABLE IF EXISTS `13_rachael_greene`;
CREATE TABLE `13_rachael_greene` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `13_rachael_greene` 
-- 

INSERT INTO `13_rachael_greene` (`id`, `member_id`) VALUES (1, 2), (2, 3);

-- --------------------------------------------------------

-- 
-- Table structure for table `14_chandler_bing` 
-- 

DROP TABLE IF EXISTS `14_chandler_bing`;
CREATE TABLE `14_chandler_bing` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `14_chandler_bing` 
-- 

INSERT INTO `14_chandler_bing` (`id`, `member_id`) VALUES (1, 3);

-- --------------------------------------------------------

-- 
-- Table structure for table `15_joey_tribbiani` 
-- 

DROP TABLE IF EXISTS `15_joey_tribbiani`;
CREATE TABLE `15_joey_tribbiani` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `16_phoebe_buffay` 
-- 

DROP TABLE IF EXISTS `16_phoebe_buffay`;
CREATE TABLE `16_phoebe_buffay` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `19_1_ntumi` 
-- 

DROP TABLE IF EXISTS `19_1_ntumi`;
CREATE TABLE `19_1_ntumi` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14;

-- --------------------------------------------------------

-- 
-- Dumping data for table `19_1_ntumi` 
-- 

INSERT INTO `19_1_ntumi` (`id`, `member_id`) VALUES (12, 2), (13, 3);

-- --------------------------------------------------------

-- 
-- Table structure for table `20_2_mckeown` 
-- 

DROP TABLE IF EXISTS `20_2_mckeown`;
CREATE TABLE `20_2_mckeown` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18;

-- --------------------------------------------------------

-- 
-- Table structure for table `auto_restore` 
-- 

DROP TABLE IF EXISTS `auto_restore`;
CREATE TABLE `auto_restore` (
`id` int(11) NOT NULL,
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
) ENGINE=InnoDB;

-- --------------------------------------------------------

-- 
-- Dumping data for table `auto_restore` 
-- 

INSERT INTO `auto_restore` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Rosina', 'Nyarkoaa', 'Acquah', 'F', '1990-08-15', '0000-00-00', '', 'Ghana', '', 'htfuydyu', 'huigu', 548645897, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-08-10', '2021-08-10', 1, 1), (3, 'Ransford', 'Rockson', 'Amoah', 'M', '2002-08-13', '0000-00-00', '', 'Ghana', '', 'gyify', 'ufyrfyr', 558244996, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-09-11', '2021-08-18', 1, 1), (7, 'gerg', '', 'fgfge', 'M', '1999-08-14', '0000-00-00', '', 'Ghana', '', 'kljh', 'ggytf', 0, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-08-12', '2021-08-18', 0, 1), (8, 'kdty', '', 'jfhku', 'F', '1987-08-18', '0000-00-00', '', 'Ghana', '', 'higu', 'fyduyuj', 0, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-08-13', '0000-00-00', 1, 1), (9, 'oiphcg', '', 'tsery', 'F', '1978-08-23', '0000-00-00', '', 'Ghana', '', 'tgyduj', 'ugyxd', 274372161, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-08-13', '0000-00-00', 1, 1), (10, 'guyf', '', 'utfyy', 'M', '1982-09-10', '0000-00-00', '', 'Ghana', '', 'hiffy', 'ftdrsty', 0, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-08-13', '0000-00-00', 1, 1);

-- --------------------------------------------------------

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
) ENGINE=InnoDB AUTO_INCREMENT=6;

-- --------------------------------------------------------

-- 
-- Dumping data for table `group_labels` 
-- 

INSERT INTO `group_labels` (`id`, `name`, `strict_mode`, `num_groups`, `status`) VALUES (3, 'Friends TV Show', 0, 6, 1), (5, 'Groups', 1, 2, 1);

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
) ENGINE=InnoDB AUTO_INCREMENT=21;

-- --------------------------------------------------------

-- 
-- Dumping data for table `group_names` 
-- 

INSERT INTO `group_names` (`id`, `label_id`, `name`, `created_by`, `created_on`, `status`) VALUES (11, 3, 'Monica Geller', 1, '2021-07-12', 1), (12, 3, 'Ross Geller', 1, '2021-07-12', 1), (13, 3, 'Rachael Greene', 1, '2021-07-12', 1), (14, 3, 'Chandler Bing', 1, '2021-07-12', 1), (15, 3, 'Joey Tribbiani', 1, '2021-07-12', 1), (16, 3, 'Phoebe Buffay', 1, '2021-07-12', 1), (19, 5, '(1) Ntumi', 2, '2021-07-14', 1), (20, 5, '(2) Mckeown', 2, '2021-07-14', 1);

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
) ENGINE=InnoDB AUTO_INCREMENT=16;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Rosina', 'Nyarkoaa', 'Acquah', 'F', '1990-08-15', '0000-00-00', '', 'Ghana', '', 'htfuydyu', 'huigu', 274372161, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-08-10', '2021-08-10', 1, 1), (3, 'Alex', 'Kwame', 'Donyinah', 'M', '2002-08-13', '0000-00-00', '', 'Ghana', '', 'gyify', 'ufyrfyr', 246545040, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-09-11', '2021-08-18', 1, 1), (7, 'gerg', '', 'fgfge', 'M', '1999-08-14', '0000-00-00', '', 'Ghana', '', 'kljh', 'ggytf', 0, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-08-12', '2021-08-18', 0, 1), (8, 'kdty', '', 'jfhku', 'F', '1987-08-18', '0000-00-00', '', 'Ghana', '', 'higu', 'fyduyuj', 249246167, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-10-02', '2021-10-02', 1, 1), (9, 'Abigail', '', 'Boatemaa', 'F', '1978-08-23', '0000-00-00', '', 'Ghana', '', 'tgyduj', 'ugyxd', 274372161, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-10-02', '2021-10-02', 1, 1), (10, 'guyf', '', 'utfyy', 'M', '1982-09-10', '0000-00-00', '', 'Ghana', '', 'hiffy', 'ftdrsty', 207501054, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-10-02', '2021-10-02', 1, 1), (15, 'Belinda', '', 'Asamoah', 'F', '1998-06-11', '0000-00-00', '', '', '', 'gukk', 'duyou', 558244996, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-10-02', '2021-10-02', 1, 1);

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
) ENGINE=InnoDB AUTO_INCREMENT=40;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (26, 67, 'register', '2021-07-21'), (27, 66, 'register', '2021-07-21'), (28, 3, 'members', '2021-07-25'), (32, 0, '', '2021-08-25'), (33, 11, 'members', '2021-09-24'), (34, 11, 'members', '2021-09-24'), (35, 11, 'members', '2021-09-24'), (39, 15, 'members', '2021-09-24');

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
) ENGINE=InnoDB AUTO_INCREMENT=18;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '0001.jpg', 92726, 'image/jpeg', '2_large_1624168550.jpg', '2_small_1624168550.jpg', 1), (3, 3, '9.jpg', 397135, 'image/jpeg', '3_large_1624174386.jpg', '3_small_1624174386.jpg', 1), (7, 7, '', 0, '', '', '', 0), (8, 8, '', 0, '', '', '', 0), (9, 9, '4_New1.jpg', 176596, 'image/jpeg', '9_large_1628877605.jpg', '9_small_1628877605.jpg', 1), (10, 10, '', 0, '', '', '', 0), (17, 15, '', 0, '', '', '', 0);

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
) ENGINE=InnoDB AUTO_INCREMENT=2;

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
) ENGINE=InnoDB AUTO_INCREMENT=307;

-- --------------------------------------------------------

-- 
-- Dumping data for table `register` 
-- 

INSERT INTO `register` (`id`, `type_id`, `type_name`, `subject`, `date`, `state`) VALUES (48, 0, '0_members', '', '2019-02-11', 1), (49, 0, '0_members', '', '2019-02-12', 1), (50, 0, '0_members', '', '2019-02-13', 1), (51, 0, '0_members', '', '2019-02-14', 1), (52, 0, '0_members', '', '2019-06-05', 1), (53, 0, '0_members', '', '2019-06-07', 1), (54, 0, '0_members', '', '2019-06-08', 1), (55, 0, '0_members', '', '2019-06-09', 1), (56, 0, '0_members', '', '2020-01-18', 1), (58, 0, '0_members', '', '2020-01-20', 1), (59, 0, '0_members', '', '2020-01-26', 1), (60, 0, '0_members', '', '2020-03-24', 1), (64, 0, '0_members', '', '2020-03-30', 1), (65, 0, '0_members', '', '2020-05-10', 1), (66, 0, '0_members', '', '2020-05-11', 1), (67, 0, '0_members', '', '2020-05-12', 1), (90, 0, '0_members', '', '2021-05-16', 1), (91, 0, '0_members', '', '2021-05-16', 1), (305, 0, '0_members', '', '2021-08-30', 1), (306, 0, '0_members', '', '2021-09-10', 1);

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
) ENGINE=InnoDB AUTO_INCREMENT=5;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (3, 3, 'ransford', '006b185fcd64d3e6c8ec1d0aab4a4f237b65807a', 1, 1), (4, 2, 'rosina', '4bea4db7543d866d1522fb314257dc5d43c6a936', 0, 0);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;

-- 
-- Table structure for table `11_monica_geller` 
-- 

DROP TABLE IF EXISTS `11_monica_geller`;
CREATE TABLE `11_monica_geller` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14;

-- --------------------------------------------------------

-- 
-- Dumping data for table `11_monica_geller` 
-- 

INSERT INTO `11_monica_geller` (`id`, `member_id`) VALUES (13, 3);

-- --------------------------------------------------------

-- 
-- Table structure for table `12_ross_geller` 
-- 

DROP TABLE IF EXISTS `12_ross_geller`;
CREATE TABLE `12_ross_geller` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `13_rachael_greene` 
-- 

DROP TABLE IF EXISTS `13_rachael_greene`;
CREATE TABLE `13_rachael_greene` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3;

-- --------------------------------------------------------

-- 
-- Dumping data for table `13_rachael_greene` 
-- 

INSERT INTO `13_rachael_greene` (`id`, `member_id`) VALUES (1, 2), (2, 3);

-- --------------------------------------------------------

-- 
-- Table structure for table `14_chandler_bing` 
-- 

DROP TABLE IF EXISTS `14_chandler_bing`;
CREATE TABLE `14_chandler_bing` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `14_chandler_bing` 
-- 

INSERT INTO `14_chandler_bing` (`id`, `member_id`) VALUES (1, 3);

-- --------------------------------------------------------

-- 
-- Table structure for table `15_joey_tribbiani` 
-- 

DROP TABLE IF EXISTS `15_joey_tribbiani`;
CREATE TABLE `15_joey_tribbiani` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `16_phoebe_buffay` 
-- 

DROP TABLE IF EXISTS `16_phoebe_buffay`;
CREATE TABLE `16_phoebe_buffay` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1;

-- --------------------------------------------------------

-- 
-- Table structure for table `19_1_ntumi` 
-- 

DROP TABLE IF EXISTS `19_1_ntumi`;
CREATE TABLE `19_1_ntumi` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14;

-- --------------------------------------------------------

-- 
-- Dumping data for table `19_1_ntumi` 
-- 

INSERT INTO `19_1_ntumi` (`id`, `member_id`) VALUES (12, 2), (13, 3);

-- --------------------------------------------------------

-- 
-- Table structure for table `20_2_mckeown` 
-- 

DROP TABLE IF EXISTS `20_2_mckeown`;
CREATE TABLE `20_2_mckeown` (
`id` int(11) NOT NULL auto_increment,
`member_id` int(11),
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18;

-- --------------------------------------------------------

-- 
-- Table structure for table `auto_restore` 
-- 

DROP TABLE IF EXISTS `auto_restore`;
CREATE TABLE `auto_restore` (
`id` int(11) NOT NULL,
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
) ENGINE=InnoDB;

-- --------------------------------------------------------

-- 
-- Dumping data for table `auto_restore` 
-- 

INSERT INTO `auto_restore` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Rosina', 'Nyarkoaa', 'Acquah', 'F', '1990-08-15', '0000-00-00', '', 'Ghana', '', 'htfuydyu', 'huigu', 548645897, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-08-10', '2021-08-10', 1, 1), (3, 'Ransford', 'Rockson', 'Amoah', 'M', '2002-08-13', '0000-00-00', '', 'Ghana', '', 'gyify', 'ufyrfyr', 558244996, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-09-11', '2021-08-18', 1, 1), (7, 'gerg', '', 'fgfge', 'M', '1999-08-14', '0000-00-00', '', 'Ghana', '', 'kljh', 'ggytf', 0, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-08-12', '2021-08-18', 0, 1), (8, 'kdty', '', 'jfhku', 'F', '1987-08-18', '0000-00-00', '', 'Ghana', '', 'higu', 'fyduyuj', 0, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-08-13', '0000-00-00', 1, 1), (9, 'oiphcg', '', 'tsery', 'F', '1978-08-23', '0000-00-00', '', 'Ghana', '', 'tgyduj', 'ugyxd', 274372161, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-08-13', '0000-00-00', 1, 1), (10, 'guyf', '', 'utfyy', 'M', '1982-09-10', '0000-00-00', '', 'Ghana', '', 'hiffy', 'ftdrsty', 0, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-08-13', '0000-00-00', 1, 1);

-- --------------------------------------------------------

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
) ENGINE=InnoDB AUTO_INCREMENT=6;

-- --------------------------------------------------------

-- 
-- Dumping data for table `group_labels` 
-- 

INSERT INTO `group_labels` (`id`, `name`, `strict_mode`, `num_groups`, `status`) VALUES (3, 'Friends TV Show', 0, 6, 1), (5, 'Groups', 1, 2, 1);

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
) ENGINE=InnoDB AUTO_INCREMENT=21;

-- --------------------------------------------------------

-- 
-- Dumping data for table `group_names` 
-- 

INSERT INTO `group_names` (`id`, `label_id`, `name`, `created_by`, `created_on`, `status`) VALUES (11, 3, 'Monica Geller', 1, '2021-07-12', 1), (12, 3, 'Ross Geller', 1, '2021-07-12', 1), (13, 3, 'Rachael Greene', 1, '2021-07-12', 1), (14, 3, 'Chandler Bing', 1, '2021-07-12', 1), (15, 3, 'Joey Tribbiani', 1, '2021-07-12', 1), (16, 3, 'Phoebe Buffay', 1, '2021-07-12', 1), (19, 5, '(1) Ntumi', 2, '2021-07-14', 1), (20, 5, '(2) Mckeown', 2, '2021-07-14', 1);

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
) ENGINE=InnoDB AUTO_INCREMENT=16;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0), (2, 'Rosina', 'Nyarkoaa', 'Acquah', 'F', '1990-08-15', '0000-00-00', '', 'Ghana', '', 'htfuydyu', 'huigu', 274372161, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-08-10', '2021-08-10', 1, 1), (3, 'Alex', 'Kwame', 'Donyinah', 'M', '2002-08-13', '0000-00-00', '', 'Ghana', '', 'gyify', 'ufyrfyr', 246545040, '', 1, 0, 0, 0, 'Single', 0, 1, '2021-09-11', '2021-08-18', 1, 1), (7, 'gerg', '', 'fgfge', 'M', '1999-08-14', '0000-00-00', '', 'Ghana', '', 'kljh', 'ggytf', 0, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-08-12', '2021-08-18', 0, 1), (8, 'kdty', '', 'jfhku', 'F', '1987-08-18', '0000-00-00', '', 'Ghana', '', 'higu', 'fyduyuj', 249246167, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-10-02', '2021-10-02', 1, 1), (9, 'Abigail', '', 'Boatemaa', 'F', '1978-08-23', '0000-00-00', '', 'Ghana', '', 'tgyduj', 'ugyxd', 274372161, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-10-02', '2021-10-02', 1, 1), (10, 'guyf', '', 'utfyy', 'M', '1982-09-10', '0000-00-00', '', 'Ghana', '', 'hiffy', 'ftdrsty', 207501054, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-10-02', '2021-10-02', 1, 1), (15, 'Belinda', '', 'Asamoah', 'F', '1998-06-11', '0000-00-00', '', '', '', 'gukk', 'duyou', 558244996, '', 0, 0, 0, 0, 'Single', 0, 1, '2021-10-02', '2021-10-02', 1, 1);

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
) ENGINE=InnoDB AUTO_INCREMENT=40;

-- --------------------------------------------------------

-- 
-- Dumping data for table `notes` 
-- 

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES (26, 67, 'register', '2021-07-21'), (27, 66, 'register', '2021-07-21'), (28, 3, 'members', '2021-07-25'), (32, 0, '', '2021-08-25'), (33, 11, 'members', '2021-09-24'), (34, 11, 'members', '2021-09-24'), (35, 11, 'members', '2021-09-24'), (39, 15, 'members', '2021-09-24');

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
) ENGINE=InnoDB AUTO_INCREMENT=18;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0), (2, 2, '0001.jpg', 92726, 'image/jpeg', '2_large_1624168550.jpg', '2_small_1624168550.jpg', 1), (3, 3, '9.jpg', 397135, 'image/jpeg', '3_large_1624174386.jpg', '3_small_1624174386.jpg', 1), (7, 7, '', 0, '', '', '', 0), (8, 8, '', 0, '', '', '', 0), (9, 9, '4_New1.jpg', 176596, 'image/jpeg', '9_large_1628877605.jpg', '9_small_1628877605.jpg', 1), (10, 10, '', 0, '', '', '', 0), (17, 15, '', 0, '', '', '', 0);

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
) ENGINE=InnoDB AUTO_INCREMENT=2;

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
) ENGINE=InnoDB AUTO_INCREMENT=307;

-- --------------------------------------------------------

-- 
-- Dumping data for table `register` 
-- 

INSERT INTO `register` (`id`, `type_id`, `type_name`, `subject`, `date`, `state`) VALUES (48, 0, '0_members', '', '2019-02-11', 1), (49, 0, '0_members', '', '2019-02-12', 1), (50, 0, '0_members', '', '2019-02-13', 1), (51, 0, '0_members', '', '2019-02-14', 1), (52, 0, '0_members', '', '2019-06-05', 1), (53, 0, '0_members', '', '2019-06-07', 1), (54, 0, '0_members', '', '2019-06-08', 1), (55, 0, '0_members', '', '2019-06-09', 1), (56, 0, '0_members', '', '2020-01-18', 1), (58, 0, '0_members', '', '2020-01-20', 1), (59, 0, '0_members', '', '2020-01-26', 1), (60, 0, '0_members', '', '2020-03-24', 1), (64, 0, '0_members', '', '2020-03-30', 1), (65, 0, '0_members', '', '2020-05-10', 1), (66, 0, '0_members', '', '2020-05-11', 1), (67, 0, '0_members', '', '2020-05-12', 1), (90, 0, '0_members', '', '2021-05-16', 1), (91, 0, '0_members', '', '2021-05-16', 1), (305, 0, '0_members', '', '2021-08-30', 1), (306, 0, '0_members', '', '2021-09-10', 1);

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
) ENGINE=InnoDB AUTO_INCREMENT=5;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0), (3, 3, 'ransford', '006b185fcd64d3e6c8ec1d0aab4a4f237b65807a', 1, 1), (4, 2, 'rosina', '4bea4db7543d866d1522fb314257dc5d43c6a936', 0, 0);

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
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `members` 
-- 

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES (1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0);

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
) ENGINE=InnoDB AUTO_INCREMENT=1;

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
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `profile_images` 
-- 

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES (1, 1, '', 0, '', '', '', 0);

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
) ENGINE=InnoDB AUTO_INCREMENT=2;

-- --------------------------------------------------------

-- 
-- Dumping data for table `users` 
-- 

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES (1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0);

-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS = 1;

