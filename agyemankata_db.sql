-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 16, 2025 at 08:25 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `agyemankata_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `11_monica_geller`
--

CREATE TABLE `11_monica_geller` (
  `id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `11_monica_geller`
--

INSERT INTO `11_monica_geller` (`id`, `member_id`) VALUES
(13, 3);

-- --------------------------------------------------------

--
-- Table structure for table `12_ross_geller`
--

CREATE TABLE `12_ross_geller` (
  `id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `13_rachael_greene`
--

CREATE TABLE `13_rachael_greene` (
  `id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `13_rachael_greene`
--

INSERT INTO `13_rachael_greene` (`id`, `member_id`) VALUES
(1, 2),
(2, 3),
(3, 10),
(4, 15);

-- --------------------------------------------------------

--
-- Table structure for table `14_chandler_bing`
--

CREATE TABLE `14_chandler_bing` (
  `id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `14_chandler_bing`
--

INSERT INTO `14_chandler_bing` (`id`, `member_id`) VALUES
(1, 3);

-- --------------------------------------------------------

--
-- Table structure for table `15_joey_tribbiani`
--

CREATE TABLE `15_joey_tribbiani` (
  `id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `16_phoebe_buffay`
--

CREATE TABLE `16_phoebe_buffay` (
  `id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `19_1_ntumi`
--

CREATE TABLE `19_1_ntumi` (
  `id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `19_1_ntumi`
--

INSERT INTO `19_1_ntumi` (`id`, `member_id`) VALUES
(12, 2),
(13, 3);

-- --------------------------------------------------------

--
-- Table structure for table `20_2_mckeown`
--

CREATE TABLE `20_2_mckeown` (
  `id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `23_team_members`
--

CREATE TABLE `23_team_members` (
  `id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `24_support_members`
--

CREATE TABLE `24_support_members` (
  `id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `24_support_members`
--

INSERT INTO `24_support_members` (`id`, `member_id`) VALUES
(1, 15),
(2, 17),
(3, 21),
(4, 20);

-- --------------------------------------------------------

--
-- Table structure for table `25_glorious`
--

CREATE TABLE `25_glorious` (
  `id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `26_hossana`
--

CREATE TABLE `26_hossana` (
  `id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `26_hossana`
--

INSERT INTO `26_hossana` (`id`, `member_id`) VALUES
(1, 16),
(3, 18),
(4, 22);

-- --------------------------------------------------------

--
-- Table structure for table `group_labels`
--

CREATE TABLE `group_labels` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `strict_mode` tinyint(4) NOT NULL,
  `num_groups` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group_labels`
--

INSERT INTO `group_labels` (`id`, `name`, `strict_mode`, `num_groups`, `status`) VALUES
(3, 'Friends TV Show', 0, 6, 1),
(5, 'Groups', 1, 2, 1),
(7, 'Visitation Teams', 0, 2, 1),
(8, 'Singers', 0, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `group_names`
--

CREATE TABLE `group_names` (
  `id` int(11) NOT NULL,
  `label_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_on` date NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group_names`
--

INSERT INTO `group_names` (`id`, `label_id`, `name`, `created_by`, `created_on`, `status`) VALUES
(11, 3, 'Monica Geller', 1, '2021-07-12', 1),
(12, 3, 'Ross Geller', 1, '2021-07-12', 1),
(13, 3, 'Rachael Greene', 1, '2021-07-12', 1),
(14, 3, 'Chandler Bing', 1, '2021-07-12', 1),
(15, 3, 'Joey Tribbiani', 1, '2021-07-12', 1),
(16, 3, 'Phoebe Buffay', 1, '2021-07-12', 1),
(19, 5, '(1) Ntumi', 2, '2021-07-14', 1),
(20, 5, '(2) Mckeown', 2, '2021-07-14', 1),
(23, 7, 'Team Members', 1, '2021-11-24', 1),
(24, 7, 'Support Members', 1, '2021-11-24', 1),
(25, 8, 'Glorious', 1, '2021-11-24', 1),
(26, 8, 'Hossana', 1, '2021-11-24', 1);

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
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
  `auto_off` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `firstname`, `othernames`, `lastname`, `gender`, `dob`, `dobapt`, `baptby`, `nation`, `occupation`, `residence`, `house_number`, `contact_number`, `email`, `groups`, `welfare`, `father_alive`, `mother_alive`, `marital_stat`, `have_child`, `registered_by`, `register_date`, `deregister_date`, `status`, `auto_off`) VALUES
(1, 'David', '', 'Danquah', '', '0000-00-00', '0000-00-00', '', '', '', '', '', 0, '', 0, 0, '', '', '', 0, 0, '0000-00-00', '0000-00-00', 0, 0),
(2, 'Rosina', 'Nyarkoaa', 'Acquah', 'F', '1990-07-15', '0000-00-00', '', 'Ghana', '', 'htfuydyu', 'huigu', 207501054, '', 1, 0, '0', '0', 'Single', 0, 1, '2023-02-15', '2023-02-02', 1, 1),
(3, 'Alex', 'Kwame', 'Donyinah', 'M', '1980-07-14', '0000-00-00', '', 'Ghana', '', 'gyify', 'Atomic Hills, Old Agya Nzemaa', 249246167, '', 1, 0, '0', '0', 'Single', 0, 1, '2022-01-26', '2022-01-26', 1, 1),
(7, 'gerg', '', 'fgfge', 'M', '1998-07-13', '0000-00-00', '', 'Ghana', '', 'kljh', 'ggytf', 0, '', 0, 0, '0', '0', 'Single', 0, 1, '2023-02-15', '2023-02-14', 1, 1),
(8, 'kdty', '', 'Asamoah', 'F', '1987-08-18', '0000-00-00', '', 'Ghana', '', 'higu', 'fyduyuj', 249246167, '', 0, 0, '0', '0', 'Single', 0, 1, '2023-02-02', '2022-01-25', 1, 1),
(9, 'Abigail', '', 'Boatemaa', 'F', '2008-06-06', '0000-00-00', '', 'Ghana', '', 'tgyduj', 'ugyxd', 274372161, '', 0, 0, '0', '0', 'Single', 0, 1, '2023-02-15', '2023-02-14', 1, 1),
(10, 'guyf', '', 'utfyy', 'M', '1982-09-10', '0000-00-00', '', 'Ghana', '', 'hiffy', 'ftdrsty', 207501054, '', 1, 0, '0', '0', 'Single', 0, 1, '2023-02-15', '2023-02-14', 1, 1),
(15, 'Belinda', '', 'Asamoah', 'F', '1998-03-31', '0000-00-00', '', 'Ghana', '', 'gukk', 'duyou', 558244996, '', 1, 0, '0', '0', 'Single', 0, 1, '2023-02-02', '2022-09-08', 1, 1),
(16, 'Rejoice', '', 'Asamoah', 'F', '2017-07-10', '0000-00-00', '', 'Ghana', '', 'Dobro', 'Akpadebu', 558244996, '', 1, 0, '0', '0', 'Single', 0, 1, '2023-02-02', '2022-09-08', 1, 1),
(17, 'Johnson', '', 'Richards', 'M', '0000-00-00', '0000-00-00', '', '', '', '', '', 274372161, '', 1, 0, '', '', '', 0, 1, '2023-02-15', '2023-02-14', 1, 1),
(18, 'Cassandra', '', 'Acquah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 123456789, '', 1, 0, '', '', '', 0, 1, '2023-02-02', '2022-01-25', 1, 1),
(19, 'Mandy', '', 'Akoto', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 245631789, '', 1, 0, '', '', '', 0, 1, '2023-02-02', '2022-09-08', 1, 1),
(20, 'Felicia', '', 'Nsrumah', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 643215464, '', 1, 0, '', '', '', 0, 1, '2023-02-02', '2022-09-08', 1, 1),
(21, 'Franklyn', '', 'Animah', 'M', '0000-00-00', '0000-00-00', '', '', '', '', '', 522456431, '', 1, 0, '', '', '', 0, 1, '2023-02-02', '2022-09-08', 1, 1),
(22, 'Robin', '', 'Ahenkorah', 'M', '0000-00-00', '0000-00-00', '', '', '', '', '', 546489785, '', 1, 0, '', '', '', 0, 1, '2023-02-02', '2022-01-25', 1, 1),
(23, 'Williams', '', 'Akplaga', 'M', '2013-08-15', '0000-00-00', '', '', '', 'East Airport', 'Foriegn Street', 558244996, '', 0, 0, '0', '0', 'Single', 0, 1, '2023-02-15', '2023-02-14', 1, 1),
(24, 'Elizabeth', '', 'Adjei', 'F', '2023-06-22', '0000-00-00', '', 'Ghana', '', 'Betsoto', 'V/R', 201771443, '', 0, 0, '0', '0', 'Single', 0, 1, '2023-02-15', '2023-02-14', 1, 1),
(25, 'Joyce', '', 'Fosaline', 'F', '2010-08-18', '0000-00-00', '', 'Ghana', '', 'Dobro-Ayebi', 'Near Nsawam Government Hospital', 243501839, '', 0, 0, '0', '0', 'Single', 0, 1, '2023-02-15', '2023-02-02', 1, 1),
(26, 'David', '', 'Dan', 'M', '0000-00-00', '0000-00-00', '', '', '', '', '', 207501054, '', 0, 0, '', '', '', 0, 1, '2023-02-15', '2023-02-14', 1, 1),
(27, 'Prince', '', 'Boadu', 'M', '0000-00-00', '0000-00-00', '', '', '', '', '', 202012623, '', 0, 0, '', '', '', 0, 1, '2021-11-17', '2024-07-22', 2, 1),
(28, 'Michael', '', 'Ahenkorah', 'M', '0000-00-00', '0000-00-00', '', '', '', '', '', 558244996, '', 0, 0, '', '', '', 0, 2, '2021-10-26', '2024-07-22', 2, 1),
(29, 'Merci', '', 'Anane', 'F', '0000-00-00', '0000-00-00', '', '', '', '', '', 249246167, '', 0, 0, '', '', '', 0, 2, '2021-10-26', '2024-07-22', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `type_name` varchar(150) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `type_id`, `type_name`, `date`) VALUES
(50, 23, 'members', '2021-11-04'),
(51, 24, 'members', '2021-11-04'),
(52, 25, 'members', '2021-11-04'),
(53, 26, 'members', '2021-11-17'),
(54, 467, 'register', '2023-02-25'),
(55, 27, 'members', '2023-06-30'),
(56, 28, 'members', '2023-06-30'),
(57, 29, 'members', '2023-06-30');

-- --------------------------------------------------------

--
-- Table structure for table `profile_images`
--

CREATE TABLE `profile_images` (
  `id` int(11) NOT NULL,
  `member_id` int(50) NOT NULL,
  `file_name` varchar(150) NOT NULL,
  `file_size` int(50) NOT NULL,
  `file_type` varchar(10) NOT NULL,
  `large_image_name` varchar(50) NOT NULL,
  `small_image_name` varchar(50) NOT NULL,
  `img_available` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profile_images`
--

INSERT INTO `profile_images` (`id`, `member_id`, `file_name`, `file_size`, `file_type`, `large_image_name`, `small_image_name`, `img_available`) VALUES
(1, 1, '', 0, '', '', '', 0),
(2, 2, 'istockphoto-1014263926-170667a.jpg', 75173, 'image/jpeg', '2_large_1689034142.jpg', '2_small_1689034142.jpg', 1),
(3, 3, 'lance.jpg', 39405, 'image/jpeg', '3_large_1689034525.jpg', '3_small_1689034525.jpg', 1),
(7, 7, 'istockphoto-1007763808-612x612.jpg', 27705, 'image/jpeg', '7_large_1689039273.jpg', '7_small_1689039273.jpg', 1),
(8, 8, '', 0, '', '', '', 0),
(9, 9, '4_New1.jpg', 176596, 'image/jpeg', '9_large_1628877605.jpg', '9_small_1628877605.jpg', 1),
(10, 10, '', 0, '', '', '', 0),
(17, 15, '', 0, '', '', '', 0),
(18, 16, '21.jpg', 390779, 'image/jpeg', '16_large_1689101653.jpg', '16_small_1689101653.jpg', 1),
(19, 17, '3.jpg', 293573, 'image/jpeg', '17_large_1662642367.jpg', '17_small_1662642367.jpg', 1),
(20, 18, '', 0, '', '', '', 0),
(21, 19, '', 0, '', '', '', 0),
(22, 20, '', 0, '', '', '', 0),
(23, 21, '', 0, '', '', '', 0),
(24, 22, '', 0, '', '', '', 0),
(25, 23, '', 0, '', '', '', 0),
(26, 24, '', 0, '', '', '', 0),
(27, 25, '', 0, '', '', '', 0),
(28, 26, '', 0, '', '', '', 0),
(29, 27, '', 0, '', '', '', 0),
(30, 28, '', 0, '', '', '', 0),
(31, 29, '', 0, '', '', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `ranks`
--

CREATE TABLE `ranks` (
  `id` int(11) NOT NULL,
  `rank` text NOT NULL,
  `short` varchar(10) NOT NULL,
  `gender` text NOT NULL,
  `strict_mode` tinyint(4) NOT NULL,
  `prepend` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rank_holders`
--

CREATE TABLE `rank_holders` (
  `id` int(11) NOT NULL,
  `rank_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `grp_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `type_name` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `date` date NOT NULL,
  `state` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `type_id`, `type_name`, `subject`, `date`, `state`) VALUES
(409, 14, '14_chandler_bing', '', '2023-02-02', 1),
(459, 0, '0_members', '', '2022-01-02', 1),
(460, 0, '0_members', '', '2022-01-09', 1),
(461, 0, '0_members', '', '2022-01-16', 1),
(462, 0, '0_members', '', '2022-01-23', 1),
(463, 0, '0_members', '', '2022-01-30', 1),
(464, 0, '0_members', '', '2022-02-06', 1),
(465, 0, '0_members', '', '2022-02-13', 0),
(466, 0, '0_members', '', '2022-02-20', 1),
(467, 0, '0_members', 'GOSPEL SUNDAY', '2022-02-20', 0),
(468, 0, '0_members', '', '2022-02-20', 1),
(469, 0, '0_members', '', '2022-02-27', 0),
(470, 0, '0_members', '', '2022-03-06', 1),
(471, 0, '0_members', '', '2022-03-13', 1),
(472, 0, '0_members', '', '2022-03-13', 0),
(473, 0, '0_members', '', '2022-03-20', 0),
(474, 0, '0_members', '', '2022-03-20', 0),
(475, 0, '0_members', '', '2022-03-20', 0),
(476, 0, '0_members', '', '2022-03-20', 0),
(477, 0, '0_members', '', '2022-03-20', 0);

-- --------------------------------------------------------

--
-- Table structure for table `relationships`
--

CREATE TABLE `relationships` (
  `id` int(11) NOT NULL,
  `member_id` int(5) NOT NULL,
  `family_id` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(300) NOT NULL,
  `su` tinyint(4) NOT NULL,
  `admin` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `member_id`, `username`, `password`, `su`, `admin`) VALUES
(1, 1, 'danald', '74d44b5357a55bc2c898cf1b886f34dc4e468baa', 1, 0),
(3, 3, 'ransford', '006b185fcd64d3e6c8ec1d0aab4a4f237b65807a', 1, 0),
(4, 2, 'rosina', '4bea4db7543d866d1522fb314257dc5d43c6a936', 1, 0),
(5, 17, 'jonrich', '78368d4f6fc86000a02fef7904912c60ba1feecf', 1, 0),
(6, 24, 'lizdjei', '2e06cb3c52ad12e76430e3bc737f33474ad64f0b', 1, 0),
(7, 23, 'akplagawills', 'f6971e15f116116c8b369bd8c99db284a5b09605', 1, 0),
(10, 18, 'cacquah', '188bcc10f0d443cf3a38a1a663f04ba437ef4d08', 1, 1),
(11, 16, 'rejasam', 'ffab715a7fa850635ffa90ba9103694bef7463eb', 1, 0),
(12, 20, 'felician', '8805f21c4b044e4383e77b208549085ae727b659', 1, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `11_monica_geller`
--
ALTER TABLE `11_monica_geller`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `12_ross_geller`
--
ALTER TABLE `12_ross_geller`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `13_rachael_greene`
--
ALTER TABLE `13_rachael_greene`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `14_chandler_bing`
--
ALTER TABLE `14_chandler_bing`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `15_joey_tribbiani`
--
ALTER TABLE `15_joey_tribbiani`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `16_phoebe_buffay`
--
ALTER TABLE `16_phoebe_buffay`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `19_1_ntumi`
--
ALTER TABLE `19_1_ntumi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `20_2_mckeown`
--
ALTER TABLE `20_2_mckeown`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `23_team_members`
--
ALTER TABLE `23_team_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `24_support_members`
--
ALTER TABLE `24_support_members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `25_glorious`
--
ALTER TABLE `25_glorious`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `26_hossana`
--
ALTER TABLE `26_hossana`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `group_labels`
--
ALTER TABLE `group_labels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `group_names`
--
ALTER TABLE `group_names`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profile_images`
--
ALTER TABLE `profile_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ranks`
--
ALTER TABLE `ranks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rank_holders`
--
ALTER TABLE `rank_holders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `relationships`
--
ALTER TABLE `relationships`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `11_monica_geller`
--
ALTER TABLE `11_monica_geller`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `12_ross_geller`
--
ALTER TABLE `12_ross_geller`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `13_rachael_greene`
--
ALTER TABLE `13_rachael_greene`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `14_chandler_bing`
--
ALTER TABLE `14_chandler_bing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `15_joey_tribbiani`
--
ALTER TABLE `15_joey_tribbiani`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `16_phoebe_buffay`
--
ALTER TABLE `16_phoebe_buffay`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `19_1_ntumi`
--
ALTER TABLE `19_1_ntumi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `20_2_mckeown`
--
ALTER TABLE `20_2_mckeown`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `23_team_members`
--
ALTER TABLE `23_team_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `24_support_members`
--
ALTER TABLE `24_support_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `25_glorious`
--
ALTER TABLE `25_glorious`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `26_hossana`
--
ALTER TABLE `26_hossana`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `group_labels`
--
ALTER TABLE `group_labels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `group_names`
--
ALTER TABLE `group_names`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `profile_images`
--
ALTER TABLE `profile_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `ranks`
--
ALTER TABLE `ranks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rank_holders`
--
ALTER TABLE `rank_holders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=495;

--
-- AUTO_INCREMENT for table `relationships`
--
ALTER TABLE `relationships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
